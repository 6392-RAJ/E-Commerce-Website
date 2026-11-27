<?php include '../header.php'; ?>
<?php

$slug = $_GET['slug'] ?? '';
if ($slug === '') {
    die("Sub-category slug is missing.");
}


$slug = mysqli_real_escape_string($conn, $slug);

$subCategorySql = "SELECT id,category_id,
        sub_category_id,name,slug,description,
        image,status
    FROM sub_sub_category WHERE slug = '$slug'
    AND status = '1' LIMIT 1";

$subCategoryQuery = mysqli_query($conn, $subCategorySql);

if (!$subCategoryQuery) {
    die("Sub-category Query Error: " . mysqli_error($conn));
}


$subCategory = mysqli_fetch_assoc($subCategoryQuery);

$subSubCategoryId = (int) $subCategory['id'];
$categoryId = (int) $subCategory['category_id'];
$subcategoryId = (int) $subCategory['sub_category_id'];

$categorySql = "SELECT id,name,slug FROM category
                WHERE id = $categoryId AND status = '1' LIMIT 1";

$categoryQuery = mysqli_query($conn, $categorySql);

if (!$categoryQuery) {
    die("Category Query Error: " . mysqli_error($conn));
}


$category = mysqli_fetch_assoc($categoryQuery);
$productSql = "SELECT id,category_id,sub_category_id,name,slug,
        description,image,status,price,approval_status FROM products
    WHERE sub_category_id = $subcategoryId
    AND category_id = $categoryId
    AND sub_sub_category_id=$subSubCategoryId
    AND status = '1' AND approval_status='approved' ORDER BY name ASC";
// echo $productSql;
$productQuery = mysqli_query($conn, $productSql);

if (!$productQuery) {
    die("Product Query Error: " . mysqli_error($conn));
}
$productCount = mysqli_num_rows($productQuery);
?>
<?php

$wishlistIds = [];

if (isset($_SESSION['user_id'])) {

    $userId = (int) $_SESSION['user_id'];

    $wishlistSql = "SELECT product_id
        FROM wishlists WHERE user_id = ?";

    $wishlistStmt = mysqli_prepare($conn, $wishlistSql);

    if ($wishlistStmt) {

        mysqli_stmt_bind_param($wishlistStmt,"i",$userId);

        mysqli_stmt_execute($wishlistStmt);

        $wishlistResult = mysqli_stmt_get_result($wishlistStmt);

        while ($wishlistRow = mysqli_fetch_assoc($wishlistResult)) {

            $wishlistIds[] = (int) $wishlistRow['product_id'];

        }

        mysqli_stmt_close($wishlistStmt);
    }
}
?>
<main class="w-full bg-white mt-5">

    <section class="relative
               w-full
               overflow-hidden
               bg-black
               py-10
               md:py-12
               lg:py-14">

        <!-- Background Glow -->

        <div class="absolute
                   -right-32
                   -top-32
                   h-96
                   w-96
                   rounded-full
                   bg-red-600/10
                   blur-3xl"></div>

        <div class="absolute
                   -bottom-32
                   -left-32
                   h-96
                   w-96
                   rounded-full
                   bg-red-600/10
                   blur-3xl"></div>

        <!-- Hero Content -->

        <div class="relative
                   mx-auto
                   max-w-7xl
                   px-6
                   text-center
                   lg:px-8">


            <!-- Heading -->

            <h1 class="text-[clamp(2.3rem,5vw,4.8rem)]
                       font-black
                       leading-tight
                       tracking-tight
                       text-white">

                <?= htmlspecialchars($subCategory['name']); ?>
            </h1>

        </div>

    </section>
    
    <section class="w-full
               bg-white
               py-14
               md:py-18
               lg:py-10">

        <div class="mx-auto
                   max-w-7xl
                   px-6
                   lg:px-8">

            <?php if ($productCount > 0) { ?>

                <div class="grid
                           grid-cols-1
                           gap-6
                           sm:grid-cols-2
                           lg:grid-cols-3
                           xl:grid-cols-4">

                    <?php

                    $counter = 1;
                    while ($product = mysqli_fetch_assoc($productQuery)) {

                    ?>
                        <a href="single-product.php?slug=<?= urlencode(
                                $product['slug']); ?>"
                            class="group
                                   flex
                                   h-full
                                   flex-col
                                   overflow-hidden
                                   rounded-2xl
                                   border
                                   border-gray-200
                                   bg-white
                                   transition-all
                                   duration-500
                                   hover:-translate-y-2
                                   hover:border-red-600
                                   hover:shadow-xl">

                            <div class="relative
                                       h-64
                                       w-full
                                       shrink-0
                                       overflow-hidden
                                       bg-gray-100">

                                <?php if (!empty($product['image'])) { ?>

                                    <img src="<?= BASE_URL; ?>products/<?= htmlspecialchars(
                                            $product['image']); ?>"
                                        alt="<?= htmlspecialchars(
                                            $product['name']); ?>"
                                        class="h-full
                                               w-full
                                               object-cover
                                               transition-transform
                                               duration-700
                                               group-hover:scale-105">

                                <?php } else { ?>

                                    <div class="flex
                                               h-full
                                               w-full
                                               items-center
                                               justify-center
                                               bg-gray-100
                                               text-gray-400">

                                        <div class="text-center">

                                            <span class="material-symbols-outlined text-5xl">
                                                image
                                            </span>

                                            <p class="mt-2 text-xs">
                                                No Image
                                            </p>

                                        </div>

                                    </div>

                                <?php } ?>

                                <!-- PRODUCT NUMBER -->
                                <span class="absolute
                                           left-4
                                           top-4
                                           rounded-full
                                           bg-white
                                           px-3
                                           py-1.5
                                           text-[10px]
                                           font-bold
                                           uppercase
                                           tracking-widest
                                           text-red-600
                                           shadow">

                                    <?= str_pad($counter,2,'0',STR_PAD_LEFT); ?>

                                </span>
                                <!-- VIEW ICON -->
                                 <!-- WISHLIST HEART -->

                                <?php
                                $isWishlisted = in_array(
                                    (int)$product['id'],
                                    $wishlistIds,
                                    true
                                );
                                ?>
                            
                                <button
                                    type="button"
                                    class="wishlist-btn absolute
                                           right-4
                                           top-4
                                           z-20
                                           flex
                                           h-10
                                           w-10
                                           items-center
                                           justify-center
                                           rounded-full
                                           bg-red
                                           text-red-600
                                           shadow
                                           transition-all
                                           duration-300
                                           hover:scale-110
                                           hover:bg-red-600
                                           hover:text-white
                                           <?= $isWishlisted ? 'active' : '' ?>"
                                    data-product-id="<?= (int)$product['id'] ?>"
                                    title="<?= $isWishlisted
                                        ? 'Remove from Wishlist'
                                        : 'Add to Wishlist' ?>"
                                >
                            
                                    <span
                                        class="wishlist-icon material-symbols-outlined text-[21px]"
                                        style="font-variation-settings:
                                               'FILL' <?= $isWishlisted ? '1' : '0' ?>;"
                                    >
                                        favorite
                                    </span>
                            
                                </button>
                                <span class="absolute
                                           right-4
                                           top-4
                                           flex
                                           h-9
                                           w-9
                                           items-center
                                           justify-center
                                           rounded-full
                                           bg-white
                                           text-gray-700
                                           opacity-0
                                           shadow
                                           transition-all
                                           duration-300
                                           group-hover:opacity-100">

                                    <span class="material-symbols-outlined
                                               text-[18px]">
                                        open_in_new
                                    </span>

                                </span>

                            </div>

                            <div class="flex flex-1 flex-col p-3">
                                <!-- SUB CATEGORY -->
                                <span class="text-[10px]
                                           font-bold
                                           uppercase
                                           tracking-[0.2em]
                                           text-red-600">

                                <?= htmlspecialchars($subCategory['name']); ?>

                                </span>
                                <!-- PRODUCT NAME -->

                                <h3 class="mt-2
                                           text-xl
                                           font-extrabold
                                           leading-tight
                                           text-gray-900
                                           transition-colors
                                           group-hover:text-red-600">

                                    <?= htmlspecialchars($product['name']); ?>

                                </h3>

                                <!-- DESCRIPTION -->

                                <p class="mt-3
                                           line-clamp-3
                                           flex-1
                                           text-sm
                                           leading-6
                                           text-gray-500">
                                    <?php

                                    if(!empty($product['description'])) {
                            echo htmlspecialchars($product['description']);
                                    } else {

                                        echo 'Explore this product for complete details and specifications.';
                                    }

                                    ?>

                                </p>

                                <?php if (isset($product['price']) &&
                                    $product['price'] !== null &&
                                    $product['price'] !== '') { ?>

                                    <div class="mt-4 text-lg font-black
                                               text-gray-900">
                                <!--₹<?= htmlspecialchars($product['price']); ?> -->

                                    </div>

                                <?php } ?>
                                <div class="mt-3 flex items-center gap-2 
                                           text-sm font-bold text-red-600">
                                    View Product
                                    <span class="material-symbols-outlined
                                               text-[18px]
                                               transition-transform
                                               duration-300
                                               group-hover:translate-x-1">
                                        arrow_forward
                                    </span>

                                </div>


                            </div>

                        </a>

                    <?php

                        $counter++;
                    }

                    ?>

                </div>

            <?php } else { ?>
                <div class="rounded-2xl
                           border
                           border-gray-200
                           bg-gray-50
                           px-6
                           py-16
                           text-center">

                    <div class="mx-auto
                               flex
                               h-16
                               w-16
                               items-center
                               justify-center
                               rounded-full
                               bg-white
                               shadow-sm">

                        <span class="material-symbols-outlined
                                   text-4xl
                                   text-gray-300">
                            inventory_2
                        </span>

                    </div>

                    <h3 class="mt-5
                               text-xl
                               font-bold
                               text-gray-700">

                        No Products Found

                    </h3>

                    <p class="mx-auto
                               mt-2
                               max-w-md
                               text-sm
                               leading-6
                               text-gray-500">

                        There are currently no active products
                        available in this sub-category.

                    </p>

                    <a href="subcategory.php?slug=<?= urlencode(
                            $category['slug']); ?>"
                        class="mt-6
                               inline-flex
                               items-center
                               gap-2
                               rounded-full
                               bg-red-600
                               px-6
                               py-3
                               text-sm
                               font-bold
                               text-white
                               transition
                               hover:bg-black">

                        Back to Sub Categories

                        <span class="material-symbols-outlined
                                   text-[18px]">
                            arrow_back
                        </span>

                    </a>


                </div>


            <?php } ?>

        </div>

    </section>

    <section class="w-full py-16 bg-black md:py-20">
        <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">

            <span class="text-xs
                       font-bold
                       uppercase
                       tracking-[0.3em]
                       text-red-500">
                Need a Custom Solution?
            </span>

            <h2 class="mt-4
                       text-[clamp(2rem,4vw,3.5rem)]
                       font-black
                       leading-tight
                       text-white">

                Need Something
                <span class="text-red-600">
                    Custom?
                </span>

            </h2>

            <p class="mx-auto mt-4 max-w-2xl leading-7 text-gray-400">
                Tell us about your requirements and our team
                will help you find the right solution.
            </p>

            <a href="/contact_us.php"
                class="group
                       mt-8
                       inline-flex
                       items-center
                       gap-2
                       rounded-full
                       bg-red-600
                       px-7
                       py-3.5
                       text-sm
                       font-bold
                       text-white
                       transition-all
                       duration-300
                       hover:bg-gray
                       hover:text-black">
                Enquire Now
                <span class="material-symbols-outlined
                           text-[18px]
                           transition-transform
                           group-hover:translate-x-1">
                    arrow_forward
                </span>

            </a>

        </div>

    </section>

</main>
<hr>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.wishlist-btn').forEach(function (button) {

        button.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            const productId = this.dataset.productId;
            const icon = this.querySelector('.wishlist-icon');

            console.log('Wishlist Product ID:', productId);

            if (!productId) {
                alert('Product ID missing.');
                return;
            }

            const formData = new FormData();
            formData.append('product_id', productId);

            fetch('wishlist-toggle.php', {
                method: 'POST',
                body: formData
            })
            .then(async response => {

                const text = await response.text();

                console.log('HTTP Status:', response.status);
                console.log('Server Response:', text);

                let data;

                try {
                    data = JSON.parse(text);
                } catch (e) {

                    console.error(
                        'Invalid JSON received:',
                        text
                    );

                    alert(
                        'Server response is not valid JSON:\n\n' +
                        text.substring(0, 500)
                    );

                    return;
                }

                if (data.login_required) {

                    alert('Please login first.');
                    return;
                }

                if (!data.status) {

                    alert(
                        data.message ||
                        'Unable to update wishlist.'
                    );

                    return;
                }

                if (data.wishlist === true) {

                    button.classList.add('active');

                    button.classList.remove(
                        'text-red-600'
                    );

                    button.classList.add(
                        'bg-red-600',
                        'text-white'
                    );

                    if (icon) {
                        icon.style.fontVariationSettings =
                            "'FILL' 1";
                    }

                    button.title =
                        'Remove from Wishlist';

                    console.log(
                        'Added to wishlist'
                    );

                } else {

                    button.classList.remove('active');

                    button.classList.remove(
                        'bg-red-600',
                        'text-white'
                    );

                    button.classList.add(
                        'text-red-600'
                    );

                    if (icon) {
                        icon.style.fontVariationSettings =
                            "'FILL' 0";
                    }

                    button.title =
                        'Add to Wishlist';

                    console.log(
                        'Removed from wishlist'
                    );
                }

            })
            .catch(error => {

                console.error(
                    'Wishlist Request Error:',
                    error
                );

                alert(
                    'Wishlist request failed.\n\n' +
                    error.message
                );

            });

        });

    });

});
</script>
<?php include '../footer.php'; ?>