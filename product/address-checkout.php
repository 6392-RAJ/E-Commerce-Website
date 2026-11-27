<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";
$session_id = session_id();

$savedAddresses = [];
$savedAddress = [];
$selectedAddressId = 0;

if (!isset($_SESSION['checkout_csrf_token'])) {
    $_SESSION['checkout_csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['checkout_csrf_token'];

if (isset($_SESSION['user_id'])) {
    $userId = (int) $_SESSION['user_id'];

    // Fetch every saved address belonging to the signed-in user.
    $addressSql = "
        SELECT
            id,
            name,
            phone,
            pincode,
            address,
            landmark,
            city,
            state,
            latitude,
            longitude,
            is_default
        FROM order_addresses
        WHERE user_id = ?
        ORDER BY is_default DESC, id DESC
    ";

    $addressStmt = mysqli_prepare($conn, $addressSql);
    if ($addressStmt) {
        mysqli_stmt_bind_param($addressStmt, "i", $userId);
        mysqli_stmt_execute($addressStmt);
        $addressResult = mysqli_stmt_get_result($addressStmt);

        if ($addressResult) {
            while ($addressRow = mysqli_fetch_assoc($addressResult)) {
                $savedAddresses[] = $addressRow;
            }
        }
        mysqli_stmt_close($addressStmt);
    }

    if (!empty($savedAddresses)) {
        // Reuse an address chosen earlier in checkout only if it still belongs to this user.
        $wantedAddressId = (int) ($_SESSION['checkout_selected_address_id'] ?? 0);
        foreach ($savedAddresses as $addressRow) {
            if ((int) $addressRow['id'] === $wantedAddressId) {
                $savedAddress = $addressRow;
                break;
            }
        }

        // Otherwise use the default address (the query puts it first).
        if (empty($savedAddress)) {
            $savedAddress = $savedAddresses[0];
        }
        $selectedAddressId = (int) $savedAddress['id'];
    }
}

/* CHECK CART*/
$cartProducts = [];
$cartTotal = 0;

$sql = "SELECT 
        c.id AS cart_id,
        c.product_id,
        c.quantity AS cart_quantity,
        p.name,
        p.slug,
        p.price,
        p.image,
        p.slab_id,
        s.name AS gst_name,
        s.cgst,
        s.sgst,
        s.igst
    FROM cart c
    INNER JOIN products p 
        ON p.id = c.product_id
    LEFT JOIN tax_slab_master s
        ON s.id = p.slab_id
        AND s.status = 1
    WHERE c.session_id = ?
      AND p.status = 1
    ORDER BY c.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $session_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$cartProducts = [];
$cartTotal = 0;
$cartGstTotal = 0;
$cartGrandTotal = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $price = (float) $row['price'];
    $quantity = max(1, (int) $row['cart_quantity']);
    $subtotal = $price * $quantity;
    $gstRate = (float) ($row['igst'] ?? 0);

    $gstAmount = 0;

    if ($price > 0 && $gstRate > 0) {
        $gstAmount = ($subtotal * $gstRate) / 100;
    }

    $productTotal = $subtotal + $gstAmount;

    $row['cart_quantity'] = $quantity;
    $row['subtotal'] = $subtotal;
    $row['gst_rate'] = $gstRate;
    $row['gst_amount'] = $gstAmount;
    $row['product_total'] = $productTotal;

    $cartProducts[] = $row;

    $cartTotal += $subtotal;
    $cartGstTotal += $gstAmount;
    $cartGrandTotal += $productTotal;
}

mysqli_stmt_close($stmt);

if (empty($cartProducts)) {
    header("Location: cart.php");
    exit;
}


// deliver charges

$deliveryFee = $cartGrandTotal >= 999 ? 0 : 0;
$grandTotal = $cartGrandTotal + $deliveryFee;

    
/* HANDLE ADDRESS */
$error = "";
$postedAction = $_POST['action'] ?? '';

$redirectToPayment = static function (array $addressData) use (
    $cartTotal,
    $cartGstTotal,
    $deliveryFee,
    $grandTotal
) {
    $_SESSION['delivery_address'] = [
        'name'     => (string) ($addressData['name'] ?? ''),
        'phone'    => (string) ($addressData['phone'] ?? ''),
        'pincode'  => (string) ($addressData['pincode'] ?? ''),
        'address'  => (string) ($addressData['address'] ?? ''),
        'landmark' => (string) ($addressData['landmark'] ?? ''),
        'city'     => (string) ($addressData['city'] ?? ''),
        'state'    => (string) ($addressData['state'] ?? '')
    ];

    if (isset($addressData['id'])) {
        $_SESSION['checkout_selected_address_id'] = (int) $addressData['id'];
    }

    $_SESSION['checkout_summary'] = [
        'subtotal'     => $cartTotal,
        'gst'          => $cartGstTotal,
        'delivery_fee' => $deliveryFee,
        'grand_total'  => $grandTotal
    ];

    header("Location: final-payment-page.php");
    exit;
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($csrfToken, $postedToken)) {
        $error = "Your checkout session expired. Please refresh the page and try again.";
    } elseif (!isset($_SESSION['user_id'])) {
        $error = "Please login to use your saved delivery addresses.";
    } elseif ($postedAction === 'update_checkout_address') {

        $userId = (int) $_SESSION['user_id'];
        $addressId = (int) ($_POST['address_id'] ?? 0);
    
        // Verify that this address belongs to the logged-in user.
        $selectSql = "
            SELECT id
            FROM order_addresses
            WHERE id = ? AND user_id = ?
            LIMIT 1
        ";
    
        $selectStmt = mysqli_prepare($conn, $selectSql);
    
        if ($selectStmt) {
            mysqli_stmt_bind_param($selectStmt, "ii", $addressId, $userId);
            mysqli_stmt_execute($selectStmt);
    
            $selectResult = mysqli_stmt_get_result($selectStmt);
            $chosenAddress = $selectResult
                ? mysqli_fetch_assoc($selectResult)
                : null;
    
            mysqli_stmt_close($selectStmt);
    
            if ($chosenAddress) {
                $_SESSION['checkout_selected_address_id'] = $addressId;
    
                // Reload checkout page with the newly selected address.
                header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
                exit;
            } else {
                $error = "Please select a valid saved address.";
            }
        } else {
            $error = "Unable to load the selected address.";
        }
    
    } elseif ($postedAction === 'select_saved_address') {
        $userId = (int) $_SESSION['user_id'];
        $addressId = (int) ($_POST['address_id'] ?? 0);

        // Ownership is verified in SQL; a user cannot select somebody else's address by changing the ID.
        $selectSql = "
            SELECT id, name, phone, pincode, address, landmark, city, state
            FROM order_addresses
            WHERE id = ? AND user_id = ?
            LIMIT 1
        ";
        $selectStmt = mysqli_prepare($conn, $selectSql);

        if ($selectStmt) {
            mysqli_stmt_bind_param($selectStmt, "ii", $addressId, $userId);
            mysqli_stmt_execute($selectStmt);
            $selectResult = mysqli_stmt_get_result($selectStmt);
            $chosenAddress = $selectResult ? mysqli_fetch_assoc($selectResult) : null;
            mysqli_stmt_close($selectStmt);

            if ($chosenAddress) {
                $redirectToPayment($chosenAddress);
            } else {
                $error = "Please select a valid saved address.";
            }
        } else {
            $error = "Unable to load the selected address. Please try again.";
        }

    } elseif ($postedAction === 'add_address') {
        $userId   = (int) $_SESSION['user_id'];
        $name     = trim($_POST['name'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $pincode  = trim($_POST['pincode'] ?? '');
        $address  = trim($_POST['address'] ?? '');
        $landmark = trim($_POST['landmark'] ?? '');
        $city     = trim($_POST['city'] ?? '');
        $state    = trim($_POST['state'] ?? '');

        if ($name === '' || $phone === '' || $pincode === '' || $address === '' || $city === '' || $state === '') {
            $error = "Please fill all required fields.";
        } elseif (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
            $error = "Please enter a valid 10 digit mobile number.";
        } elseif (!preg_match('/^[0-9]{6}$/', $pincode)) {
            $error = "Please enter a valid 6 digit PIN code.";
        } else {
            // Make the first saved address the default; additional addresses stay non-default.
            $hasAddress = false;
            $checkSql = "SELECT id FROM order_addresses WHERE user_id = ? LIMIT 1";
            $checkStmt = mysqli_prepare($conn, $checkSql);
            if ($checkStmt) {
                mysqli_stmt_bind_param($checkStmt, "i", $userId);
                mysqli_stmt_execute($checkStmt);
                $checkResult = mysqli_stmt_get_result($checkStmt);
                $hasAddress = $checkResult && mysqli_num_rows($checkResult) > 0;
                mysqli_stmt_close($checkStmt);
            }
            $isDefault = $hasAddress ? 0 : 1;

            $insertSql = "
                INSERT INTO order_addresses
                    (user_id, session_id, name, phone, pincode, address, landmark, city, state, is_default, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ";
            $insertStmt = mysqli_prepare($conn, $insertSql);

            if ($insertStmt) {
                mysqli_stmt_bind_param(
                    $insertStmt,
                    "issssssssi",
                    $userId,
                    $session_id,
                    $name,
                    $phone,
                    $pincode,
                    $address,
                    $landmark,
                    $city,
                    $state,
                    $isDefault
                );

                if (mysqli_stmt_execute($insertStmt)) {
                    $newAddressId = (int) mysqli_insert_id($conn);
                    mysqli_stmt_close($insertStmt);
                    $redirectToPayment([
                        'id'       => $newAddressId,
                        'name'     => $name,
                        'phone'    => $phone,
                        'pincode'  => $pincode,
                        'address'  => $address,
                        'landmark' => $landmark,
                        'city'     => $city,
                        'state'    => $state
                    ]);
                } else {
                    mysqli_stmt_close($insertStmt);
                    $error = "Unable to save address. Please try again.";
                }
            } else {
                $error = "Unable to prepare address query.";
            }
        }
    } else {
        $error = "Please choose a saved address or add a new one.";
    }
}

$showAddressChooser = !empty($savedAddresses) && (
    isset($_GET['change_address']) ||
    ($postedAction === 'select_saved_address' && $error !== '')
);
$showAddAddressForm = empty($savedAddresses) || (
    $postedAction === 'add_address' && $error !== ''
);

include '../header.php';
?>

<style>

.address-page {
    min-height: 100vh;
    background: #f8fafc;
}

.address-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px 60px;
}

/* HEADER */

.checkout-header {
    margin-bottom: 28px;
}

.checkout-small {
    color: #dc2626;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .15em;
    text-transform: uppercase;
}

.checkout-title {
    margin-top: 6px;
    font-size: 28px;
    font-weight: 850;
    color: #111827;
}

.checkout-subtitle {
    margin-top: 7px;
    color: #64748b;
    font-size: 13px;
}

/* LAYOUT */

.address-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 360px;
    gap: 20px;
    align-items: start;
}

/* LEFT COLUMN: ADDRESS + PRODUCTS */
.checkout-left-column {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

.products-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
}

.product-checkout-item {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    padding: 16px 0;
    border-bottom: 1px solid #eef2f7;
}
.product-checkout-item:last-child { border-bottom: 0; }
.product-checkout-image {
    width: 90px; height: 90px; flex: 0 0 90px;
    object-fit: contain; border: 1px solid #e5e7eb;
    border-radius: 9px; background: #fff;
}
.product-checkout-name { font-size: 14px; font-weight: 800; color: #111827; }
.product-checkout-meta { margin-top: 5px; color: #64748b; font-size: 12px; }
.product-checkout-total { margin-top: 7px; color: #111827; font-size: 13px; font-weight: 800; }
.place-order-btn {
    display: block; width: 100%; min-height: 48px; margin-top: 20px;
    border: 0; border-radius: 9px; background: #fbbf24;
    color: #111827; font-size: 14px; font-weight: 850; cursor: pointer;
}
.place-order-btn:hover { background: #f59e0b; }

/* CARD */

.address-card,
.summary-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
}

.address-card {
    padding: 28px;
}

.summary-card {
    padding: 24px;
}

/* FORM HEADER */

.form-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
}

.form-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #f1f5f9;
    color: #334155;

    display: flex;
    align-items: center;
    justify-content: center;
}

.form-heading-title {
    font-size: 16px;
    font-weight: 850;
    color: #111827;
}

.form-heading-sub {
    margin-top: 2px;
    color: #94a3b8;
    font-size: 11px;
}

/* GRID */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.full {
    grid-column: 1 / -1;
}

/* INPUT */

.form-label {
    display: block;
    margin-bottom: 7px;

    color: #334155;
    font-size: 12px;
    font-weight: 800;
}

.required {
    color: #dc2626;
}

.form-input,
.form-select,
.form-textarea {

    width: 100%;

    border: 1px solid #dbe2ea;
    border-radius: 9px;

    background: #fff;
    color: #111827;

    font-size: 13px;

    outline: none;

    transition: .2s;
}

.form-input,
.form-select {
    height: 46px;
    padding: 0 13px;
}

.form-textarea {
    min-height: 95px;
    padding: 12px 13px;
    resize: vertical;
}

.form-input::placeholder,
.form-textarea::placeholder {
    color: #a1aab8;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {

    border-color: #94a3b8;

    box-shadow:
        0 0 0 3px rgba(148,163,184,.13);
}

/* ERROR */

.error-box {

    margin-bottom: 20px;

    padding: 11px 13px;

    border-radius: 8px;

    background: #fef2f2;
    border: 1px solid #fecaca;

    color: #b91c1c;

    font-size: 12px;
    font-weight: 700;
}

/* BUTTON */

.form-footer {

    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-top: 25px;
    padding-top: 20px;

    border-top: 1px solid #eef2f7;
}

.back-btn,
.continue-btn {

    min-height: 46px;

    padding: 0 18px;

    border-radius: 9px;

    display: inline-flex;
    align-items: center;
    gap: 7px;

    font-size: 13px;
    font-weight: 800;

    text-decoration: none;
}

.back-btn {

    border: 1px solid #dbe2ea;

    color: #475569;

    background: #fff;
}

.continue-btn {

    border: none;

    color: #fff;

    background: #111827;

    cursor: pointer;

    box-shadow: 0 4px 12px rgba(15,23,42,.15);
}

.continue-btn:hover {
    background: #1f2937;
}

/* SUMMARY */

.summary-title {

    font-size: 16px;
    font-weight: 850;

    color: #111827;

    margin-bottom: 18px;
}

.summary-row {

    display: flex;
    justify-content: space-between;

    padding: 8px 0;

    font-size: 13px;

    color: #64748b;
}

.summary-row strong {
    color: #111827;
}

.summary-total {

    display: flex;
    justify-content: space-between;

    margin-top: 10px;
    padding-top: 16px;

    border-top: 1px solid #e2e8f0;

    font-size: 17px;
    font-weight: 850;
}

.summary-total span:last-child {
    color: #dc2626;
}

.summary-items {

    margin-top: 18px;
    padding-top: 15px;

    border-top: 1px dashed #e2e8f0;
}

.summary-item {

    display: flex;
    justify-content: space-between;

    gap: 12px;

    padding: 5px 0;

    color: #64748b;

    font-size: 11px;
}

.secure {

    display: flex;
    align-items: center;
    gap: 7px;

    margin-top: 20px;
    padding-top: 17px;

    border-top: 1px solid #eef2f7;

    color: #64748b;

    font-size: 11px;
    font-weight: 700;
}

.secure .material-symbols-outlined {
    color: #059669;
}
.location-btn {
    min-height: 42px;
    padding: 0 15px;
    border: 1px solid #2563eb;
    border-radius: 8px;
    background: #2563eb;
    color: #fff;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.location-btn:hover {
    background: #1d4ed8;
}

.location-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
}

/* SAVED CHECKOUT ADDRESSES */
.saved-address-current {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    background: #fff;
    margin-bottom: 18px;
}
.saved-address-head {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    align-items: flex-start;
}
.saved-address-head h3 {
    margin: 0 0 12px;
    font-size: 17px;
    font-weight: 800;
    color: #111827;
}
.change-address-btn, .add-address-toggle {
    border: 1px solid #2563eb;
    background: #fff;
    color: #2563eb;
    border-radius: 7px;
    padding: 9px 13px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 800;
}
.selected-address-info { color: #334155; line-height: 1.8; font-size: 13px; }
.selected-address-info strong { color: #111827; }
.default-label {
    display: inline-block;
    margin-left: 7px;
    background: #eff6ff;
    color: #2563eb;
    padding: 3px 7px;
    font-size: 10px;
    font-weight: 800;
    border-radius: 4px;
    text-transform: uppercase;
}
.address-chooser { margin: 18px 0; }
.saved-address-option {
    display: flex;
    gap: 12px;
    padding: 16px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 10px;
    cursor: pointer;
    background: #fff;
}
.saved-address-option:has(input:checked) { border-color: #2563eb; background: #f8fbff; }
.saved-address-option input { margin-top: 4px; accent-color: #2563eb; }
.saved-address-option strong { color: #111827; font-size: 13px; }
.saved-address-option p { margin: 5px 0 0; color: #475569; font-size: 12px; line-height: 1.6; }
.add-address-toggle { display: flex; align-items: center; gap: 8px; width: 100%; justify-content: flex-start; padding: 16px; margin: 12px 0 18px; border-color: #e2e8f0; border-radius: 9px; text-align: left; }
.add-address-toggle:hover { background: #f8fafc; }
.new-address-panel { border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; margin-top: 12px; background: #fff; }
.new-address-panel[hidden], .address-chooser[hidden] { display: none !important; }
@media (max-width: 600px) {
    .saved-address-current, .new-address-panel { padding: 16px; }
    .saved-address-head { align-items: center; }
}

/* MOBILE */

@media(max-width: 900px) {
    .address-layout { grid-template-columns: 1fr; }
}

@media(max-width: 600px) {

    .address-container {
        padding: 25px 15px 40px;
    }

    .address-card {
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

    .checkout-title {
        font-size: 24px;
    }

    .products-card { padding: 18px; }
    .product-checkout-image { width: 72px; height: 72px; flex-basis: 72px; }

    .form-footer {
        flex-direction: column-reverse;
        gap: 10px;
    }

    .back-btn,
    .continue-btn {
        width: 100%;
        justify-content: center;
    }
}


/* ADDRESS MODAL */

.address-modal[hidden] {
    display: none !important;
}

.address-modal {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.address-modal-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, .65);
    backdrop-filter: blur(3px);
}

.address-modal-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 650px;
    max-height: 85vh;
    overflow-y: auto;
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
}

.address-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding-bottom: 18px;
    border-bottom: 1px solid #e5e7eb;
    margin-bottom: 18px;
}

.address-modal-header h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    color: #111827;
}

.address-modal-header p {
    margin: 6px 0 0;
    color: #64748b;
    font-size: 13px;
}

.address-modal-close {
    border: 0;
    background: #f1f5f9;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    font-size: 25px;
    cursor: pointer;
}

.address-modal-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-height: 48vh;
    overflow-y: auto;
}

.address-modal-list .saved-address-option {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    padding: 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    background: #fff;
}

.address-modal-list .saved-address-option:has(input:checked) {
    border: 2px solid #2563eb;
    background: #eff6ff;
}

.address-option-details {
    flex: 1;
    line-height: 1.7;
}

.address-option-details p {
    margin: 6px 0 0;
    color: #64748b;
    font-size: 13px;
}

.address-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid #e5e7eb;
}

@media(max-width: 600px) {
    .address-modal {
        padding: 10px;
    }

    .address-modal-content {
        padding: 18px;
        max-height: 90vh;
    }

    .address-modal-footer {
        flex-direction: column-reverse;
    }

    .address-modal-footer button {
        width: 100%;
    }
}
</style>


<main class="address-page mt-14 md:mt-16">

    <div class="address-container">

        <!-- HEADER -->

        <div class="checkout-header">

            <div class="checkout-small">
                Delivery Details
            </div>

            <h1 class="checkout-title">
                Where should we deliver your order?
            </h1>

            <p class="checkout-subtitle">
                Enter your delivery address before proceeding to payment.
            </p>

        </div>


        <div class="address-layout">

            <div class="checkout-left-column">
            <!-- DELIVERY ADDRESS / CHANGE ADDRESS -->
            <div class="address-card">
                <div class="form-heading">
                    <div class="form-icon">
                        <span class="material-symbols-outlined">location_on</span>
                    </div>
                    <div>
                        <div class="form-heading-title">Delivery Address</div>
                        <div class="form-heading-sub">Choose a saved address or add a new one</div>
                    </div>
                </div>

                <?php if ($error !== '') { ?>
                    <div class="error-box"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php } ?>

                <?php if (!empty($savedAddress)) { ?>
                    <section class="saved-address-current">
                        <div class="saved-address-head">
                            <div>
                                <h3>Deliver to:</h3>
                            </div>
                            <button type="button" class="change-address-btn" id="changeAddressBtn">
                                Change
                            </button>
                        </div>
                        <div class="selected-address-info">
                            <div>
                                <strong><?= htmlspecialchars($savedAddress['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                <span class="default-label">Selected</span>
                                <strong style="margin-left:8px;"><?= htmlspecialchars($savedAddress['phone'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                            <div>
                                <?= htmlspecialchars($savedAddress['address'], ENT_QUOTES, 'UTF-8'); ?>
                                <?php if (!empty($savedAddress['landmark'])) { ?>, <?= htmlspecialchars($savedAddress['landmark'], ENT_QUOTES, 'UTF-8'); ?><?php } ?>,
                                <?= htmlspecialchars($savedAddress['city'], ENT_QUOTES, 'UTF-8'); ?>,
                                <?= htmlspecialchars($savedAddress['state'], ENT_QUOTES, 'UTF-8'); ?> -
                                <strong><?= htmlspecialchars($savedAddress['pincode'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                        </div>
                    </section>
                    <!-- ALWAYS VISIBLE DELIVER HERE BUTTON -->
                    
                    <!-- ADDRESS SELECTION POPUP -->

<div class="address-modal" id="addressModal" hidden>

    <div class="address-modal-overlay" id="closeAddressModal"></div>

    <div class="address-modal-content">

        <div class="address-modal-header">
            <div>
                <h3>Select Delivery Address</h3>
                <p>Choose where you want your order delivered</p>
            </div>

            <button type="button"
                    class="address-modal-close"
                    id="closeAddressModalBtn">
                &times;
            </button>
        </div>

        <form method="POST" id="addressChooser">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <input type="hidden" name="action"
                   value="update_checkout_address">

            <div class="address-modal-list">

                <?php foreach ($savedAddresses as $addressOption) { ?>

                    <label class="saved-address-option">

                        <input
                            type="radio"
                            name="address_id"
                            value="<?= (int)$addressOption['id']; ?>"
                            <?= ((int)$addressOption['id'] === $selectedAddressId) ? 'checked' : ''; ?>
                            required
                        >

                        <span class="address-option-details">

                            <strong>
                                <?= htmlspecialchars($addressOption['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </strong>

                            <?php if (!empty($addressOption['is_default'])) { ?>
                                <span class="default-label">DEFAULT</span>
                            <?php } ?>

                            <strong>
                                <?= htmlspecialchars($addressOption['phone'], ENT_QUOTES, 'UTF-8'); ?>
                            </strong>

                            <p>
                                <?= htmlspecialchars($addressOption['address'], ENT_QUOTES, 'UTF-8'); ?>

                                <?php if (!empty($addressOption['landmark'])) { ?>
                                    , <?= htmlspecialchars($addressOption['landmark'], ENT_QUOTES, 'UTF-8'); ?>
                                <?php } ?>,

                                <?= htmlspecialchars($addressOption['city'], ENT_QUOTES, 'UTF-8'); ?>,

                                <?= htmlspecialchars($addressOption['state'], ENT_QUOTES, 'UTF-8'); ?> -

                                <?= htmlspecialchars($addressOption['pincode'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                        </span>

                    </label>

                <?php } ?>

            </div>

            <div class="address-modal-footer">

                <button type="button"
                        class="back-btn"
                        id="cancelAddressModal">
                    Cancel
                </button>

                <button type="submit" class="continue-btn">
                    Deliver to this Address
                    <span class="material-symbols-outlined">
                        arrow_forward
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>
                <?php } else { ?>
                    <p style="padding:14px;background:#f8fafc;border-radius:8px;color:#64748b;font-size:13px;">
                        You have no saved delivery addresses. Add an address to continue.
                    </p>
                <?php } ?>

                <button type="button" class="add-address-toggle" id="addAddressBtn" <?= $showAddAddressForm ? 'hidden' : ''; ?>>
                    <span class="material-symbols-outlined">add</span>
                    ADD A NEW ADDRESS
                </button>
                <?php if (!empty($savedAddress)) { ?>
                <form method="POST" id="deliverHereForm" style="justify-content:flex-end;">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

                    <input type="hidden" name="action" value="select_saved_address">

                    <input type="hidden" name="address_id"
                        value="<?= (int)$selectedAddressId; ?>">

                    <button type="submit" class="continue-btn">
                        Deliver Here
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>
                <?php } ?>
                <div class="new-address-panel" id="newAddressPanel" <?= $showAddAddressForm ? '' : 'hidden'; ?>>
                    <div class="form-heading" style="margin-bottom:20px;">
                        <div class="form-icon">
                            <span class="material-symbols-outlined">add_location_alt</span>
                        </div>
                        <div>
                            <div class="form-heading-title">Add a New Address</div>
                            <div class="form-heading-sub">Enter your complete delivery details</div>
                        </div>
                    </div>

                    <div style="margin-bottom:20px;padding:14px;border:1px solid #dbeafe;background:#eff6ff;border-radius:10px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                            <div>
                                <div style="font-size:13px;font-weight:800;color:#1e3a8a;">Use your current location</div>
                                <div style="font-size:11px;color:#64748b;margin-top:3px;">Automatically fill your address, city, state and PIN code</div>
                            </div>
                            <button type="button" id="useCurrentLocation" class="location-btn">
                                <span class="material-symbols-outlined">my_location</span>
                                Use Current Location
                            </button>
                        </div>
                        <div id="locationMessage" style="display:none;margin-top:10px;font-size:11px;font-weight:700;"></div>
                    </div>

                    <form method="POST" id="newAddressForm">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="action" value="add_address">

                        <div class="form-grid">
                            <div>
                                <label class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" name="name" class="form-input" placeholder="Enter your full name" value="<?= htmlspecialchars($_POST['name'] ?? ($_SESSION['user_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            <div>
                                <label class="form-label">Mobile Number <span class="required">*</span></label>
                                <input type="tel" name="phone" class="form-input" placeholder="10 digit mobile number" maxlength="10" inputmode="numeric" value="<?= htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            <div>
                                <label class="form-label">PIN Code <span class="required">*</span></label>
                                <input type="text" name="pincode" class="form-input" placeholder="6 digit PIN code" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" value="<?= htmlspecialchars($_POST['pincode'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            <div>
                                <label class="form-label">City <span class="required">*</span></label>
                                <input type="text" name="city" class="form-input" placeholder="Enter city" value="<?= htmlspecialchars($_POST['city'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            <div class="full">
                                <label class="form-label">Complete Address <span class="required">*</span></label>
                                <textarea name="address" class="form-textarea" placeholder="House / Flat / Office No., Building, Street, Area" required><?= htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                            <div>
                                <label class="form-label">Landmark <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                <input type="text" name="landmark" class="form-input" placeholder="Nearby landmark" value="<?= htmlspecialchars($_POST['landmark'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div>
                                <label class="form-label">State <span class="required">*</span></label>
                                <select name="state" class="form-select" required>
                                    <option value="">Select state</option>
                                    <?php
                                    $states = [
                                        "Andhra Pradesh", "Assam", "Bihar", "Chhattisgarh", "Delhi", "Goa", "Gujarat", "Haryana", "Himachal Pradesh", "Jharkhand", "Karnataka", "Kerala", "Madhya Pradesh", "Maharashtra", "Odisha", "Punjab", "Rajasthan", "Tamil Nadu", "Telangana", "Uttar Pradesh", "Uttarakhand", "West Bengal", "Jammu and Kashmir", "Ladakh"
                                    ];
                                    $postedState = $_POST['state'] ?? '';
                                    foreach ($states as $stateOption) {
                                        $stateEscaped = htmlspecialchars($stateOption, ENT_QUOTES, 'UTF-8');
                                        $selected = ($postedState === $stateOption) ? 'selected' : '';
                                        echo '<option value="' . $stateEscaped . '" ' . $selected . '>' . $stateEscaped . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-footer">
                            <button type="button" class="back-btn" id="cancelNewAddressBtn">Cancel</button>
                            <button type="submit" class="continue-btn">
                                Save Address &amp; Continue
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </button>
                        </div>
                        
                    </form>
                </div>
            </div>

            <!-- ALL CART PRODUCTS ON LEFT SIDE -->
            <div class="products-card">
                <div class="summary-title">Your Products (<?= count($cartProducts); ?>)</div>
                <?php foreach ($cartProducts as $item) { ?>
                    <div class="product-checkout-item">
                        <?php if (!empty($item['image'])) { ?>
                            <img class="product-checkout-image"
                                 src="/image/products/<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php } ?>
                        <div style="flex:1;min-width:0;">
                            <div class="product-checkout-name"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="product-checkout-meta">Qty: <?= (int)$item['cart_quantity']; ?></div>
                            <div class="product-checkout-meta">Price: ₹<?= number_format((float)$item['price'], 2); ?></div>
                            <?php if ((float)$item['gst_rate'] > 0) { ?>
                                <div class="product-checkout-meta">GST (<?= number_format((float)$item['gst_rate'], 2); ?>%): ₹<?= number_format((float)$item['gst_amount'], 2); ?></div>
                            <?php } ?>
                            <div class="product-checkout-total">Total: ₹<?= number_format((float)$item['product_total'], 2); ?></div>
                        </div>
                    </div>
                <?php } ?>
            </div>
            </div><!-- /.checkout-left-column -->

            <!-- ORDER SUMMARY ON RIGHT SIDE -->
            <div class="summary-card">

                <div class="summary-title">
                    Order Summary
                </div>


                <div class="summary-row">

                    <span>
                        Item Subtotal
                    </span>
                
                    <strong>
                        ₹<?= number_format($cartTotal, 2); ?>
                    </strong>
                
                </div>
                
                
                <div class="summary-row">
                
                    <span>
                        GST
                    </span>
                
                    <strong>
                        ₹<?= number_format($cartGstTotal, 2); ?>
                    </strong>
                
                </div>
                
                
                <div class="summary-row">
                
                    <span>
                        Delivery Fee
                    </span>
                
                    <strong>
                        <?= $deliveryFee == 0
                            ? 'FREE'
                            : '₹' . number_format($deliveryFee, 2);
                        ?>
                    </strong>
                
                </div>
                
                
                <div class="summary-total">
                
                    <span>
                        Total Amount
                    </span>
                
                    <span>
                        ₹<?= number_format($grandTotal, 2); ?>
                    </span>
                
                </div>


                <?php if (!empty($savedAddress)) { ?>
                    <button type="button" class="place-order-btn"
                        onclick="document.getElementById('deliverHereForm').requestSubmit();">
                        Deliver Here / Continue &rarr;
                    </button>
                <?php } else { ?>
                    <p style="margin-top:18px;color:#64748b;font-size:12px;">Please add a delivery address to continue.</p>
                <?php } ?>

                <div class="secure">

                    <span class="material-symbols-outlined">
                        verified_user
                    </span>

                    Secure checkout

                </div>

            </div>

        </div>

    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const locationButton = document.getElementById('useCurrentLocation');
    const locationMessage = document.getElementById('locationMessage');

    if (!locationButton) {
        return;
    }

    function showLocationMessage(message, type = 'info') {

        locationMessage.style.display = 'block';
        locationMessage.textContent = message;

        if (type === 'success') {
            locationMessage.style.color = '#059669';
        } else if (type === 'error') {
            locationMessage.style.color = '#dc2626';
        } else {
            locationMessage.style.color = '#2563eb';
        }
    }


    locationButton.addEventListener('click', function () {

        if (!navigator.geolocation) {

            showLocationMessage(
                'Location is not supported by your browser.',
                'error'
            );

            return;
        }


        locationButton.disabled = true;

        locationButton.innerHTML = `
            <span class="material-symbols-outlined">
                progress_activity
            </span>
            Getting Location...
        `;

        showLocationMessage(
            'Please allow location access in your browser.',
            'info'
        );


        navigator.geolocation.getCurrentPosition(

            function (position) {

                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                showLocationMessage(
                    'Location found. Getting your address...',
                    'info'
                );


                /*
                 * Reverse geocoding
                 * OpenStreetMap Nominatim
                 */
                const url =
                    'https://nominatim.openstreetmap.org/reverse' +
                    '?format=jsonv2' +
                    '&lat=' + encodeURIComponent(latitude) +
                    '&lon=' + encodeURIComponent(longitude) +
                    '&addressdetails=1';


                fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                })

                .then(function (response) {

                    if (!response.ok) {
                        throw new Error('Unable to find address.');
                    }

                    return response.json();
                })

                .then(function (data) {

                    if (!data || !data.address) {
                        throw new Error(
                            'Address could not be found for this location.'
                        );
                    }


                    const address = data.address;


                    /*
                     * PIN CODE
                     */
                    const pincode =
                        address.postcode || '';


                    /*
                     * CITY
                     */
                    const city =
                        address.city ||
                        address.town ||
                        address.village ||
                        address.municipality ||
                        address.county ||
                        '';


                    /*
                     * STATE
                     */
                    const state =
                        address.state || '';


                    /*
                     * ADDRESS
                     */
                    const addressParts = [];

                    if (address.house_number) {
                        addressParts.push(address.house_number);
                    }

                    if (address.road) {
                        addressParts.push(address.road);
                    }

                    if (address.neighbourhood) {
                        addressParts.push(address.neighbourhood);
                    }

                    if (address.suburb) {
                        addressParts.push(address.suburb);
                    }

                    if (address.residential) {
                        addressParts.push(address.residential);
                    }


                    const completeAddress =
                        addressParts
                            .filter(Boolean)
                            .join(', ');


                    /*
                     * Fill form
                     */

                    const pincodeInput =
                        document.querySelector('[name="pincode"]');

                    const cityInput =
                        document.querySelector('[name="city"]');

                    const addressInput =
                        document.querySelector('[name="address"]');

                    const stateSelect =
                        document.querySelector('[name="state"]');


                    if (pincodeInput) {
                        pincodeInput.value = pincode;
                    }


                    if (cityInput) {
                        cityInput.value = city;
                    }


                    if (addressInput && completeAddress) {
                        addressInput.value = completeAddress;
                    }


                    if (stateSelect && state) {

                        let stateFound = false;

                        for (let i = 0; i < stateSelect.options.length; i++) {

                            const option =
                                stateSelect.options[i];

                            if (
                                option.value.toLowerCase() ===
                                state.toLowerCase()
                            ) {

                                stateSelect.value =
                                    option.value;

                                stateFound = true;

                                break;
                            }
                        }


                        /*
                         * If state doesn't exist in your
                         * current list, leave it for manual selection.
                         */
                        if (!stateFound) {
                            stateSelect.value = '';
                        }
                    }


                    showLocationMessage(
                        'Address found successfully. Please verify the details before continuing.',
                        'success'
                    );


                    locationButton.disabled = false;

                    locationButton.innerHTML = `
                        <span class="material-symbols-outlined">
                            check_circle
                        </span>
                        Location Added
                    `;

                })

                .catch(function (error) {

                    console.error(error);

                    showLocationMessage(
                        'Unable to find your address. Please enter it manually.',
                        'error'
                    );

                    locationButton.disabled = false;

                    locationButton.innerHTML = `
                        <span class="material-symbols-outlined">
                            my_location
                        </span>
                        Use Current Location
                    `;
                });

            },


            function (error) {

                console.error(error);


                let message =
                    'Unable to get your location. Please enter your address manually.';


                if (error.code === 1) {

                    message =
                        'Location permission was denied. Please allow location access and try again.';

                } else if (error.code === 2) {

                    message =
                        'Your location could not be determined. Please try again.';

                } else if (error.code === 3) {

                    message =
                        'Location request timed out. Please try again.';
                }


                showLocationMessage(
                    message,
                    'error'
                );


                locationButton.disabled = false;

                locationButton.innerHTML = `
                    <span class="material-symbols-outlined">
                        my_location
                    </span>
                    Use Current Location
                `;
            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 300000
            }

        );

    });

});


// Flipkart-style address selection and add-new-address toggles.
document.addEventListener('DOMContentLoaded', function () {

    const changeButton = document.getElementById('changeAddressBtn');
    const modal = document.getElementById('addressModal');

    const closeOverlay = document.getElementById('closeAddressModal');
    const closeButton = document.getElementById('closeAddressModalBtn');
    const cancelButton = document.getElementById('cancelAddressModal');

    const addButton = document.getElementById('addAddressBtn');
    const addPanel = document.getElementById('newAddressPanel');
    const cancelNewAddress = document.getElementById('cancelNewAddressBtn');

    function openAddressModal() {
        if (modal) {
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
        }
    }

    function closeAddressModal() {
        if (modal) {
            modal.hidden = true;
            document.body.style.overflow = '';
        }
    }

    if (changeButton) {
        changeButton.addEventListener('click', openAddressModal);
    }

    if (closeOverlay) {
        closeOverlay.addEventListener('click', closeAddressModal);
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeAddressModal);
    }

    if (cancelButton) {
        cancelButton.addEventListener('click', closeAddressModal);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAddressModal();
        }
    });

    // Add new address
    if (addButton && addPanel) {
        addButton.addEventListener('click', function () {
            addPanel.hidden = false;
            addButton.hidden = true;
            closeAddressModal();

            addPanel.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });
    }

    if (cancelNewAddress && addPanel && addButton) {
        cancelNewAddress.addEventListener('click', function () {
            addPanel.hidden = true;
            addButton.hidden = false;

            const form = document.getElementById('newAddressForm');

            if (form) {
                form.reset();
            }
        });
    }

});
</script>
<?php include '../footer.php'; ?>