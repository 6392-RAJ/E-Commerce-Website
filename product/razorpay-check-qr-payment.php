<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once "../db.php";
require_once "../config/razorpay.php";
require_once "../razorpay/Razorpay.php";

use Razorpay\Api\Api;

function qrJsonResponse(array $data, int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode($data);
    exit;
}

function qrSetSuccessSession(array $order, string $paymentId): void
{
    $_SESSION['payment_success'] = true;
    $_SESSION['razorpay_payment_id'] = $paymentId;
    $_SESSION['razorpay_qr_payment_id'] = $paymentId;
    $_SESSION['order_id'] = (int) $order['id'];
    $_SESSION['order_number'] = (string) ($order['order_number'] ?? '');
}

try {
    if (empty($_SESSION['user_id']) || (int) $_SESSION['user_id'] <= 0) {
        qrJsonResponse(['status' => false, 'paid' => false, 'message' => 'Please login first.'], 401);
    }

    $userId = (int) $_SESSION['user_id'];
    $qrId = (string) ($_SESSION['razorpay_qr_id'] ?? '');

    if ($qrId === '') {
        qrJsonResponse(['status' => false, 'paid' => false, 'message' => 'QR session expired. Please return to checkout.'], 400);
    }

    /* First check whether webhook has already completed this checkout. */
    $fastSql = "SELECT c.order_id, c.payment_id, o.id, o.order_number
                FROM razorpay_qr_checkouts c
                LEFT JOIN orders o ON o.id = c.order_id
                WHERE c.qr_id = ? AND c.user_id = ? AND c.payment_status = 'paid'
                LIMIT 1";
    $fastStmt = mysqli_prepare($conn, $fastSql);
    if (!$fastStmt) {
        throw new Exception('Could not prepare paid-checkout lookup.');
    }
    mysqli_stmt_bind_param($fastStmt, 'si', $qrId, $userId);
    mysqli_stmt_execute($fastStmt);
    $fastResult = mysqli_stmt_get_result($fastStmt);
    $fastRow = mysqli_fetch_assoc($fastResult);
    mysqli_stmt_close($fastStmt);

    if ($fastRow && !empty($fastRow['order_id']) && !empty($fastRow['id'])) {
        qrSetSuccessSession(['id' => $fastRow['id'], 'order_number' => $fastRow['order_number']], (string) $fastRow['payment_id']);
        qrJsonResponse([
            'status' => true,
            'paid' => true,
            'already_created' => true,
            'order_id' => (int) $fastRow['id'],
            'order_number' => (string) $fastRow['order_number'],
            'payment_id' => (string) $fastRow['payment_id'],
            'message' => 'Payment confirmed.'
        ]);
    }

    /* Verify payment with Razorpay before changing any order data. */
    $api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
    $qr = $api->qrCode->fetch($qrId);
    $payments = $qr->fetchAllPayments(['count' => 10]);
    $paymentItems = $payments['items'] ?? [];

    foreach ($paymentItems as $payment) {
        $paymentId = (string) ($payment['id'] ?? '');
        $paymentStatus = (string) ($payment['status'] ?? '');
        $paymentAmount = (int) ($payment['amount'] ?? 0);
        $paymentMethod = (string) ($payment['method'] ?? 'upi');

        if ($paymentId === '' || $paymentStatus !== 'captured' || $paymentAmount <= 0) {
            continue;
        }

        /* Serialize webhook and polling processing on the same checkout row. */
        mysqli_begin_transaction($conn);
        try {
            $checkoutSql = "SELECT * FROM razorpay_qr_checkouts
                            WHERE qr_id = ? AND user_id = ?
                            LIMIT 1 FOR UPDATE";
            $checkoutStmt = mysqli_prepare($conn, $checkoutSql);
            if (!$checkoutStmt) {
                throw new Exception('Could not prepare checkout lock.');
            }
            mysqli_stmt_bind_param($checkoutStmt, 'si', $qrId, $userId);
            mysqli_stmt_execute($checkoutStmt);
            $checkoutResult = mysqli_stmt_get_result($checkoutStmt);
            $checkout = mysqli_fetch_assoc($checkoutResult);
            mysqli_stmt_close($checkoutStmt);

            if (!$checkout) {
                throw new Exception('Saved checkout was not found.');
            }

            if ((int) $checkout['amount_paise'] !== $paymentAmount) {
                mysqli_rollback($conn);
                error_log('[Razorpay poll] Amount mismatch for QR ' . $qrId . ', payment ' . $paymentId);
                continue;
            }

            /* Another request may have finished while this request waited for the lock. */
            if (($checkout['payment_status'] ?? '') === 'paid' && !empty($checkout['order_id'])) {
                $orderLookup = mysqli_prepare($conn, 'SELECT id, order_number FROM orders WHERE id = ? LIMIT 1');
                mysqli_stmt_bind_param($orderLookup, 'i', $checkout['order_id']);
                mysqli_stmt_execute($orderLookup);
                $orderResult = mysqli_stmt_get_result($orderLookup);
                $order = mysqli_fetch_assoc($orderResult);
                mysqli_stmt_close($orderLookup);
                mysqli_commit($conn);

                if ($order) {
                    qrSetSuccessSession($order, (string) ($checkout['payment_id'] ?: $paymentId));
                    qrJsonResponse([
                        'status' => true, 'paid' => true, 'already_created' => true,
                        'order_id' => (int) $order['id'],
                        'order_number' => (string) $order['order_number'],
                        'payment_id' => (string) ($checkout['payment_id'] ?: $paymentId),
                        'message' => 'Payment already processed.'
                    ]);
                }
            }

            /* Recover/reuse an order if the payment ID was already inserted. */
            $existingSql = 'SELECT id, order_number FROM orders WHERE razorpay_payment_id = ? LIMIT 1';
            $existingStmt = mysqli_prepare($conn, $existingSql);
            if (!$existingStmt) {
                throw new Exception('Could not prepare existing-order lookup.');
            }
            mysqli_stmt_bind_param($existingStmt, 's', $paymentId);
            mysqli_stmt_execute($existingStmt);
            $existingResult = mysqli_stmt_get_result($existingStmt);
            $existingOrder = mysqli_fetch_assoc($existingResult);
            mysqli_stmt_close($existingStmt);

            if ($existingOrder) {
                $orderId = (int) $existingOrder['id'];
                $update = mysqli_prepare($conn, "UPDATE razorpay_qr_checkouts SET payment_status='paid', payment_id=?, order_id=? WHERE id=?");
                mysqli_stmt_bind_param($update, 'sii', $paymentId, $orderId, $checkout['id']);
                if (!mysqli_stmt_execute($update)) {
                    throw new Exception('Could not link existing order to checkout.');
                }
                mysqli_stmt_close($update);

                $addressLink = mysqli_prepare($conn, 'UPDATE order_addresses SET order_id=? WHERE user_id=? AND session_id=? AND order_id IS NULL');
                if ($addressLink) {
                    mysqli_stmt_bind_param($addressLink, 'iis', $orderId, $userId, $checkout['session_id']);
                    mysqli_stmt_execute($addressLink);
                    mysqli_stmt_close($addressLink);
                }

                mysqli_commit($conn);
                qrSetSuccessSession($existingOrder, $paymentId);
                qrJsonResponse([
                    'status' => true, 'paid' => true, 'already_created' => true,
                    'order_id' => $orderId,
                    'order_number' => (string) $existingOrder['order_number'],
                    'payment_id' => $paymentId,
                    'message' => 'Payment verified; existing order reused.'
                ]);
            }

            $items = json_decode((string) ($checkout['items_json'] ?? ''), true);
            $address = json_decode((string) ($checkout['address_json'] ?? ''), true);
            if (!is_array($items) || count($items) === 0 || !is_array($address)) {
                throw new Exception('Saved checkout items or address are invalid.');
            }

            $subtotal = (float) $checkout['subtotal'];
            $gstAmount = (float) $checkout['gst_amount'];
            // deliver charges
            $deliveryFee = (float) $checkout['delivery_fee'];
            $grandTotal = $paymentAmount / 100;
            if (abs(($subtotal + $gstAmount + $deliveryFee) - $grandTotal) > 0.02) {
                throw new Exception('Saved checkout totals do not match the captured payment.');
            }

            $orderNumber = 'BH' . date('YmdHis') . random_int(100, 999);
            $orderSql = "INSERT INTO orders
                (user_id, order_number, total_amount, subtotal, gst_amount, delivery_fee,
                 payment_status, payment_method, razorpay_payment_id, razorpay_qr_id, paid_at, order_status)
                VALUES (?, ?, ?, ?, ?, ?, 'paid', ?, ?, ?, NOW(), 'confirmed')";
            $orderStmt = mysqli_prepare($conn, $orderSql);
            if (!$orderStmt) {
                throw new Exception('Could not prepare order insert.');
            }
            mysqli_stmt_bind_param($orderStmt, 'isddddsss', $userId, $orderNumber, $grandTotal, $subtotal, $gstAmount, $deliveryFee, $paymentMethod, $paymentId, $qrId);
            if (!mysqli_stmt_execute($orderStmt)) {
                throw new Exception('Order insert failed: ' . mysqli_stmt_error($orderStmt));
            }
            $orderId = (int) mysqli_insert_id($conn);
            mysqli_stmt_close($orderStmt);

            $itemSql = 'INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, price) VALUES (?, ?, ?, ?, ?, ?)';
            $itemStmt = mysqli_prepare($conn, $itemSql);
            if (!$itemStmt) {
                throw new Exception('Could not prepare order items insert.');
            }
            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $productName = trim((string) ($item['name'] ?? $item['product_name'] ?? ''));
                $productImage = trim((string) ($item['image'] ?? $item['product_image'] ?? ''));
                $quantity = max(1, (int) ($item['quantity'] ?? $item['cart_quantity'] ?? 1));
                $price = (float) ($item['price'] ?? 0);
                if ($productId <= 0 || $productName === '' || $price < 0) {
                    throw new Exception('Saved checkout contains an invalid product.');
                }
                mysqli_stmt_bind_param($itemStmt, 'iissid', $orderId, $productId, $productName, $productImage, $quantity, $price);
                if (!mysqli_stmt_execute($itemStmt)) {
                    throw new Exception('Order item insert failed: ' . mysqli_stmt_error($itemStmt));
                }
            }
            mysqli_stmt_close($itemStmt);

            $name = trim((string) ($address['name'] ?? ''));
            $phone = trim((string) ($address['phone'] ?? ''));
            $pincode = trim((string) ($address['pincode'] ?? ''));
            $addressLine = trim((string) ($address['address'] ?? ''));
            $landmark = trim((string) ($address['landmark'] ?? ''));
            $city = trim((string) ($address['city'] ?? ''));
            $state = trim((string) ($address['state'] ?? ''));
            if ($name === '' || $phone === '' || $pincode === '' || $addressLine === '' || $city === '' || $state === '') {
                throw new Exception('Saved delivery address is incomplete.');
            }

            $addressSql = "INSERT INTO order_addresses
                (order_id, user_id, session_id, name, phone, pincode, address, landmark, city, state, is_default, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW(), NOW())";
            $addressStmt = mysqli_prepare($conn, $addressSql);
            if (!$addressStmt) {
                throw new Exception('Could not prepare address insert.');
            }
            mysqli_stmt_bind_param($addressStmt, 'iissssssss', $orderId, $userId, $checkout['session_id'], $name, $phone, $pincode, $addressLine, $landmark, $city, $state);
            if (!mysqli_stmt_execute($addressStmt)) {
                throw new Exception('Delivery address insert failed: ' . mysqli_stmt_error($addressStmt));
            }
            mysqli_stmt_close($addressStmt);

            $updateSql = "UPDATE razorpay_qr_checkouts SET payment_status='paid', payment_id=?, order_id=? WHERE id=?";
            $updateStmt = mysqli_prepare($conn, $updateSql);
            if (!$updateStmt) {
                throw new Exception('Could not prepare checkout status update.');
            }
            mysqli_stmt_bind_param($updateStmt, 'sii', $paymentId, $orderId, $checkout['id']);
            if (!mysqli_stmt_execute($updateStmt)) {
                throw new Exception('Could not update checkout payment status.');
            }
            mysqli_stmt_close($updateStmt);

            $deleteStmt = mysqli_prepare($conn, 'DELETE FROM cart WHERE session_id=?');
            if ($deleteStmt) {
                mysqli_stmt_bind_param($deleteStmt, 's', $checkout['session_id']);
                mysqli_stmt_execute($deleteStmt);
                mysqli_stmt_close($deleteStmt);
            }

            mysqli_commit($conn);
            qrSetSuccessSession(['id' => $orderId, 'order_number' => $orderNumber], $paymentId);
            qrJsonResponse([
                'status' => true,
                'paid' => true,
                'order_created' => true,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'payment_id' => $paymentId,
                'amount' => $paymentAmount,
                'amount_display' => number_format($paymentAmount / 100, 2),
                'message' => 'Payment verified and order created successfully.'
            ]);
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            throw $e;
        }
    }

    qrJsonResponse(['status' => false, 'paid' => false, 'message' => 'Payment not received yet.']);
} catch (Throwable $e) {
    error_log('[Razorpay QR payment check] ' . $e->getMessage());
    qrJsonResponse(['status' => false, 'paid' => false, 'message' => 'Unable to verify payment right now. Please refresh or contact support.'], 500);
}
