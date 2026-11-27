<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";
require_once "../config/razorpay.php";
require_once "../razorpay/Razorpay.php";

use Razorpay\Api\Api;

header('Content-Type: application/json');


/*
|--------------------------------------------------------------------------
| LOGIN CHECK
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        'status' => false,
        'message' => 'Please login.'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| GET REQUEST
|--------------------------------------------------------------------------
*/

$input = json_decode(
    file_get_contents('php://input'),
    true
);


$paymentId =
    $input['razorpay_payment_id'] ?? '';

$receivedOrderId =
    $input['razorpay_order_id'] ?? '';

$signature =
    $input['razorpay_signature'] ?? '';


if (
    empty($paymentId) ||
    empty($receivedOrderId) ||
    empty($signature)
) {

    echo json_encode([
        'status' => false,
        'message' => 'Invalid payment response.'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| IMPORTANT:
| Get order ID from YOUR SERVER SESSION
|--------------------------------------------------------------------------
*/

$serverOrderId =
    $_SESSION['razorpay_order_id'] ?? '';


if (
    empty($serverOrderId) ||
    $serverOrderId !== $receivedOrderId
) {

    echo json_encode([
        'status' => false,
        'message' => 'Invalid Razorpay order.'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| VERIFY SIGNATURE
|--------------------------------------------------------------------------
*/

try {

    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );


    $api->utility->verifyPaymentSignature([

        'razorpay_order_id' =>
            $serverOrderId,

        'razorpay_payment_id' =>
            $paymentId,

        'razorpay_signature' =>
            $signature

    ]);


    /*
    |--------------------------------------------------------------------------
    | PAYMENT VERIFIED
    |--------------------------------------------------------------------------
    */

    $_SESSION['payment_success'] = true;

    $_SESSION['razorpay_payment_id'] =
        $paymentId;

    $_SESSION['razorpay_order_id'] =
        $serverOrderId;


    echo json_encode([

        'status' => true,

        'message' =>
            'Payment verified successfully.'

    ]);

} catch (\Exception $e) {

    echo json_encode([

        'status' => false,

        'message' =>
            'Payment verification failed.'

    ]);
}