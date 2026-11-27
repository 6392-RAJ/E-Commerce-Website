
<?php
header('Content-Type: text/plain; charset=utf-8');

require_once "../db.php";

// Use the SAME secret configured in Razorpay Dashboard.
// Do not use RAZORPAY_KEY_SECRET here.
$webhookSecret = 'Mamta@#786';

$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

if ($payload === false || $signature === '') {
    http_response_code(400);
    exit('Missing payload or signature');
}

// Verify the raw request body before decoding JSON.
$expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);

if (!hash_equals($expectedSignature, $signature)) {
    http_response_code(400);
    exit('Invalid signature');
}

$data = json_decode($payload, true);

if (!is_array($data)) {
    http_response_code(400);
    exit('Invalid JSON');
}

$event = $data['event'] ?? '';

// This handler creates orders only from the QR credited event.
// Other configured events are acknowledged and ignored.
if ($event !== 'qr_code.credited') {
    http_response_code(200);
    exit('Event ignored');
}

$payment = $data['payload']['payment']['entity'] ?? [];
$qrCode = $data['payload']['qr_code']['entity'] ?? [];

$qrId = (string) ($qrCode['id'] ?? '');
$paymentId = (string) ($payment['id'] ?? '');
$paymentAmount = (int) ($payment['amount'] ?? 0);
$paymentStatus = (string) ($payment['status'] ?? '');
$paymentMethod = (string) ($payment['method'] ?? 'upi');

if (
    $qrId === '' ||
    $paymentId === '' ||
    $paymentAmount <= 0 ||
    ($paymentStatus !== 'captured' && ($payment['captured'] ?? false) !== true)
) {
    http_response_code(400);
    exit('Payment details are incomplete or not captured');
}

try {
    mysqli_begin_transaction($conn);

    // Lock this checkout row so duplicate webhook deliveries
    // cannot create multiple orders for the same QR checkout.
    $sql = "SELECT *
            FROM razorpay_qr_checkouts
            WHERE qr_id = ?
            LIMIT 1
            FOR UPDATE";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        throw new Exception('Unable to prepare checkout lookup');
    }

    mysqli_stmt_bind_param($stmt, "s", $qrId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $checkout = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$checkout) {
        mysqli_rollback($conn);
        error_log('[Razorpay webhook] No pending checkout for QR: ' . $qrId);
        // Acknowledge to avoid endless retries. Investigate this log.
        http_response_code(200);
        exit('Checkout not found; logged for review');
    }

    if ((int) $checkout['amount_paise'] !== $paymentAmount) {
        throw new Exception('Payment amount does not match pending checkout');
    }

    // Already processed: acknowledge duplicate delivery.
    if (
        $checkout['payment_status'] === 'paid' &&
        !empty($checkout['order_id'])
    ) {
        mysqli_commit($conn);
        http_response_code(200);
        exit('Already processed');
    }

    // If the existing polling endpoint already created this order,
    // reuse it instead of creating another one.
    $existingOrderId = 0;
    $existingSql = "SELECT id FROM orders
                    WHERE razorpay_payment_id = ?
                    LIMIT 1";
    $existingStmt = mysqli_prepare($conn, $existingSql);

    if (!$existingStmt) {
        throw new Exception('Unable to check existing order');
    }

    mysqli_stmt_bind_param($existingStmt, "s", $paymentId);
    mysqli_stmt_execute($existingStmt);
    $existingResult = mysqli_stmt_get_result($existingStmt);
    $existing = mysqli_fetch_assoc($existingResult);
    mysqli_stmt_close($existingStmt);

    if ($existing) {
        $existingOrderId = (int) $existing['id'];

        $update = mysqli_prepare(
            $conn,
            "UPDATE razorpay_qr_checkouts
             SET payment_status='paid', payment_id=?, order_id=?
             WHERE id=?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sii",
            $paymentId,
            $existingOrderId,
            $checkout['id']
        );
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);

        // Link an address row saved by the existing checkout flow, if present.
        $linkAddress = mysqli_prepare(
            $conn,
            "UPDATE order_addresses
             SET order_id=?
             WHERE user_id=? AND session_id=? AND order_id IS NULL"
        );

        mysqli_stmt_bind_param(
            $linkAddress,
            "iis",
            $existingOrderId,
            $checkout['user_id'],
            $checkout['session_id']
        );
        mysqli_stmt_execute($linkAddress);
        mysqli_stmt_close($linkAddress);

        mysqli_commit($conn);
        http_response_code(200);
        exit('Existing order linked');
    }

    $items = json_decode($checkout['items_json'], true);
    $address = json_decode($checkout['address_json'], true);

    if (!is_array($items) || count($items) === 0 || !is_array($address)) {
        throw new Exception('Saved checkout data is invalid');
    }

    $userId = (int) $checkout['user_id'];
    $sessionId = (string) $checkout['session_id'];
    $totalAmount = $paymentAmount / 100;
    $subtotal = (float) $checkout['subtotal'];
    $gstAmount = (float) $checkout['gst_amount'];
    $deliveryFee = (float) $checkout['delivery_fee'];

    $orderNumber = 'BH' . date('YmdHis') . random_int(100, 999);

    $orderSql = "INSERT INTO orders
        (user_id, order_number, total_amount, subtotal, gst_amount,
         delivery_fee, payment_status, payment_method,
         razorpay_payment_id, razorpay_qr_id, paid_at, order_status)
        VALUES (?, ?, ?, ?, ?, ?, 'paid', ?, ?, ?, NOW(), 'confirmed')";

    $orderStmt = mysqli_prepare($conn, $orderSql);
    if (!$orderStmt) {
        throw new Exception('Unable to prepare order insert');
    }

    mysqli_stmt_bind_param(
        $orderStmt,
        "isddddsss",
        $userId,
        $orderNumber,
        $totalAmount,
        $subtotal,
        $gstAmount,
        $deliveryFee,
        $paymentMethod,
        $paymentId,
        $qrId
    );

    if (!mysqli_stmt_execute($orderStmt)) {
        throw new Exception('Order insert failed: ' . mysqli_stmt_error($orderStmt));
    }

    $orderId = (int) mysqli_insert_id($conn);
    mysqli_stmt_close($orderStmt);

    $itemSql = "INSERT INTO order_items
        (order_id, product_id, product_name, product_image, quantity, price)
        VALUES (?, ?, ?, ?, ?, ?)";

    $itemStmt = mysqli_prepare($conn, $itemSql);
    if (!$itemStmt) {
        throw new Exception('Unable to prepare order items');
    }

    foreach ($items as $item) {
        $productId = (int) ($item['product_id'] ?? 0);
        $productName = (string) ($item['name'] ?? '');
        $productImage = (string) ($item['image'] ?? '');
        $quantity = max(1, (int) ($item['quantity'] ?? 1));
        $price = (float) ($item['price'] ?? 0);

        if ($productId <= 0 || $productName === '' || $price < 0) {
            throw new Exception('Invalid product in saved checkout');
        }

        mysqli_stmt_bind_param(
            $itemStmt,
            "iissid",
            $orderId,
            $productId,
            $productName,
            $productImage,
            $quantity,
            $price
        );

        if (!mysqli_stmt_execute($itemStmt)) {
            throw new Exception('Order item insert failed');
        }
    }

    mysqli_stmt_close($itemStmt);

    $addressSql = "INSERT INTO order_addresses
        (order_id, user_id, session_id, name, phone, pincode,
         address, landmark, city, state, is_default, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW(), NOW())";

    $addressStmt = mysqli_prepare($conn, $addressSql);
    if (!$addressStmt) {
        throw new Exception('Unable to prepare address insert');
    }

    $name = (string) ($address['name'] ?? '');
    $phone = (string) ($address['phone'] ?? '');
    $pincode = (string) ($address['pincode'] ?? '');
    $addressLine = (string) ($address['address'] ?? '');
    $landmark = (string) ($address['landmark'] ?? '');
    $city = (string) ($address['city'] ?? '');
    $state = (string) ($address['state'] ?? '');

    if (
        $name === '' || $phone === '' || $pincode === '' ||
        $addressLine === '' || $city === '' || $state === ''
    ) {
        throw new Exception('Required delivery address fields are missing');
    }

    mysqli_stmt_bind_param(
        $addressStmt,
        "iissssssss",
        $orderId,
        $userId,
        $sessionId,
        $name,
        $phone,
        $pincode,
        $addressLine,
        $landmark,
        $city,
        $state
    );

    if (!mysqli_stmt_execute($addressStmt)) {
        throw new Exception('Address insert failed');
    }
    mysqli_stmt_close($addressStmt);

    $updateSql = "UPDATE razorpay_qr_checkouts
                  SET payment_status='paid', payment_id=?, order_id=?
                  WHERE id=?";

    $updateStmt = mysqli_prepare($conn, $updateSql);
    mysqli_stmt_bind_param(
        $updateStmt,
        "sii",
        $paymentId,
        $orderId,
        $checkout['id']
    );

    if (!mysqli_stmt_execute($updateStmt)) {
        throw new Exception('Unable to mark checkout as paid');
    }
    mysqli_stmt_close($updateStmt);

    // Clear the original cart session after successful order creation.
    $deleteStmt = mysqli_prepare($conn, "DELETE FROM cart WHERE session_id=?");
    mysqli_stmt_bind_param($deleteStmt, "s", $sessionId);
    mysqli_stmt_execute($deleteStmt);
    mysqli_stmt_close($deleteStmt);

    mysqli_commit($conn);

    error_log('[Razorpay webhook] Order created: ' . $orderId);
    http_response_code(200);
    echo 'Payment processed';

} catch (Throwable $e) {
    mysqli_rollback($conn);
    error_log('[Razorpay webhook error] ' . $e->getMessage());
    http_response_code(500);
    echo 'Processing failed';
}
