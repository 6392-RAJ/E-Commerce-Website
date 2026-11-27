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

    /*
    |--------------------------------------------------------------------------
    | LOGIN CHECK
    |--------------------------------------------------------------------------
    */

    if (!isset($_SESSION['user_id'])) {

        echo json_encode([
            'status' => false,
            'message' => 'Please login first.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT SESSION
    |--------------------------------------------------------------------------
    */

    if (
        empty($_SESSION['checkout_summary']) ||
        empty($_SESSION['delivery_address'])
    ) {

        echo json_encode([
            'status' => false,
            'message' => 'Checkout session expired. Please try again.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    $sessionId = session_id();

    $sql = "
        SELECT
            c.id AS cart_id,
            c.product_id,
            c.quantity AS cart_quantity,
            p.name,
            p.price,
            p.status
        FROM cart c
        INNER JOIN products p
            ON p.id = c.product_id
        WHERE c.session_id = ?
        AND p.status = 1
        ORDER BY c.id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {

        throw new Exception(
            'Unable to prepare cart query.'
        );
    }

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $sessionId
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);


    /*
    |--------------------------------------------------------------------------
    | CALCULATE CART TOTAL
    |--------------------------------------------------------------------------
    */

    $cartTotal = 0;
    $cartCount = 0;

    while ($row = mysqli_fetch_assoc($result)) {

        $price = (float) $row['price'];

        $quantity = max(
            1,
            (int) $row['cart_quantity']
        );

        $cartTotal += $price * $quantity;

        $cartCount += $quantity;
    }

    mysqli_stmt_close($stmt);


    /*
    |--------------------------------------------------------------------------
    | EMPTY CART CHECK
    |--------------------------------------------------------------------------
    */

    if ($cartCount <= 0) {

        echo json_encode([
            'status' => false,
            'message' => 'Your cart is empty.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | GST
    |--------------------------------------------------------------------------
    |
    | Existing checkout GST is used here.
    | Later we can move GST calculation completely server-side.
    |
    */

    $checkoutSummary =
        $_SESSION['checkout_summary'];

    $cartGstTotal = (float) (
        $checkoutSummary['gst'] ?? 0
    );


    /*
    |--------------------------------------------------------------------------
    | DELIVERY
    |--------------------------------------------------------------------------
    */

    $deliveryFee = ($cartTotal >= 999)
        ? 0
        : 49;


    /*
    |--------------------------------------------------------------------------
    | FINAL TOTAL
    |--------------------------------------------------------------------------
    */

    $grandTotal =
        $cartTotal
        + $cartGstTotal
        + $deliveryFee;


    if ($grandTotal <= 0) {

        echo json_encode([
            'status' => false,
            'message' => 'Invalid payment amount.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | CONVERT INR TO PAISE
    |--------------------------------------------------------------------------
    */

    $amountInPaise = (int) round(
        $grandTotal * 100
    );


    /*
    |--------------------------------------------------------------------------
    | RAZORPAY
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

    $razorpayOrder = $api->order->create([

        'receipt' => $receipt,

        'amount' => $amountInPaise,

        'currency' => 'INR',

        'notes' => [

            'user_id' =>
                (string) $_SESSION['user_id'],

            'cart_session_id' =>
                $sessionId

        ]

    ]);


    /*
    |--------------------------------------------------------------------------
    | STORE SERVER-SIDE PAYMENT DATA
    |--------------------------------------------------------------------------
    */

    $_SESSION['razorpay_order_id'] =
        $razorpayOrder['id'];

    $_SESSION['razorpay_amount'] =
        $amountInPaise;

    $_SESSION['razorpay_grand_total'] =
        $grandTotal;

    $_SESSION['razorpay_receipt'] =
        $receipt;


    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    echo json_encode([

        'status' => true,

        'key' =>
            RAZORPAY_KEY_ID,

        'order_id' =>
            $razorpayOrder['id'],

        'amount' =>
            $amountInPaise,

        'currency' =>
            'INR',

        'name' =>
            'Bajaj Holographics',

        'description' =>
            'Bajaj Holographics Order'

    ]);

    exit;


} catch (\Throwable $e) {

    /*
    |--------------------------------------------------------------------------
    | NEVER RETURN PHP HTML ERROR
    |--------------------------------------------------------------------------
    */

    http_response_code(500);

    echo json_encode([

        'status' => false,

        'message' =>
            'Unable to create Razorpay order.'

    ]);

    exit;
}