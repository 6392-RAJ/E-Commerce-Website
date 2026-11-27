<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

require_once "../db.php";
require_once "../config/razorpay.php";
require_once "../razorpay/Razorpay.php";

use Razorpay\Api\Api;

try {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'status' => false,
            'message' => 'Please login first.'
        ]);
        exit;
    }

    if (
        empty($_SESSION['checkout_summary']) ||
        empty($_SESSION['delivery_address'])
    ) {
        echo json_encode([
            'status' => false,
            'message' => 'Checkout session expired.'
        ]);
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | GET CHECKOUT TOTAL
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | AMOUNT IN PAISE
    |--------------------------------------------------------------------------
    */

    $amountInPaise = (int) round(
        $grandTotal * 100
    );

    /*
    |--------------------------------------------------------------------------
    | RAZORPAY API
    |--------------------------------------------------------------------------
    */

    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );

    /*
    |--------------------------------------------------------------------------
    | UNIQUE RECEIPT
    |--------------------------------------------------------------------------
    */

    $receipt =
        'BH_' .
        $_SESSION['user_id'] .
        '_' .
        time();

    /*
    |--------------------------------------------------------------------------
    | CREATE RAZORPAY ORDER
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | SAVE ORDER IN SESSION
    |--------------------------------------------------------------------------
    */

    $_SESSION['razorpay_order_id'] =
        $order['id'];

    $_SESSION['razorpay_order_amount'] =
        $amountInPaise;

    $_SESSION['razorpay_order_receipt'] =
        $receipt;

    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    echo json_encode([

        'status' => true,

        'order_id' =>
            $order['id'],

        'amount' =>
            $amountInPaise,

        'amount_display' =>
            number_format($grandTotal, 2),

        'currency' =>
            'INR',

        'key_id' =>
            RAZORPAY_KEY_ID

    ]);

    exit;

} catch (\Throwable $e) {

    error_log(
        'RAZORPAY ORDER ERROR: ' .
        $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([

        'status' => false,

        'message' =>
            $e->getMessage()

    ]);

    exit;
}