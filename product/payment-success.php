<?php

/**
 * ============================================================
 * PAYMENT SUCCESS / PROFESSIONAL INVOICE
 * ============================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";


/*
|--------------------------------------------------------------------------
| CHECK ORDER SESSION
|--------------------------------------------------------------------------
*/

$orderId = (int) ($_GET['order_id'] ?? $_SESSION['last_order_id'] ?? 0);

$orderNumber = $_SESSION['last_order_number'] ?? '';

if ($orderId <= 0 && $orderNumber === '') {
    http_response_code(400);
    exit("Order information not found.");
}

/*
|--------------------------------------------------------------------------
| FETCH ORDER
|--------------------------------------------------------------------------
*/

$order = null;


if ($orderId > 0) {

    $sql = "
        SELECT *
        FROM orders
        WHERE id = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Unable to load order.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $orderId
    );

} else {

    $sql = "
        SELECT *
        FROM orders
        WHERE order_number = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Unable to load order.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $orderNumber
    );
}


if (!mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    die("Unable to load order.");

}


$result = mysqli_stmt_get_result($stmt);

$order = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$order) {

    die("Order not found.");

}


/*
|--------------------------------------------------------------------------
| ORDER INFORMATION
|--------------------------------------------------------------------------
*/

$orderId = (int) ($order['id'] ?? 0);

$orderNumber = $order['order_number'] ?? '';

$totalAmount = (float) ($order['total_amount'] ?? 0);

$paymentStatus = $order['payment_status'] ?? '';

$orderStatus = $order['order_status'] ?? '';

$createdAt = $order['created_at'] ?? '';

$paidAt = $order['paid_at'] ?? '';

$paymentId = $order['razorpay_payment_id'] ?? '';

$razorpayOrderId = $order['razorpay_order_id'] ?? '';

$razorpayQrId = $order['razorpay_qr_id'] ?? '';

$gstAmount = (float) ($order['gst_amount'] ?? 0);
//////deliver charges
$deliveryFee = (float) ($order['delivery_fee'] ?? 0);


/*
|--------------------------------------------------------------------------
| PAYMENT METHOD
|--------------------------------------------------------------------------
*/

$paymentMethod = $order['payment_method'] ?? '';

$paymentMethodLower = strtolower(
    trim((string) $paymentMethod)
);


if (
    $paymentMethodLower === '' ||
    $paymentMethodLower === '0'
) {

    $paymentMethodDisplay = 'Online Payment';

} elseif (
    $paymentMethodLower === 'cod'
) {

    $paymentMethodDisplay = 'Cash on Delivery';

} elseif (
    $paymentMethodLower === 'upi'
) {

    $paymentMethodDisplay = 'UPI';

} elseif (
    $paymentMethodLower === 'razorpay'
) {

    $paymentMethodDisplay = 'Razorpay';

} else {

    $paymentMethodDisplay =
        ucwords(
            str_replace(
                ['_', '-'],
                ' ',
                $paymentMethodLower
            )
        );

}


/*
|--------------------------------------------------------------------------
| PAYMENT STATUS DISPLAY
|--------------------------------------------------------------------------
*/

$paymentStatusDisplay = strtoupper(
    str_replace(
        ['_', '-'],
        ' ',
        (string) $paymentStatus
    )
);


$orderStatusDisplay = ucwords(
    str_replace(
        ['_', '-'],
        ' ',
        (string) $orderStatus
    )
);


/*
|--------------------------------------------------------------------------
| FETCH ORDER ITEMS
|--------------------------------------------------------------------------
*/

$itemSql = "
    SELECT *
    FROM order_items
    WHERE order_id = ?
    ORDER BY id ASC
";


$itemStmt = mysqli_prepare(
    $conn,
    $itemSql
);


if (!$itemStmt) {

    die("Unable to load order items.");

}


mysqli_stmt_bind_param(
    $itemStmt,
    "i",
    $orderId
);


if (!mysqli_stmt_execute($itemStmt)) {

    mysqli_stmt_close($itemStmt);

    die("Unable to load order items.");

}


$itemResult = mysqli_stmt_get_result($itemStmt);

$orderItems = [];


while (
    $item = mysqli_fetch_assoc($itemResult)
) {

    $orderItems[] = $item;

}


mysqli_stmt_close($itemStmt);


/*
|--------------------------------------------------------------------------
| FETCH DELIVERY ADDRESS
|--------------------------------------------------------------------------
*/

$address = null;


$addressSql = "
    SELECT *
    FROM order_addresses
    WHERE order_id = ?
    LIMIT 1
";


$addressStmt = mysqli_prepare(
    $conn,
    $addressSql
);


if ($addressStmt) {

    mysqli_stmt_bind_param(
        $addressStmt,
        "i",
        $orderId
    );

    mysqli_stmt_execute($addressStmt);

    $addressResult =
        mysqli_stmt_get_result($addressStmt);

    $address =
        mysqli_fetch_assoc($addressResult);

    mysqli_stmt_close($addressStmt);

}


/*
|--------------------------------------------------------------------------
| CALCULATE ITEMS
|--------------------------------------------------------------------------
*/

$itemsSubtotal = 0;

$totalQuantity = 0;

$totalProducts = count($orderItems);


foreach ($orderItems as $item) {

    $quantity =
        (int) ($item['quantity'] ?? 0);

    $price =
        (float) ($item['price'] ?? 0);

    $itemTotal =
        $quantity * $price;

    $itemsSubtotal += $itemTotal;

    $totalQuantity += $quantity;

}


/*
|--------------------------------------------------------------------------
| FALLBACK DATE
|--------------------------------------------------------------------------
*/

$invoiceDate = $paidAt ?: $createdAt;


if (!empty($invoiceDate)) {

    $formattedInvoiceDate =
        date(
            'd M Y, h:i A',
            strtotime($invoiceDate)
        );

} else {

    $formattedInvoiceDate = '-';

}


/*
|--------------------------------------------------------------------------
| FORMAT ORDER DATE
|--------------------------------------------------------------------------
*/

if (!empty($createdAt)) {

    $formattedOrderDate =
        date(
            'd M Y, h:i A',
            strtotime($createdAt)
        );

} else {

    $formattedOrderDate = '-';

}


/*
|--------------------------------------------------------------------------
| INCLUDE WEBSITE HEADER
|--------------------------------------------------------------------------
*/

include '../header.php';

?>

<style>

/* ============================================================
   PAGE
============================================================ */

.invoice-page {

    background: #f5f7fa;

    min-height: 100vh;

    padding: 45px 20px 60px;

}


/* ============================================================
   CONTAINER
============================================================ */

.invoice-container {

    width: 100%;

    max-width: 1050px;

    margin: 0 auto;

}


/* ============================================================
   INVOICE CARD
============================================================ */

.invoice-card {

    background: #ffffff;

    border: 1px solid #e5e7eb;

    border-radius: 18px;

    overflow: hidden;

    box-shadow:
        0 12px 40px rgba(15, 23, 42, .08);

}


/* ============================================================
   INVOICE MAIN
============================================================ */

.invoice-main {

    padding: 40px;

}


/* ============================================================
   TOP HEADER
============================================================ */

.invoice-header {

    display: flex;

    justify-content: space-between;

    align-items: flex-start;

    gap: 30px;

    padding-bottom: 25px;

    border-bottom: 2px solid #111827;

}


.company-section {

    flex: 1;

}


.invoice-logo {

    display: block;

    width: 235px;

    max-width: 100%;

    height: auto;

    object-fit: contain;

}


.company-tagline {

    margin-top: 8px;

    color: #64748b;

    font-size: 12px;

}


.company-address {

    margin-top: 10px;

    color: #64748b;

    font-size: 11px;

    line-height: 1.6;

}


/* ============================================================
   INVOICE TITLE
============================================================ */

.invoice-heading {

    min-width: 250px;

    text-align: right;

}


.invoice-heading h1 {

    margin: 0;

    color: #111827;

    font-size: 32px;

    font-weight: 900;

    letter-spacing: .5px;

}


.invoice-heading .invoice-label {

    margin-top: 4px;

    color: #64748b;

    font-size: 12px;

}


.invoice-number {

    margin-top: 16px;

    font-size: 12px;

    color: #64748b;

}


.invoice-number strong {

    color: #dc2626;

    font-size: 13px;

}


.invoice-date {

    margin-top: 5px;

    font-size: 11px;

    color: #64748b;

}


/* ============================================================
   BILL TO / SHIP TO
============================================================ */

.customer-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 18px;

    margin-top: 28px;

}


.info-box {

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    padding: 20px;

    background: #ffffff;

}


.info-title {

    display: flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 12px;

    color: #475569;

    font-size: 11px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .08em;

}


.info-title .material-symbols-outlined {

    color: #dc2626;

    font-size: 18px;

}


.customer-name {

    margin: 0 0 6px;

    color: #111827;

    font-size: 15px;

    font-weight: 800;

}


.info-box p {

    margin: 4px 0;

    color: #334155;

    font-size: 12px;

    line-height: 1.55;

}


/* ============================================================
   ORDER SUMMARY
============================================================ */

.order-summary {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 12px;

    margin-top: 20px;

}


.summary-box {

    padding: 14px;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    background: #f8fafc;

}


.summary-label {

    color: #64748b;

    font-size: 9px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .06em;

}


.summary-value {

    margin-top: 6px;

    color: #111827;

    font-size: 12px;

    font-weight: 800;

    word-break: break-word;

}


.summary-value.paid {

    color: #059669;

}


.summary-value.cancelled {

    color: #dc2626;

}


/* ============================================================
   ITEMS SECTION
============================================================ */

.items-section {

    margin-top: 30px;

}


.section-title {

    margin: 0 0 12px;

    color: #111827;

    font-size: 17px;

    font-weight: 800;

}


.items-table-wrapper {

    width: 100%;

    overflow-x: auto;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

}


.items-table {

    width: 100%;

    border-collapse: collapse;

}


.items-table th {

    padding: 13px 12px;

    background: #f8fafc;

    color: #64748b;

    font-size: 10px;

    font-weight: 800;

    text-align: left;

    text-transform: uppercase;

    letter-spacing: .05em;

    white-space: nowrap;

}


.items-table td {

    padding: 14px 12px;

    border-top: 1px solid #eef2f7;

    color: #334155;

    font-size: 12px;

    vertical-align: middle;

}


.items-table .text-center {

    text-align: center;

}


.items-table .text-right {

    text-align: right;

}


.product-cell {

    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 250px;

}


.product-image {

    width: 55px;

    height: 55px;

    flex-shrink: 0;

    object-fit: contain;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    background: #ffffff;

}


.product-name {

    color: #111827;

    font-size: 12px;

    font-weight: 800;

    line-height: 1.4;

}


.product-id {

    margin-top: 3px;

    color: #94a3b8;

    font-size: 9px;

}


/* ============================================================
   TOTAL AREA
============================================================ */

.invoice-bottom {

    display: flex;

    justify-content: space-between;

    align-items: flex-start;

    gap: 40px;

    margin-top: 25px;

}


.invoice-note {

    flex: 1;

    padding-top: 8px;

}


.invoice-note-title {

    color: #111827;

    font-size: 13px;

    font-weight: 800;

}


.invoice-note p {

    margin-top: 5px;

    color: #64748b;

    font-size: 11px;

    line-height: 1.5;

}


.invoice-totals {

    width: 350px;

    max-width: 100%;

}


.total-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

    padding: 6px 0;

    color: #64748b;

    font-size: 12px;

}


.total-row strong {

    color: #111827;

}


.grand-total {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-top: 8px;

    padding: 14px 0 0;

    border-top: 2px solid #111827;

    color: #111827;

    font-size: 19px;

    font-weight: 900;

}


.grand-total strong {

    color: #dc2626;

}


/* ============================================================
   TRANSACTION INFORMATION
============================================================ */

.transaction-section {

    margin-top: 25px;

    padding: 15px;

    border: 1px dashed #cbd5e1;

    border-radius: 10px;

    background: #f8fafc;

}


.transaction-title {

    margin-bottom: 10px;

    color: #475569;

    font-size: 10px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .07em;

}


.transaction-row {

    display: flex;

    justify-content: space-between;

    gap: 20px;

    padding: 4px 0;

    color: #64748b;

    font-size: 10px;

}


.transaction-row strong {

    color: #111827;

    text-align: right;

    word-break: break-all;

}


/* ============================================================
   FOOTER NOTE
============================================================ */

.invoice-footer {

    margin-top: 30px;

    padding-top: 18px;

    border-top: 1px solid #e5e7eb;

    text-align: center;

}


.invoice-footer-title {

    color: #111827;

    font-size: 13px;

    font-weight: 800;

}


.invoice-footer-text {

    margin-top: 5px;

    color: #64748b;

    font-size: 10px;

}


.invoice-footer-company {

    margin-top: 8px;

    color: #94a3b8;

    font-size: 9px;

}


/* ============================================================
   ACTIONS
============================================================ */

.invoice-actions {

    display: flex;

    justify-content: center;

    align-items: center;

    gap: 12px;

    margin-top: 28px;

}


.bill-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 12px 22px;

    border: 0;

    border-radius: 9px;

    font-size: 12px;

    font-weight: 800;

    text-decoration: none;

    cursor: pointer;

    transition: .2s ease;

}


.bill-btn:hover {

    transform: translateY(-1px);

}


.bill-btn-print {

    background: #111827;

    color: #ffffff;

}


.bill-btn-shop {

    background: #dc2626;

    color: #ffffff;

}


/* ============================================================
   MOBILE
============================================================ */

@media(max-width: 768px) {

    .invoice-page {

        padding: 20px 10px 40px;

    }


    .invoice-main {

        padding: 20px;

    }


    .invoice-header {

        flex-direction: column;

        gap: 20px;

    }


    .invoice-heading {

        min-width: 0;

        text-align: left;

    }


    .invoice-heading h1 {

        font-size: 27px;

    }


    .customer-grid {

        grid-template-columns: 1fr;

    }


    .order-summary {

        grid-template-columns: 1fr 1fr;

    }


    .invoice-bottom {

        flex-direction: column;

    }


    .invoice-totals {

        width: 100%;

    }


    .invoice-actions {

        flex-direction: column;

    }


    .bill-btn {

        width: 100%;

    }

}


/* ============================================================
   PRINT / PDF
============================================================ */

@media print {

    @page {

        size: A4 portrait;

        margin: 10mm;

    }


    html,
    body {

        width: 100% !important;

        margin: 0 !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    /*
    |--------------------------------------------------------------------------
    | HIDE WEBSITE HEADER / FOOTER / OTHER CONTENT
    |--------------------------------------------------------------------------
    */

    body * {

        visibility: hidden !important;

    }


    .invoice-page,
    .invoice-page * {

        visibility: visible !important;

    }


    /*
    |--------------------------------------------------------------------------
    | INVOICE ONLY
    |--------------------------------------------------------------------------
    */

    .invoice-page {

        position: absolute !important;

        left: 0 !important;

        top: 0 !important;

        width: 100% !important;

        min-height: 0 !important;

        margin: 0 !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .invoice-container {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

        padding: 0 !important;

    }


    .invoice-card {

        width: 100% !important;

        margin: 0 !important;

        padding: 0 !important;

        border: 0 !important;

        border-radius: 0 !important;

        box-shadow: none !important;

        overflow: visible !important;

    }


    .invoice-main {

        padding: 0 !important;

    }


    /*
    |--------------------------------------------------------------------------
    | HEADER
    |--------------------------------------------------------------------------
    */

    .invoice-header {

        padding-bottom: 14px !important;

        margin-bottom: 16px !important;

        border-bottom: 2px solid #111827 !important;

    }


    .invoice-logo {

        width: 195px !important;

    }


    .company-tagline {

        margin-top: 5px !important;

        font-size: 9px !important;

    }


    .company-address {

        margin-top: 5px !important;

        font-size: 8px !important;

    }


    .invoice-heading h1 {

        font-size: 25px !important;

    }


    .invoice-heading .invoice-label {

        font-size: 9px !important;

    }


    .invoice-number {

        margin-top: 9px !important;

        font-size: 9px !important;

    }


    .invoice-number strong {

        font-size: 10px !important;

    }


    .invoice-date {

        font-size: 8px !important;

    }


    /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */

    .customer-grid {

        margin-top: 0 !important;

        margin-bottom: 14px !important;

        gap: 10px !important;

    }


    .info-box {

        padding: 11px !important;

        border-radius: 7px !important;

    }


    .info-title {

        margin-bottom: 6px !important;

        font-size: 8px !important;

    }


    .info-title .material-symbols-outlined {

        font-size: 13px !important;

    }


    .customer-name {

        margin-bottom: 3px !important;

        font-size: 11px !important;

    }


    .info-box p {

        margin: 2px 0 !important;

        font-size: 8px !important;

        line-height: 1.4 !important;

    }


    /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */

    .order-summary {

        margin-top: 0 !important;

        margin-bottom: 17px !important;

        gap: 7px !important;

    }


    .summary-box {

        padding: 8px !important;

        border-radius: 6px !important;

    }


    .summary-label {

        font-size: 7px !important;

    }


    .summary-value {

        margin-top: 4px !important;

        font-size: 8px !important;

    }


    /*
    |--------------------------------------------------------------------------
    | ITEMS
    |--------------------------------------------------------------------------
    */

    .items-section {

        margin-top: 0 !important;

    }


    .section-title {

        margin-bottom: 7px !important;

        font-size: 12px !important;

    }


    .items-table-wrapper {

        overflow: visible !important;

        border-radius: 7px !important;

    }


    .items-table th {

        padding: 7px 8px !important;

        font-size: 7px !important;

    }


    .items-table td {

        padding: 8px !important;

        font-size: 8px !important;

    }


    .product-cell {

        gap: 7px !important;

        min-width: 180px !important;

    }


    .product-image {

        width: 38px !important;

        height: 38px !important;

    }


    .product-name {

        font-size: 8px !important;

    }


    .product-id {

        font-size: 7px !important;

    }


    /*
    |--------------------------------------------------------------------------
    | TOTALS
    |--------------------------------------------------------------------------
    */

    .invoice-bottom {

        margin-top: 14px !important;

        gap: 25px !important;

    }


    .invoice-note-title {

        font-size: 9px !important;

    }


    .invoice-note p {

        font-size: 8px !important;

    }


    .invoice-totals {

        width: 280px !important;

    }


    .total-row {

        padding: 3px 0 !important;

        font-size: 8px !important;

    }


    .grand-total {

        margin-top: 5px !important;

        padding-top: 8px !important;

        font-size: 14px !important;

    }


    /*
    |--------------------------------------------------------------------------
    | TRANSACTION
    |--------------------------------------------------------------------------
    */

    .transaction-section {

        margin-top: 13px !important;

        padding: 8px 10px !important;

        border-radius: 6px !important;

    }


    .transaction-title {

        margin-bottom: 5px !important;

        font-size: 7px !important;

    }


    .transaction-row {

        padding: 2px 0 !important;

        font-size: 7px !important;

    }


    /*
    |--------------------------------------------------------------------------
    | FOOTER
    |--------------------------------------------------------------------------
    */

    .invoice-footer {

        margin-top: 15px !important;

        padding-top: 9px !important;

    }


    .invoice-footer-title {

        font-size: 9px !important;

    }


    .invoice-footer-text {

        font-size: 7px !important;

    }


    .invoice-footer-company {

        font-size: 7px !important;

    }


    /*
    |--------------------------------------------------------------------------
    | HIDE BUTTONS
    |--------------------------------------------------------------------------
    */

    .invoice-actions {

        display: none !important;

    }


    /*
    |--------------------------------------------------------------------------
    | PREVENT UNNECESSARY PAGE BREAKS
    |--------------------------------------------------------------------------
    */

    .invoice-header,
    .customer-grid,
    .order-summary,
    .items-table-wrapper,
    .invoice-bottom,
    .transaction-section,
    .invoice-footer {

        break-inside: avoid !important;

        page-break-inside: avoid !important;

    }


    .items-table tr {

        break-inside: avoid !important;

        page-break-inside: avoid !important;

    }

}

</style>


<main class="invoice-page">

    <div class="invoice-container">

        <div class="invoice-card">

            <div class="invoice-main">


                <!-- =====================================================
                     INVOICE HEADER
                ====================================================== -->

                <div class="invoice-header">


                    <div class="company-section">

                        <img
                            src="<?= BASE_URL; ?>logo/lOGO_2.png"
                            alt="Bajaj Holographics"
                            class="invoice-logo"
                        >

                        <div class="company-tagline">

                          Holographic Solutions

                        </div>

                        <div class="company-address">

                           Bajaj Holographic Private Limited

                        </div>

                    </div>


                    <div class="invoice-heading">

                        <h1>
                            INVOICE
                        </h1>

                        <div class="invoice-label">
                            Payment Receipt
                        </div>


                        <div class="invoice-number">

                            Invoice / Order No:

                            <strong>
                                #<?= htmlspecialchars(
                                    $orderNumber
                                ); ?>
                            </strong>

                        </div>


                        <div class="invoice-date">

                            Order Date:

                            <?= htmlspecialchars(
                                $formattedOrderDate
                            ); ?>

                        </div>

                    </div>

                </div>


                <!-- =====================================================
                     CUSTOMER / DELIVERY
                ====================================================== -->

                <div class="customer-grid">


                    <!-- BILL TO -->

                    <div class="info-box">

                        <div class="info-title">

                            <span class="material-symbols-outlined">
                                person
                            </span>

                            Bill To

                        </div>


                        <?php if ($address): ?>


                            <p class="customer-name">

                                <?= htmlspecialchars(
                                    $address['name'] ?? ''
                                ); ?>

                            </p>


                            <?php if (!empty($address['phone'])): ?>

                                <p>

                                    Phone:

                                    <?= htmlspecialchars(
                                        $address['phone']
                                    ); ?>

                                </p>

                            <?php endif; ?>


                        <?php else: ?>

                            <p>
                                Customer information not found.
                            </p>

                        <?php endif; ?>

                    </div>


                    <!-- DELIVERY ADDRESS -->

                    <div class="info-box">

                        <div class="info-title">

                            <span class="material-symbols-outlined">
                                location_on
                            </span>

                            Delivery Address

                        </div>


                        <?php if ($address): ?>


                            <?php if (!empty($address['address'])): ?>

                                <p>

                                    <?= htmlspecialchars(
                                        $address['address']
                                    ); ?>

                                </p>

                            <?php endif; ?>


                            <?php if (!empty($address['landmark'])): ?>

                                <p>

                                    Landmark:

                                    <?= htmlspecialchars(
                                        $address['landmark']
                                    ); ?>

                                </p>

                            <?php endif; ?>


                            <p>

                                <?= htmlspecialchars(
                                    $address['city'] ?? ''
                                ); ?>,

                                <?= htmlspecialchars(
                                    $address['state'] ?? ''
                                ); ?>

                                -

                                <?= htmlspecialchars(
                                    $address['pincode'] ?? ''
                                ); ?>

                            </p>


                        <?php else: ?>

                            <p>
                                Delivery address not found.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- =====================================================
                     ORDER SUMMARY
                ====================================================== -->

                <div class="order-summary">


                    <!-- ORDER STATUS -->

                    <div class="summary-box">

                        <div class="summary-label">
                            Order Status
                        </div>

                        <div
                            class="summary-value
                            <?= strtolower($orderStatus) === 'cancelled'
                                ? 'cancelled'
                                : ''; ?>"
                        >

                            <?= htmlspecialchars(
                                $orderStatusDisplay
                            ); ?>

                        </div>

                    </div>


                    <!-- PAYMENT STATUS -->

                    <div class="summary-box">

                        <div class="summary-label">
                            Payment Status
                        </div>

                        <div class="summary-value paid">

                            <?= htmlspecialchars(
                                $paymentStatusDisplay
                            ); ?>

                        </div>

                    </div>


                    <!-- PAYMENT METHOD -->

                    <div class="summary-box">

                        <div class="summary-label">
                            Payment Method
                        </div>

                        <div class="summary-value">

                            <?= htmlspecialchars(
                                $paymentMethodDisplay
                            ); ?>

                        </div>

                    </div>


                    <!-- PAYMENT DATE -->

                    <div class="summary-box">

                        <div class="summary-label">
                            Payment Date
                        </div>

                        <div class="summary-value">

                            <?= htmlspecialchars(
                                $formattedInvoiceDate
                            ); ?>

                        </div>

                    </div>

                </div>


                <!-- =====================================================
                     ORDER ITEMS
                ====================================================== -->

                <div class="items-section">


                    <h2 class="section-title">
                        Order Details
                    </h2>


                    <div class="items-table-wrapper">

                        <table class="items-table">

                            <thead>

                                <tr>

                                    <th style="width:40px;">
                                        #
                                    </th>

                                    <th>
                                        Product
                                    </th>

                                    <th class="text-center">
                                        Qty
                                    </th>

                                    <th class="text-right">
                                        Unit Price
                                    </th>

                                    <th class="text-right">
                                        Amount
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php if (!empty($orderItems)): ?>


                                    <?php

                                    $sr = 1;

                                    ?>


                                    <?php foreach (
                                        $orderItems
                                        as $item
                                    ): ?>


                                        <?php

                                        $quantity =
                                            (int) (
                                                $item['quantity']
                                                ?? 0
                                            );


                                        $price =
                                            (float) (
                                                $item['price']
                                                ?? 0
                                            );


                                        $itemTotal =
                                            $quantity * $price;


                                        $productImage =
                                            $item['product_image']
                                            ?? '';


                                        $productName =
                                            $item['product_name']
                                            ?? 'Product';


                                        $productId =
                                            $item['product_id']
                                            ?? '';

                                        ?>


                                        <tr>


                                            <!-- SERIAL -->

                                            <td>

                                                <?= $sr++; ?>

                                            </td>


                                            <!-- PRODUCT -->

                                            <td>

                                                <div class="product-cell">


                                                    <?php if (
                                                        !empty(
                                                            $productImage
                                                        )
                                                    ): ?>


                                                        <img
                                                            src="<?= BASE_URL; ?>products/<?= htmlspecialchars(
                                                                $productImage
                                                            ); ?>"
                                                            alt="<?= htmlspecialchars(
                                                                $productName
                                                            ); ?>"
                                                            class="product-image"
                                                        >


                                                    <?php endif; ?>


                                                    <div>

                                                        <div class="product-name">

                                                            <?= htmlspecialchars(
                                                                $productName
                                                            ); ?>

                                                        </div>


                                                        <?php if (
                                                            $productId !== ''
                                                        ): ?>

                                                            <div class="product-id">

                                                                Product ID:

                                                                <?= htmlspecialchars(
                                                                    (string)
                                                                    $productId
                                                                ); ?>

                                                            </div>

                                                        <?php endif; ?>

                                                    </div>

                                                </div>

                                            </td>


                                            <!-- QUANTITY -->

                                            <td class="text-center">

                                                <?= $quantity; ?>

                                            </td>


                                            <!-- PRICE -->

                                            <td class="text-right">

                                                ₹<?= number_format(
                                                    $price,
                                                    2
                                                ); ?>

                                            </td>


                                            <!-- TOTAL -->

                                            <td class="text-right">

                                                <strong>

                                                    ₹<?= number_format(
                                                        $itemTotal,
                                                        2
                                                    ); ?>

                                                </strong>

                                            </td>


                                        </tr>


                                    <?php endforeach; ?>


                                <?php else: ?>


                                    <tr>

                                        <td
                                            colspan="5"
                                            style="text-align:center;"
                                        >

                                            No order items found.

                                        </td>

                                    </tr>


                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>


                <!-- =====================================================
                     TOTALS
                ====================================================== -->

                <div class="invoice-bottom">


                    <!-- NOTE -->

                    <div class="invoice-note">

                        <div class="invoice-note-title">

                            Thank you for your purchase!

                        </div>

                        <p>

                            We appreciate your business.

                            Please keep this invoice for your
                            records and future reference.

                        </p>

                    </div>


                    <!-- TOTALS -->

                    <div class="invoice-totals">


                        <div class="total-row">

                            <span>
                                Total Items
                            </span>

                            <strong>
                                <?= $totalQuantity; ?>
                            </strong>

                        </div>


                        <div class="total-row">

                            <span>
                                Item Subtotal
                            </span>

                            <strong>

                                ₹<?= number_format(
                                    $itemsSubtotal,
                                    2
                                ); ?>

                            </strong>

                        </div>


                        <div class="total-row">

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


                        <div class="total-row">

                            <span>
                                Delivery
                            </span>

                            <strong>

                                <?php if ($deliveryFee > 0): ?>

                                    ₹<?= number_format(
                                        $deliveryFee,
                                        2
                                    ); ?>

                                <?php else: ?>

                                    FREE

                                <?php endif; ?>

                            </strong>

                        </div>


                        <div class="grand-total">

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


                <!-- =====================================================
                     TRANSACTION INFORMATION
                ====================================================== -->

                <?php if (
                    !empty($paymentId) ||
                    !empty($razorpayOrderId) ||
                    !empty($razorpayQrId)
                ): ?>


                    <div class="transaction-section">


                        <div class="transaction-title">

                            Transaction Details

                        </div>


                        <?php if (!empty($paymentId)): ?>

                            <div class="transaction-row">

                                <span>
                                    Razorpay Payment ID
                                </span>

                                <strong>

                                    <?= htmlspecialchars(
                                        $paymentId
                                    ); ?>

                                </strong>

                            </div>

                        <?php endif; ?>


                        <?php if (!empty($razorpayOrderId)): ?>

                            <div class="transaction-row">

                                <span>
                                    Razorpay Order ID
                                </span>

                                <strong>

                                    <?= htmlspecialchars(
                                        $razorpayOrderId
                                    ); ?>

                                </strong>

                            </div>

                        <?php endif; ?>


                        <?php if (!empty($razorpayQrId)): ?>

                            <div class="transaction-row">

                                <span>
                                    Razorpay QR ID
                                </span>

                                <strong>

                                    <?= htmlspecialchars(
                                        $razorpayQrId
                                    ); ?>

                                </strong>

                            </div>

                        <?php endif; ?>


                    </div>


                <?php endif; ?>


                <!-- =====================================================
                     INVOICE FOOTER
                ====================================================== -->

                <div class="invoice-footer">

                    <div class="invoice-footer-title">

                        Thank you for shopping with
                        Bajaj Holographics!

                    </div>


                    <div class="invoice-footer-text">

                        This is a computer-generated invoice
                        and does not require a signature.

                    </div>


                    <div class="invoice-footer-company">

                        Bajaj Holographics |
                        Premium Holographic Solutions

                    </div>

                </div>


                <!-- =====================================================
                     ACTIONS
                ====================================================== -->

                <div class="invoice-actions">


                    <button
                        type="button"
                        class="bill-btn bill-btn-print"
                        onclick="window.print()"
                    >

                        <span class="material-symbols-outlined">
                            print
                        </span>

                        Print / Save PDF

                    </button>


                    <a
                        href="<?= BASE_WEBSITE_URL; ?>"
                        class="bill-btn bill-btn-shop"
                    >

                        <span class="material-symbols-outlined">
                            shopping_bag
                        </span>

                        Continue Shopping

                    </a>


                </div>


            </div>

        </div>

    </div>

</main>


<?php

include '../footer.php';

?>