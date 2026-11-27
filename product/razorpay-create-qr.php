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

    if (empty($_SESSION['checkout_summary']) ||
        empty($_SESSION['delivery_address'])) {

        echo json_encode([
            'status' => false,
            'message' => 'Checkout session expired. Please try again.'
        ]);

        exit;
    }

    $sessionId = session_id();
    $sql = "SELECT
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
        ORDER BY c.id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception('Unable to prepare cart query.');
    }

    mysqli_stmt_bind_param($stmt,"s",$sessionId);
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
        $quantity = max(1,(int) $row['cart_quantity']);
        $cartTotal += $price * $quantity;
        $cartCount += $quantity;
    }

    mysqli_stmt_close($stmt);


    /*
    |--------------------------------------------------------------------------
    | EMPTY CART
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
    */

    $checkoutSummary =$_SESSION['checkout_summary'];
    $cartGstTotal = (float) ($checkoutSummary['gst'] ?? 0);

    /*| DELIVERY charges*/

    $deliveryFee = ($cartTotal >= 999) ? 0 : 0;
    $grandTotal =$cartTotal + $cartGstTotal + $deliveryFee;


    if ($grandTotal <= 0) {

        echo json_encode([
            'status' => false,
            'message' => 'Invalid payment amount.'
        ]);

        exit;
    }


    $amountInPaise = (int) round($grandTotal * 100);
    $api = new Api(RAZORPAY_KEY_ID,RAZORPAY_KEY_SECRET);


    $receipt =
        'BHQR_' .
        $_SESSION['user_id'] .
        '_' .
        time();


    /*
    |--------------------------------------------------------------------------
    | CREATE DYNAMIC RAZORPAY QR
    |--------------------------------------------------------------------------
    */

    $qrCode = $api->qrCode->create([

        'type' => 'upi_qr',

        'name' => 'Bajaj Holographics',

        'usage' => 'single_use',

        'fixed_amount' => true,

        'payment_amount' => $amountInPaise,

        'description' =>'Bajaj Holographics Order',

        'close_by' =>time() + (30 * 60),

        'notes' => [

            'user_id' => (string) $_SESSION['user_id'],

            'cart_session_id' => $sessionId,

            'receipt' => $receipt

        ]

    ]);


    /*
    |--------------------------------------------------------------------------
    | STORE QR DATA IN SESSION
    |--------------------------------------------------------------------------
    */

    $_SESSION['razorpay_qr_id'] =$qrCode['id'];
    $_SESSION['razorpay_qr_amount'] =$amountInPaise;
    $_SESSION['razorpay_qr_total'] =$grandTotal;
    $_SESSION['razorpay_qr_receipt'] =$receipt;

    echo json_encode([

        'status' => true,
        'qr_id' =>$qrCode['id'],
        'image_url' =>$qrCode['image_url'],
        'amount' =>$amountInPaise,
        'amount_display' =>number_format($grandTotal, 2),
        'currency' =>'INR',
        'message' =>'QR code created successfully.'

    ]);
    exit;


} catch (\Throwable $e) {

    
    error_log('[QR ERROR] ' . $e->getMessage());
    error_log('[QR ERROR TYPE] ' . get_class($e));

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage(),
        'error_type' => get_class($e)
    ]);

    exit;
}