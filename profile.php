<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];


$sql = "SELECT id,name,email,phone,alternative_phone_no,house_no,address1,
        address2,locality,landmark,town,district,city,state,pincode,
        address_type,pan_number,gst_number,profile_image,company_name,personal_address,company_documents,details_accepted,
        created_at FROM users WHERE id = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$profileImage = !empty($user['profile_image'])
    ? $user['profile_image']
    : 'assets/images/default-profile.png';

if (empty($_SESSION['address_csrf_token'])) {
    $_SESSION['address_csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array(($_POST['address_action'] ?? ''), ['add_address', 'update_address'], true)) {
    $action = (string) $_POST['address_action'];
    $postedToken = (string)($_POST['address_csrf_token'] ?? '');

    if (!hash_equals($_SESSION['address_csrf_token'], $postedToken)) {
        $_SESSION['profile_message'] = 'Security check failed. Please refresh the page and try again.';
        $_SESSION['profile_message_type'] = 'error';
        $_SESSION['open_address_form'] = true;
        header('Location: profile.php#manage-addresses');
        exit;
    }

    $addressId = (int)($_POST['address_id'] ?? 0);
    $addressName = trim((string)($_POST['address_name'] ?? ''));
    $addressPhone = trim((string)($_POST['address_phone'] ?? ''));
    $addressPincode = trim((string)($_POST['address_pincode'] ?? ''));
    $addressText = trim((string)($_POST['address_text'] ?? ''));
    $addressLandmark = trim((string)($_POST['address_landmark'] ?? ''));
    $addressCity = trim((string)($_POST['address_city'] ?? ''));
    $addressState = trim((string)($_POST['address_state'] ?? ''));

    $errors = [];
    if ($addressName === '' || strlen($addressName) > 150) {
        $errors[] = 'Please enter a name (maximum 150 characters).';
    }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $addressPhone)) {
        $errors[] = 'Please enter a valid phone number.';
    }
    if (!preg_match('/^[0-9]{6}$/', $addressPincode)) {
        $errors[] = 'Please enter a valid 6-digit pincode.';
    }
    if ($addressText === '') {
        $errors[] = 'Please enter the complete address.';
    }
    if (strlen($addressText) > 60000) {
        $errors[] = 'The address is too long.';
    }
    if (strlen($addressLandmark) > 255) {
        $errors[] = 'Landmark must be 255 characters or fewer.';
    }
    if ($addressCity === '' || strlen($addressCity) > 100) {
        $errors[] = 'Please enter a city (maximum 100 characters).';
    }
    if ($addressState === '' || strlen($addressState) > 100) {
        $errors[] = 'Please enter a state (maximum 100 characters).';
    }

    // An update must target an address belonging to this logged-in user.
    if ($action === 'update_address') {
        if ($addressId <= 0) {
            $errors[] = 'Invalid address selected for editing.';
        } else {
            $ownerSql = 'SELECT id FROM order_addresses WHERE id = ? AND user_id = ? LIMIT 1';
            $ownerStmt = mysqli_prepare($conn, $ownerSql);
            if (!$ownerStmt) {
                $errors[] = 'Unable to verify address ownership. Please try again.';
            } else {
                mysqli_stmt_bind_param($ownerStmt, 'ii', $addressId, $userId);
                mysqli_stmt_execute($ownerStmt);
                $ownerResult = mysqli_stmt_get_result($ownerStmt);
                $ownedAddress = mysqli_fetch_assoc($ownerResult);
                mysqli_stmt_close($ownerStmt);
                if (!$ownedAddress) {
                    $errors[] = 'Address not found or you do not have permission to edit it.';
                }
            }
        }
    }

    if ($errors) {
        $_SESSION['profile_message'] = implode(' ', $errors);
        $_SESSION['profile_message_type'] = 'error';
        $_SESSION['open_address_form'] = true;
        if ($action === 'update_address' && $addressId > 0) {
            $_SESSION['edit_address_id'] = $addressId;
        }
        header('Location: profile.php#manage-addresses');
        exit;
    }

    $landmarkValue = ($addressLandmark === '') ? null : $addressLandmark;

    if ($action === 'update_address') {
        $updateSql = 'UPDATE order_addresses
                      SET name = ?, phone = ?, pincode = ?, address = ?, landmark = ?, city = ?, state = ?
                      WHERE id = ? AND user_id = ?';
        $updateStmt = mysqli_prepare($conn, $updateSql);
        if (!$updateStmt) {
            $_SESSION['profile_message'] = 'Could not prepare the address update. Please try again.';
            $_SESSION['profile_message_type'] = 'error';
        } else {
            mysqli_stmt_bind_param($updateStmt,'sssssssii',$addressName,
                $addressPhone,$addressPincode,$addressText,$landmarkValue,
                $addressCity,$addressState,$addressId,$userId);
            if (mysqli_stmt_execute($updateStmt) && mysqli_stmt_affected_rows($updateStmt) >= 0) {
                $_SESSION['profile_message'] = 'Address updated successfully.';
                $_SESSION['profile_message_type'] = 'success';
            } else {
                $_SESSION['profile_message'] = 'Address could not be updated. Please try again.';
                $_SESSION['profile_message_type'] = 'error';
            }
            mysqli_stmt_close($updateStmt);
        }
        unset($_SESSION['open_address_form'], $_SESSION['edit_address_id']);
        header('Location: profile.php#manage-addresses');
        exit;
    }

    // First saved address becomes the default automatically; later addresses do not
    // change the user's existing default address.
    $countSql = 'SELECT COUNT(*) AS total FROM order_addresses WHERE user_id = ?';
    $countStmt = mysqli_prepare($conn, $countSql);
    if (!$countStmt) {
        $_SESSION['profile_message'] = 'Could not check existing addresses. Please try again.';
        $_SESSION['profile_message_type'] = 'error';
        $_SESSION['open_address_form'] = true;
        header('Location: profile.php#manage-addresses');
        exit;
    }
    mysqli_stmt_bind_param($countStmt, 'i', $userId);
    mysqli_stmt_execute($countStmt);
    $countResult = mysqli_stmt_get_result($countStmt);
    $countRow = mysqli_fetch_assoc($countResult);
    mysqli_stmt_close($countStmt);
    $isDefault = ((int)($countRow['total'] ?? 0) === 0) ? 1 : 0;

    $currentSessionId = session_id();
    $insertSql = 'INSERT INTO order_addresses
        (user_id, session_id, name, phone, pincode, address, landmark, city, state, is_default)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $insertStmt = mysqli_prepare($conn, $insertSql);

    if (!$insertStmt) {
        $_SESSION['profile_message'] = 'Could not prepare the address. Please try again.';
        $_SESSION['profile_message_type'] = 'error';
        $_SESSION['open_address_form'] = true;
        header('Location: profile.php#manage-addresses');
        exit;
    }

    mysqli_stmt_bind_param($insertStmt,'issssssssi',$userId,$currentSessionId,
        $addressName,$addressPhone,$addressPincode,$addressText,$landmarkValue,
        $addressCity,$addressState,$isDefault);

    if (mysqli_stmt_execute($insertStmt)) {
        $_SESSION['profile_message'] = 'Address added successfully.';
        $_SESSION['profile_message_type'] = 'success';
    } else {
        $_SESSION['profile_message'] = 'Address could not be saved. Please try again.';
        $_SESSION['profile_message_type'] = 'error';
    }
    mysqli_stmt_close($insertStmt);
    unset($_SESSION['open_address_form'], $_SESSION['edit_address_id']);
    header('Location: profile.php#manage-addresses');
    exit;
}

// Load an address for editing only when it belongs to the current user.
$editingAddress = null;
$requestedEditId = (int)($_GET['edit_address'] ?? ($_SESSION['edit_address_id'] ?? 0));
if ($requestedEditId > 0) {
    $editSql = 'SELECT id, name, phone, pincode, address, landmark, city, state
                FROM order_addresses WHERE id = ? AND user_id = ? LIMIT 1';
    $editStmt = mysqli_prepare($conn, $editSql);
    if ($editStmt) {
        mysqli_stmt_bind_param($editStmt, 'ii', $requestedEditId, $userId);
        mysqli_stmt_execute($editStmt);
        $editResult = mysqli_stmt_get_result($editStmt);
        $editingAddress = mysqli_fetch_assoc($editResult) ?: null;
        mysqli_stmt_close($editStmt);
    }
    if (!$editingAddress && isset($_GET['edit_address'])) {
        $_SESSION['profile_message'] = 'Address not found or you do not have permission to edit it.';
        $_SESSION['profile_message_type'] = 'error';
    }
}

// Fetch only saved addresses that belong to the logged-in account.
$addresses = [];
$addressListSql = 'SELECT id, name, phone, pincode, address, landmark, city, state, is_default
                   FROM order_addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC';
$addressListStmt = mysqli_prepare($conn, $addressListSql);
if ($addressListStmt) {
    mysqli_stmt_bind_param($addressListStmt, 'i', $userId);
    mysqli_stmt_execute($addressListStmt);
    $addressListResult = mysqli_stmt_get_result($addressListStmt);
    while ($addressRow = mysqli_fetch_assoc($addressListResult)) {
        $addresses[] = $addressRow;
    }
    mysqli_stmt_close($addressListStmt);
}

$message = $_SESSION['profile_message'] ?? '';
$messageType = $_SESSION['profile_message_type'] ?? '';
$openAddressForm = !empty($_SESSION['open_address_form']) || !empty($editingAddress);
unset($_SESSION['open_address_form'], $_SESSION['edit_address_id']);
unset($_SESSION['profile_message']);
unset($_SESSION['profile_message_type']);

// Include the site header only after POST handling, so redirects work correctly.
include_once 'header.php';

?>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #172033;
        }

        .profile-wrapper {
            max-width: 1200px;
            margin: 70px auto;
            padding: 0 20px;
        }

        .profile-header {
            margin-bottom: 25px;
        }

        .profile-header h1 {
            margin: 0 0 7px;
            font-size: 30px;
            font-weight: 700;
        }

        .profile-header p {
            margin: 0;
            color: #6b7280;
        }

        .profile-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
            overflow: hidden;
        }

        .profile-top {
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 25px;
            border-bottom: 1px solid #edf0f5;
        }

        .profile-image-wrapper {
            position: relative;
            width: 105px;
            height: 105px;
            flex-shrink: 0;
        }

        .profile-image {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 3px 15px rgba(0,0,0,.15);
        }

        .image-upload-label {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #e52323;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid #fff;
        }

        .profile-user-info h2 {
            margin: 0 0 7px;
            font-size: 24px;
        }

        .profile-user-info p {
            margin: 4px 0;
            color: #6b7280;
        }

        .profile-form {
            padding: 30px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0 22px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
        }

        .section-title i {
            color: #e52323;
        }

        .section-title h3 {
            margin: 0;
            font-size: 19px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        .form-group label span {
            color: #e52323;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #d9dee8;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            transition: .2s;
            background: #fff;
        }

        textarea.form-control {
            height: 90px;
            padding-top: 12px;
            resize: vertical;
        }

        .form-control:focus {
            border-color: #e52323;
            box-shadow: 0 0 0 3px rgba(229,35,35,.08);
        }

        .readonly {
            background: #f3f4f6;
            cursor: not-allowed;
        }

        .acceptance-box {
            margin-top: 28px;
            padding: 18px;
            background: #fff7f7;
            border: 1px solid #ffd7d7;
            border-radius: 10px;
        }

        .acceptance-label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
            line-height: 1.6;
        }

        .acceptance-label input {
            margin-top: 4px;
            width: 17px;
            height: 17px;
            accent-color: #e52323;
        }

        .form-actions {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn {
            border: none;
            padding: 13px 25px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #e52323;
            color: #fff;
        }

        .btn-primary:hover {
            background: #c91818;
        }

        .btn-secondary {
            background: #eef0f4;
            color: #374151;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-success {
            background: #ecfdf3;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .profile-image-input {
            display: none;
        }

        .image-note {
            margin-top: 7px;
            font-size: 12px;
            color: #6b7280;
        }

        .saved-address-section {
            margin-top: 28px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
            overflow: hidden;
        }
        .saved-address-heading {
            padding: 22px 26px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }
        .add-address-trigger {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 22px 26px;
            border: 0;
            border-bottom: 1px solid #e5e7eb;
            background: #fff;
            color: #2874f0;
            text-align: left;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .add-address-trigger:hover { background: #f8fbff; }
        .add-address-form-wrap { padding: 24px 26px; background: #fbfcff; border-bottom: 1px solid #e5e7eb; }
        .address-list { padding: 0 26px; }
        .saved-address-card { padding: 22px 0; border-bottom: 1px solid #e5e7eb; }
        .saved-address-card:last-child { border-bottom: 0; }
        .address-type-label { display: inline-block; background: #f1f3f6; color: #596273; padding: 5px 9px; border-radius: 3px; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; }
        .address-default-label { display: inline-block; margin-left: 8px; color: #18794e; background: #e8f7ef; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .saved-address-card h4 { margin: 0 0 10px; font-size: 16px; }
        .saved-address-card p { margin: 5px 0; color: #374151; line-height: 1.55; }
        .empty-address-state { padding: 28px 26px; color: #6b7280; }
        .address-form-actions { display: flex; gap: 10px; justify-content: flex-start; margin-top: 20px; }
        .address-form-actions .btn { min-width: 130px; justify-content: center; }
        .btn-outline { background: #fff; border: 1px solid #d1d5db; color: #374151; }
        @media (max-width: 768px) {
            .saved-address-heading, .add-address-trigger, .add-address-form-wrap { padding-left: 18px; padding-right: 18px; }
            .address-list { padding-left: 18px; padding-right: 18px; }
            .address-form-actions { flex-direction: column; }
        }

        @media (max-width: 768px) {

            .profile-wrapper {
                margin: 20px auto;
                padding: 0 12px;
            }

            .profile-top {
                padding: 22px;
            }

            .profile-form {
                padding: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

        }


.document-preview-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.document-preview {
    width: 75px;
    height: 75px;
    position: relative;
    padding: 4px;
    border: 1px solid #ddd;
    border-radius: 7px;
    background: #fff;
}

.document-thumbnail,
.pdf-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 4px;
}

.pdf-preview {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff1f2;
    color: #dc2626;
    font-weight: bold;
    font-size: 16px;
}

.remove-document {
    position: absolute;
    top: -7px;
    right: -7px;
    z-index: 2;
    width: 21px;
    height: 21px;
    padding: 0;
    border: none;
    border-radius: 50%;
    background: #dc2626;
    color: white;
    font-size: 17px;
    line-height: 20px;
    cursor: pointer;
}

.remove-document:hover {
    background: #991b1b;
}
    </style>
    

<body>

<div class="profile-wrapper">

    <div class="profile-header">
        <h1>My Profile</h1>
        <p>Manage your personal information and delivery details.</p>
    </div>

    <?php if (!empty($message)): ?>

        <div class="alert <?= $messageType === 'success'
            ? 'alert-success'
            : 'alert-error' ?>">

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <div class="profile-card">

        <!-- PROFILE HEADER -->

        <div class="profile-top">

            <div class="profile-image-wrapper">

                <img src="<?= htmlspecialchars($profileImage) ?>"
                    class="profile-image"
                    id="profilePreview"
                    alt="Profile Image">

                <label for="profile_image"
                    class="image-upload-label">
                    <i class="fa-solid fa-camera"></i>
                </label>

            </div>

            <div class="profile-user-info">

                <h2><?= htmlspecialchars($user['name']) ?></h2>

                <p>
                    <i class="fa-solid fa-envelope"></i>
                    <?= htmlspecialchars($user['email']) ?>
                </p>

                <p>
                    Member since:
                    <?= date('d M Y', strtotime($user['created_at'])) ?>
                </p>

            </div>

        </div>


        <!-- FORM -->

        <form action="update-profile.php" method="POST"
            enctype="multipart/form-data" class="profile-form">

            <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">


            <!-- PERSONAL DETAILS -->

            <div class="section-title">

                <i class="fa-solid fa-user"></i>

                <h3>Personal Details</h3>

            </div>


            <div class="form-grid">

                <div class="form-group">

                    <label>Name</label>

                    <input type="text" class="form-control readonly"
                        value="<?= htmlspecialchars($user['name']) ?>"
                        readonly>

                </div>


                <div class="form-group">

                    <label>Email</label>

                    <input type="email" class="form-control readonly"
                        value="<?= htmlspecialchars($user['email']) ?>"
                        readonly>

                </div>


                <div class="form-group">

                    <label>
                        Mobile Number <span>*</span>
                    </label>

                    <input type="text"
                        name="phone"
                        class="form-control"
                        maxlength="15"
                        value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                        required>

                </div>


                <div class="form-group">

                    <label>Alternative Phone Number</label>

                    <input type="text"
                        name="alternative_phone_no"
                        class="form-control"
                        maxlength="15"
                        value="<?= htmlspecialchars($user['alternative_phone_no'] ?? '') ?>">

                </div>

            </div>


            <!-- ADDRESS -->

            <div class="section-title">

                <i class="fa-solid fa-location-dot"></i>
                <h3>Address Details</h3>

            </div>


            <div class="form-grid">

                <div class="form-group">

                    <label>House No.</label>

                    <input type="text" name="house_no" class="form-control"
                    value="<?= htmlspecialchars($user['house_no'] ?? '') ?>">

                </div>


                <div class="form-group">

                    <label>Locality</label>

                    <input type="text" name="locality"
                        class="form-control"
                      value="<?= htmlspecialchars($user['locality'] ?? '') ?>">

                </div>


                <div class="form-group full">

                    <label>
                        Address 1 <span>*</span>
                    </label>

                    <textarea name="address1" class="form-control"
                        required
                    ><?= htmlspecialchars($user['address1'] ?? '') ?></textarea>

                </div>


                <div class="form-group full">

                    <label>Address 2</label>

                    <textarea name="address2"
                        class="form-control"
                    ><?= htmlspecialchars($user['address2'] ?? '') ?></textarea>

                </div>
                
                <div class="form-group">
                    <label>Company Name</label>
                    <input type="text"
                        name="company_name"
                        class="form-control"
                        value="<?= htmlspecialchars($user['company_name'] ?? '') ?>"
                        >
                </div>
                
                <div class="form-group">
                    <label>Personal Address/Billing Address</label>
                    <textarea name="personal_address"
                        class="form-control"
                        ><?= htmlspecialchars($user['personal_address'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Company GST Number</label>
                    <input type="text"
                        name="gst_number"
                        class="form-control"
                        maxlength="15"
                        value="<?= htmlspecialchars($user['gst_number'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Company PAN Number</label>
                    <input type="text"
                        name="pan_number"
                        class="form-control"
                        maxlength="10"
                        value="<?= htmlspecialchars($user['pan_number'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Upload Company Documents (Image/PDF)</label>
                    <input type="file"
                        name="company_documents[]"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.pdf"
                        multiple>
                    <small class="" style="color:red;">
                        Upload up to 5 files per submission. Maximum 5 MB per file.Allowed: JPG, PNG, WEBP, PDF.
                    </small>
                </div>
                
                <?php
                    $companyDocuments = json_decode($user['company_documents'] ?? '[]',true);
                    
                    if (!is_array($companyDocuments)) {
                        $companyDocuments = [];
                    }
                ?>
                
                <?php if (!empty($companyDocuments)): ?>
                    <div class="form-group mt-3">
                        <label class="form-label fw-bold">Uploaded Documents</label>
                
                        <div class="document-preview-container">
                            <?php foreach ($companyDocuments as $index => $document): ?>
                                <?php
                                    $extension = strtolower(pathinfo($document, PATHINFO_EXTENSION));
                                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp']);
                                ?>
                
                                <div class="document-preview"
                                     data-document="<?= htmlspecialchars($document, ENT_QUOTES, 'UTF-8') ?>">
                
                                    <button type="button"
                                            class="remove-document"
                                            aria-label="Remove document"
                                            onclick="removeDocument(this)">
                                        &times;
                                    </button>
                
                                    <a href="<?= htmlspecialchars($document, ENT_QUOTES, 'UTF-8') ?>"
                                       target="_blank" rel="noopener">
                
                                        <?php if ($isImage): ?>
                                            <img src="<?= htmlspecialchars($document, ENT_QUOTES, 'UTF-8') ?>"
                                                 alt="Uploaded document"
                                                 class="document-thumbnail">
                                        <?php else: ?>
                                            <div class="pdf-preview">PDF</div>
                                        <?php endif; ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                
                        <input type="hidden" name="removed_company_documents" id="removedCompanyDocuments" value="[]">
                    </div>
                <?php endif; ?>

                <div class="form-group">

                    <label>Landmark</label>

                    <input type="text" name="landmark" class="form-control"
                       value="<?= htmlspecialchars($user['landmark'] ?? '') ?>">

                </div>


                <div class="form-group">

                    <label>Town</label>

                    <input type="text"
                        name="town"
                        class="form-control"
                        value="<?= htmlspecialchars($user['town'] ?? '') ?>">

                </div>


                <div class="form-group">

                    <label>District</label>

                    <input type="text" name="district" class="form-control"
                       value="<?= htmlspecialchars($user['district'] ?? '') ?>">

                </div>
                
                <div class="form-group">

                    <label>Pincode <span>*</span></label>

                    <input type="text"
                        name="pincode"
                        class="form-control"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        value="<?= htmlspecialchars($user['pincode'] ?? '') ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>City <span>*</span></label>

                    <input type="text" name="city" class="form-control"
                        value="<?= htmlspecialchars($user['city'] ?? '') ?>"
                        required>

                </div>


                <div class="form-group">

                    <label>State <span>*</span></label>

                    <input type="text"
                        name="state"
                        class="form-control"
                        value="<?= htmlspecialchars($user['state'] ?? '') ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Address Type</label>

                    <select name="address_type" class="form-control">

                        <option value="">Select Address Type</option>
                        <option value="Home"
                            <?= ($user['address_type'] ?? '') === 'Home'
                                ? 'selected'
                                : '' ?>>
                            Home
                        </option>

                        <option value="Work"
                            <?= ($user['address_type'] ?? '') === 'Work'
                                ? 'selected'
                                : '' ?>>
                            Work
                        </option>

                    </select>

                </div>

            </div>


            <!-- TAX DETAILS -->

            <div class="section-title">

                <i class="fa-solid fa-file-invoice"></i>

                <h3>Tax Details</h3>

            </div>


            <div class="form-grid">

                <div class="form-group">

                    <label>PAN Number</label>

                    <input type="text"
                        name="pan_number"
                        class="form-control"
                        maxlength="10"
                        style="text-transform:uppercase;"
                        value="<?= htmlspecialchars($user['pan_number'] ?? '') ?>">

                </div>


                <div class="form-group">

                    <label>GST Number</label>

                    <input type="text"
                        name="gst_number"
                        class="form-control"
                        maxlength="15"
                        style="text-transform:uppercase;"
                        value="<?= htmlspecialchars($user['gst_number'] ?? '') ?>">

                </div>

            </div>


            <!-- PROFILE IMAGE -->

            <div class="section-title">

                <i class="fa-solid fa-image"></i>

                <h3>Profile Image</h3>

            </div>


            <div class="form-group">

                <label>Upload Profile Image</label>

                <input type="file"
                    name="profile_image"
                    id="profile_image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp">

                <div class="image-note">
                    JPG, PNG or WEBP. Maximum size 2 MB.
                </div>

            </div>


            <!-- ACCEPTANCE -->

            <div class="acceptance-box">

                <label class="acceptance-label">

                    <input type="checkbox"
                        name="details_accepted"
                        value="1"
                        required
                        <?= !empty($user['details_accepted'])
                            ? 'checked'
                            : '' ?>>

                    <span>
                        I confirm that all the information provided above
                        is correct and belongs to me. I accept responsibility
                        for the accuracy of these details.
                    </span>

                </label>

            </div>


            <!-- BUTTONS -->

            <div class="form-actions">

                <a href="index.php"
                    class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </a>

                <button type="submit"
                    class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Profile
                </button>

            </div>

        </form>

    </div>

    <!-- MANAGE ADDRESSES: add and edit while preserving the existing profile form. -->
    <section class="saved-address-section" id="manage-addresses">
        <h2 class="saved-address-heading">Manage Addresses</h2>

        <button type="button" class="add-address-trigger" id="showAddAddressForm" aria-expanded="false">
            <i class="fa-solid fa-plus"></i>
            ADD A NEW ADDRESS
        </button>

        <div class="add-address-form-wrap" id="addAddressFormWrap" hidden>
            <h3 style="margin:0 0 20px;font-size:18px;"><?= $editingAddress ? 'Edit Address' : 'Add a New Address' ?></h3>
            <form method="POST" action="profile.php#manage-addresses" id="addAddressForm">
                <input type="hidden" name="address_action" value="<?= $editingAddress ? 'update_address' : 'add_address' ?>">
                <?php if ($editingAddress): ?>
                    <input type="hidden" name="address_id" value="<?= (int)$editingAddress['id'] ?>">
                <?php endif; ?>
                <input type="hidden" name="address_csrf_token" value="<?= htmlspecialchars($_SESSION['address_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="address_name">Full Name <span>*</span></label>
                        <input type="text" id="address_name" name="address_name" class="form-control" maxlength="150" value="<?= htmlspecialchars($editingAddress['name'] ?? ($user['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="address_phone">Mobile Number <span>*</span></label>
                        <input type="text" id="address_phone" name="address_phone" class="form-control" maxlength="20" inputmode="tel" value="<?= htmlspecialchars($editingAddress['phone'] ?? ($user['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" pattern="[0-9+()\s-]{7,20}" required>
                    </div>
                    <div class="form-group full">
                        <label for="address_text">Complete Address <span>*</span></label>
                        <textarea id="address_text" name="address_text" class="form-control" maxlength="60000" placeholder="House no., building, street, area" required><?= htmlspecialchars($editingAddress['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="address_landmark">Landmark (Optional)</label>
                        <input type="text" id="address_landmark" name="address_landmark" class="form-control" maxlength="255" placeholder="Nearby landmark" value="<?= htmlspecialchars($editingAddress['landmark'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="address_pincode">Pincode</label>
                        <input type="text" id="address_pincode" name="address_pincode" class="form-control" placeholder="Enter pincode" value="<?= htmlspecialchars($editingAddress['pincode'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                     
                    <div class="form-group">
                        <label for="address_city">City <span>*</span></label>
                        <input type="text" id="address_city" name="address_city" class="form-control" maxlength="100" value="<?= htmlspecialchars($editingAddress['city'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="address_state">State <span>*</span></label>
                        <input type="text" id="address_state" name="address_state" class="form-control" maxlength="100" value="<?= htmlspecialchars($editingAddress['state'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    
                </div>

                <div class="address-form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> <?= $editingAddress ? 'Update Address' : 'Save Address' ?>
                    </button>
                    <button type="button" class="btn btn-outline" id="cancelAddAddress" data-editing="<?= $editingAddress ? '1' : '0' ?>">Cancel</button>
                </div>
                <p class="image-note">You can save multiple delivery addresses. Your first saved address is marked as the default automatically.</p>
            </form>
        </div>

        <div class="address-list">
            <?php if (empty($addresses)): ?>
                <div class="empty-address-state">No saved addresses yet. Click “ADD A NEW ADDRESS” to add your first delivery address.</div>
            <?php else: ?>
                <?php foreach ($addresses as $savedAddress): ?>
                    <article class="saved-address-card">
                        <span class="address-type-label">Delivery Address</span>
                        <?php if ((int)$savedAddress['is_default'] === 1): ?>
                            <span class="address-default-label">DEFAULT</span>
                        <?php endif; ?>
                        <h4>
                            <?= htmlspecialchars($savedAddress['name'], ENT_QUOTES, 'UTF-8') ?>
                            &nbsp;&nbsp; <?= htmlspecialchars($savedAddress['phone'], ENT_QUOTES, 'UTF-8') ?>
                        </h4>
                        <p><?= nl2br(htmlspecialchars($savedAddress['address'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php if (!empty($savedAddress['landmark'])): ?>
                            <p><?= htmlspecialchars($savedAddress['landmark'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                        <p>
                            <?= htmlspecialchars($savedAddress['city'], ENT_QUOTES, 'UTF-8') ?>,
                            <?= htmlspecialchars($savedAddress['state'], ENT_QUOTES, 'UTF-8') ?> -
                            <strong><?= htmlspecialchars($savedAddress['pincode'], ENT_QUOTES, 'UTF-8') ?></strong>
                        </p>
                        <div class="address-form-actions">
                            <a class="btn btn-outline" href="profile.php?edit_address=<?= (int)$savedAddress['id'] ?>#manage-addresses">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

</div>


<script>
document.getElementById('profile_image').addEventListener('change',
    function(event) {

        const file = event.target.files[0];
        if (!file) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePreview').src =
                e.target.result;
        };

        reader.readAsDataURL(file);

    }
);

const addAddressButton = document.getElementById('showAddAddressForm');
const addAddressWrap = document.getElementById('addAddressFormWrap');
const cancelAddressButton = document.getElementById('cancelAddAddress');

function setAddAddressVisibility(show) {
    addAddressWrap.hidden = !show;
    addAddressButton.setAttribute('aria-expanded', show ? 'true' : 'false');
    if (show) {
        document.getElementById('address_name').focus();
        addAddressWrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

addAddressButton.addEventListener('click', function () {
    setAddAddressVisibility(addAddressWrap.hidden);
});

cancelAddressButton.addEventListener('click', function () {
    if (cancelAddressButton.dataset.editing === '1') {
        // Leave edit mode completely so a later Add click creates a new address.
        window.location.href = 'profile.php#manage-addresses';
        return;
    }
    setAddAddressVisibility(false);
    document.getElementById('addAddressForm').reset();
});

// Re-open the add form automatically if validation or security checks reported an error.
<?php if ($openAddressForm): ?>
setAddAddressVisibility(true);
<?php endif; ?>

</script>
<script>
function removeDocument(button) {
    const preview = button.closest('.document-preview');
    const documentPath = preview.dataset.document;
    const hiddenInput = document.getElementById('removedCompanyDocuments');

    let removedDocuments = JSON.parse(hiddenInput.value || '[]');

    if (!removedDocuments.includes(documentPath)) {
        removedDocuments.push(documentPath);
    }

    hiddenInput.value = JSON.stringify(removedDocuments);
    preview.remove();
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';

            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 5000);
    });
});
</script>
</body>
</html>