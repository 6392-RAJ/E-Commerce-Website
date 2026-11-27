<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

require_once "../config/razorpay.php";

try {

    /*
    |--------------------------------------------------------------------------
    | LOGIN CHECK
    |--------------------------------------------------------------------------
    */

    if (!isset($_SESSION['user_id'])) {

        echo json_encode([
            'status' => false,
            'paid' => false,
            'message' => 'Please login first.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | GET PAYMENT LINK ID
    |--------------------------------------------------------------------------
    */

    $paymentLinkId =
        $_SESSION['razorpay_upi_payment_link_id'] ?? '';

    $expectedAmount =
        (int)(
            $_SESSION['razorpay_upi_amount'] ?? 0
        );


    if (
        empty($paymentLinkId) ||
        $expectedAmount <= 0
    ) {

        echo json_encode([
            'status' => false,
            'paid' => false,
            'message' => 'UPI payment session not found.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | RAZORPAY API URL
    |--------------------------------------------------------------------------
    */

    $url =
        'https://api.razorpay.com/v1/payment_links/' .
        rawurlencode($paymentLinkId);


    /*
    |--------------------------------------------------------------------------
    | GET PAYMENT LINK
    |--------------------------------------------------------------------------
    */

    $ch = curl_init($url);

    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_HTTPGET => true,

        CURLOPT_USERPWD =>
            RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,

        CURLOPT_HTTPAUTH => CURLAUTH_BASIC,

        CURLOPT_HTTPHEADER => [
            'Accept: application/json'
        ],

        CURLOPT_TIMEOUT => 30,

        CURLOPT_CONNECTTIMEOUT => 10
    ]);


    $response = curl_exec($ch);

    $httpCode =
        curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

    $curlError =
        curl_error($ch);

    curl_close($ch);


    /*
    |--------------------------------------------------------------------------
    | CURL ERROR
    |--------------------------------------------------------------------------
    */

    if (
        $response === false ||
        $curlError !== ''
    ) {

        error_log(
            'RAZORPAY UPI CHECK CURL ERROR: ' .
            $curlError
        );

        http_response_code(500);

        echo json_encode([
            'status' => false,
            'paid' => false,
            'message' =>
                'Unable to connect to Razorpay.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | DECODE RESPONSE
    |--------------------------------------------------------------------------
    */

    $data =
        json_decode(
            $response,
            true
        );


    if (!is_array($data)) {

        http_response_code(500);

        echo json_encode([
            'status' => false,
            'paid' => false,
            'message' =>
                'Invalid response from Razorpay.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | RAZORPAY API ERROR
    |--------------------------------------------------------------------------
    */

    if (
        $httpCode < 200 ||
        $httpCode >= 300
    ) {

        error_log(
            'RAZORPAY UPI CHECK ERROR: ' .
            $response
        );

        http_response_code($httpCode);

        echo json_encode([

            'status' => false,

            'paid' => false,

            'message' =>
                $data['error']['description']
                ??
                $data['error']['reason']
                ??
                'Unable to check payment status.',

            'razorpay_error' =>
                $data['error'] ?? null
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | PAYMENT LINK STATUS
    |--------------------------------------------------------------------------
    */

    $paymentStatus =
        strtolower(
            trim(
                $data['status'] ?? ''
            )
        );


    /*
    |--------------------------------------------------------------------------
    | AMOUNT
    |--------------------------------------------------------------------------
    */

    $paymentLinkAmount =
        (int)(
            $data['amount'] ?? 0
        );


    /*
    |--------------------------------------------------------------------------
    | VERIFY AMOUNT
    |--------------------------------------------------------------------------
    */

    if (
        $paymentLinkAmount !==
        $expectedAmount
    ) {

        error_log(
            'RAZORPAY UPI AMOUNT MISMATCH: ' .
            json_encode([
                'expected' =>
                    $expectedAmount,
                'razorpay' =>
                    $paymentLinkAmount
            ])
        );

        echo json_encode([

            'status' => false,

            'paid' => false,

            'message' =>
                'Payment amount verification failed.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | PAID
    |--------------------------------------------------------------------------
    */

    if (
        $paymentStatus === 'paid'
    ) {

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        |--------------------------------------------------------------------------
        |
        | Payment link is paid.
        |
        | DO NOT blindly create order here multiple times.
        | Your final order creation code should use a
        | unique Razorpay payment/link reference.
        |
        */

        $_SESSION['upi_payment_verified'] = true;

        $_SESSION['razorpay_upi_payment_link_status'] =
            'paid';


        echo json_encode([

            'status' => true,

            'paid' => true,

            'payment_link_id' =>
                $paymentLinkId,

            'amount' =>
                $paymentLinkAmount,

            'message' =>
                'Payment received successfully.'

        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | EXPIRED
    |--------------------------------------------------------------------------
    */

    if (
        $paymentStatus === 'expired'
    ) {

        echo json_encode([

            'status' => false,

            'paid' => false,

            'failed' => true,

            'message' =>
                'Payment link has expired.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | CANCELLED
    |--------------------------------------------------------------------------
    */

    if (
        $paymentStatus === 'cancelled'
    ) {

        echo json_encode([

            'status' => false,

            'paid' => false,

            'failed' => true,

            'message' =>
                'Payment was cancelled.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | PAYMENT PENDING
    |--------------------------------------------------------------------------
    */

    echo json_encode([

        'status' => false,

        'paid' => false,

        'message' =>
            'Payment not received yet.',

        'payment_link_status' =>
            $paymentStatus

    ]);

    exit;


} catch (\Throwable $e) {

    error_log(
        'RAZORPAY UPI CHECK ERROR: ' .
        $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([

        'status' => false,

        'paid' => false,

        'message' =>
            'Unable to check payment status.'

    ]);

    exit;
}