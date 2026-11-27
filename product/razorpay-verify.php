<?php
ini_set('log_errors', '1');
ini_set('display_errors', '0');
ini_set('error_log', __DIR__ . '/razorpay-debug.log');
error_reporting(E_ALL);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

require_once "../db.php";
require_once "../config/razorpay.php";
require_once "../razorpay/Razorpay.php";

use Razorpay\Api\Api;

try {

    /*
    |--------------------------------------------------------------------------
    | 1. LOGIN CHECK
    |--------------------------------------------------------------------------
    */

    if (empty($_SESSION['user_id'])) {
        echo json_encode([
            'status' => false,
            'message' => 'Please login first.'
        ]);
        exit;
    }

    $userId = (int) $_SESSION['user_id'];


    /*
    |--------------------------------------------------------------------------
    | 2. GET RAZORPAY RESPONSE
    |--------------------------------------------------------------------------
    */

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid payment request.'
        ]);
        exit;
    }

    $razorpayPaymentId = trim($input['razorpay_payment_id'] ?? '');
    $razorpayOrderId = trim($input['razorpay_order_id'] ?? '');
    $razorpaySignature = trim($input['razorpay_signature'] ?? '');

    if (empty($razorpayPaymentId) ||
        empty($razorpayOrderId) ||
        empty($razorpaySignature)) {
        echo json_encode([
            'status' => false,
            'message' => 'Payment response is incomplete.'
        ]);
        exit;
    }


    $sessionRazorpayOrderId =$_SESSION['razorpay_order_id'] ?? '';

    if (empty($sessionRazorpayOrderId) ||
        $razorpayOrderId !== $sessionRazorpayOrderId) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid Razorpay Order ID.'
        ]);
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 5. RAZORPAY API
    |--------------------------------------------------------------------------
    */

    $api = new Api(RAZORPAY_KEY_ID,RAZORPAY_KEY_SECRET);


    $api->utility->verifyPaymentSignature([
        'razorpay_order_id'   => $razorpayOrderId,
        'razorpay_payment_id' => $razorpayPaymentId,
        'razorpay_signature'  => $razorpaySignature
    ]);


    /*
    |--------------------------------------------------------------------------
    | 7. FETCH PAYMENT FROM RAZORPAY
    |--------------------------------------------------------------------------
    */

    $payment = $api->payment->fetch($razorpayPaymentId);


    /*
    |--------------------------------------------------------------------------
    | 8. CHECK PAYMENT STATUS
    |--------------------------------------------------------------------------
    */

    // $paymentStatus = $payment['status'] ?? '';

    // if ($paymentStatus !== 'captured' &&
    //     $paymentStatus !== 'authorized') {
    //     echo json_encode([
    //         'status' => false,
    //         'message' => 'Payment is not successful. Current status: ' .
    //                      $paymentStatus
    //     ]);
    //     exit;
    // }
    
    $paymentStatus = $payment['status'] ?? '';

    if ($paymentStatus !== 'captured') {
        echo json_encode([
            'status' => false,
            'message' => 'Payment is not captured. Current status: ' . $paymentStatus
        ]);
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 9. GET CHECKOUT SUMMARY
    |--------------------------------------------------------------------------
    */

    $checkoutSummary =$_SESSION['checkout_summary'] ?? null;

    if (!$checkoutSummary) {
        echo json_encode([
            'status' => false,
            'message' => 'Checkout session expired.'
        ]);
        exit;
    }


    $subtotal = (float)($checkoutSummary['subtotal'] ?? 0);

    $gstAmount = (float)($checkoutSummary['gst'] ?? 0);

    $deliveryFee = (float)($checkoutSummary['delivery_fee'] ?? 0);

    $grandTotal = (float)($checkoutSummary['grand_total'] ?? 0);


    if ($grandTotal <= 0) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid order amount.'
        ]);
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 10. CHECK RAZORPAY AMOUNT
    |--------------------------------------------------------------------------
    */

    $expectedAmountPaise =(int) round($grandTotal * 100);
    $paidAmountPaise =(int) ($payment['amount'] ?? 0);

    if ($paidAmountPaise !== $expectedAmountPaise) {

        echo json_encode([
            'status' => false,
            'message' => 'Payment amount mismatch.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 11. GET SESSION ID
    |--------------------------------------------------------------------------
    */

    $sessionId = session_id();


    /*
    |--------------------------------------------------------------------------
    | 12. GET CART PRODUCTS
    |--------------------------------------------------------------------------
    */

    $cartSql = "SELECT
        c.id AS cart_id,
        c.product_id,
        c.quantity AS cart_quantity,
        p.name,
        p.image,
        p.price
    FROM cart c
    INNER JOIN products p
        ON p.id = c.product_id
    WHERE c.session_id = ?
      AND p.status = 1
    ORDER BY c.id DESC";

    $cartStmt = mysqli_prepare(
        $conn,
        $cartSql
    );

    if (!$cartStmt) {
        throw new Exception(
            'Unable to prepare cart query.'
        );
    }

    mysqli_stmt_bind_param(
        $cartStmt,
        "s",
        $sessionId
    );

    mysqli_stmt_execute($cartStmt);

    $cartResult =
        mysqli_stmt_get_result($cartStmt);

    $cartProducts = [];

    while (
        $row = mysqli_fetch_assoc($cartResult)
    ) {

        $quantity = max(
            1,
            (int) $row['cart_quantity']
        );

        $price = (float) $row['price'];

        $cartProducts[] = [
            'product_id' => (int) $row['product_id'],
            'product_name' => $row['name'],
            'product_image' => trim((string)($row['image'] ?? '')),
            'quantity' => $quantity,
            'price' => $price
        ];
    }

    mysqli_stmt_close($cartStmt);


    if (empty($cartProducts)) {
        echo json_encode([
            'status' => false,
            'message' => 'Cart is empty.'
        ]);
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 13. GET CUSTOMER ADDRESS
    |--------------------------------------------------------------------------
    */

    $addressSql = "SELECT
            id,
            user_id,
            session_id,
            name,
            phone,
            pincode,
            address,
            landmark,
            city,
            state,
            latitude,
            longitude
        FROM order_addresses
        WHERE user_id = ?
          AND session_id = ?
        ORDER BY id DESC
        LIMIT 1";

    $addressStmt = mysqli_prepare($conn,$addressSql);

    if (!$addressStmt) {
        throw new Exception(
            'Unable to prepare address query.'
        );
    }

    mysqli_stmt_bind_param($addressStmt,"is",$userId,$sessionId);

    mysqli_stmt_execute($addressStmt);

    $addressResult =
        mysqli_stmt_get_result($addressStmt);

    $address =
        mysqli_fetch_assoc($addressResult);

    mysqli_stmt_close($addressStmt);


    if (!$address) {
        echo json_encode([
            'status' => false,
            'message' => 'Delivery address not found.'
        ]);
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 14. PAYMENT METHOD
    |--------------------------------------------------------------------------
    */

    $paymentMethod = trim((string)($payment['method'] ?? ''));
        
        if ($paymentMethod === '' || $paymentMethod === '0') {
            $paymentMethod = 'upi';
        }


    /*
    |--------------------------------------------------------------------------
    | 15. START DATABASE TRANSACTION
    |--------------------------------------------------------------------------
    */

    mysqli_begin_transaction($conn);


    /*
    |--------------------------------------------------------------------------
    | 16. CHECK DUPLICATE PAYMENT
    |--------------------------------------------------------------------------
    */

    $duplicateSql = "SELECT id, order_number
        FROM orders
        WHERE razorpay_payment_id = ?
        LIMIT 1";

    $duplicateStmt = mysqli_prepare(
        $conn,
        $duplicateSql
    );

    mysqli_stmt_bind_param(
        $duplicateStmt,
        "s",
        $razorpayPaymentId
    );

    mysqli_stmt_execute($duplicateStmt);

    $duplicateResult =
        mysqli_stmt_get_result($duplicateStmt);

    $existingOrder =
        mysqli_fetch_assoc($duplicateResult);

    mysqli_stmt_close($duplicateStmt);


    if ($existingOrder) {

        mysqli_commit($conn);

        $_SESSION['last_order_number'] =
            $existingOrder['order_number'];

        echo json_encode([
            'status' => true,
            'message' => 'Payment already processed.',
            'order_number' =>
                $existingOrder['order_number'],
            'payment_id' =>
                $razorpayPaymentId,
            'razorpay_order_id' =>
                $razorpayOrderId
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 17. CREATE OUR OWN ORDER NUMBER
    |--------------------------------------------------------------------------
    */

    $orderNumber =
        'BH-' .
        date('Ymd') .
        '-' .
        strtoupper(
            substr(
                str_replace(
                    '.',
                    '',
                    uniqid('', true)
                ),
                -6
            )
        );


    /*
    |--------------------------------------------------------------------------
    | 18. INSERT ORDER
    |--------------------------------------------------------------------------
    */

    $orderSql = "INSERT INTO orders
        (
            user_id,
            order_number,
            total_amount,
            payment_status,
            razorpay_payment_id,
            razorpay_order_id,
            razorpay_signature,
            payment_method,
            subtotal,
            gst_amount,
            delivery_fee,
            paid_at,
            order_status,
            created_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW(),
            ?,
            NOW()
        )";

    $paymentStatusDb = 'paid';
    $orderStatus = 'confirmed';

    $orderStmt = mysqli_prepare(
        $conn,
        $orderSql
    );

    if (!$orderStmt) {
        throw new Exception(
            'Unable to prepare order query: ' .
            mysqli_error($conn)
        );
    }

    mysqli_stmt_bind_param(
        $orderStmt,
        "isdsssssddds",
        $userId,
        $orderNumber,
        $grandTotal,
        $paymentStatusDb,
        $razorpayPaymentId,
        $razorpayOrderId,
        $razorpaySignature,
        $paymentMethod,
        $subtotal,
        $gstAmount,
        $deliveryFee,
        $orderStatus
    );

    if (!mysqli_stmt_execute($orderStmt)) {
        throw new Exception(
            'Unable to save order: ' .
            mysqli_stmt_error($orderStmt)
        );
    }

    $orderId =
        mysqli_insert_id($conn);

    mysqli_stmt_close($orderStmt);


    /*
    |--------------------------------------------------------------------------
    | 19. INSERT ORDER ITEMS
    |--------------------------------------------------------------------------
    */

    $itemSql = "INSERT INTO order_items
        (
            order_id,
            product_id,
            product_name,
            product_image,
            quantity,
            price,
            created_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW()
        )";

    $itemStmt = mysqli_prepare(
        $conn,
        $itemSql
    );

    if (!$itemStmt) {
        throw new Exception(
            'Unable to prepare order items query.'
        );
    }


    foreach ($cartProducts as $item) {

         $productId = (int) $item['product_id'];
         
        $productImage = trim(
            (string)($item['product_image'] ?? '')
        );

        $productName =
            $item['product_name'];

        $quantity =
            (int) $item['quantity'];

        $price =
            (float) $item['price'];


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
            throw new Exception(
                'Unable to save order item: ' .
                mysqli_stmt_error($itemStmt)
            );
        }
    }

    mysqli_stmt_close($itemStmt);


    /*
    |--------------------------------------------------------------------------
    | 20. UPDATE ORDER ADDRESS WITH ORDER ID
    |--------------------------------------------------------------------------
    */

    $addressUpdateSql = "UPDATE order_addresses
        SET order_id = ?
        WHERE id = ?
          AND user_id = ?
        LIMIT 1";

    $addressUpdateStmt = mysqli_prepare(
        $conn,
        $addressUpdateSql
    );

    if (!$addressUpdateStmt) {
        throw new Exception(
            'Unable to prepare address update query.'
        );
    }

    $addressId =
        (int) $address['id'];

    mysqli_stmt_bind_param(
        $addressUpdateStmt,
        "iii",
        $orderId,
        $addressId,
        $userId
    );

    if (!mysqli_stmt_execute($addressUpdateStmt)) {
        throw new Exception(
            'Unable to link address with order.'
        );
    }

    mysqli_stmt_close($addressUpdateStmt);


    /*
    |--------------------------------------------------------------------------
    | 21. CLEAR CART
    |--------------------------------------------------------------------------
    */

    $deleteCartSql = "DELETE FROM cart
        WHERE session_id = ?";

    $deleteCartStmt = mysqli_prepare(
        $conn,
        $deleteCartSql
    );

    if (!$deleteCartStmt) {
        throw new Exception(
            'Unable to prepare cart delete query.'
        );
    }

    mysqli_stmt_bind_param(
        $deleteCartStmt,
        "s",
        $sessionId
    );

    if (!mysqli_stmt_execute($deleteCartStmt)) {
        throw new Exception(
            'Unable to clear cart.'
        );
    }

    mysqli_stmt_close($deleteCartStmt);


    /*
    |--------------------------------------------------------------------------
    | 22. COMMIT
    |--------------------------------------------------------------------------
    */

    mysqli_commit($conn);
    
    /*
|--------------------------------------------------------------------------
| 22A. SEND ORDER EMAIL AND WHATSAPP NOTIFICATIONS
|--------------------------------------------------------------------------
*/

    try {
        require_once __DIR__ . '/order-notifications.php';
    
        notifySuccessfulOrder(
            $conn,
            (int) $orderId,
            (string) $orderNumber,
            (int) $userId,
            (float) $grandTotal,
            (string) $paymentMethod,
            $address
        );
    
    } catch (Throwable $notificationError) {
        error_log(
            'Order notification error: ' .
            $notificationError->getMessage()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 23. SAVE ORDER NUMBER IN SESSION
    |--------------------------------------------------------------------------
    */

    $_SESSION['last_order_number'] =
        $orderNumber;

    $_SESSION['last_order_id'] =
        $orderId;

    $_SESSION['last_payment_id'] =
        $razorpayPaymentId;

    $_SESSION['last_razorpay_order_id'] =
        $razorpayOrderId;


    /*
    |--------------------------------------------------------------------------
    | 24. SUCCESS RESPONSE
    |--------------------------------------------------------------------------
    */

    echo json_encode([
        'status' => true,
        'message' => 'Payment verified and order created successfully.',
        'order_id' => $orderId,
        'order_number' => $orderNumber,
        'payment_id' => $razorpayPaymentId,
        'razorpay_order_id' => $razorpayOrderId,
        'payment_status' => 'paid'
    ]);

    exit;


} catch (\Throwable $e) {

    /*
    |--------------------------------------------------------------------------
    | ROLLBACK
    |--------------------------------------------------------------------------
    */

    if (
        isset($conn) &&
        $conn instanceof mysqli
    ) {
        @mysqli_rollback($conn);
    }


    /*
    |--------------------------------------------------------------------------
    | LOG ERROR
    |--------------------------------------------------------------------------
    */

    error_log(
        'RAZORPAY VERIFY ERROR: ' .
        $e->getMessage()
    );


    /*
    |--------------------------------------------------------------------------
    | ERROR RESPONSE
    |--------------------------------------------------------------------------
    */

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' =>
            'Payment verification failed: ' .
            $e->getMessage()
    ]);

    exit;
}