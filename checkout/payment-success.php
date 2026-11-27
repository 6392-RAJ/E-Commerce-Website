<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['payment_success']) ||
    $_SESSION['payment_success'] !== true
) {
    header("Location: final-payment-page.php");
    exit;
}

$paymentId =
    $_SESSION['razorpay_payment_id'] ?? '';

?>
<div class="text-center py-20">

    <div class="text-green-600 text-5xl mb-5">
        ✓
    </div>

    <h1 class="text-3xl font-bold">
        Payment Successful
    </h1>

    <p class="mt-3 text-gray-500">
        Your payment has been received successfully.
    </p>

    <p class="mt-4 text-sm text-gray-500">
        Payment ID:
        <strong>
            <?= htmlspecialchars($paymentId); ?>
        </strong>
    </p>

    <a
        href="/"
        class="inline-block mt-8 px-6 py-3
               bg-red-600 text-white
               rounded-lg">
        Continue Shopping
    </a>

</div>