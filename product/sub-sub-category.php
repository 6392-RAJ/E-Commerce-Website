<?php

include '../header.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

//echo $slug; 
if ($slug === '') {
    header("Location: " . BASE_URL);
    exit;
}


$slugSafe = mysqli_real_escape_string($conn,$slug);

$subSubSql = "SELECT
        ssc.id,
        ssc.category_id,
        ssc.sub_category_id,
        ssc.name,
        ssc.slug,
        ssc.description,
        ssc.image,
        ssc.image_alt,

        sc.name AS sub_category_name,
        sc.slug AS sub_category_slug,

        c.name AS category_name,
        c.slug AS category_slug

    FROM sub_sub_category AS ssc

    INNER JOIN sub_category AS sc
        ON sc.id = ssc.sub_category_id

    INNER JOIN category AS c
        ON c.id = ssc.category_id

    WHERE sc.slug = '$slugSafe'

    AND sc.status = 1

    AND sc.status = 1

    LIMIT 1";

$subSubResult = mysqli_query($conn,$subSubSql);
$subSubCategory = mysqli_fetch_assoc($subSubResult);



$categoryId =(int) $subSubCategory['category_id'];
$subCategoryId =(int) $subSubCategory['sub_category_id'];



$productSql = "SELECT category_id,sub_category_id,name,slug,description,image,image_alt,meta_title,meta_keywords,meta_keywords,og_title,og_description,og_image,status FROM sub_sub_category WHERE category_id = $categoryId
    AND sub_category_id = $subCategoryId AND status = 1 ORDER BY name ASC";

$productResult = mysqli_query($conn,$productSql);


if (!$productResult) {

    die("Product Query Error: "
        . mysqli_error($conn));

}

$productCount = mysqli_num_rows($productResult);
?>
<title><?= htmlspecialchars($subSubCategory['name']); ?>
    Products | Bajaj Holographics
</title>




<section class="bg-black py-14 md:py-20">

    <div class="mx-auto
               max-w-7xl
               px-6
               text-center
               lg:px-8">

        <span class="text-xs
                   font-bold
                   uppercase
                   tracking-[0.3em]
                   text-red-500">

            <?= htmlspecialchars( $subSubCategory['sub_category_name']); ?>

        </span>


        <h1 class="mt-4
                   text-4xl
                   font-black
                   text-white
                   md:text-6xl">

            <?= htmlspecialchars($subSubCategory['name']); ?>

            <span class="text-red-600">
                Products
            </span>

        </h1>


        <p class="mx-auto
                   mt-5
                   max-w-3xl
                   text-white/60">

            <?php if (!empty($subSubCategory['description'])) { ?>

                <?= htmlspecialchars(
                    strip_tags($subSubCategory['description'])); ?>

            <?php } else { ?>

                Explore our
                <?= htmlspecialchars($subSubCategory['name']); ?>
                products.

            <?php } ?>

        </p>


        <div class="mt-7
                   inline-flex
                   items-center
                   gap-2
                   rounded-full
                   bg-white/10
                   px-5
                   py-2
                   text-sm
                   font-bold
                   text-white"
        >

            <span class="material-symbols-outlined
                       text-[18px]
                       text-red-500">
                inventory_2
            </span>

            <?= $productCount; ?>

            <?= $productCount == 1
                ? 'Product'
                : 'Products'; ?>

        </div>

    </div>

</section>


<section class="bg-gray-50 py-14 md:py-20">

    <div class="mx-auto
               max-w-7xl
               px-6
               lg:px-8">


        <!--<div class="mb-12 text-center">-->

        <!--    <span class="text-xs-->
        <!--               font-black-->
        <!--               uppercase-->
        <!--               tracking-[0.3em]-->
        <!--               text-red-600">-->
        <!--        Our Products-->
        <!--    </span>-->


        <!--    <h2 class="mt-3-->
        <!--               text-3xl-->
        <!--               font-black-->
        <!--               text-gray-900-->
        <!--               md:text-5xl">-->

        <!--        <?= htmlspecialchars($subSubCategory['name']); ?>-->

        <!--        <span class="text-red-600">-->
        <!--            Collection-->
        <!--        </span>-->

        <!--    </h2>-->

        <!--</div>-->



        <?php if ($productCount > 0) { ?>



            <div class="row g-4">


                <?php

                while($product =mysqli_fetch_assoc($productResult)) {

                ?>


                    <!-- COL MD 4 -->

                    <div class="col-12
                               col-sm-6
                               col-md-4">


                        <!-- PRODUCT CARD -->

                        <a href="products.php?slug=<?= urlencode(
                                $product['slug']); ?>"
                            class="group
                                   d-block
                                   h-100
                                   overflow-hidden
                                   rounded-4
                                   border
                                   border-gray-200
                                   bg-white
                                   text-decoration-none
                                   shadow-sm
                                   transition-all
                                   duration-500
                                   hover:-translate-y-2
                                   hover:border-red-600
                                   hover:shadow-xl">


                            <!-- IMAGE -->

                            <div class="position-relative
                                       overflow-hidden
                                       bg-light"
                                style="height:280px;">

                                <?php if (!empty($product['image'])) { ?>

                                    <img src="<?= BASE_URL; ?>sub_sub_category/<?= htmlspecialchars(
                                            $product['image']
                                        ); ?>"
                                        alt="<?= htmlspecialchars(
                                            $product['image_alt']
                                            ?: $product['name']
                                        ); ?>"
                                        class="h-100
                                               w-100
                                               object-fit-cover
                                               transition-transform
                                               duration-700
                                               group-hover:scale-105">

                                <?php } else { ?>

                                    <div class="d-flex
                                               h-100
                                               w-100
                                               align-items-center
                                               justify-content-center">

                                        <span
                                            class="material-symbols-outlined
                                                   text-7xl
                                                   text-gray-300"
                                        >
                                            image
                                        </span>

                                    </div>

                                <?php } ?>

                            </div>



                            <!-- CONTENT -->

                            <div
                            class="d-flex
                                   flex-column
                                   p-4"
                            style="min-height:230px;">
                        
                            <!-- SUB SUB CATEGORY -->
                        
                            <span class="small
                                       fw-bold
                                       text-danger
                                       text-uppercase"
                                style="letter-spacing:2px;">
                        
                                <?= htmlspecialchars(
                                    $subSubCategory['name']
                                ); ?>
                        
                            </span>
                        
                        
                            <!-- PRODUCT NAME -->
                        
                            <h3 class="mt-2
                                       fw-bold
                                       text-dark"
                                style="font-size:22px;">
                        
                                <?= htmlspecialchars(
                                    $product['name']
                                ); ?>
                        
                            </h3>
                        
                        
                            <!-- DESCRIPTION -->
                        
                            <p
                                class="mt-2
                                       text-secondary"
                                style="
                                    font-size:14px;
                                    line-height:1.7;
                                    display:-webkit-box;
                                    -webkit-line-clamp:3;
                                    -webkit-box-orient:vertical;
                                    overflow:hidden;
                                "
                            >
                        
                                <?php
                        
                                if (!empty($product['description'])) {
                        
                                    echo htmlspecialchars(
                                        strip_tags(
                                            $product['description']
                                        )
                                    );
                        
                                } else {
                        
                                    echo 'Explore this product for complete details and specifications.';
                        
                                }
                        
                                ?>
                        
                            </p>
                        
                        
                            <!-- EXPLORE PRODUCTS -->
                        
                            <div
                                class="mt-auto
                                       pt-4
                                       d-flex
                                       align-items-center
                                       justify-content-between
                                       w-100"
                            >
                        
                                <span
                                    class="fw-bold text-danger"
                                    style="font-size:14px;"
                                >
                                    Explore Products
                                </span>
                        
                        
                                <span
                                    class="d-flex
                                           align-items-center
                                           justify-content-center
                                           rounded-circle
                                           bg-danger
                                           text-white"
                                    style="
                                        width:38px;
                                        height:38px;
                                    "
                                >
                        
                                    <span
                                        class="material-symbols-outlined"
                                        style="font-size:20px;"
                                    >
                                        arrow_forward
                                    </span>
                        
                                </span>
                        
                            </div>
                        
                        </div>

                        </a>

                    </div>


                <?php } ?>


            </div>


        <?php } else { ?>


            <!-- NO PRODUCT -->

            <div class="rounded-3xl
                       border
                       border-gray-200
                       bg-white
                       px-6
                       py-20
                       text-center">

                <span class="material-symbols-outlined
                           text-6xl
                           text-gray-300">
                    inventory_2
                </span>


                <h3 class="mt-5
                           text-2xl
                           font-bold
                           text-gray-800">

                    No Products Found

                </h3>


                <p class="mt-2 text-gray-500">
                    No active products are available
                    in this Sub Sub Category.
                </p>


                <a href="<?= BASE_WEBSITE_URL; ?>"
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
                           hover:bg-black">

                    <span class="material-symbols-outlined
                               text-[18px]">
                        arrow_back
                    </span>

                    Back to Sub Category

                </a>

            </div>


        <?php } ?>


    </div>

</section>


<?php include '../footer.php'; ?>