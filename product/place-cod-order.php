<?php

session_start();

header('Content-Type: application/json');

require_once "../db.php";

try {

    // =====================================================
    // 1. CHECK LOGIN
    // =====================================================

    if (empty($_SESSION['user_id'])) {

        echo json_encode([
            'status' => false,
            'message' => 'Please login before placing the order.'
        ]);

        exit;
    }

    $user_id = (int) $_SESSION['user_id'];

    $session_id = session_id();


    // =====================================================
    // 2. CHECK CHECKOUT SESSION
    // =====================================================

    $checkoutSummary = $_SESSION['checkout_summary'] ?? null;

    if (!$checkoutSummary) {

        echo json_encode([
            'status' => false,
            'message' => 'Checkout session expired. Please go back and try again.'
        ]);

        exit;
    }


    // =====================================================
    // 3. GET AMOUNT
    // =====================================================

    $subtotal = (float) ($checkoutSummary['subtotal'] ?? 0);

    $gst = (float) ($checkoutSummary['gst'] ?? 0);

    $deliveryFee = (float) ($checkoutSummary['delivery_fee'] ?? 0);

    $grandTotal = (float) ($checkoutSummary['grand_total'] ?? 0);


    if ($grandTotal <= 0) {

        echo json_encode([
            'status' => false,
            'message' => 'Invalid order amount.'
        ]);

        exit;
    }


    // =====================================================
    // 4. GET CART PRODUCTS
    // =====================================================

    $sql = "
        SELECT
            c.id AS cart_id,
            c.product_id,
            c.quantity AS cart_quantity,
            p.name,
            p.price,
            p.image
        FROM cart c
        INNER JOIN products p
            ON p.id = c.product_id
        WHERE c.session_id = ?
        AND p.status = 1
        ORDER BY c.id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $session_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $cartProducts = [];

    while ($row = mysqli_fetch_assoc($result)) {

        $cartProducts[] = $row;
    }

    mysqli_stmt_close($stmt);


    if (empty($cartProducts)) {

        echo json_encode([
            'status' => false,
            'message' => 'Your cart is empty.'
        ]);

        exit;
    }


    // =====================================================
    // 5. GET ADDRESS
    // =====================================================

    $addressSql = "
        SELECT
            id,
            session_id,
            name,
            phone,
            pincode,
            address,
            landmark,
            city,
            state,
            latitude,
            longitude
        FROM order_addresses
        WHERE session_id = ?
        ORDER BY id DESC
        LIMIT 1
    ";

    $addressStmt = mysqli_prepare(
        $conn,
        $addressSql
    );

    if (!$addressStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $addressStmt,
        "s",
        $session_id
    );

    mysqli_stmt_execute($addressStmt);

    $addressResult = mysqli_stmt_get_result(
        $addressStmt
    );

    $address = mysqli_fetch_assoc(
        $addressResult
    );

    mysqli_stmt_close($addressStmt);


    // =====================================================
    // 6. ADDRESS REQUIRED
    // =====================================================

    if (!$address) {

        echo json_encode([
            'status' => false,
            'message' => 'Delivery address not found. Please enter your address again.'
        ]);

        exit;
    }


    // =====================================================
    // 7. CREATE ORDER NUMBER
    // =====================================================

    $orderNumber =
        'COD-' .
        date('YmdHis') .
        '-' .
        strtoupper(
            substr(
                md5(uniqid()),
                0,
                6
            )
        );


    // =====================================================
    // 8. START TRANSACTION
    // =====================================================

    mysqli_begin_transaction($conn);


    // =====================================================
    // 9. INSERT ORDER
    // =====================================================

    $orderSql = "
        INSERT INTO orders
        (
            user_id,
            order_number,
            total_amount,
            payment_status,
            razorpay_payment_id,
            razorpay_qr_id,
            paid_at,
            order_status,
            created_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            'pending',
            NULL,
            NULL,
            NULL,
            'pending',
            NOW()
        )
    ";

    $orderStmt = mysqli_prepare(
        $conn,
        $orderSql
    );

    if (!$orderStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $orderStmt,
        "isd",
        $user_id,
        $orderNumber,
        $grandTotal
    );

    if (!mysqli_stmt_execute($orderStmt)) {

        throw new Exception(
            mysqli_stmt_error($orderStmt)
        );
    }

    $order_id = mysqli_insert_id($conn);

    mysqli_stmt_close($orderStmt);


    // =====================================================
    // 10. INSERT ORDER ITEMS
    // =====================================================

    $itemSql = "
        INSERT INTO order_items
        (
            order_id,
            product_id,
            product_name,
            product_image,
            quantity,
            price,
            created_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW()
        )
    ";

    $itemStmt = mysqli_prepare($conn,$itemSql);

    if (!$itemStmt) {
        throw new Exception(mysqli_error($conn));
    }


    foreach ($cartProducts as $product) {

        $product_id =
            (int) $product['product_id'];

        $product_name =
            $product['name'];

        $product_image =
            $product['image'] ?? null;

        $quantity =
            max(
                1,
                (int) $product['cart_quantity']
            );

        $price =
            (float) $product['price'];


        mysqli_stmt_bind_param(
            $itemStmt,
            "iissid",
            $order_id,
            $product_id,
            $product_name,
            $product_image,
            $quantity,
            $price
        );


        if (!mysqli_stmt_execute($itemStmt)) {

            throw new Exception(
                mysqli_stmt_error($itemStmt)
            );
        }
    }


    mysqli_stmt_close($itemStmt);


    // =====================================================
    // 11. INSERT ORDER ADDRESS
    // =====================================================

    /*
     * IMPORTANT:
     * We keep the same session_id because your
     * order_addresses table is designed around session_id.
     */

    $addressInsertSql = "
        INSERT INTO order_addresses
        (
            session_id,
            name,
            phone,
            pincode,
            address,
            landmark,
            city,
            state,
            latitude,
            longitude,
            created_at,
            updated_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW(),
            NOW()
        )
    ";

    $addressInsertStmt = mysqli_prepare(
        $conn,
        $addressInsertSql
    );

    if (!$addressInsertStmt) {
        throw new Exception(mysqli_error($conn));
    }


    $name =
        $address['name'] ?? '';

    $phone =
        $address['phone'] ?? '';

    $pincode =
        $address['pincode'] ?? '';

    $addressText =
        $address['address'] ?? '';

    $landmark =
        $address['landmark'] ?? '';

    $city =
        $address['city'] ?? '';

    $state =
        $address['state'] ?? '';

    $latitude =
        $address['latitude'] ?? null;

    $longitude =
        $address['longitude'] ?? null;


    mysqli_stmt_bind_param(
        $addressInsertStmt,
        "ssssssssdd",
        $session_id,
        $name,
        $phone,
        $pincode,
        $addressText,
        $landmark,
        $city,
        $state,
        $latitude,
        $longitude
    );


    if (!mysqli_stmt_execute(
        $addressInsertStmt
    )) {

        throw new Exception(
            mysqli_stmt_error(
                $addressInsertStmt
            )
        );
    }


    mysqli_stmt_close(
        $addressInsertStmt
    );


    // =====================================================
    // 12. DELETE CART
    // =====================================================

    $deleteSql = "
        DELETE FROM cart
        WHERE session_id = ?
    ";

    $deleteStmt = mysqli_prepare(
        $conn,
        $deleteSql
    );

    if (!$deleteStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $deleteStmt,
        "s",
        $session_id
    );

    if (!mysqli_stmt_execute(
        $deleteStmt
    )) {

        throw new Exception(
            mysqli_stmt_error($deleteStmt)
        );
    }

    mysqli_stmt_close(
        $deleteStmt
    );


    // =====================================================
    // 13. COMMIT
    // =====================================================

    mysqli_commit($conn);


    // =====================================================
    // 14. CLEAR CHECKOUT SESSION
    // =====================================================

    unset(
        $_SESSION['checkout_summary']
    );

    unset(
        $_SESSION['cod_order']
    );


    // =====================================================
    // 15. SUCCESS
    // =====================================================

    echo json_encode([

        'status' => true,

        'message' =>
            'COD order placed successfully.',

        'order_id' =>
            $order_id,

        'order_number' =>
            $orderNumber,

        'amount' =>
            number_format(
                $grandTotal,
                2,
                '.',
                ''
            ),

        'payment_method' =>
            'COD',

        'payment_status' =>
            'pending',

        'order_status' =>
            'pending'

    ]);

    exit;


} catch (Throwable $e) {


    // =====================================================
    // ROLLBACK
    // =====================================================

    if (
        isset($conn) &&
        $conn instanceof mysqli
    ) {

        mysqli_rollback($conn);
    }


    http_response_code(500);


    echo json_encode([

        'status' => false,

        'message' =>
            $e->getMessage()

    ]);

    exit;
}