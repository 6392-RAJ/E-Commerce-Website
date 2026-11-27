<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php';
session_start();
require_once "db.php";

$session_id = session_id();

$stmt = mysqli_prepare($conn, "SELECT cart.id AS cart_id, cart.quantity, products.id AS product_id, products.name, products.slug, products.price, products.image, products.unit FROM cart INNER JOIN products ON products.id = cart.product_id WHERE cart.session_id = ? ORDER BY cart.id DESC");

if (!$stmt) {
    die("Cart query failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $session_id);
mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $cart_id,
    $quantity,
    $product_id,
    $name,
    $slug,
    $price,
    $image,
    $unit
);

$cart_items = [];

while (mysqli_stmt_fetch($stmt)) {
    $cart_items[] = [
        'cart_id' => $cart_id,
        'quantity' => $quantity,
        'product_id' => $product_id,
        'name' => $name,
        'slug' => $slug,
        'price' => $price,
        'image' => $image,
        'unit' => $unit
    ];
}

mysqli_stmt_close($stmt);

$total_products = 0;
$grand_total = 0;

foreach ($cart_items as $item) {
    $total_products += (int)$item['quantity'];
    $grand_total += (float)$item['price'] * (int)$item['quantity'];
}
?>
<style>
        .shimmer-bg {
            background: linear-gradient(135deg,
                    #b7201d,
                    #db3b32 40%,
                    #fd8b7d,
                    #db3b32 60%,
                    #b7201d) 0 0 / 300% 300%;
            animation: shimmer-bg 4s infinite;
        }

        @keyframes shimmer-bg {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
        .text-cart {
                color: #1a1c1c;
            }
    </style>
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">

        <div class="mb-10">

            <span class="text-xs font-bold uppercase tracking-widest text-danger">
                Shopping Cart
            </span>

            <h1 class="text-3xl md:text-4xl font-bold text-danger mt-2">
                Your Cart
            </h1>

        </div>


        <?php if (empty($cart_items)): ?>


            <!-- EMPTY CART -->

            <div class="bg-white rounded-2xl border border-red-200 p-12 text-center">
                <span class="material-symbols-outlined text-6xl text-red-300">
                    shopping_cart
                </span>

                <h2 class="text-2xl font-bold text-cart mt-4">
                    Your cart is empty
                </h2>
                <p class="text-gray-500 mt-2">
                    Add some products to your cart.
                </p>
                <a
                    href="index.php"
                    class="inline-flex mt-6 px-6 py-3 bg-dark text-white rounded-xl font-semibold"
                >
                    Continue Shopping
                </a>

            </div>

        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    <?php foreach ($cart_items as $item): ?>
                        <?php $item_total =$item['price'] * $item['quantity']; ?>

                        <div class="bg-white border border-gray-200 rounded-2xl p-5">

                            <div class="flex flex-col sm:flex-row gap-5">

                                <a href="product.php?slug=<?= urlencode($item['slug']) ?>"
                                    class="w-full sm:w-32 h-32 rounded-xl overflow-hidden flex-shrink-0">

                                    <img src="<?= htmlspecialchars($item['image']) ?>"
                                        alt="<?= htmlspecialchars($item['name']) ?>" class="w-full h-full object-cover">

                                </a>


                                <div class="flex-1">


                                    <div class="flex justify-between gap-4">
                                        <div>
                                            <h3 class="text-lg font-bold text-dark">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </h3>


                                            <p class="text-sm text-gray-500 mt-1">
                                                ₹<?= number_format($item['price'], 2) ?>
                                                <?php if ($item['unit']): ?> / <?= htmlspecialchars($item['unit']) ?>
                                                <?php endif; ?>
                                            </p>

                                        </div>

                                        <form action="remove-from-cart.php" method="POST">
                                            <input type="hidden" name="cart_id" value="<?= (int)$item['cart_id'] ?>">

                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                <span class="material-symbols-outlined">
                                                    delete
                                                </span>
                                            </button>
                                        </form>
                                    </div>

                                    <div class="flex items-center justify-between mt-6">

                                        <div class="flex items-center border border-gray-200 rounded-lg">


                                            <form action="update-cart.php" method="POST">
                                                <input type="hidden" name="cart_id" value="<?= (int)$item['cart_id'] ?>">
                                                <input type="hidden" name="action" value="decrease">
                                                <button type="submit" class="w-10 h-10 hover:bg-gray-100"> − </button>
                                            </form>


                                            <span class="w-10 text-center font-semibold">
                                                <?= (int)$item['quantity'] ?>
                                            </span>


                                            <form action="update-cart.php" method="POST" >
                                                <input type="hidden" value="<?= (int)$item['cart_id'] ?>">
                                                <input type="hidden" name="action" value="increase">
                                                <button type="submit" class="w-10 h-10 hover:bg-gray-100"> + </button>
                                            </form>

                                        </div>


                                        <!-- TOTAL -->

                                        <div class="text-right">
                                            <span class="text-xs text-gray-400">
                                                Item Total
                                            </span>
                                            <div class="text-xl font-bold text-dark">
                                                ₹<?= number_format($item_total, 2) ?>
                                            </div>
                                        </div>


                                    </div>

                                </div>

                            </div>

                        </div>


                    <?php endforeach; ?>

                    <a href="index.php" class="inline-flex items-center gap-2 text-dark font-semibold mt-4">
                        <span class="material-symbols-outlined">
                            arrow_back
                        </span>
                        Continue Shopping
                    </a>


                </div>

                <!-- SUMMARY -->

                <div>

                    <div class="bg-white border border-gray-200 rounded-2xl p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-dark mb-6">Cart Summary</h2>

                        <div class="flex justify-between py-3 border-b">
                            <span class="text-gray-500">
                                Total Products
                            </span>
                            <span class="font-bold">
                                <?= $total_products ?>
                            </span>

                        </div>

                        <div class="flex justify-between py-3 border-b">
                            <span class="text-gray-500">
                                Subtotal
                            </span>
                            <span class="font-bold">
                                ₹<?= number_format($grand_total, 2) ?>
                            </span>
                        </div>

                        <div class="flex justify-between py-3 border-b">
                            <span class="text-gray-500">
                                Shipping
                            </span>
                            <span class="font-semibold text-green-600">
                                Free
                            </span>
                        </div>

                        <div class="flex justify-between items-center py-5">
                            <span class="text-xl font-bold text-primary">
                                Total
                            </span>
                            <span class="text-2xl font-bold text-primary">
                                ₹<?= number_format($grand_total, 2) ?>
                            </span>
                        </div>


                        <!-- CHECKOUT -->

                        <a href="checkout.php" class="w-full py-4 rounded-xl shimmer-bg text-white font-bold flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">
                                shopping_cart_checkout
                            </span>
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<hr>
<?php include 'footer.php';?>