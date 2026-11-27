<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once '../db.php';

try {

    if (!isset($conn) || !($conn instanceof mysqli)) {

        echo json_encode([
            'status' => false,
            'message' => 'Database connection not available.'
        ]);

        exit;
    }


    if ( !isset($_SESSION['user_id']) ||
        (int)$_SESSION['user_id'] <= 0) {

        echo json_encode([
            'status' => false,
            'login_required' => true,
            'message' => 'Please login first.'
        ]);

        exit;
    }


    $userId = (int)$_SESSION['user_id'];


    $productId = isset($_POST['product_id'])
        ? (int)$_POST['product_id']
        : 0;


    if ($productId <= 0) {

        echo json_encode([
            'status' => false,
            'message' => 'Invalid product ID.'
        ]);

        exit;
    }


    $sql = "DELETE FROM wishlists
        WHERE user_id = ?
        AND product_id = ?
        LIMIT 1";


    $stmt = mysqli_prepare($conn, $sql);


    if (!$stmt) {
        throw new Exception(
            'Delete query prepare failed: ' .
            mysqli_error($conn)
        );
    }


    mysqli_stmt_bind_param($stmt,"ii",$userId,$productId);


    if (!mysqli_stmt_execute($stmt)) {

        throw new Exception(
            'Delete query failed: ' .
            mysqli_stmt_error($stmt)
        );
    }


    $affectedRows =mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affectedRows > 0) {

        echo json_encode([
            'status' => true,
            'deleted' => true,
            'product_id' => $productId,
            'message' => 'Product removed from wishlist.'
        ]);

        exit;
    }


    echo json_encode([
        'status' => false,
        'deleted' => false,
        'product_id' => $productId,
        'message' => 'Product was not found in your wishlist.'
    ]);

    exit;


} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage(),
        'error_type' => get_class($e)
    ]);

    exit;
}