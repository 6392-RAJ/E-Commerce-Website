<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

require_once "../config/razorpay.php";
require_once "../razorpay/Razorpay.php";

use Razorpay\Api\Api;

try {

    // LOGIN CHECK
    if (!isset($_SESSION['user_id'])) {

        echo json_encode([
            'status' => false,
            'message' => 'Please login first.'
        ]);

        exit;
    }


    // CHECKOUT SESSION
    if (empty($_SESSION['checkout_summary'])) {

        echo json_encode([
            'status' => false,
            'message' => 'Checkout session expired.'
        ]);

        exit;
    }


    // GET AMOUNT
    $grandTotal = (float)(
        $_SESSION['checkout_summary']['grand_total'] ?? 0
    );


    if ($grandTotal <= 0) {

        echo json_encode([
            'status' => false,
            'message' => 'Invalid checkout amount.'
        ]);

        exit;
    }


    // CONVERT TO PAISE
    $amountInPaise = (int) round(
        $grandTotal * 100
    );


    // RAZORPAY API
    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );


    // RECEIPT
    $receipt =
        'BH_' .
        $_SESSION['user_id'] .
        '_' .
        time();


    // CREATE RAZORPAY ORDER
    $order = $api->order->create([

        'receipt' => $receipt,

        'amount' => $amountInPaise,

        'currency' => 'INR',

        'notes' => [

            'user_id' =>
                (string) $_SESSION['user_id'],

            'session_id' =>
                session_id(),

            'receipt' =>
                $receipt

        ]

    ]);


    // SAVE ORDER ID IN SESSION

    $_SESSION['razorpay_order_id'] =
        $order['id'];

    $_SESSION['razorpay_order_amount'] =
        $amountInPaise;


    // RETURN RESPONSE

    echo json_encode([

        'status' => true,

        'order_id' =>
            $order['id'],

        'amount' =>
            $amountInPaise,

        'currency' =>
            'INR',

        'key_id' =>
            RAZORPAY_KEY_ID

    ]);

    exit;


} catch (\Throwable $e) {

    http_response_code(500);

    error_log(
        'RAZORPAY ORDER ERROR: ' .
        $e->getMessage()
    );

    echo json_encode([

        'status' => false,

        'message' =>
            $e->getMessage()

    ]);

    exit;
}