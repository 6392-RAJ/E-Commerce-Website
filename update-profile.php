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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profile.php");
    exit;
}

$mobileNo = trim($_POST['phone'] ?? '');
$alternativePhoneNo =trim($_POST['alternative_phone_no'] ?? '');
$houseNo =trim($_POST['house_no'] ?? '');
$address1 =trim($_POST['address1'] ?? '');
$address2 =trim($_POST['address2'] ?? '');
$locality =trim($_POST['locality'] ?? '');
$landmark =trim($_POST['landmark'] ?? '');
$town =trim($_POST['town'] ?? '');
$district =trim($_POST['district'] ?? '');
$city =trim($_POST['city'] ?? '');
$state =trim($_POST['state'] ?? '');
$pincode =trim($_POST['pincode'] ?? '');
$addressType =trim($_POST['address_type'] ?? '');
$panNumber =strtoupper(trim($_POST['pan_number'] ?? ''));
$gstNumber =strtoupper(trim($_POST['gst_number'] ?? ''));
$detailsAccepted =isset($_POST['details_accepted']) ? 1 : 0;
$companyName = trim($_POST['company_name'] ?? '');
$personalAddress = trim($_POST['personal_address'] ?? '');

if ($mobileNo === '') {

    $_SESSION['profile_message'] =
        'Mobile number is required.';

    $_SESSION['profile_message_type'] =
        'error';

    header("Location: profile.php");
    exit;
}


if (!preg_match('/^[0-9+\-\s]{10,15}$/', $mobileNo)) {

    $_SESSION['profile_message'] =
        'Please enter a valid mobile number.';

    $_SESSION['profile_message_type'] =
        'error';

    header("Location: profile.php");
    exit;
}


if ($alternativePhoneNo !== '' && !preg_match('/^[0-9+\-\s]{10,15}$/', $alternativePhoneNo)) {

    $_SESSION['profile_message'] =
        'Please enter a valid alternative phone number.';

    $_SESSION['profile_message_type'] =
        'error';

    header("Location: profile.php");
    exit;
}


if ($pincode !== '' && !preg_match('/^[0-9]{6}$/', $pincode)) {

    $_SESSION['profile_message'] =
        'Pincode must contain exactly 6 digits.';

    $_SESSION['profile_message_type'] =
        'error';

    header("Location: profile.php");
    exit;
}


if ($addressType !== '' && !in_array($addressType, ['Home', 'Work'], true)) {

    $_SESSION['profile_message'] =
        'Invalid address type.';

    $_SESSION['profile_message_type'] =
        'error';

    header("Location: profile.php");
    exit;
}

if ($panNumber !== '' && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $panNumber)
) {

    $_SESSION['profile_message'] =
        'Please enter a valid PAN number.';

    $_SESSION['profile_message_type'] =
        'error';

    header("Location: profile.php");
    exit;
}


if ($gstNumber !== '' && !preg_match(
        '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
        $gstNumber)) {

    $_SESSION['profile_message'] ='Please enter a valid GST number.';

    $_SESSION['profile_message_type'] ='error';

    header("Location: profile.php");
    exit;
}


$currentImage = '';

$getImageSql = "SELECT profile_image,company_documents
    FROM users WHERE id = ? LIMIT 1";

$getImageStmt = mysqli_prepare($conn,$getImageSql);
mysqli_stmt_bind_param($getImageStmt,"i",$userId);
mysqli_stmt_execute($getImageStmt);

$getImageResult =mysqli_stmt_get_result($getImageStmt);
$currentUser =mysqli_fetch_assoc($getImageResult);

mysqli_stmt_close($getImageStmt);

if ($currentUser) {
    $currentImage =$currentUser['profile_image'] ?? '';
}

$existingDocuments = json_decode($currentUser['company_documents'] ?? '[]',
    true);

if (!is_array($existingDocuments)) {
    $existingDocuments = [];
}

// Read documents removed by clicking X
$removedDocuments = json_decode($_POST['removed_company_documents'] ?? '[]',
    true);

if (!is_array($removedDocuments)) {
    $removedDocuments = [];
}

// Remove selected documents from the saved list
$existingDocuments = array_values(array_diff($existingDocuments,
    array_intersect($removedDocuments, $existingDocuments)));

$companyDocuments = $existingDocuments;

$profileImage = $currentImage;

if (isset($_FILES['profile_image']) &&
    $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {

        $_SESSION['profile_message'] =
            'Unable to upload profile image.';

        $_SESSION['profile_message_type'] =
            'error';

        header("Location: profile.php");
        exit;
    }


    $maxFileSize = 2 * 1024 * 1024;

    if ($_FILES['profile_image']['size'] > $maxFileSize) {

        $_SESSION['profile_message'] =
            'Profile image must be less than 2 MB.';

        $_SESSION['profile_message_type'] =
            'error';

        header("Location: profile.php");
        exit;
    }


    $tmpName =$_FILES['profile_image']['tmp_name'];
    $imageInfo =getimagesize($tmpName);

    if ($imageInfo === false) {

        $_SESSION['profile_message'] =
            'Uploaded file is not a valid image.';

        $_SESSION['profile_message_type'] =
            'error';

        header("Location: profile.php");
        exit;
    }


    $allowedMimeTypes = ['image/jpeg',
        'image/png',
        'image/webp'];

    if (!in_array($imageInfo['mime'], $allowedMimeTypes, true)) {

        $_SESSION['profile_message'] =
            'Only JPG, PNG and WEBP images are allowed.';

        $_SESSION['profile_message_type'] =
            'error';

        header("Location: profile.php");
        exit;
    }

    $uploadDirectory =__DIR__ . '/uploads/profile/';

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory,0755,true);
    }

    $extension = 'jpg';

    if ($imageInfo['mime'] === 'image/png') {
        $extension = 'png';
    }

    if ($imageInfo['mime'] === 'image/webp') {
        $extension = 'webp';
    }


    $fileName =
        'profile_' .
        $userId .
        '_' .
        time() .
        '.' .
        $extension;

    $destination =$uploadDirectory .$fileName;


    if (!move_uploaded_file($tmpName,$destination)) {
        $_SESSION['profile_message'] ='Unable to save profile image.';
        $_SESSION['profile_message_type'] = 'error';
        header("Location: profile.php");
        exit;
    }


    $profileImage ='uploads/profile/' . $fileName;

    if (!empty($currentImage)) {

        $oldImage =
            __DIR__ . '/' . $currentImage;

        if (file_exists($oldImage) &&
            is_file($oldImage)) {

            unlink($oldImage);
        }
    }

}

$companyDocuments = $existingDocuments;

if (isset($_FILES['company_documents']) &&
    is_array($_FILES['company_documents']['name'])) {
    $files = $_FILES['company_documents'];
    $fileCount = count($files['name']);

    $uploadDirectory = __DIR__ . '/uploads/company_docs/';

    if ($fileCount > 5) {
        $_SESSION['profile_message'] =
            'You can upload a maximum of 5 documents.';
        $_SESSION['profile_message_type'] = 'error';
        header("Location: profile.php");
        exit;
    }

    if (!is_dir($uploadDirectory) &&
        !mkdir($uploadDirectory, 0755, true) &&
        !is_dir($uploadDirectory)) {
        $_SESSION['profile_message'] =
            'Unable to create document upload directory.';
        $_SESSION['profile_message_type'] = 'error';
        header("Location: profile.php");
        exit;
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    for ($i = 0; $i < $fileCount; $i++) {

        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            $_SESSION['profile_message'] =
                'A company document failed to upload.';
            $_SESSION['profile_message_type'] = 'error';
            header("Location: profile.php");
            exit;
        }

        if ($files['size'][$i] > 5 * 1024 * 1024) {
            $_SESSION['profile_message'] =
                'Each document must be 5 MB or smaller.';
            $_SESSION['profile_message_type'] = 'error';
            header("Location: profile.php");
            exit;
        }

        $tmpName = $files['tmp_name'][$i];
        $mimeType = $finfo->file($tmpName);

        if (!isset($allowedTypes[$mimeType])) {
            $_SESSION['profile_message'] =
                'Only JPG, PNG, WEBP and PDF files are allowed.';
            $_SESSION['profile_message_type'] = 'error';
            header("Location: profile.php");
            exit;
        }

        if (
            strpos($mimeType, 'image/') === 0 &&
            getimagesize($tmpName) === false
        ) {
            $_SESSION['profile_message'] =
                'Invalid image document.';
            $_SESSION['profile_message_type'] = 'error';
            header("Location: profile.php");
            exit;
        }

        $extension = $allowedTypes[$mimeType];

        $fileName = 'company_' . $userId . '_' .
                    bin2hex(random_bytes(16)) . '.' . $extension;

        if (!move_uploaded_file($tmpName,$uploadDirectory . $fileName)) {
            $_SESSION['profile_message'] =
                'Unable to save company document.';
            $_SESSION['profile_message_type'] = 'error';
            header("Location: profile.php");
            exit;
        }

        $companyDocuments[] =
            'uploads/company_docs/' . $fileName;
    }
}

$companyDocumentsJson = json_encode($companyDocuments);

if ($companyDocumentsJson === false) {
    $_SESSION['profile_message'] =
        'Unable to process company documents.';
    $_SESSION['profile_message_type'] = 'error';
    header("Location: profile.php");
    exit;
}

$sql = "UPDATE users SET
        phone = ?,
        alternative_phone_no = ?,
        house_no = ?,
        address1 = ?,
        address2 = ?,
        locality = ?,
        landmark = ?,
        town = ?,
        district = ?,
        city = ?,
        state = ?,
        pincode = ?,
        address_type = ?,
        pan_number = ?,
        gst_number = ?,
        profile_image = ?,
        company_name = ?,
        personal_address = ?,
        company_documents = ?,
        details_accepted = ?
    WHERE id = ?";

// echo $sql;
$stmt = mysqli_prepare($conn,$sql);

// print_r($stmt );
if (!$stmt) {
    $_SESSION['profile_message'] =
        'Unable to update profile.';
    $_SESSION['profile_message_type'] =
        'error';
    header("Location: profile.php");
    exit;
}



mysqli_stmt_bind_param($stmt,"sssssssssssssssssssii",$mobileNo,
    $alternativePhoneNo,$houseNo,$address1,$address2,$locality,$landmark,
    $town,$district,$city,$state,$pincode,$addressType,$panNumber,
    $gstNumber,$profileImage,$companyName,$personalAddress,
    $companyDocumentsJson,$detailsAccepted,$userId);
// print_r($data);

if (mysqli_stmt_execute($stmt)) {

    $_SESSION['profile_message'] ='Profile updated successfully.';
    $_SESSION['profile_message_type'] = 'success';

} else {

    $_SESSION['profile_message'] =
        'Unable to update profile. Please try again.';

    $_SESSION['profile_message_type'] =
        'error';
}


mysqli_stmt_close($stmt);
header("Location: profile.php");
exit;