<?php

header('Content-Type: text/plain');

require_once __DIR__ . '/config/razorpay.php';
require_once __DIR__ . '/razorpay/Razorpay.php';

use Razorpay\Api\Api;

echo "STEP 1: SDK loaded\n";

try {

    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );

    echo "STEP 2: API object created\n";

    // Basic authenticated API request
    $payments = $api->payment->all([
        'count' => 1
    ]);

    echo "STEP 3: AUTHENTICATION SUCCESS\n";
    echo "STEP 4: API responded successfully\n";

    echo "\nResponse:\n";
    print_r($payments);

} catch (\Throwable $e) {

    echo "AUTHENTICATION FAILED\n";
    echo "Type: " . get_class($e) . "\n";
    echo "Message: " . $e->getMessage() . "\n";

    if (method_exists($e, 'getCode')) {
        echo "Code: " . $e->getCode() . "\n";
    }
}