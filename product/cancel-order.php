<?php

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";
require_once "../config/razorpay.php";

$response = [
    'status' => false,
    'message' => 'Unable to cancel order.'
];

try {

    /* -----------------------------------------
       LOGIN CHECK
    ----------------------------------------- */
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Please login first.');
    }

    $userId = (int) $_SESSION['user_id'];

    /* -----------------------------------------
       ORDER ID
    ----------------------------------------- */
    $orderId = isset($_POST['order_id'])
        ? (int) $_POST['order_id']
        : 0;

    if ($orderId <= 0) {
        throw new Exception('Invalid order ID.');
    }

    /* -----------------------------------------
       GET ORDER
    ----------------------------------------- */
    $sql = "
        SELECT
            id,
            user_id,
            order_number,
            total_amount,
            payment_status,
            order_status,
            payment_method,
            razorpay_payment_id,
            razorpay_order_id
        FROM orders
        WHERE id = ?
          AND user_id = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception('Unable to prepare order query.');
    }

    mysqli_stmt_bind_param($stmt, "ii", $orderId, $userId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (!$result || mysqli_num_rows($result) === 0) {
        mysqli_stmt_close($stmt);
        throw new Exception('Order not found.');
    }

    $order = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);


    /* -----------------------------------------
       CHECK ORDER STATUS
    ----------------------------------------- */

    $orderStatus = strtolower(trim($order['order_status'] ?? ''));

    $allowedStatuses = [
        'pending',
        'processing',
        'confirmed'
    ];

    if (!in_array($orderStatus, $allowedStatuses, true)) {

        throw new Exception(
            'This order cannot be cancelled now.'
        );
    }


    /* -----------------------------------------
       PAYMENT INFORMATION
    ----------------------------------------- */

    $paymentStatus = strtolower(
        trim($order['payment_status'] ?? '')
    );

    $razorpayPaymentId = trim(
        $order['razorpay_payment_id'] ?? ''
    );

    $isRazorpayPaid = (
        $razorpayPaymentId !== '' &&
        in_array(
            $paymentStatus,
            ['paid', 'captured'],
            true
        )
    );


    /* =====================================================
       RAZORPAY PAID ORDER
       ===================================================== */

    if ($isRazorpayPaid) {

        /*
         * TEST MODE
         *
         * Test Mode me actual refund API call nahi karenge.
         * Sirf website ka order cancel karenge.
         *
         * Razorpay Test Mode sandbox hai.
         */

        $isTestMode = false;

        /*
         * Agar aapki config file me:
         *
         * define('RAZORPAY_TEST_MODE', true);
         *
         * hai to automatically true hoga.
         */

        if (defined('RAZORPAY_TEST_MODE')) {
            $isTestMode = RAZORPAY_TEST_MODE;
        }

        /*
         * Extra safety:
         * Agar Razorpay key test key hai to Test Mode maan lenge.
         */
        if (
            defined('RAZORPAY_KEY_ID') &&
            strpos(RAZORPAY_KEY_ID, 'rzp_test_') === 0
        ) {
            $isTestMode = true;
        }


        /* -----------------------------------------
           TEST MODE
        ----------------------------------------- */

        if ($isTestMode) {

            $updateSql = "
                UPDATE orders
                SET
                    order_status = 'cancelled',
                    payment_status = 'refund_pending'
                WHERE id = ?
                  AND user_id = ?
            ";

            $updateStmt = mysqli_prepare(
                $conn,
                $updateSql
            );

            if (!$updateStmt) {
                throw new Exception(
                    'Unable to update order.'
                );
            }

            mysqli_stmt_bind_param(
                $updateStmt,
                "ii",
                $orderId,
                $userId
            );

            if (!mysqli_stmt_execute($updateStmt)) {
                mysqli_stmt_close($updateStmt);

                throw new Exception(
                    'Unable to cancel order.'
                );
            }

            mysqli_stmt_close($updateStmt);


            $response = [
                'status' => true,
                'message' =>
                    'Order cancelled successfully. ' .
                    'Test Mode: Razorpay refund is not processed.'
            ];

            echo json_encode($response);
            exit;
        }


        /* =================================================
           LIVE MODE
           ================================================= */

        /*
         * Live Mode me actual Razorpay refund initiate hoga.
         */

        $amountInPaise = (int) round(
            ((float) $order['total_amount']) * 100
        );

        if ($amountInPaise <= 0) {
            throw new Exception(
                'Invalid refund amount.'
            );
        }


        /* -----------------------------------------
           VERIFY PAYMENT FROM RAZORPAY
        ----------------------------------------- */

        $razorpayUrl =
            "https://api.razorpay.com/v1/payments/"
            . urlencode($razorpayPaymentId);


        $ch = curl_init($razorpayUrl);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_USERPWD =>
                RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ]
        ]);

        $razorpayResponse = curl_exec($ch);

        $httpCode = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        $curlError = curl_error($ch);

        curl_close($ch);


        if ($razorpayResponse === false) {
            throw new Exception(
                'Razorpay connection failed: '
                . $curlError
            );
        }


        $paymentData = json_decode(
            $razorpayResponse,
            true
        );


        if ($httpCode < 200 || $httpCode >= 300) {

            $razorpayMessage =
                $paymentData['error']['description']
                ?? 'Unable to verify Razorpay payment.';

            throw new Exception(
                $razorpayMessage
            );
        }


        $razorpayPaymentStatus =
            strtolower(
                $paymentData['status'] ?? ''
            );

        $razorpayAmount =
            (int) (
                $paymentData['amount'] ?? 0
            );


        if ($razorpayPaymentStatus !== 'captured') {

            throw new Exception(
                'Razorpay payment is not captured.'
            );
        }


        if ($razorpayAmount !== $amountInPaise) {

            throw new Exception(
                'Payment amount does not match order amount.'
            );
        }


        /* -----------------------------------------
           CREATE REFUND
        ----------------------------------------- */

        $refundUrl =
            "https://api.razorpay.com/v1/payments/"
            . urlencode($razorpayPaymentId)
            . "/refund";


        $refundPayload = json_encode([
            'amount' => $amountInPaise
        ]);


        $ch = curl_init($refundUrl);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $refundPayload,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_USERPWD =>
                RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Content-Length: strlen($refundPayload)'
            ]
        ]);

        $refundResponse = curl_exec($ch);

        $refundHttpCode = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        $refundCurlError = curl_error($ch);

        curl_close($ch);


        if ($refundResponse === false) {
            throw new Exception(
                'Refund request failed: '
                . $refundCurlError
            );
        }


        $refundData = json_decode(
            $refundResponse,
            true
        );


        if (
            $refundHttpCode < 200 ||
            $refundHttpCode >= 300
        ) {

            $refundMessage =
                $refundData['error']['description']
                ?? 'Razorpay refund failed.';

            throw new Exception(
                $refundMessage
            );
        }


        /* -----------------------------------------
           REFUND CREATED SUCCESSFULLY
        ----------------------------------------- */

        $updateSql = "
            UPDATE orders
            SET
                order_status = 'cancelled',
                payment_status = 'refund_pending'
            WHERE id = ?
              AND user_id = ?
        ";

        $updateStmt = mysqli_prepare(
            $conn,
            $updateSql
        );

        if (!$updateStmt) {
            throw new Exception(
                'Unable to update order.'
            );
        }

        mysqli_stmt_bind_param(
            $updateStmt,
            "ii",
            $orderId,
            $userId
        );

        if (!mysqli_stmt_execute($updateStmt)) {

            mysqli_stmt_close($updateStmt);

            throw new Exception(
                'Refund was created but order status could not be updated.'
            );
        }

        mysqli_stmt_close($updateStmt);


        $response = [
            'status' => true,
            'message' =>
                'Order cancelled and refund initiated successfully.'
        ];

        echo json_encode($response);
        exit;
    }


    /* =====================================================
       COD / UNPAID ORDER
       ===================================================== */

    $updateSql = "
        UPDATE orders
        SET
            order_status = 'cancelled'
        WHERE id = ?
          AND user_id = ?
    ";

    $updateStmt = mysqli_prepare(
        $conn,
        $updateSql
    );

    if (!$updateStmt) {
        throw new Exception(
            'Unable to update order.'
        );
    }

    mysqli_stmt_bind_param(
        $updateStmt,
        "ii",
        $orderId,
        $userId
    );

    if (!mysqli_stmt_execute($updateStmt)) {

        mysqli_stmt_close($updateStmt);

        throw new Exception(
            'Unable to cancel order.'
        );
    }

    mysqli_stmt_close($updateStmt);


    $response = [
        'status' => true,
        'message' => 'Order cancelled successfully.'
    ];

    echo json_encode($response);
    exit;


} catch (Throwable $e) {

    http_response_code(200);

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage()
    ]);

    exit;
}