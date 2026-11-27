<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";

$product_id = isset($_POST['product_id'])
    ? intval($_POST['product_id'])
    : 0;


$quantity = isset($_POST['quantity'])
    ? intval($_POST['quantity'])
    : 1;

if ($product_id <= 0) {

    header("Location: products.php");
    exit;

}


if ($quantity <= 0) {
    $quantity = 1;
}


$sql = "SELECT id FROM products WHERE id = ? AND status = 1 LIMIT 1";


$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    die("Product check failed: "
        . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt,"i",$product_id);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result($stmt,$product_db_id);
$product_found = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$product_found) {
    header("Location: products.php");
    exit;

}


$session_id = session_id();

$sql = "SELECT id,quantity FROM cart
    WHERE session_id = ? AND product_id = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Cart check failed: "
        . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt,"si",$session_id,$product_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt,$cart_id,$cart_quantity);
$existing = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($existing) {

    $new_quantity =(int) $cart_quantity + $quantity;

    $sql = "UPDATE cart SET quantity = ?
        WHERE id = ? AND session_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {

        die("Cart update failed: "
            . mysqli_error($conn));
    }


    mysqli_stmt_bind_param(
        $stmt,
        "iis",
        $new_quantity,
        $cart_id,
        $session_id
    );


    if (!mysqli_stmt_execute($stmt)) {

        die("Cart update execute failed: "
            . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
}

else {

    $sql = "INSERT INTO cart (session_id,product_id,quantity)
        VALUES ( ?,?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {

        die("Cart insert failed: "
            . mysqli_error($conn));

    }


    mysqli_stmt_bind_param($stmt,"sii",$session_id,$product_id,$quantity);

    if (!mysqli_stmt_execute($stmt)) {
        die("Cart insert execute failed: "
            . mysqli_stmt_error($stmt));

    }


    mysqli_stmt_close($stmt);

}

header("Location: cart.php");
exit;

?>