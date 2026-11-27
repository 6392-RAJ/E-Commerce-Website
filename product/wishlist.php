<?php include '../header.php'; ?>

<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";


if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {
    header("Location: " . BASE_WEBSITE_URL . "login.php");
    exit;
}

$userId = (int)$_SESSION['user_id'];

$sql = "SELECT
        w.id AS wishlist_id,
        w.product_id,
        w.created_at AS wishlist_created_at,
        p.id,
        p.name,
        p.slug,
        p.price,
        p.image,
        p.description,
        p.status

    FROM wishlists w

    INNER JOIN products p
        ON p.id = w.product_id

    WHERE w.user_id = ?
    AND p.status = 1

    ORDER BY w.id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Wishlist query failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $userId);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$wishlistProducts = [];

while ($row = mysqli_fetch_assoc($result)) {
    $wishlistProducts[] = $row;
}

mysqli_stmt_close($stmt);

?>

<style>

    .wishlist-item {
        transition: all 0.25s ease;
    }

    .wishlist-item.removing {
        opacity: 0;
        transform: translateX(30px);
    }

    .wishlist-delete-btn {
        transition: all 0.2s ease;
    }

    .wishlist-delete-btn:hover {
        background: #fee2e2;
        color: #dc2626;
        transform: scale(1.08);
    }

    .wishlist-heart {
        font-variation-settings:
            'FILL' 1,
            'wght' 500,
            'GRAD' 0,
            'opsz' 24;
    }

    .wishlist-product-image {
        transition: transform 0.3s ease;
    }

    .wishlist-product-link:hover .wishlist-product-image {
        transform: scale(1.05);
    }

    @media (max-width: 640px) {

        .wishlist-item {
            padding: 16px !important;
        }

        .wishlist-image-box {
            width: 110px !important;
            height: 110px !important;
        }

        .wishlist-product-name {
            font-size: 15px !important;
        }

        .wishlist-price {
            font-size: 18px !important;
        }

    }

</style>


<section class="pt-10 bg-gray-50 min-h-screen">

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">

        <div class="mb-6">

            <h1 class="text-3xl font-bold text-gray-900">
                My Wishlist
            </h1>

            <p class="text-gray-500 mt-1">
                Products you have saved for later
            </p>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-5">

            <aside class="hidden lg:block">

                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">

                    <!-- USER -->

                    <div class="p-5 border-b border-gray-200">

                        <p class="text-sm text-gray-500">
                            Hello,
                        </p>

                        <h2 class="text-lg font-semibold text-gray-900">
                            <?= htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                        </h2>

                    </div>


                    <!-- ACCOUNT -->

                    <div class="border-b border-gray-200">

                        <a href="<?= BASE_WEBSITE_URL; ?>profile.php"
                            class="flex items-center gap-3 px-5 py-4 text-gray-700 hover:bg-gray-50 transition">

                            <span class="material-symbols-outlined text-blue-600">
                                person
                            </span>

                            <span>
                                Account Settings
                            </span>

                        </a>

                    </div>


                    <!-- WISHLIST -->

                    <div>

                        <a href="<?= BASE_WEBSITE_URL; ?>product/wishlist.php"
                            class="flex items-center gap-3 px-5 py-4 bg-red-50 text-red-600 font-semibold">

                            <span class="material-symbols-outlined wishlist-heart">
                                favorite
                            </span>

                            <span>
                                My Wishlist
                            </span>

                        </a>

                    </div>

                </div>

            </aside>

            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">

                <!-- HEADER -->

                <div class="px-6 py-5 border-b border-gray-200">

                    <div class="flex items-center justify-between">

                        <h2 class="text-2xl font-semibold text-gray-900">

                            My Wishlist

                            <span class="text-gray-500 font-normal">
                                (<?= count($wishlistProducts); ?>)
                            </span>

                        </h2>


                        <span class="text-sm text-gray-500">

                            <?= count($wishlistProducts); ?>

                            <?= count($wishlistProducts) == 1 ? 'Product' : 'Products'; ?>

                        </span>

                    </div>

                </div>


                <?php if (empty($wishlistProducts)) { ?>

                    <div class="py-20 px-5 text-center">

                        <div
                            class="mx-auto mb-5 w-20 h-20 rounded-full bg-red-50 flex items-center justify-center"
                        >

                            <span
                                class="material-symbols-outlined text-red-600 text-4xl wishlist-heart"
                            >
                                favorite
                            </span>

                        </div>


                        <h3 class="text-xl font-semibold text-gray-900 mb-2">
                            Your Wishlist is Empty
                        </h3>


                        <p class="text-gray-500 mb-6">
                            Save your favourite products here and check them later.
                        </p>


                        <a
                            href="<?= BASE_WEBSITE_URL; ?>"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition"
                        >

                            Continue Shopping

                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>

                        </a>

                    </div>


                <?php } else { ?>


                    <div id="wishlistContainer">


                        <?php foreach ($wishlistProducts as $product) { ?>

                            <?php

                            $productId =
                                (int)$product['id'];

                            $wishlistId =
                                (int)$product['wishlist_id'];

                            $productName =
                                $product['name'] ?? '';

                            $productSlug =
                                $product['slug'] ?? '';

                            $productPrice =
                                (float)($product['price'] ?? 0);

                            $productImage =
                                $product['image'] ?? '';

                            $productDescription =
                                $product['description'] ?? '';

                            ?>

                            <div class="wishlist-item flex gap-5 p-6 border-b border-gray-200 last:border-b-0"
                                data-product-card="<?= $productId; ?>"
                                data-wishlist-id="<?= $wishlistId; ?>">


                                <!-- PRODUCT IMAGE -->

                                <div class="wishlist-image-box relative flex-shrink-0 w-36 h-36 bg-gray-50 rounded-lg overflow-hidden border border-gray-100">

                                    <a href="<?= BASE_WEBSITE_URL; ?>product/single-product.php?slug=<?= urlencode($productSlug); ?>"
                                        class="wishlist-product-link block w-full h-full">

                                        <?php if (!empty($productImage)) { ?>

                                            <img
                                                src="<?= BASE_URL; ?>products/<?= htmlspecialchars($productImage); ?>"
                                                alt="<?= htmlspecialchars($productName); ?>"
                                                class="wishlist-product-image w-full h-full object-contain p-2"
                                            >

                                        <?php } else { ?>

                                            <div
                                                class="w-full h-full flex items-center justify-center text-gray-400"
                                            >

                                                <span class="material-symbols-outlined text-5xl">
                                                    image
                                                </span>

                                            </div>

                                        <?php } ?>

                                    </a>


                                    <!-- FILLED RED HEART -->

                                    <div
                                        class="absolute top-2 right-2 w-9 h-9 rounded-full bg-white shadow flex items-center justify-center"
                                    >

                                        <span
                                            class="material-symbols-outlined text-red-600 text-[21px] wishlist-heart"
                                        >
                                            favorite
                                        </span>

                                    </div>

                                </div>



                                <!-- PRODUCT DETAILS -->

                                <div class="flex-1 min-w-0">

                                    <a href="<?= BASE_WEBSITE_URL; ?>product/single-product.php?slug=<?= urlencode($productSlug); ?>">

                                        <h3 class="wishlist-product-name text-lg font-semibold text-gray-900 hover:text-red-600 transition">
                                            <?= htmlspecialchars($productName); ?>
                                        </h3>

                                    </a>



                                    <!-- DESCRIPTION -->

                                    <?php if (!empty($productDescription)) { ?>

                                        <p class="text-sm text-gray-500 mt-2 max-w-2xl">

                                            <?= htmlspecialchars(
                                                mb_strimwidth(
                                                    strip_tags($productDescription),0,180,'...')); ?>

                                        </p>

                                    <?php } ?>



                                    <!-- PRICE -->

                                    <div class="mt-4">

                                        <?php if ($productPrice > 0) { ?>

                                            <span class="wishlist-price text-xl font-bold text-gray-900"
                                            >
                                        ₹<?= number_format($productPrice, 2); ?>
                                            </span>

                                        <?php } else { ?>

                                            <span class="text-gray-500">
                                                Price on request
                                            </span>

                                        <?php } ?>

                                    </div>

                                </div>

                                <div class="flex-shrink-0">

                                    <button type="button"
                                        class="wishlist-delete-btn w-10 h-10 rounded-full flex items-center justify-center text-gray-400"
                                        data-product-id="<?= $productId; ?>"
                                        title="Remove from Wishlist">

                                        <span class="material-symbols-outlined">
                                            delete
                                        </span>

                                    </button>

                                </div>


                            </div>


                        <?php } ?>


                    </div>


                <?php } ?>


            </div>

        </div>

    </main>

</section>


<?php include '../footer.php'; ?>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons =document.querySelectorAll('.wishlist-delete-btn');


    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();


            const productId =
                this.getAttribute('data-product-id');

            console.log('Deleting product:', productId);

            if (!productId || productId === '0') {

                console.error('Invalid product ID');

                return;
            }


            const currentButton = this;


            const productCard =currentButton.closest('[data-product-card]');
            currentButton.disabled = true;
            currentButton.innerHTML = `
                <span class="material-symbols-outlined animate-spin">
                    progress_activity
                </span>`;


            // Form data

            const formData = new FormData();
            formData.append('product_id',productId);
            fetch('../product/wishlist-remove.php', {

                method: 'POST',
                body: formData
            })


            .then(function (response) {

                console.log('HTTP Status:',
                    response.status);
                return response.text();

            })


            .then(function (text) {

                console.log('Delete response:',text);
                let data;
                try {

                    data = JSON.parse(text);

                } catch (error) {

                    console.error('Invalid JSON response:',text);
                    alert('Server response invalid. Check console.');
                    currentButton.disabled = false;
                    currentButton.innerHTML = `
                        <span class="material-symbols-outlined">
                            delete
                        </span>`;

                    return;
                }

                if (data.login_required) {

                    window.location.href =
                        '../login.php';

                    return;
                }


                if (data.status === true &&
                    data.deleted === true) {
                    console.log('Wishlist deleted successfully');

                    if (productCard) {productCard.classList.add('removing');


                        setTimeout(function () {

                            productCard.remove();
                            const remaining =document.querySelectorAll(
                                    '[data-product-card]');

                            const count =remaining.length;
                            const wishlistCount =document.getElementById(
                                    'wishlistCount');


                            if (wishlistCount) {
                                wishlistCount.textContent =
                                    count;
                            }
                            const allCounts =document.querySelectorAll(
                                    '.wishlist-count');

                            allCounts.forEach(function (element) {
                                    element.textContent =count;
                                });

                            if (count === 0) {
                                window.location.reload();
                            }

                        }, 300);


                        return;
                    }

                }

                console.error('Delete failed:',data);

                alert(data.message ||
                    'Product could not be removed.');

                currentButton.disabled = false;
                currentButton.innerHTML = `
                    <span class="material-symbols-outlined">
                        delete
                    </span>`;

            })


            .catch(function (error) {

                alert('Something went wrong while removing the product.');
                currentButton.disabled = false;
                currentButton.innerHTML = `
                    <span class="material-symbols-outlined">
                        delete
                    </span>`;

            });

        });

    });

});

</script>