<?php
session_start();
require_once "../db.php";
$slug1 = trim($_GET['slug'] ?? '');
include '../header.php';

$slug = $_GET['slug'] ?? '';
$slug = trim($slug);

if ($slug === '') {
    die("Product slug is missing.");
}


$slug = mysqli_real_escape_string($conn, $slug);

$sql = "SELECT p.image_alt,p.meta_title,p.meta_description,p.meta_keywords,p.canonical_url,p.og_title,p.og_description,p.og_image,p.og_type,p.robots,p.id,p.category_id, p.sub_category_id,p.sub_sub_category_id,
        p.name,p.slug,p.description,
        p.image,p.image2,p.image3,
        p.image4,p.image5,p.image6,
        p.pdf,p.youtube_link,
        p.status,p.price,
        p.quantity,
        c.name AS category_name,
        c.slug AS category_slug,
        sc.name AS sub_category_name,
        sc.slug AS sub_category_slug,
        ssc.slug AS sub_sub_category_slug,
        ssc.name AS sub_sub_category_name
    FROM products p
    LEFT JOIN category c ON c.id = p.category_id
    LEFT JOIN sub_category sc ON sc.id = p.sub_category_id
    LEFT JOIN sub_sub_category ssc ON ssc.id = p.sub_sub_category_id
    WHERE p.slug = '$slug' AND p.status = 1 LIMIT 1";

// echo $sql;
$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Product Query Error: " .mysqli_error($conn));
}

$product = mysqli_fetch_assoc($query);

if (!$product) {
    die("Product not found.");
}

$productImages = [];

if (!empty($product['image'])) {
    $productImages[] = $product['image'];
}

for ($i = 2; $i <= 6; $i++) {
    $imageColumn = 'image' . $i;
    if (isset($product[$imageColumn]) &&
        !empty($product[$imageColumn])) {
        $productImages[] =$product[$imageColumn];
    }

}


$enquiryFields = [];
$productId =(int) $product['id'];
$CategoryId =(int) $product['category_id'];
$subCategoryId =(int) $product['sub_category_id'];
$subsubCategoryId =(int) $product['sub_sub_category_id'];

$relatedSql = "SELECT id,category_id,sub_category_id,sub_sub_category_id,name,slug,description,
        image,price FROM products WHERE  category_id=$CategoryId AND sub_category_id = $subCategoryId
    AND sub_sub_category_id = $subsubCategoryId AND id = $productId AND status= 1 ORDER BY id DESC LIMIT 1";


$relatedQuery =mysqli_query($conn,$relatedSql);
if (!$relatedQuery) {
    die("Related Product Query Error: " .
        mysqli_error($conn));
}

$relatedCount =mysqli_num_rows($relatedQuery);

$productSpecifications = [];
$sql = "SELECT sp.id,sp.product_id,sp.variable,sp.value,sp.sort_order
        FROM product_specifications sp WHERE sp.product_id = $productId
        AND sp.status = 1 ORDER BY sp.sort_order ASC, sp.id ASC";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $productSpecifications[] = $row;
    }
}

?>
<style>
.product-thumb {
    flex-shrink: 0;
    width: 82px;
    height: 82px;
    padding: 4px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    background: #ffffff;
    transition: all 0.25s ease;
    cursor: pointer;
}

.product-thumb:hover {
    opacity: 0.85;
    transform: translateY(-2px);
    border-color: #ef4444;
}

.product-thumb.active {
    border-color: #dc2626 !important;
}

.product-thumb img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    border-radius: 8px;
    transition: transform 0.25s ease;
}

.product-thumb:hover img {
    transform: scale(1.05);
}

.hidden-specification {
    display: none !important;
}

.hidden-specification.show-specification {
    display: flex !important;
}


#mainProductImage {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: contain;
    transition: opacity 0.2s ease;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.enquiry-select {
    width: 100%;
    height: 38px;
    padding: 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    background: #ffffff;
    color: #374151;
    font-size: 12px;
    font-weight: 600;
    outline: none;
    cursor: pointer;
}

.enquiry-select:focus {
    border-color: #dc2626;
    box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.08);
}


.enquiry-spec-list {
    display: flex;
    flex-direction: column;
}

.enquiry-spec-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-top: 1px solid #e5e7eb;
}

.enquiry-spec-row:last-child {
    border-bottom: 1px solid #e5e7eb;
}

.enquiry-spec-label {
    width: 92px;
    flex-shrink: 0;
    font-size: 12px;
    font-weight: 700;
    color: #374151;
}

.enquiry-spec-control {
    flex: 1 1 auto;
    min-width: 0;
}

@media (max-width: 380px) {
    .enquiry-spec-row {
        flex-direction: column;
        align-items: stretch;
        gap: 4px;
    }

    .enquiry-spec-label {
        width: 100%;
    }
}

.quantity-btn {
    width: 32px;
    height: 34px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: #ffffff;
    color: #374151;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
}

.quantity-btn:hover {
    border-color: #dc2626;
    color: #dc2626;
}

.quantity-input {
    width: 70px;
    height: 34px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: #ffffff;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    color: #111827;
    outline: none;
}

.quantity-input:focus {
    border-color: #dc2626;
}

.enquiry-outline-btn,
.enquiry-whatsapp-btn,
.enquiry-email-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 32px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    transition: all 0.2s ease;
}

.enquiry-outline-btn {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
}

.enquiry-outline-btn:hover {
    border-color: #dc2626;
    color: #dc2626;
}

.enquiry-whatsapp-btn {
    border: 1px solid #dc2626;
    background: #dc2626;
    color: #ffffff;
    cursor: pointer;
}

.enquiry-whatsapp-btn:hover {
    background: #b91c1c;
}

.enquiry-email-btn {
    border: 1px solid #dc2626;
    background: #ffffff;
    color: #dc2626;
    cursor: pointer;
}

.enquiry-email-btn:hover {
    background: #fff5f5;
}
.buy-now-section {
    display: grid;
    grid-template-columns: minmax(0, auto) minmax(0, 1fr);
    align-items: end;
    gap: 10px;

    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;

    border-radius: 10px;
    border: 1px solid #f1d4d4;
    background: #ffffff;
    padding: 10px;
}

.buy-now-section *,
.buy-now-section {
    box-sizing: border-box;
}

.buy-now-row {
    width: auto;
    min-width: 0;
    display: flex;
    align-items: center;
}

.buy-now-row > div {
    width: auto;
    min-width: 0;
}

.buy-now-qty-label {
    display: block;
    margin-bottom: 8px;
    font-size: 11px;
    font-weight: 700;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.buy-now-row .flex.items-center {
    display: flex;
    align-items: center;
    gap: 8px !important;
    width: max-content;
    max-width: 100%;
}

.buy-now-section .quantity-btn {
    flex: 0 0 34px;
    width: 34px;
    min-width: 34px;
    height: 34px;
    padding: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #ffffff;
    color: #374151;

    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
}

.buy-now-section .quantity-btn:hover {
    border-color: #dc2626;
    color: #dc2626;
}

.buy-now-section .quantity-input {
    flex: 0 0 56px;
    width: 56px;
    min-width: 56px;
    max-width: 56px;
    height: 34px;
    padding: 0 6px;

    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #ffffff;
    color: #111827;

    text-align: center;
    font-size: 13px;
    font-weight: 600;
    outline: none;
}

.buy-now-section .quantity-input:focus {
    border-color: #dc2626;
}

.buy-now-section .text-xs.font-semibold {
    flex: 0 0 auto;
    white-space: nowrap;
}

.buy-now-btn {
    position: static !important;
    right: auto !important;
    bottom: auto !important;
    transform: none !important;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    width: 100%;
    min-width: 0;
    min-height: 38px;
    padding: 0 14px;
    margin: 0;

    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    color: #ffffff;

    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.01em;
    white-space: nowrap;

    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 6px rgba(220, 38, 38, 0.2);
}

.buy-now-btn:hover {
    background: linear-gradient(135deg, #b91c1c, #991b1b);
    box-shadow: 0 6px 16px rgba(220, 38, 38, 0.3);
    transform: translateY(-1px) !important;
}

.buy-now-btn:active {
    transform: translateY(0) !important;
}

@media (max-width: 1023px) {
    .buy-now-section {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .buy-now-row,
    .buy-now-row > div,
    .buy-now-row .flex.items-center {
        width: 100%;
    }

    .buy-now-section .quantity-input {
        flex: 1 1 auto;
        width: auto;
        max-width: none;
    }

    .buy-now-btn {
        width: 100%;
    }
}

@media (max-width: 640px) {
    .product-details-column {
        padding: 12px !important;
    }

    .product-details-column > .mt-4 {
        padding: 12px !important;
    }

    .buy-now-section {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        width: 100%;
        gap: 14px;
        padding: 12px;
    }

    .buy-now-row,
    .buy-now-row > div,
    .buy-now-row .flex.items-center {
        width: 100%;
    }

    .buy-now-row .flex.items-center {
        gap: 8px !important;
    }

    .buy-now-section .quantity-btn {
        flex: 0 0 42px;
        width: 42px;
        min-width: 42px;
    }

    .buy-now-section .quantity-input {
        flex: 1 1 auto;
        width: auto;
        min-width: 0;
        max-width: none;
    }

    .buy-now-btn {
        width: 100%;
        min-height: 48px;
        padding: 0 12px;
        font-size: 14px;
    }

    .product-details-column .mt-3.grid.grid-cols-2 {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }

    .enquiry-whatsapp-btn,
    .enquiry-email-btn {
        width: 100%;
        min-height: 44px;
    }
}

@media (max-width: 360px) {
    .buy-now-section {
        padding: 10px;
    }

    .buy-now-section .quantity-btn {
        flex: 0 0 38px;
        width: 38px;
        min-width: 38px;
        height: 40px;
    }

    .buy-now-section .quantity-input {
        height: 40px;
    }

    .buy-now-btn {
        font-size: 13px;
        padding: 0 8px;
    }
}

.product-layout {
    align-items: stretch;
}

.product-gallery-column {
    position: relative;
    display: grid;
    grid-template-columns: 82px minmax(0, 1fr);
    gap: 14px;
    align-content: start;
    background: #f8fafc;
}

.product-gallery-column .relative {
    grid-column: 2;
    grid-row: 1;
    width: 100%;
    height: 430px !important;
    border-radius: 14px !important;
    background: #ffffff;
    box-shadow: inset 0 0 0 1px #e5e7eb;
}

.product-gallery-column .relative #mainProductImage {
    width: 100%;
    height: 100%;
    padding: 18px !important;
    object-fit: contain;
}

.product-gallery-column > .mt-3 {
    grid-column: 1;
    grid-row: 1;
    position: static;
    width: 82px;
    margin: 0 !important;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    max-height: 430px;
    overflow-y: auto;
    overflow-x: hidden;
}

.product-gallery-column > .mt-3 .product-thumb {
    width: 78px !important;
    height: 78px !important;
    min-width: 78px !important;
    min-height: 78px !important;
    flex: 0 0 78px;
    padding: 3px;
    border-radius: 10px !important;
}

.product-gallery-column > .mt-3 .product-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 7px;
}


.product-gallery-column > .gallery-media-actions {
    grid-column: 2;
    grid-row: 2;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    width: 100%;
    margin-top: 12px;
}

.product-gallery-column .gallery-media-actions .enquiry-outline-btn {
    min-height: 40px;
    padding: 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    background: #ffffff;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.product-gallery-column .gallery-media-actions .enquiry-outline-btn:hover {
    border-color: #dc2626;
    color: #dc2626;
    background: #fff5f5;
}


.product-gallery-column > p {
    grid-column: 2;
    grid-row: 3;
    margin: 7px 0 0 !important;
    text-align: center;
}


.product-details-column {
    align-self: stretch;
}

.spec-table {
    margin-top: 14px;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
}

.spec-row {
    display: flex;
    align-items: center;
    padding: 10px 14px;
    background: #ffffff;
}

.spec-row:nth-child(even) {
    background: #f7f8fa;
}

.spec-label {
    flex: 0 0 42%;
    font-size: 13px;
    color: #9ca3af;
    font-weight: 500;
}

.spec-value {
    flex: 1 1 auto;
    font-size: 13px;
    color: #111827;
    font-weight: 700;
}

@media (max-width: 380px) {
    .spec-label {
        flex: 0 0 45%;
    }
}

.others-input-box {
    display: none;
    margin-top: 6px;
    width: 100%;
}

.others-input-box.show {
    display: block;
}

.others-input {
    width: 100%;
    height: 34px;
    padding: 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 12px;
    color: #374151;
    outline: none;
    box-sizing: border-box;
}

.others-input:focus {
    border-color: #dc2626;
    box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.08);
}

/* Tablet */
@media (max-width: 1023px) {
    .others-input {
        height: 36px;
        font-size: 13px;
    }
}

/* Mobile */
@media (max-width: 640px) {
    .others-input-box {
        margin-top: 8px;
    }

    .others-input {
        height: 40px;
        font-size: 13px;
        padding: 0 12px;
    }
}

/* Small Mobile */
@media (max-width: 360px) {
    .others-input {
        height: 38px;
        font-size: 12px;
    }
}

@media (min-width: 1024px) {

    .product-gallery-column {
        width: 42%;
        flex: 0 0 42%;
    }

    .product-details-column {
        width: 58%;
        flex: 0 0 58%;
    }

    .product-thumb {
        width: 56px;
        height: 56px;
    }

    .enquiry-select {
        height: 38px;
    }

}


@media (max-width: 1023px) {

    .product-gallery-column,
    .product-details-column {
        width: 100%;
    }

}

@media (max-width: 640px) {

    .product-thumb {
        width: 70px;
        height: 70px;
    }

    .product-gallery-column {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .product-gallery-column .relative {
        width: 100%;
        height: 300px !important;
    }

    .product-gallery-column > .mt-3 {
        width: 100%;
        max-height: none;
        margin-top: 10px !important;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .product-gallery-column > .mt-3 .product-thumb {
        width: 66px !important;
        height: 66px !important;
        min-width: 66px !important;
        min-height: 66px !important;
        flex: 0 0 66px;
    }

    .product-gallery-column > .gallery-media-actions {
        width: 100%;
        margin-top: 10px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .product-gallery-column > p {
        margin: 7px 0 0 !important;
        text-align: center;
    }

}

</style>



<main class="w-full bg-white">

<!-- ================= BREADCRUMB ================= -->
<div class="w-full border-b border-gray-200 bg-gray-50 mt-14 md:mt-16">

    <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">

        <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap text-sm">

            <!-- HOME -->
            <a href="/test_holographic/"
               class="text-gray-500 transition hover:text-red-600">
                Home 
            </a>


            <!-- HOME → CATEGORY -->
            <?php if (!empty($product['category_slug'])) { ?>

                <span class="material-symbols-outlined text-[18px] text-gray-400">
                    chevron_right
                </span>

                <a href="subcategory.php?slug=<?= urlencode($product['category_slug']); ?>"
                   class="text-gray-500 transition hover:text-red-600">

                    <?= htmlspecialchars($product['category_name']); ?>

                </a>

            <?php } ?>


            <!-- CATEGORY → SUB CATEGORY -->
            <?php if (!empty($product['sub_category_slug'])) { ?>

                <span class="material-symbols-outlined text-[18px] text-gray-400">
                    chevron_right
                </span>

                <a href="sub-sub-category.php?slug=<?= urlencode($product['sub_category_slug']); ?>"
                   class="text-gray-500 transition hover:text-red-600">

                    <?= htmlspecialchars($product['sub_category_name']); ?>

                </a>

            <?php } ?>
            
              <!-- CATEGORY → SUB CATEGORY -->
            <?php if (!empty($product['sub_sub_category_slug'])) { ?>

                <span class="material-symbols-outlined text-[18px] text-gray-400">
                    chevron_right
                </span>

                <a href="products.php?slug=<?= urlencode($product['sub_sub_category_slug']); ?>"
                   class="text-gray-500 transition hover:text-red-600">

                    <?= htmlspecialchars($product['sub_sub_category_name']); ?>

                </a>

            <?php } ?>


            <!-- SUB CATEGORY → PRODUCT -->
            <span class="material-symbols-outlined text-[18px] text-gray-400">
                chevron_right
            </span>


            <!-- PRODUCT -->
            <span class="font-semibold text-gray-900">

                <?= htmlspecialchars($product['name']); ?>

            </span>

        </div>

    </div>

</div>
<!-- ================= END BREADCRUMB ================= -->

<section class="w-full sm:py-14 lg:py-2">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="overflow-hidden rounded-2xl border border-gray-200
         bg-white shadow-sm">

            <div class="product-layout flex flex-col lg:flex-row lg:items-stretch">


                <div class="product-gallery-column min-w-0 bg-gray-50 p-3">
                
                
                <div class="relative w-full overflow-hidden rounded-xl
                    border border-gray-200 bg-white" style="height: 290px;">
                
                        <?php if (!empty($productImages)) { ?>
                
                        <img id="mainProductImage"src="<?= BASE_URL; ?>products/<?= htmlspecialchars($productImages[0]); ?>"
                        alt="<?= htmlspecialchars($product['name']); ?>"
                        class="h-full w-full object-contain p-4">
                
                
                            <!-- IMAGE COUNTER -->
                
                    <div class="absolute left-4 top-4 rounded-full
                         bg-white px-4 py-2 text-xs font-bold
                         text-red-600 shadow">
                
                            <span id="imageCounter">01</span>/
                                <?= str_pad(count($productImages),2,'0',STR_PAD_LEFT); ?>
                    </div>
                
                        <?php } else { ?>
                
                            <!-- NO IMAGE -->
                        <div class="flex  h-full w-full items-center
                          justify-center text-gray-400">
                
                                <div class="text-center">
                
                                    <span
                                        class="material-symbols-outlined
                                               text-6xl">
                                        image
                                    </span>
                
                                    <p class="mt-2">
                                        No Image Available
                                    </p>
                
                                </div>
                
                            </div>
                
                
                        <?php } ?>
                
                    </div>
                
                
                    <?php if (count($productImages) > 0) { ?>
                
                        <div class="mt-3 flex w-full
                            gap-2 overflow-x-auto
                        scrollbar-hide">
                
                        <?php foreach ($productImages as $index => $image) { ?>
                
                    <button type="button" onclick="changeProductImage(
                        '<?= BASE_URL; ?>products/<?= htmlspecialchars(
                                $image,ENT_QUOTES); ?>',this)"
                
                                    class="product-thumb
                                           <?= $index === 0 ? 'active' : ''; ?>
                                           h-[82px]
                                           w-[82px]
                                           min-w-[82px]
                                           overflow-hidden
                                           rounded-xl
                                           border-2
                                           border-gray-200
                                           bg-white
                                           p-1
                                           focus:outline-none">
                
                                    <img src="<?= BASE_URL; ?>products/<?= htmlspecialchars($image); ?>"
                                        alt="<?= htmlspecialchars($product['name']); ?>"
                                        class="h-full
                                               w-full
                                               rounded-lg
                                               object-cover">
                
                                </button>
                
                            <?php } ?>
                
                        </div>
                        
                        <?php
                        if(!empty($product['pdf']) OR !empty($product['youtube_link']))
                        {
                        ?>
                
                        <div class="gallery-media-actions">
                            <a href="<?= !empty($product['pdf']) ? BASE_WEBSITE_URL . 'pdf/' . htmlspecialchars($product['pdf']) : '#'; ?>" target="_blank" class="enquiry-outline-btn">
                                <span class="material-symbols-outlined text-[18px]"></span>
                                Product PDF
                            </a>
                            <a href="<?= !empty($product['youtube_link']) ? htmlspecialchars($product['youtube_link']) : '#'; ?>" target="_blank" class="enquiry-outline-btn">
                                <span class="material-symbols-outlined text-[18px]"></span>
                                Product Video
                            </a>
                        </div>
                        <?php
                        }
                        ?>
                
                    <?php } ?>
                
                
                </div>

                <div
                    class="product-details-column scrollbar-hide flex min-w-0 flex-col bg-white p-3 sm:p-5 lg:p-5">

                    <h1 class="text-2xl font-black leading-tight tracking-tight text-gray-900 sm:text-3xl">
                        <?= htmlspecialchars($product['name']); ?>
                    </h1>

                    <div class="mt-2 text-sm leading-5 text-gray-600">
                        <?= !empty($product['description']) ? nl2br(htmlspecialchars($product['description'])) : 'Holographic films for branding, packaging and product protection.'; ?>
                    </div>

                    <!--<div class="mt-4 flex items-center justify-between">-->
                    <!--    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-800">Technical Specifications</h3>-->
                    <!--    <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-[10px] font-bold text-red-600">B2B</span>-->
                    <!--</div>-->
                    <!-- ================= TECHNICAL SPECIFICATIONS ================= -->

                    <div class="spec-table mt-2" id="specificationTable">
                    
                        <?php if (empty($productSpecifications)) { ?>
                    
                            <!-- No specifications -->
                            <div class="spec-row">
                                <span class="spec-label">&nbsp;</span>
                                <span class="spec-value">&nbsp;</span>
                            </div>
                    
                            <div class="spec-row">
                                <span class="spec-label">&nbsp;</span>
                                <span class="spec-value">&nbsp;</span>
                            </div>
                    
                        <?php } else { ?>
                    
                            <?php
                        $totalSpecifications = count($productSpecifications);
                            $visibleSpecifications = 7;
                            ?>
                    
                            <?php foreach ($productSpecifications as $index => $spec) { ?>
                    
                                <div
                                    class="spec-row specification-item
                                    <?= ($index >= $visibleSpecifications) ? 'hidden-specification' : ''; ?>"
                                    <?= ($index >= $visibleSpecifications) ? 'style="display:none;"' : ''; ?>>
                    
                                    <span class="spec-label">
                                        <?= htmlspecialchars($spec['variable']); ?>
                                    </span>
                    
                                    <span class="spec-value">
                                        <?= htmlspecialchars($spec['value']); ?>
                                    </span>
                    
                                </div>
                    
                            <?php } ?>
                    
                            <?php if ($totalSpecifications > 7) { ?>
                    
                                <div class="text-center mt-4">
                    
                                    <button
                                        type="button"
                                        id="specificationToggle"
                                        onclick="toggleSpecifications()"
                                        class="inline-flex items-center justify-center gap-2
                                               px-5 py-2.5
                                               rounded-lg
                                               border border-red-600
                                               text-red-600
                                               font-semibold
                                               text-sm
                                               bg-white
                                               hover:bg-red-600
                                               hover:text-red
                                               transition-all duration-200">
                    
                                        <span id="specificationToggleText">
                                            Show More
                                        </span>
                    
                                        <span
                                            id="specificationToggleIcon"
                                            class="material-symbols-outlined text-[20px]">
                                           
                                        </span>
                    
                                    </button>
                    
                                </div>
                    
                            <?php } ?>
                    
                        <?php } ?>
                    
                    </div>

                <!-- ================= END TECHNICAL SPECIFICATIONS ================= -->

                    <div class="mt-3 rounded-xl border border-gray-200 bg-gray-50 p-3">

                        <?php if (!empty($enquiryFields)) { ?>
                            <div class="grid grid-cols-2 gap-2">
                                <?php foreach ($enquiryFields as $field) {
                                    $fieldId = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $field['label']));
                                    ?>
                                    <div>
                                        <label class="mb-1 block text-xs font-bold text-gray-700"><?= htmlspecialchars($field['label']); ?></label>
                                        <select id="<?= $fieldId; ?>" class="enquiry-select" onchange="toggleOthersBox(this, '<?= $fieldId; ?>_other_box')">
                                            <?php foreach ($field['options'] as $option) { ?>
                                                <option <?= $option === ($field['selected'] ?? null) ? 'selected' : ''; ?>><?= htmlspecialchars($option); ?></option>
                                            <?php } ?>
                                            <option>Others</option>
                                        </select>
                                        <div id="<?= $fieldId; ?>_other_box" class="others-input-box">
                                            <input type="text" id="<?= $fieldId; ?>_other" class="others-input" placeholder="Mention your <?= htmlspecialchars(strtolower($field['label'])); ?>">
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>

           <?php
           
            $quantity = isset($product['quantity']) ? (float)$product['quantity'] : 0;
            $price    = isset($product['price']) ? (float)$product['price'] : 0;
            
            $isLoggedIn = isset($_SESSION['user_id']);
            ?>
                
            <?php
            $quantity = isset($product['quantity']) ? (float)$product['quantity'] : 0;
            $price    = isset($product['price']) ? (float)$product['price'] : 0;
            
            $isLoggedIn = isset($_SESSION['user_id']);
            ?>
                        
                        <?php if ($quantity > 0 && $price > 0) { ?>
                        
                        <div class="mt-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        
                                <!-- PRICE -->
                                <div class="rounded-lg bg-gray-50 border border-gray-200 p-2">
                        
                                    <span class="block text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Price
                                    </span>
                        
                                    <div class="mt-1 text-2xl font-bold text-gray-900">
                                        ₹<?= number_format($price, 2); ?>
                                    </div>
                        
                                </div>
                        
                        
                                <!-- ACTION BUTTONS -->
                                <div class="flex items-center gap-2">
                        
                                    <!-- ADD TO CART -->
                                    <button
                                        type="button"
                                        onclick="handleCartAction(<?= (int)$product['id']; ?>)"
                                        class="inline-flex items-center justify-center gap-2
                                               whitespace-nowrap
                                               rounded-lg bg-gray-900
                                               px-5 py-3
                                               text-sm font-semibold text-white
                                               shadow-sm
                                               transition-all duration-200
                                               hover:bg-gray-800 hover:shadow-md">
                        
                                        <span class="material-symbols-outlined text-[20px]">
                                            shopping_cart
                                        </span>
                        
                                        <span>Add to Cart</span>
                        
                                    </button>
                        
                        
                                    <!-- BUY NOW -->
                                    <button
                                        type="button"
                                        onclick="handleBuyNow(<?= (int)$product['id']; ?>)"
                                        class="inline-flex items-center justify-center gap-2
                                               whitespace-nowrap
                                               rounded-lg bg-red-600
                                               px-5 py-3
                                               text-sm font-semibold text-white
                                               shadow-sm
                                               transition-all duration-200
                                               hover:bg-red-700 hover:shadow-md">
                        
                                        <span class="material-symbols-outlined text-[20px]">
                                            shopping_bag
                                        </span>
                        
                                        <span>Buy Now</span>
                        
                                    </button>
                        
                                </div>
                        
                            </div>
                        
                        </div>
                        
                        <?php } ?>
                         
                        <div class="mt-5 grid grid-cols-2 gap-2">

                            <button type="button"
                                onclick="window.open('https://wa.me/919667134561', '_blank')"
                                class="enquiry-whatsapp-btn">
                        
                                <i class="fa-brands fa-whatsapp text-[18px]"></i>
                                WhatsApp
                            </button>
                        
                            <button type="button"
                                onclick="window.open('https://mail.google.com/mail/?view=cm&fs=1&to=sales%40bajajholographics.com', '_blank')"
                                class="enquiry-email-btn">
                        
                                <span class="material-symbols-outlined text-[18px]">mail</span>
                                Email Enquiry
                            </button>
                        
                        </div>
                    </div>
                </div>  
                

            </div> 

        </div>


    </div>

</section>
<!-- LOGIN REQUIRED POPUP -->
<div id="loginPopup"
     class="hidden fixed inset-0 z-[99999] flex items-center justify-center bg-black/50 backdrop-blur-sm px-4">

    <div id="loginPopupBox"
         class="w-full max-w-md rounded-2xl bg-white shadow-2xl
                transform scale-95 opacity-0
                transition-all duration-300">

        <!-- ICON -->
        <div class="flex justify-center pt-7">

            <div class="flex h-16 w-16 items-center justify-center
                        rounded-full bg-red-50 text-red-600">

                <span class="material-symbols-outlined text-[34px]">
                    lock
                </span>

            </div>

        </div>


        <!-- CONTENT -->
        <div class="px-6 pt-5 pb-6 text-center">

            <h2 class="text-xl font-bold text-gray-900">
                Login Required
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-500">
                Please login to your account before adding products to your cart
                or purchasing this product.
            </p>


            <!-- BUTTONS -->
            <div class="mt-6 flex gap-3">

                <button
                    type="button"
                    onclick="closeLoginPopup()"
                    class="flex-1 rounded-lg border border-gray-300
                           px-4 py-3 text-sm font-semibold
                           text-gray-700 hover:bg-gray-50 transition">

                    Cancel

                </button>


                <button
                    type="button"
                    onclick="goToLogin()"
                    class="flex-1 rounded-lg bg-red-600
                           px-4 py-3 text-sm font-semibold
                           text-white hover:bg-red-700 transition">

                    Login

                </button>

            </div>

        </div>

    </div>

</div>

<!--<?php if ($relatedCount > 0) { ?>-->
<!--<section class="w-full border-t border-gray-200 bg-gray-50 py-14 sm:py-16-->
<!--           lg:py-20">-->

<!--    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">-->


        <!-- HEADING -->

<!--        <div class="mb-10">-->

<!--            <span class="text-xs-->
<!--                       font-bold-->
<!--                       uppercase-->
<!--                       tracking-[0.3em]-->
<!--                       text-red-600">-->
<!--                Explore More-->
<!--            </span>-->

<!--            <h2 class="mt-3 text-3xl font-black text-gray-900 sm:text-4xl">-->
<!--                More-->
<!--                <span class="text-red-600">-->
<!--                    <?= htmlspecialchars($product['sub_category_name']); ?>-->
<!--                </span>-->
<!--                Products-->

<!--            </h2>-->

<!--            <p class="mt-3 max-w-2xl text-gray-500">-->
<!--                Explore more products from this-->
<!--                sub-category.-->
<!--            </p>-->

<!--        </div>-->



        <!-- PRODUCT GRID -->
<!--        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2-->
<!--                   lg:grid-cols-4">-->

<!--            <?php while ($related =mysqli_fetch_assoc( $relatedQuery)) { ?>-->
                <!-- PRODUCT CARD -->
<!--            <a href="single-product.php?slug=<?= urlencode($related['slug']);?>"-->

<!--                    class="group overflow-hidden rounded-2xl border-->
<!--                           border-gray-200 bg-white transition-all-->
<!--                           duration-300 hover:-translate-y-1-->
<!--                           hover:border-red-600 hover:shadow-xl">-->

<!--                    <div class="relative aspect-[4/3] overflow-hidden-->
<!--                               bg-gray-100">-->


<!--                        <?php if (!empty($related['image'])) { ?>-->

<!--                            <img src="<?= BASE_URL; ?>products/<?= htmlspecialchars($related['image']); ?>"-->
<!--                                alt="<?= htmlspecialchars($related['name']); ?>"-->

<!--                                class="h-full w-full object-cover-->
<!--                                       transition-transform duration-500-->
<!--                                       group-hover:scale-105">-->

<!--                        <?php } else { ?>-->

<!--                            <div  class="flex h-full items-center-->
<!--                                       justify-center text-gray-400">-->

<!--                                <span class="material-symbols-outlined-->
<!--                                           text-5xl">-->
<!--                                    image-->
<!--                                </span>-->

<!--                            </div>-->


<!--                        <?php } ?>-->


<!--                    </div>-->

                    <!-- PRODUCT CONTENT -->

<!--                    <div class="p-5">-->

<!--                        <span class="text-[10px]-->
<!--                                   font-bold-->
<!--                                   uppercase-->
<!--                                   tracking-[0.2em]-->
<!--                                   text-red-600">-->

<!--                    <?= htmlspecialchars($product['sub_category_name']); ?>-->

<!--                        </span>-->

<!--                        <h3 class="mt-2 text-lg font-extrabold text-gray-900-->
<!--                                   transition group-hover:text-red-600">-->

<!--                            <?= htmlspecialchars($related['name']); ?>-->

<!--                        </h3>-->

<!--                        <p class="mt-2 line-clamp-2 text-sm-->
<!--                                   leading-6 text-gray-500">-->

<!--                          <?= htmlspecialchars($related['description'] ?? ''); ?>-->
<!--                        </p>-->

<!--                        <?php if (isset($related['price']) && $related['price'] !== null && $related['price'] !== '') { ?>-->

<!--                          <div class="mt-4 font-bold text-red-600">-->
<!--                            ₹<?= number_format((float)$related['price'],2); ?>-->
<!--                          </div>-->

<!--                        <?php } ?>-->

                        <!-- VIEW PRODUCT -->

<!--                        <div class="mt-4 flex items-center-->
<!--                                   gap-2 text-sm font-bold text-red-600">-->

<!--                            View Product-->

<!--                            <span-->
<!--                                class="material-symbols-outlined-->
<!--                                       text-[18px]-->
<!--                                       transition-transform-->
<!--                                       group-hover:translate-x-1">-->
<!--                                arrow_forward-->
<!--                            </span>-->

<!--                        </div>-->


<!--                    </div>-->


<!--                </a>-->


<!--            <?php } ?>-->


<!--        </div>-->


<!--    </div>-->

<!--</section>-->


<!--<?php } ?>-->


</main>


<script>
    function changeProductImage(imagePath, clickedButton) {

        const mainImage = document.getElementById('mainProductImage');

        if (!mainImage) {

            return;

        }

        mainImage.style.opacity = '0';
        setTimeout(function() {

                mainImage.src = imagePath;
                mainImage.onload =
                    function() {
                        mainImage.style.opacity = '1';
                    };

            },
            100
        );

        document.querySelectorAll(
                '.product-thumb')
            .forEach(function(button) {
                    button.classList.remove('active');});



        if (clickedButton) {
            clickedButton.classList.add('active');

            const allThumbs =Array.from(document.querySelectorAll(
                        '.product-thumb'));
            const index =allThumbs.indexOf(clickedButton);
            const counter =document.getElementById('imageCounter');

            if (counter) {
                counter.textContent =String(index + 1).padStart(2,'0');
            }

        }

    }


    function changeQuantity(change) {
        const input = document.getElementById('quantity');
        let q = parseFloat(input.value) || 1;
        q += change;
        if (q < 1) q = 1;
        input.value = q;
    }

    function validateQuantity() {
        const input = document.getElementById('quantity');
        let q = parseFloat(input.value) || 0;
        if (q < 1) {
            alert('Minimum order quantity is 1 kg per design.');
            input.value = 1;
            input.focus();
            return false;
        }
        return true;
    }


    function toggleOthersBox(selectEl, boxId) {
        const box = document.getElementById(boxId);
        if (!box) return;

        if (selectEl.value === 'Others') {
            box.classList.add('show');
        } else {
            box.classList.remove('show');
            const input = box.querySelector('input');
            if (input) input.value = '';
        }
    }

    function getFieldValue(selectEl) {
        if (!selectEl) return '';
        if (selectEl.value === 'Others') {
            const box = document.getElementById(selectEl.id + '_other_box');
            const otherInput = box ? box.querySelector('input') : null;
            const val = otherInput ? otherInput.value.trim() : '';
            return val ? val : 'Others (not specified)';
        }
        return selectEl.value;
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.enquiry-select').forEach(function (el) {
            toggleOthersBox(el, el.id + '_other_box');
        });
    });

    function getEnquiryDetails() {
        const specLines = [];
        document.querySelectorAll('.enquiry-select').forEach(function (select) {
            const wrapper = select.closest('div');
            const labelEl = wrapper ? wrapper.querySelector('label') : null;
            const label = labelEl ? labelEl.textContent.trim() : select.id;
            specLines.push(label + ': ' + getFieldValue(select));
        });

        return {
            product: <?= json_encode($product['name']); ?>,
            specLines: specLines,
            quantity: document.getElementById('quantity').value
        };
    }

</script>
<script>

function toggleSpecifications() {

    const rows = document.querySelectorAll('.hidden-specification');
    const buttonText =
        document.getElementById('specificationToggleText');
    const buttonIcon =
        document.getElementById('specificationToggleIcon');

    if (!rows.length) {
        return;
    }

    const isExpanded =
        rows[0].classList.contains('show-specification');

    if (isExpanded) {

        rows.forEach(function(row) {
            row.classList.remove('show-specification');
        });

        buttonText.textContent = 'View More';
        buttonIcon.textContent = 'expand_more';

    } else {

        rows.forEach(function(row) {
            row.classList.add('show-specification');
        });

        buttonText.textContent = 'View Less';
        buttonIcon.textContent = 'expand_less';
    }
}

</script>
<script>

function addToCart(productId)
{
    if (!productId) {
        alert('Invalid product.');
        return;
    }

    const quantityInput = document.getElementById('quantity');

    let quantity = quantityInput
        ? parseFloat(quantityInput.value)
        : 1;

    if (!quantity || quantity < 1) {
        quantity = 1;
    }


    const form = document.createElement('form');

    form.method = 'POST';
    form.action = 'add-to-cart.php';

    const productInput = document.createElement('input');

    productInput.type = 'hidden';
    productInput.name = 'product_id';
    productInput.value = productId;

    form.appendChild(productInput);

    const cartQuantityInput = document.createElement('input');

    cartQuantityInput.type = 'hidden';
    cartQuantityInput.name = 'quantity';
    cartQuantityInput.value = quantity;

    form.appendChild(cartQuantityInput);



    document.body.appendChild(form);

    form.submit();
}


</script>
<script>

const isUserLoggedIn = <?= $isLoggedIn ? 'true' : 'false'; ?>;
let loginRedirectUrl = "<?= BASE_WEBSITE_URL; ?>login.php";

function handleCartAction(productId)
{
    if (!isUserLoggedIn) {

        openLoginPopup();

        return;
    }

    addToCart(productId);
}


function handleBuyNow(productId)
{
    if (!isUserLoggedIn) {

        openLoginPopup();

        return;
    }

    buyProduct(productId);
}

function openLoginPopup()
{
    const popup = document.getElementById('loginPopup');
    const box = document.getElementById('loginPopupBox');

    if (!popup || !box) {
        return;
    }

    popup.classList.remove('hidden');

    setTimeout(function () {

        box.classList.remove('scale-95', 'opacity-0');
        box.classList.add('scale-100', 'opacity-100');

    }, 10);
}

function closeLoginPopup()
{
    const popup = document.getElementById('loginPopup');
    const box = document.getElementById('loginPopupBox');

    if (!popup || !box) {
        return;
    }

    box.classList.remove('scale-100', 'opacity-100');
    box.classList.add('scale-95', 'opacity-0');

    setTimeout(function () {

        popup.classList.add('hidden');

    }, 300);
}

function goToLogin()
{
    window.location.href = loginRedirectUrl;
}

document.addEventListener('click', function(event) {

    const popup = document.getElementById('loginPopup');
    const box = document.getElementById('loginPopupBox');

    if (!popup || !box) {
        return;
    }

    if (
        !popup.classList.contains('hidden') &&
        event.target === popup
    ) {
        closeLoginPopup();
    }

});

document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') {
        closeLoginPopup();
    }

});

</script>
<?php

include '../footer.php';

?>