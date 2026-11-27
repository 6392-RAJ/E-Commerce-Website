<?php

header('Content-Type: text/plain');

echo "STEP 1: PHP working\n";

$razorpayFile = __DIR__ . '/razorpay/Razorpay.php';

echo "STEP 2: File path:\n";
echo $razorpayFile . "\n";

if (!is_file($razorpayFile)) {
    echo "STEP 3: ERROR - Razorpay.php NOT FOUND\n";
    exit;
}

echo "STEP 3: Razorpay.php FOUND\n";

try {

    require_once $razorpayFile;

    echo "STEP 4: Razorpay.php include completed\n";

    echo "STEP 5: Checking Razorpay class...\n";

    if (class_exists('Razorpay\\Api\\Api', true)) {
        echo "SUCCESS: Razorpay\\Api\\Api FOUND\n";
    } else {
        echo "ERROR: Razorpay\\Api\\Api NOT FOUND\n";
    }

} catch (Throwable $e) {

    echo "ERROR TYPE: " . get_class($e) . "\n";
    echo "ERROR MESSAGE: " . $e->getMessage() . "\n";
    echo "ERROR FILE: " . $e->getFile() . "\n";
    echo "ERROR LINE: " . $e->getLine() . "\n";
}