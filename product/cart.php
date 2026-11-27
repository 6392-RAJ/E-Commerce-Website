<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    header("Location: https://bajajholographics.com/login.php");
    exit;
}

require_once "../db.php";

if (isset($_GET['remove'])) {

    $removeId = (int) $_GET['remove'];
    $session_id = session_id();

    if ($removeId > 0) {

        $stmt = mysqli_prepare($conn,"DELETE FROM cart WHERE id = ? AND session_id = ?");

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "is",
                $removeId,
                $session_id
            );

            if (!mysqli_stmt_execute($stmt)) {
                error_log("Cart delete error: " .
                    mysqli_stmt_error($stmt)
                );
            }

            mysqli_stmt_close($stmt);

        } else {
            error_log(
                "Cart delete prepare error: " .
                mysqli_error($conn)
            );
        }
    }

    header("Location: /product/cart.php", true, 303);
    exit;
}

include '../header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_update_cart'])) {
    header('Content-Type: application/json');

    $session_id = session_id();
    $cartId = isset($_POST['cart_id']) ? (int) $_POST['cart_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;

    if ($cartId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid cart item.']);
        exit;
    }

    if ($quantity < 1) {
        $quantity = 1;
    }

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?"
    );

    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
        exit;
    }

    mysqli_stmt_bind_param($stmt, "iis", $quantity, $cartId, $session_id);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo json_encode([
        'success' => $success,
        'quantity' => $quantity
    ]);
    exit;
}

/* Fallback normal update */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $session_id = session_id();

    if (!empty($_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $cartId => $quantity) {
            $cartId = (int) $cartId;
            $quantity = max(1, (int) $quantity);

            if ($cartId <= 0) {
                continue;
            }

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?"
            );

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "iis", $quantity, $cartId, $session_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }

    header("Location: cart.php");
    exit;
}



$session_id = session_id();
$cartProducts = [];
$cartTotal = 0;
$totalQuantity = 0;

$sql = "SELECT
            c.id AS cart_id,
            c.product_id,
            c.quantity AS cart_quantity,
            p.id,
            p.category_id,
            p.sub_category_id,
            p.sub_sub_category_id,
            p.name,
            p.slug,
            p.description,
            p.image,
            p.price,
            p.status,
            s.name AS gst_name,
            s.cgst,
            s.sgst,
            s.igst,
            cat.name AS category_name,
            sc.name AS sub_category_name,
            ssc.name AS sub_sub_category_name
        FROM cart c
        INNER JOIN products p ON p.id = c.product_id
        LEFT JOIN tax_slab_master s ON s.id = p.slab_id AND s.status = 1
        LEFT JOIN category cat ON cat.id = p.category_id
        LEFT JOIN sub_category sc ON sc.id = p.sub_category_id
        LEFT JOIN sub_sub_category ssc ON ssc.id = p.sub_sub_category_id
        WHERE c.session_id = ?
        AND p.status = 1
        ORDER BY c.id DESC";

$cartProducts = [];
$cartTotal = 0;
$cartGstTotal = 0;
$cartGrandTotal = 0;
$totalQuantity = 0;

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {

    mysqli_stmt_bind_param($stmt, "s", $session_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result) {

        while ($row = mysqli_fetch_assoc($result)) {

            $price = isset($row['price'])
                ? (float) $row['price']
                : 0;

            $quantity = isset($row['cart_quantity'])
                ? (int) $row['cart_quantity']
                : 1;

            $quantity = max(1, $quantity);


            // Product subtotal before GST
            $subtotal = $price * $quantity;


            // GST rate from tax_slab_master
            $gstRate = isset($row['igst'])
                ? (float) $row['igst']
                : 0;


            // GST amount
            $gstAmount = 0;

            if ($price > 0 && $gstRate > 0) {
                $gstAmount = ($subtotal * $gstRate) / 100;
            }


            // Total including GST
            $totalWithGst = $subtotal + $gstAmount;


            $row['cart_quantity'] = $quantity;
            $row['subtotal'] = $subtotal;

            $row['gst_rate'] = $gstRate;
            $row['gst_amount'] = $gstAmount;
            $row['total_with_gst'] = $totalWithGst;


            $cartProducts[] = $row;


            $cartTotal += $subtotal;
            $cartGstTotal += $gstAmount;
            $cartGrandTotal += $totalWithGst;

            $totalQuantity += $quantity;
        }
    }

    mysqli_stmt_close($stmt);

} else {

    die("Cart Query Error: " . mysqli_error($conn));
}
?>

<style>
.cart-page{background:#f8fafc;min-height:70vh}.cart-heading{font-size:34px;font-weight:900;color:#111827}.cart-heading span{color:#dc2626}.cart-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.04)}.cart-product{display:grid;grid-template-columns:100px minmax(0,1fr) 110px 150px 120px 45px;gap:18px;align-items:center;padding:20px;border-bottom:1px solid #e5e7eb}.cart-product:last-child{border-bottom:none}.cart-image{width:90px;height:90px;border-radius:12px;border:1px solid #e5e7eb;background:#f8fafc;overflow:hidden;display:block}.cart-image img{width:100%;height:100%;object-fit:cover}.cart-product-name{font-size:16px;font-weight:800;color:#111827;text-decoration:none}.cart-product-name:hover{color:#dc2626}.cart-category{margin-top:5px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#dc2626}.cart-price{font-size:15px;font-weight:800;color:#111827}.cart-quantity{display:flex;align-items:flex-start;gap:6px;flex-wrap:wrap}.cart-quantity input{width:65px;height:38px;border:1px solid #d1d5db;border-radius:8px;text-align:center;font-size:13px;font-weight:700;outline:none}.cart-quantity input:focus{border-color:#dc2626}.cart-subtotal{font-size:16px;font-weight:900;color:#dc2626}.cart-remove{width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:8px;color:#dc2626;background:#fff1f2;text-decoration:none;transition:.2s}.cart-remove:hover{color:#fff;background:#dc2626}.cart-summary{background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,.04)}.summary-title{font-size:20px;font-weight:900;color:#111827;margin-bottom:20px}.summary-row{display:flex;justify-content:space-between;align-items:center;padding:10px 0;color:#6b7280;font-size:14px}.summary-total{display:flex;justify-content:space-between;margin-top:15px;padding-top:18px;border-top:1px solid #e5e7eb;font-size:20px;font-weight:900;color:#111827}.summary-total span:last-child{color:#dc2626}.cart-btn{width:100%;min-height:46px;display:flex;align-items:center;justify-content:center;gap:8px;border-radius:9px;font-size:13px;font-weight:800;text-decoration:none;transition:.2s}.update-cart-btn{background:#fff;border:1px solid #d1d5db;color:#374151}.update-cart-btn:hover{border-color:#dc2626;color:#dc2626}.enquiry-cart-btn{margin-top:10px;background:linear-gradient(135deg,#dc2626,#b91c1c);border:none;color:#fff;box-shadow:0 4px 12px rgba(220,38,38,.2)}.enquiry-cart-btn:hover{background:linear-gradient(135deg,#b91c1c,#991b1b);color:#fff}.empty-cart{text-align:center;padding:70px 20px}.empty-cart-icon{width:80px;height:80px;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:#fff1f2;color:#dc2626}.empty-cart h2{font-size:25px;font-weight:900;color:#111827}.empty-cart p{margin-top:8px;color:#6b7280}.cart-saving{width:100%;font-size:10px;line-height:12px;color:#6b7280;min-height:12px}.cart-saving.saved{color:#16a34a}.cart-saving.error{color:#dc2626}.cart-quantity-input.saving{border-color:#9ca3af}.cart-quantity-input.saved{border-color:#16a34a}.cart-quantity-input.error{border-color:#dc2626}
@media(max-width:991px){.cart-product{grid-template-columns:90px minmax(0,1fr) 45px;gap:15px}.cart-price,.cart-quantity,.cart-subtotal{grid-column:2}}
@media(max-width:575px){.cart-heading{font-size:27px}.cart-product{grid-template-columns:75px minmax(0,1fr) 38px;padding:15px;gap:12px}.cart-image{width:70px;height:70px}.cart-product-name{font-size:14px}.cart-price,.cart-quantity,.cart-subtotal{grid-column:1/-1}}
</style>

<main class="cart-page mt-14 md:mt-16">

    <div class="w-full border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-sm">
                <a href="/" class="text-gray-500 hover:text-red-600">Home</a>
                <span class="material-symbols-outlined text-[18px] text-gray-400">chevron_right</span>
                <span class="font-semibold text-gray-900">Shopping Cart</span>
            </div>
        </div>
    </div>

<section class="py-10 sm:py-3">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-6">
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-red-600">
                Your Selection
            </span>

            <h1 class="cart-heading mt-2">
                Shopping <span>Cart</span>
            </h1>

            <p class="mt-2 text-gray-500">
                Review your selected products before checkout.
            </p>
        </div>


        <?php if (empty($cartProducts)) { ?>

            <!-- EMPTY CART -->

            <div class="cart-card">

                <div class="empty-cart">

                    <div class="empty-cart-icon">
                        <span class="material-symbols-outlined text-4xl">
                            shopping_cart
                        </span>
                    </div>

                    <h2>Your cart is empty</h2>

                    <p>
                        Add some products to your cart to continue.
                    </p>

                    <a href="/"
                       class="cart-btn enquiry-cart-btn mx-auto mt-6"
                       style="max-width:220px;">

                        <span class="material-symbols-outlined">
                            shopping_bag
                        </span>

                        Explore Products

                    </a>

                </div>

            </div>


        <?php } else { ?>


            <div class="row g-4">


                <!-- ==========================================
                     CART PRODUCTS
                =========================================== -->

                <div class="col-12 col-lg-8">

                    <div class="cart-card">


                        <?php foreach ($cartProducts as $item) { ?>


                            <?php

                            $price = isset($item['price'])
                                ? (float) $item['price']
                                : 0;

                            $quantity = isset($item['cart_quantity'])
                                ? (int) $item['cart_quantity']
                                : 1;

                            $subtotal = isset($item['subtotal'])
                                ? (float) $item['subtotal']
                                : 0;

                            $gstRate = isset($item['gst_rate'])
                                ? (float) $item['gst_rate']
                                : 0;

                            $gstAmount = isset($item['gst_amount'])
                                ? (float) $item['gst_amount']
                                : 0;

                            $totalWithGst = isset($item['total_with_gst'])
                                ? (float) $item['total_with_gst']
                                : $subtotal + $gstAmount;

                            ?>


                            <div class="cart-product"
                                 data-cart-id="<?= (int) $item['cart_id']; ?>">


                                <!-- PRODUCT IMAGE -->

                                <a href="single-product.php?slug=<?= urlencode($item['slug']); ?>"
                                   class="cart-image">

                                    <?php if (!empty($item['image'])) { ?>

                                        <img
                                            src="<?= BASE_URL; ?>products/<?= htmlspecialchars($item['image']); ?>"
                                            alt="<?= htmlspecialchars($item['name']); ?>">

                                    <?php } else { ?>

                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary">

                                            <span class="material-symbols-outlined">
                                                image
                                            </span>

                                        </div>

                                    <?php } ?>

                                </a>


                                <!-- PRODUCT NAME -->

                                <div>

                                    <a href="single-product.php?slug=<?= urlencode($item['slug']); ?>"
                                       class="cart-product-name">

                                        <?= htmlspecialchars($item['name']); ?>

                                    </a>


                                    <?php if (!empty($item['sub_sub_category_name'])) { ?>

                                        <div class="cart-category">

                                            <?= htmlspecialchars(
                                                $item['sub_sub_category_name']
                                            ); ?>

                                        </div>

                                    <?php } ?>

                                </div>


                                <!-- ==========================================
                                     PRICE + GST
                                =========================================== -->

                                <div class="cart-price">

                                    <?php if ($price > 0) { ?>

                                        <div>
                                            ₹<?= number_format($price, 2); ?>
                                        </div>


                                        <?php if ($gstRate > 0) { ?>

                                            <div class="text-xs text-gray-500 mt-1">

                                                GST
                                                <?= number_format($gstRate, 2); ?>%

                                            </div>

                                        <?php } ?>


                                    <?php } else { ?>

                                        <span>
                                            Price on enquiry
                                        </span>

                                    <?php } ?>

                                </div>


                                <!-- ==========================================
                                     QUANTITY
                                =========================================== -->

                                <div class="cart-quantity">

                                    <input
                                        type="number"
                                        class="cart-quantity-input"
                                        value="<?= $quantity; ?>"
                                        min="1"
                                        step="1"

                                        data-cart-id="<?= (int) $item['cart_id']; ?>"

                                        data-price="<?= $price; ?>"

                                        data-gst="<?= $gstRate; ?>"
                                    >


                                    <div
                                        class="cart-saving"
                                        aria-live="polite">
                                    </div>

                                </div>


                                <!-- ==========================================
                                     PRODUCT SUBTOTAL + GST + TOTAL
                                =========================================== -->

                                <div class="cart-subtotal">


                                    <?php if ($price > 0) { ?>


                                        <!-- Subtotal -->

                                        <div>
                                            ₹<span class="subtotal-value">
                                                <?= number_format($subtotal, 2); ?>
                                            </span>
                                        </div>


                                        <!-- GST -->

                                        <?php if ($gstAmount > 0) { ?>

                                            <div class="text-xs text-gray-500 mt-1">

                                                GST
                                                <?= number_format($gstRate, 2); ?>%
                                                :
                                                ₹<?= number_format($gstAmount, 2); ?>

                                            </div>

                                        <?php } ?>


                                        <!-- Total -->

                                        <div class="text-sm font-bold text-gray-800 mt-1">

                                            Total:
                                            ₹<?= number_format($totalWithGst, 2); ?>

                                        </div>


                                    <?php } else { ?>

                                        Enquiry

                                    <?php } ?>


                                </div>


                                <!-- REMOVE -->

                                <a href="cart.php?remove=<?= (int) $item['cart_id']; ?>"
                                    class="cart-remove"
                                    title="Remove product">

                                    <span class="material-symbols-outlined text-[20px]">
                                        delete
                                    </span>

                                </a>


                            </div>


                        <?php } ?>


                    </div>

                </div>



                <!-- ==========================================
                     CART SUMMARY
                =========================================== -->

                <div class="col-12 col-lg-4">

                    <div class="cart-summary">


                        <div class="summary-title">
                            Cart Summary
                        </div>


                        <!-- PRODUCTS -->

                        <div class="summary-row">

                            <span>
                                Products
                            </span>

                            <strong>
                                <?= count($cartProducts); ?>
                            </strong>

                        </div>


                        <!-- QUANTITY -->

                        <div class="summary-row">

                            <span>
                                Quantity
                            </span>

                            <strong id="cartTotalQuantity">
                                <?= $totalQuantity; ?>
                            </strong>

                        </div>


                        <!-- SUBTOTAL -->

                        <div class="summary-row">

                            <span>
                                Subtotal
                            </span>

                            <strong id="cartSubtotalAmount">

                                <?php if ($cartTotal > 0) { ?>

                                    ₹<?= number_format($cartTotal, 2); ?>

                                <?php } else { ?>

                                    Enquiry

                                <?php } ?>

                            </strong>

                        </div>


                        <!-- GST -->

                        <div class="summary-row">

                            <span>
                                GST
                            </span>

                            <strong id="cartGstAmount">

                                <?php if ($cartGstTotal > 0) { ?>

                                    ₹<?= number_format($cartGstTotal, 2); ?>

                                <?php } else { ?>

                                    ₹0.00

                                <?php } ?>

                            </strong>

                        </div>


                        <!-- TOTAL -->

                        <div class="summary-total">

                            <span>
                                Total Amount
                            </span>

                            <span id="cartTotalAmount">

                                <?php if ($cartGrandTotal > 0) { ?>

                                    ₹<?= number_format($cartGrandTotal, 2); ?>

                                <?php } else { ?>

                                    Enquiry

                                <?php } ?>

                            </span>

                        </div>


                        <!-- CHECKOUT / ENQUIRY -->

                        <a
                            href="/product/address-checkout.php"
                           
                            class="cart-btn enquiry-cart-btn">

                            <span class="material-symbols-outlined">
                                chat
                            </span>

                            Checkout

                        </a>


                        <!-- CONTINUE SHOPPING -->

                        <a
                            href="/test_holographic/"
                            class="cart-btn update-cart-btn mt-2">

                            <span class="material-symbols-outlined">
                                shopping_bag
                            </span>

                            Continue Shopping

                        </a>


                    </div>

                </div>


            </div>


        <?php } ?>


    </div>
</section>
</main>


<script>
function formatCartMoney(amount) {
    return amount.toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}


function updateCartTotals() {

    let totalQuantity = 0;
    let totalSubtotal = 0;
    let totalGst = 0;
    let grandTotal = 0;


    document.querySelectorAll('.cart-quantity-input').forEach(function(input) {

        let quantity = parseInt(input.value, 10);
        if (!quantity || quantity < 1) {
            return;
        }


        const price = parseFloat(input.dataset.price) || 0;
        const gstRate = parseFloat(input.dataset.gst) || 0;


   
        const subtotal = price * quantity;
        const gstAmount = (subtotal * gstRate) / 100;
        const productTotal = subtotal + gstAmount;


        totalQuantity += quantity;
        totalSubtotal += subtotal;
        totalGst += gstAmount;
        grandTotal += productTotal;

        const productRow = input.closest('.cart-product');

        if (productRow) {
            const subtotalElement =
                productRow.querySelector('.subtotal-value');

            if (subtotalElement) {

                subtotalElement.textContent =
                    formatCartMoney(subtotal);

            }


            const gstElement =
                productRow.querySelector('.product-gst-value');

            if (gstElement) {

                gstElement.textContent =
                    formatCartMoney(gstAmount);
            }


            const productTotalElement =
                productRow.querySelector('.product-total-value');

            if (productTotalElement) {

                productTotalElement.textContent =
                    formatCartMoney(productTotal);
            }

        }

    });


    const totalQuantityElement =
        document.getElementById('cartTotalQuantity');

    if (totalQuantityElement) {

        totalQuantityElement.textContent =
            totalQuantity;

    }


    const subtotalAmountElement =
        document.getElementById('cartSubtotalAmount');

    if (subtotalAmountElement) {

        subtotalAmountElement.textContent =
            totalSubtotal > 0
                ? '₹' + formatCartMoney(totalSubtotal)
                : 'Enquiry';

    }


    const gstAmountElement =
        document.getElementById('cartGstAmount');

    if (gstAmountElement) {

        gstAmountElement.textContent =
            totalGst > 0
                ? '₹' + formatCartMoney(totalGst)
                : '₹0.00';
    }


    const totalAmountElement =
        document.getElementById('cartTotalAmount');

    if (totalAmountElement) {

        totalAmountElement.textContent =
            grandTotal > 0
                ? '₹' + formatCartMoney(grandTotal)
                : 'Enquiry';

    }

}


//   SAVE CART QUANTITY


function saveCartQuantity(input) {

    const cartId = input.dataset.cartId;

    if (!cartId) {
        return;
    }


    let quantity = parseInt(input.value, 10);


    if (!quantity || quantity < 1) {
        quantity = 1;
        input.value = 1;
        updateCartTotals();

    }


    const productRow = input.closest('.cart-product');


    const savingElement =productRow
            ? productRow.querySelector('.cart-saving') : null;


    input.classList.add('saving');
    input.classList.remove('saved', 'error');


    if (savingElement) {

        savingElement.textContent = 'Saving...';
        savingElement.classList.remove(
            'saved',
            'error'
        );

    }


    const formData = new FormData();

    formData.append('ajax_update_cart','1');
    formData.append('cart_id',cartId);
    formData.append('quantity',quantity);


    fetch('cart.php', {
        method: 'POST',
        body: formData
    })


    .then(function(response) {

        if (!response.ok) {
            throw new Error(
                'Server error'
            );
        }
        return response.json();
    })


    .then(function(data) {

        input.classList.remove('saving');

        if (!data.success) {
            throw new Error(
                data.message ||
                'Unable to update cart.'
            );

        }


        input.classList.add('saved');


        if (savingElement) {
            savingElement.textContent = 'Saved';
            savingElement.classList.add('saved');

        }


        setTimeout(function() {

            input.classList.remove('saved');


            if (savingElement) {
                savingElement.textContent = '';
                savingElement.classList.remove('saved');
            }

        }, 1200);

    })


    .catch(function(error) {
        input.classList.remove('saving');

        input.classList.add('error');


        if (savingElement) {
            savingElement.textContent = 'Unable to save';

            savingElement.classList.add('error');

        }

    });

}

//   QUANTITY EVENTS

document.addEventListener(
    'DOMContentLoaded',
    function() {

        document.querySelectorAll(
                '.cart-quantity-input')
            .forEach(function(input) {

                input.addEventListener(
                    'input',
                    function() {

                        if (this.value !== '') {
                            updateCartTotals();
                        }
                    }
                );


                /* * Change quantity*/

                input.addEventListener(
                    'change',
                    function() {

                        let quantity =
                            parseInt(this.value,10);


                        if (!quantity ||
                            quantity < 1) {
                            quantity = 1;
                            this.value = 1;
                        }


                        updateCartTotals();
                        saveCartQuantity(this);

                    }
                );


                /** Blur*/

                input.addEventListener(
                    'blur',
                    function() {

                        if (!this.value ||
                            parseInt(
                                this.value,
                                10) < 1) {

                            this.value = 1;
                            updateCartTotals();
                            saveCartQuantity(this);

                        }

                    }
                );

            });

        updateCartTotals();
    }
);
</script>


<?php include '../footer.php'; ?>
