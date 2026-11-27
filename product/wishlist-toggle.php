<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once "../db.php";

try {

    // -------------------------------------------------
    // CHECK LOGIN
    // -------------------------------------------------
    if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {

        echo json_encode([
            'status' => false,
            'login_required' => true,
            'message' => 'Please login first.'
        ]);

        exit;
    }

    $userId = (int)$_SESSION['user_id'];

    // -------------------------------------------------
    // GET PRODUCT ID
    // -------------------------------------------------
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

    // -------------------------------------------------
    // CHECK PRODUCT
    // -------------------------------------------------
    $sql = "SELECT id, name
        FROM products
        WHERE id = ?
        AND status = 1
        LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception(
            'Product query failed: ' . mysqli_error($conn)
        );
    }

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $productId
    );

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$product) {

        echo json_encode([
            'status' => false,
            'message' => 'Product not found.'
        ]);

        exit;
    }

    // -------------------------------------------------
    // CHECK IF ALREADY IN WISHLIST
    // -------------------------------------------------
    $sql = "SELECT id
        FROM wishlists
        WHERE user_id = ?
        AND product_id = ?
        LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception(
            'Wishlist check failed: ' . mysqli_error($conn)
        );
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $userId,
        $productId
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $wishlist = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);


    // -------------------------------------------------
    // REMOVE FROM WISHLIST
    // -------------------------------------------------
    if ($wishlist) {

        $sql = "
            DELETE FROM wishlists
            WHERE user_id = ?
            AND product_id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            throw new Exception(
                'Wishlist delete failed: ' . mysqli_error($conn)
            );
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $userId,
            $productId
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        echo json_encode([
            'status' => true,
            'wishlist' => false,
            'action' => 'removed',
            'product_id' => $productId,
            'message' => 'Removed from wishlist.'
        ]);

        exit;
    }


    // -------------------------------------------------
    // ADD TO WISHLIST
    // -------------------------------------------------
    $sql = "
        INSERT INTO wishlists
        (
            user_id,
            product_id
        )
        VALUES
        (
            ?,
            ?
        )
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception(
            'Wishlist insert failed: ' . mysqli_error($conn)
        );
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $userId,
        $productId
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);


    echo json_encode([
        'status' => true,
        'wishlist' => true,
        'action' => 'added',
        'product_id' => $productId,
        'message' => 'Added to wishlist.'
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