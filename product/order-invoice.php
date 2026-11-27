<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

ini_set('log_errors', '1');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];

// Fetch the logged-in user's profile details for the invoice.
$userSql = "SELECT
                name,
                email,
                phone,
                address1,
                address2,
                city,
                state,
                pincode
            FROM users
            WHERE id = ?
            LIMIT 1";

$userStmt = mysqli_prepare($conn, $userSql);
$userProfile = [];

if ($userStmt) {
    mysqli_stmt_bind_param($userStmt, "i", $userId);
    mysqli_stmt_execute($userStmt);
    $userResult = mysqli_stmt_get_result($userStmt);
    $userProfile = mysqli_fetch_assoc($userResult) ?: [];
    mysqli_stmt_close($userStmt);
}

$profileName = trim((string) ($userProfile['name'] ?? ''));
$profileEmail = trim((string) ($userProfile['email'] ?? ''));
$profilePhone = trim((string) ($userProfile['mobile_no'] ?? ''));
if ($profilePhone === '') {
    $profilePhone = trim((string) ($userProfile['phone'] ?? ''));
}
$profileAddress = trim(
    (string) ($userProfile['address1'] ?? '') . ' ' .
    (string) ($userProfile['address2'] ?? '')
);
$profileCity = trim((string) ($userProfile['city'] ?? ''));
$profileState = trim((string) ($userProfile['state'] ?? ''));
$profilePincode = trim((string) ($userProfile['pincode'] ?? ''));


$orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

if ($orderId <= 0) {
    die("Invalid Order ID.");
}


$orderSql = "SELECT
        id,
        user_id,
        order_number,
        total_amount,
        payment_status,
        razorpay_payment_id,
        razorpay_order_id,
        razorpay_signature,
        payment_method,
        subtotal,
        gst_amount,
        delivery_fee,
        order_status,
        created_at
    FROM orders
    WHERE id = ?
      AND user_id = ?
    LIMIT 1";

$orderStmt = mysqli_prepare($conn, $orderSql);

if (!$orderStmt) {
    die("Unable to prepare order query.");
}

mysqli_stmt_bind_param(
    $orderStmt,
    "ii",
    $orderId,
    $userId
);

mysqli_stmt_execute($orderStmt);

$orderResult = mysqli_stmt_get_result($orderStmt);
$order = mysqli_fetch_assoc($orderResult);

mysqli_stmt_close($orderStmt);

if (!$order) {
    die("Order not found or you do not have permission to view this order.");
}

$orderNumber = $order['order_number'] ?? '';
$totalAmount = (float) ($order['total_amount'] ?? 0);

$paymentStatus = $order['payment_status'] ?? 'Pending';
$paymentMethod = $order['payment_method'] ?? 'Online Payment';
$razorpayPaymentId = $order['razorpay_payment_id'] ?? '';
$razorpayOrderId   = $order['razorpay_order_id'] ?? '';

$subtotal = (float) ($order['subtotal'] ?? 0);
$gstAmount = (float) ($order['gst_amount'] ?? 0);
$deliveryFee = (float) ($order['delivery_fee'] ?? 0);

$orderStatus = $order['order_status'] ?? 'Processing';

$createdAt = !empty($order['created_at'])
    ? date("d M Y, h:i A", strtotime($order['created_at']))
    : '';

$invoiceNumber = "INV-" . $orderNumber;

$itemSql = "SELECT
        id,
        product_id,
        product_name,
        product_image,
        quantity,
        price,
        created_at
    FROM order_items
    WHERE order_id = ?
    ORDER BY id ASC";

$itemStmt = mysqli_prepare($conn, $itemSql);

if (!$itemStmt) {
    die("Unable to prepare item query.");
}

mysqli_stmt_bind_param(
    $itemStmt,
    "i",
    $orderId
);

mysqli_stmt_execute($itemStmt);

$itemResult = mysqli_stmt_get_result($itemStmt);

$orderItems = [];

while ($row = mysqli_fetch_assoc($itemResult)) {
    $orderItems[] = $row;
}

mysqli_stmt_close($itemStmt);


$address = null;

$addressSql = "SELECT
        name,
        phone,
        pincode,
        address,
        landmark,
        city,
        state
    FROM order_addresses
    WHERE order_id = ?
    ORDER BY id DESC
    LIMIT 1";

$addressStmt = mysqli_prepare($conn, $addressSql);

if ($addressStmt) {

    mysqli_stmt_bind_param(
        $addressStmt,
        "i",
        $orderId
    );

    mysqli_stmt_execute($addressStmt);

    $addressResult = mysqli_stmt_get_result($addressStmt);

    $address = mysqli_fetch_assoc($addressResult);

    mysqli_stmt_close($addressStmt);
}

$customerName = $profileName !== ''
    ? $profileName
    : (trim((string) ($address['name'] ?? '')) ?: 'Customer');

$customerPhone = $profilePhone !== ''
    ? $profilePhone
    : trim((string) ($address['phone'] ?? ''));

$customerAddress = $address['address'] ?? '';
$customerLandmark = $address['landmark'] ?? '';
$customerCity = $address['city'] ?? '';
$customerState = $address['state'] ?? '';
$customerPincode = $address['pincode'] ?? '';

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Invoice <?= e($invoiceNumber); ?> |
        Bajaj Holographics
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .invoice-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
        }

        .invoice-header {
            padding: 30px 35px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #e5e7eb;
        }

        .company-name {
            font-size: 27px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .company-logo {
            display: block;
            width: 230px;
            max-width: 100%;
            max-height: 85px;
            height: auto;
            object-fit: contain;
            object-position: left center;
            margin-bottom: 12px;
        }

        .profile-detail {
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .company-subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            margin: 0 0 10px;
            font-size: 32px;
            color: #111827;
        }

        .invoice-title p {
            margin: 5px 0;
            font-size: 14px;
            color: #64748b;
        }

        .invoice-title strong {
            color: #111827;
        }

        .status-bar {
            margin: 25px 35px;
            padding: 15px 20px;
            border-radius: 8px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section {
            padding: 0 35px 25px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .customer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px;
        }

        .info-box h3 {
            margin: 0 0 10px;
            font-size: 17px;
            color: #111827;
        }

        .info-box p {
            margin: 5px 0;
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            padding: 13px 10px;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
        }

        .items-table td {
            padding: 15px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            vertical-align: middle;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-image {
            width: 55px;
            height: 55px;
            object-fit: contain;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 4px;
            background: #fff;
        }

        .product-name {
            font-weight: 600;
            color: #111827;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .summary-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .summary {
            width: 380px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 9px 0;
            font-size: 14px;
            color: #475569;
        }

        .summary-row.total {
            margin-top: 8px;
            padding-top: 15px;
            border-top: 2px solid #111827;
            font-size: 19px;
            font-weight: 800;
            color: #111827;
        }

        .payment-section {
            margin-top: 20px;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .payment-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
        }

        .payment-box .label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .payment-box .value {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            word-break: break-all;
        }

        .invoice-footer {
            padding: 25px 35px;
            margin-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        .action-buttons {
            max-width: 1000px;
            margin: 20px auto;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn {
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }

        .btn-print {
            background: #111827;
            color: #ffffff;
        }

        .btn-back {
            background: #ffffff;
            color: #111827;
            border: 1px solid #d1d5db;
        }

        .empty-items {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        @media (max-width: 700px) {

            body {
                padding: 10px;
            }

            .invoice-header {
                padding: 20px;
                flex-direction: column;
                gap: 20px;
            }

            .invoice-title {
                text-align: left;
            }

            .section {
                padding: 0 20px 20px;
            }

            .customer-grid,
            .payment-grid {
                grid-template-columns: 1fr;
            }

            .status-bar {
                margin: 20px;
                gap: 10px;
                flex-direction: column;
                align-items: flex-start;
            }

            .items-table {
                min-width: 700px;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            .summary-wrapper {
                justify-content: stretch;
            }

            .summary {
                width: 100%;
            }

            .action-buttons {
                padding: 0 10px;
                flex-wrap: wrap;
            }

        }

        @media print {

            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                padding: 0;
                background: #ffffff;
            }

            .invoice-wrapper {
                box-shadow: none;
                max-width: none;
            }

            .action-buttons {
                display: none !important;
            }

            .status-bar {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .invoice-header {
                padding-top: 10px;
            }

            .company-logo {
                width: 200px;
                max-height: 75px;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

        }

    </style>

</head>

<body>

<div class="invoice-wrapper">

    <!-- HEADER -->

    <div class="invoice-header">

        <div>

            <img
                src="https://bajajholographics.com/image/logo/lOGO_2.png"
                alt="Bajaj Holographics Logo"
                class="company-logo"
            >

            <div class="company-subtitle">
                Bajaj Hologram(India) Private Limited<br>
                Email: info@bajajholographics.com<br>
                Website: bajajholographics.com
            </div>

        </div>

        <div class="invoice-title">

            <h1>INVOICE</h1>

            <p>
                Invoice No:
                <strong>
                    <?= e($invoiceNumber); ?>
                </strong>
            </p>

            <p>
                Order No:
                <strong>
                    <?= e($orderNumber); ?>
                </strong>
            </p>

            <p>
                Date:
                <strong>
                    <?= e($createdAt); ?>
                </strong>
            </p>

        </div>

    </div>


    <!-- PAYMENT STATUS -->

    <div class="status-bar">

        <span>
            Payment Status:
            <?= e(strtoupper($paymentStatus)); ?>
        </span>

        <span>
            Order Status:
            <?= e($orderStatus); ?>
        </span>

    </div>


    <!-- CUSTOMER DETAILS -->

    <div class="section">

        <div class="customer-grid">

            <div class="info-box">

                <div class="section-title">
                    Bill To
                </div>

                <h3><?= e($customerName); ?></h3>

                <?php if ($profileEmail !== ''): ?>
                    <p class="profile-detail">
                        <strong>Email:</strong>
                        <?= e($profileEmail); ?>
                    </p>
                <?php endif; ?>

                <?php if ($customerPhone !== ''): ?>
                    <p>
                        <strong>Phone:</strong>
                        <?= e($customerPhone); ?>
                    </p>
                <?php endif; ?>

                <?php if ($profileAddress !== ''): ?>
                    <p>
                        <strong>Profile Address:</strong><br>
                        <?= e($profileAddress); ?>
                    </p>
                <?php endif; ?>

                <?php if ($profileCity !== '' || $profileState !== '' || $profilePincode !== ''): ?>
                    <p>
                        <?= e($profileCity); ?><?= ($profileCity !== '' && $profileState !== '') ? ', ' : ''; ?><?= e($profileState); ?><?= $profilePincode !== '' ? ' - ' . e($profilePincode) : ''; ?>
                    </p>
                <?php endif; ?>

            </div>


            <div class="info-box">

                <div class="section-title">
                    Delivery Address
                </div>

                <p>
                    <?= nl2br(e($customerAddress)); ?>
                </p>

                <?php if ($customerLandmark): ?>

                    <p>
                        <strong>Landmark:</strong>
                        <?= e($customerLandmark); ?>
                    </p>

                <?php endif; ?>

                <p>
                    <?= e($customerCity); ?>,
                    <?= e($customerState); ?>
                    -
                    <?= e($customerPincode); ?>
                </p>

            </div>

        </div>

    </div>


    <!-- PRODUCTS -->

    <div class="section">

        <div class="section-title">
            Order Items
        </div>

        <div class="table-wrapper">

            <table class="items-table">

                <thead>

                <tr>

                    <th width="8%">
                        #
                    </th>

                    <th width="45%">
                        Product
                    </th>

                    <th width="15%"
                        class="text-center">
                        Qty
                    </th>

                    <th width="15%"
                        class="text-right">
                        Price
                    </th>

                    <th width="17%"
                        class="text-right">
                        Amount
                    </th>

                </tr>

                </thead>

                <tbody>

                <?php if (!empty($orderItems)): ?>

                    <?php foreach ($orderItems as $index => $item): ?>

                        <?php

                        $quantity = (float) ($item['quantity'] ?? 0);
                        $price = (float) ($item['price'] ?? 0);

                        $itemTotal = $quantity * $price;

                        $productImage = trim(
                            $item['product_image'] ?? ''
                        );

                        /*
                        |--------------------------------------------------------------------------
                        | Product Image Path
                        |--------------------------------------------------------------------------
                        |
                        | If your database stores only image filename,
                        | change this path according to your project.
                        |
                        */

                        $imageUrl = '';

                        if ($productImage !== '') {

                            if (
                                filter_var(
                                    $productImage,
                                    FILTER_VALIDATE_URL
                                )
                            ) {

                                $imageUrl = $productImage;

                            } else {

                                $imageUrl = '../' .
                                    ltrim(
                                        $productImage,
                                        '/'
                                    );

                            }

                        }

                        ?>

                        <tr>

                            <td>
                                <?= $index + 1; ?>
                            </td>

                            <td>

                                <div class="product-cell">

                                    <?php if ($imageUrl): ?>

                                        <img
                                            src="<?= e($imageUrl); ?>"
                                            class="product-image"
                                            alt="<?= e($item['product_name']); ?>"
                                            onerror="this.style.display='none';"
                                        >

                                    <?php endif; ?>

                                    <div class="product-name">

                                        <?= e($item['product_name']); ?>

                                    </div>

                                </div>

                            </td>

                            <td class="text-center">

                                <?= rtrim(
                                    rtrim(
                                        number_format(
                                            $quantity,
                                            2
                                        ),
                                        '0'
                                    ),
                                    '.'
                                ); ?>

                            </td>

                            <td class="text-right">

                                ₹<?= number_format(
                                    $price,
                                    2
                                ); ?>

                            </td>

                            <td class="text-right">

                                ₹<?= number_format(
                                    $itemTotal,
                                    2
                                ); ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5"
                            class="empty-items">

                            No items found for this order.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- SUMMARY -->

        <div class="summary-wrapper">

            <div class="summary">

                <div class="summary-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        ₹<?= number_format(
                            $subtotal,
                            2
                        ); ?>
                    </strong>

                </div>


                <div class="summary-row">

                    <span>
                        GST
                    </span>

                    <strong>
                        ₹<?= number_format(
                            $gstAmount,
                            2
                        ); ?>
                    </strong>

                </div>


                <div class="summary-row">

                    <span>Delivery Charges
                    </span>

                    <strong>
                        ₹<?= number_format($deliveryFee,2); ?>
                    </strong>

                </div>


                <div class="summary-row total">

                    <span>
                        Grand Total
                    </span>

                    <strong>
                        ₹<?= number_format(
                            $totalAmount,
                            2
                        ); ?>
                    </strong>

                </div>

            </div>

        </div>

    </div>


    <!-- PAYMENT DETAILS -->

    <div class="section payment-section">

        <div class="section-title">
            Payment Details
        </div>

        <div class="payment-grid">

            <div class="payment-box">

                <div class="label">
                    Payment Method
                </div>

                <div class="value">
                    <?= e($paymentMethod); ?>
                </div>

            </div>


            <div class="payment-box">

                <div class="label">
                    Payment Status
                </div>

                <div class="value">
                    <?= e(strtoupper($paymentStatus)); ?>
                </div>

            </div>


            <?php if ($razorpayPaymentId): ?>

                <!--<div class="payment-box">-->

                <!--    <div class="label">-->
                <!--        Razorpay Payment ID-->
                <!--    </div>-->

                <!--    <div class="value">-->
                <!--        <?= e($razorpayPaymentId); ?>-->
                <!--    </div>-->

                <!--</div>-->

            <?php endif; ?>


            <?php if ($razorpayOrderId): ?>

                <!--<div class="payment-box">-->

                <!--    <div class="label">-->
                <!--        Razorpay Order ID-->
                <!--    </div>-->

                <!--    <div class="value">-->
                <!--        <?= e($razorpayOrderId); ?>-->
                <!--    </div>-->

                <!--</div>-->

            <?php endif; ?>

        </div>
        
    </div>
    <style>
.invoice-return-policy {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin: 28px 0 0;
    padding: 22px 24px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-sizing: border-box;
    width: 100%;
}

.return-policy-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    min-width: 46px;
    border-radius: 10px;
    background: #e8efff;
    color: #3157b7;
}

.return-policy-content {
    flex: 1;
    min-width: 0;
}

.return-policy-content h3 {
    margin: 0 0 14px;
    color: #334155;
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.return-policy-title {
    margin: 0 0 6px;
    color: #111827;
    font-size: 15px;
    font-weight: 600;
}

.return-policy-description {
    margin: 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.7;
}

@media (max-width: 576px) {
    .invoice-return-policy {
        padding: 16px;
        gap: 12px;
    }

    .return-policy-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
    }
}

    </style>
    <!-- RETURN POLICY -->
    <div class="invoice-return-policy">
        <div class="return-policy-icon">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="24" height="24" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round"
                 stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                <path d="M16 2v4M8 2v4M3 10h18"></path>
                <path d="m9 15 2 2 4-4"></path>
            </svg>
        </div>
    
        <div class="return-policy-content">
            <h3>Return Policy</h3>
            <p class="return-policy-description">
                Return eligibility and the applicable return deadline
                depend on the product's return policy. Please check
                the product details for complete information.
            </p>
        </div>
    </div>

    <!-- FOOTER -->

    <div class="invoice-footer">
        
        <strong>
            Thank you for shopping with Bajaj Holographics.
        </strong>

        <br>

        This is a computer-generated invoice and does not require a signature.

    </div>

</div>


<!-- ACTION BUTTONS -->

<div class="action-buttons">

    <button
        type="button"
        class="btn btn-print"
        onclick="window.print()">

        🖨 Print / Save PDF

    </button>


    <a
        href="payment-success.php"
        class="btn btn-back">

        ← Back to Order

    </a>

</div>


</body>

</html>