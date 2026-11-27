<?php 
$slug=$_GET['slug'];
include '../header.php';

$banner="SELECT  ib.industry_id,ib.image,ib.status,i.slug from industry_banners  ib left join industries i on ib.industry_id=i.id where i.slug='$slug' and ib.status=1 and ib.image!='' order by i.slug desc limit 1";
$row=mysqli_query($conn,$banner);

$result=mysqli_fetch_assoc($row);
// print_r();
?>
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    @media (max-width: 768px) {

        #industry-products {
            scroll-margin-top: 80px;
        }

    }

</style>
<main class="pt-16 pb-24 md:pb-0 bg-slate-50">

    <!-- Hero Section -->
    <section class="w-full overflow-hidden">
        
        <img
            src="<?php echo BASE_URL; ?>industry/banner/<?php echo $result['image']; ?>"
            alt="Labels That Protect Your Brand"
            class="w-full h-auto block object-cover" />
    </section>

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="w-full bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ol class="flex items-center gap-2 min-h-12 py-3 overflow-x-auto whitespace-nowrap text-sm">

                <li class="flex items-center gap-2 shrink-0">
                    <a href="/test_holographic/"
                        class="text-slate-500 hover:text-red-600 transition-colors">
                        Home
                    </a>
                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>
                </li>

                <li class="flex items-center gap-2 shrink-0">
                    <a href="/test_holographic/product/labels.php"
                        class="text-slate-500 hover:text-red-600 transiti on-colors">
                        Industries we serve
                    </a>
                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>
                </li>

                <li class="font-semibold text-slate-900 shrink-0" aria-current="page">
                    Agrochemical
                </li>

            </ol>
        </div>
    </nav>

    <!-- Multi-Layer Protection Technologies -->
    <section class="w-full py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php
            $content="SELECT  ic.name,ic.heading,ic.industry_id,ic.image,ic.status,i.slug,ic.description from industry_contents  ic left join industries i on ic.industry_id=i.id where i.slug='$slug' and ic.status=1 and ic.image!='' order by i.slug desc limit 1";
            $row_c=mysqli_query($conn,$content);
            
            $results=mysqli_fetch_assoc($row_c);
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 items-start">
                
                
                <div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 mb-6 leading-[1.08]">
                       <?php echo $results['name'] ?>
                        <span class="text-red-600">  <?php echo $results['heading'] ?></span>
                    </h2>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed">   <?php echo $results['description'] ?>
                    </p>
                </div>

                <!-- Right Side: Agrochemical Image -->
                <div class="flex justify-center">
                    <img
                        src="<?php echo BASE_URL; ?>industry/content/<?php echo $results['image'] ?>"
                        alt="Agrochemical packaging and product authentication"
                        class="w-full h-auto rounded-xl shadow-lg object-cover" />
                </div>

            </div>
        </div>
    </section>
    <!-- Our products & Solutions -->
   <?php

$stmt = mysqli_prepare($conn, "SELECT i.slug, io.status, io.name, io.category, io.description, io.image, io.sort_order 
    FROM industry_offerings io 
    JOIN industries i ON i.id = io.industry_id 
    WHERE i.slug = ? AND io.status = 1 AND i.slug != '' 
    ORDER BY io.sort_order ASC");
mysqli_stmt_bind_param($stmt, "s", $slug);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
// echo "<pre>";
// print_r($industryProducts);
// echo "</pre>";
$industryProducts=[];
while($row=mysqli_fetch_assoc($result)){
    
    $industryProducts[]=$row;
}
// $industryProducts = [

//     [
//         'name' => 'Shrink Sleeves',
//         'category' => 'PACKAGING SECURITY',
//         'description' => 'Shrink sleeves offer full-body coverage that enhances branding while delivering reliable tamper evidence for FMCG products. They conform securely to bottles, jars and irregular shapes, making interference immediately visible.',
//         'image' => '1788260360_9.jpg',
//         'image_alt' => 'Shrink Sleeves',
//         'link' => '#'
//     ],

//     [
//         'name' => 'Product Labels',
//         'category' => 'BRAND PROTECTION',
//         'description' => 'Product labels are engineered for high-speed production lines and diverse surfaces such as plastics, glass and laminates. They support premium printing, durability and anti-counterfeit features.',
//         'image' => '1788260360_9.jpg',
//         'image_alt' => 'Product Labels',
//         'link' => '#'
//     ],

//     [
//         'name' => 'Lidding Foils',
//         'category' => 'SECURE PACKAGING',
//         'description' => 'Lidding foils provide strong protective sealing for dairy, beverages, snacks, personal care and nutritional products while helping maintain freshness, hygiene and product integrity.',
//         'image' => '1788260360_9.jpg',
//         'image_alt' => 'Lidding Foils',
//         'link' => '#'
//     ],

//     [
//         'name' => 'Clear-on-clear Labels',
//         'category' => 'PREMIUM LABELS',
//         'description' => 'Clear-on-clear labels deliver a premium no-label appearance for personal care, cosmetics, hygiene products and high-end FMCG packaging.',
//         'image' => '1788260360_9.jpg',
//         'image_alt' => 'Clear-on-clear Labels',
//         'link' => '#'
//     ],

//     [
//         'name' => 'Security Tapes',
//         'category' => 'TAMPER EVIDENCE',
//         'description' => 'Security tapes provide tamper-evident protection for cartons, outer boxes and shipping units during storage and transit.',
//         'image' => '1788260360_9.jpg',
//         'image_alt' => 'Security Tapes',
//         'link' => '#'
//     ],

//     [
//         'name' => 'Folding Cartons',
//         'category' => 'PREMIUM PACKAGING',
//         'description' => 'High-quality folding cartons built for strength, shelf appeal and brand consistency, crafted with advanced technology.',
//         'image' => '1788260360_9.jpg',
//         'image_alt' => 'Folding Cartons',
//         'link' => '#'
//     ],

// ];

$industryProducts = array_slice($industryProducts, 0, 10);

$productCount = count($industryProducts);

?>


<section id="industry-products" class="relative w-full bg-white py-10 md:py-5">

    <div class="max-w-[1500px] mx-auto px-5 md:px-8">


        <div class="mb-12 md:mb-12">

            <div class="flex items-center gap-2 mb-1">

                <span class="w-12 h-[3px] bg-red-600"></span>

                <span class="text-red-600 font-bold tracking-[0.3em] text-sm uppercase">
                    Industry Solutions
                </span>

            </div>

            <h2 class="text-4xl md:text-6xl lg:text-7xl font-black text-[#050814] leading-[0.95]">
                Products
                <span class="text-red-600">&</span>
                Solutions
            </h2>

            <p class="mt-6 max-w-3xl text-lg md:text-xl text-gray-600 leading-relaxed">
                Explore our industry-focused products and solutions designed
                for secure packaging, authentication and brand protection.
            </p>

        </div>


        <?php if ($productCount > 0): ?>

        <div class="relative mb-4">

            <div id="industryProductTabs"
                class="flex gap-3 overflow-x-auto pb-1 scrollbar-hide
                       snap-x snap-mandatory">

                <?php foreach ($industryProducts as $index => $product): ?>

                    <button
                        type="button"
                        class="industry-product-tab
                               flex-shrink-0
                               snap-start
                               px-4 md:px-6
                               py-2.5
                               rounded-lg
                               border
                               border-gray-200
                               bg-red
                               text-gray-700
                               font-semibold
                               text-sm md:text-base
                               transition-all
                               duration-300
                               hover:border-red-500
                               hover:text-red-600
                               <?= $index === 0
                                   ? 'bg-red-600 !text-white !border-red-600 shadow-lg'
                                   : ''
                               ?>"
                        data-product-index="<?= $index ?>"
                    >
                        <?= htmlspecialchars($product['name']) ?>
                    </button>

                <?php endforeach; ?>

            </div>

        </div>

        <div class="relative overflow-hidden rounded-[28px] md:rounded-[40px] bg-[#050814] min-h-[410px] md:min-h-[450px] shadow-2xl">
            <div class="absolute top-0 left-0 w-32 md:w-64 h-1 bg-red-600 z-20"></div>

            <div id="industryProductSlides" class="relative w-full">

                <?php foreach ($industryProducts as $index => $product): ?>

                    <div class="industry-product-slide
                               <?= $index === 0 ? 'block' : 'hidden' ?>"
                        data-product-slide="<?= $index ?>">

                        <div class="grid grid-cols-1 lg:grid-cols-2
                                   min-h-[550px] md:min-h-[500px]">

                            <div class="relative min-h-[320px] lg:min-h-full
                                       overflow-hidden bg-black">

                                <?php if (!empty($product['image'])): ?>

                                    <img src="<?php echo BASE_URL; ?>industry/product-solutions/<?= htmlspecialchars($product['image']) ?>"
                                        alt="<?= htmlspecialchars($product['image_alt']) ?>"
                                        class="absolute inset-0
                                               w-full h-full
                                               object-cover
                                               transition-transform
                                               duration-700
                                               hover:scale-105">

                                <?php else: ?>

                                    <div class="absolute inset-0
                                               flex items-center justify-center
                                               bg-gray-900">
                                        <span class="text-gray-500">
                                            No Image
                                        </span>
                                    </div>

                                <?php endif; ?>


                                <div class="absolute inset-0
                                           bg-gradient-to-t
                                           from-black/70
                                           via-black/10
                                           to-transparent"></div>

                                <div class="absolute
                                           left-6 md:left-10
                                           top-6 md:top-8
                                           text-[90px] md:text-[140px]
                                           leading-none
                                           font-black
                                           text-white/10">
                                <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                                </div>

                            </div>


                            <div class="flex flex-col justify-center
                                       px-5 py-6
                                       md:px-8 md:py-12
                                       lg:px-12 xl:px-16">

                                <div class="text-red-500
                                           text-xs md:text-sm
                                           font-bold
                                           tracking-[0.3em]
                                           uppercase
                                           mb-6">
                                <?= htmlspecialchars($product['category']) ?>
                                </div>

                                <h3 class="text-4xl md:text-5xl xl:text-6xl
                                           font-black
                                           text-white
                                           leading-[1.05]">
                                    <?= htmlspecialchars($product['name']) ?>
                                </h3>

                                <div class="w-20 h-1
                                           bg-red-600
                                           mt-8 mb-8"></div>

                                <p class="text-gray-300 text-lg md:text-xl
                                           leading-relaxed  max-w-2xl">
                            <?= htmlspecialchars($product['description']) ?>
                                </p>

                                <div class="mt-10">

                                    <a href="<?= htmlspecialchars($product['link']) ?>"
                                        class="inline-flex
                                               items-center
                                               gap-3
                                               px-7 py-4
                                               rounded-xl
                                               bg-red-600
                                               hover:bg-red-700
                                               text-white
                                               font-bold
                                               text-base
                                               transition-all
                                               duration-300
                                               hover:-translate-y-1
                                               shadow-lg
                                               shadow-red-600/20">
                                         Product

                                        <span class="text-xl">
                                            →
                                        </span>

                                    </a>

                                </div>


                                <div class="flex
                                           items-center
                                           justify-between
                                           mt-12
                                           pt-6
                                           border-t
                                           border-white/10">

                                    <div  class="text-gray-500
                                               text-xs
                                               font-bold
                                               tracking-[0.25em]
                                               uppercase">
                                        Select to explore more
                                    </div>

                                    <div class="text-white text-sm font-bold">

                                        <span class="text-red-500">
                            <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                                        </span>

                                        <span class="text-gray-600 mx-2">
                                            /
                                        </span>

                                        <span class="text-gray-500">
                                            <?= str_pad($productCount, 2, '0', STR_PAD_LEFT) ?>
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if ($productCount > 1): ?>

                <button type="button" id="industryProductPrev"
                    class="absolute
                           left-4 md:left-7
                           bottom-5 md:bottom-7
                           z-30
                           w-12 h-12
                           rounded-full
                           border border-white/20
                           bg-black/40
                           backdrop-blur
                           text-white
                           flex items-center justify-center
                           text-xl
                           hover:bg-red-600
                           hover:border-red-600
                           transition-all duration-300"
                    aria-label="Previous product">
                    ←
                </button>


                <button
                    type="button"
                    id="industryProductNext"
                    class="absolute
                           left-[72px] md:left-[92px]
                           bottom-5 md:bottom-7
                           z-30
                           w-12 h-12
                           rounded-full
                           border border-white/20
                           bg-black/40
                           backdrop-blur
                           text-white
                           flex items-center justify-center
                           text-xl
                           hover:bg-red-600
                           hover:border-red-600
                           transition-all duration-300"
                    aria-label="Next product">
                    →
                </button>

            <?php endif; ?>

        </div>


        <div class="mt-6">

            <div class="h-[3px]
                       w-full
                       bg-gray-200
                       rounded-full
                       overflow-hidden">

                <div id="industryProductProgress"
                    class="h-full
                           bg-red-600
                           transition-all
                           duration-500"
                    style="width: <?= 100 / $productCount ?>%;"
                ></div>

            </div>

        </div>


        <?php else: ?>
            <div class="rounded-3xl
                       bg-gray-100
                       p-16
                       text-center">

                <h3 class="text-2xl font-bold text-gray-800">
                    No products available
                </h3>

                <p class="mt-3 text-gray-500">
                    Products will appear here once they are added.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php
    $stmt = mysqli_prepare($conn, "SELECT i.slug, iss.small_heading, iss.heading, iss.description, iss.image, 
        iss.stat1_value, iss.stat1_label, iss.stat2_value, iss.stat2_label, iss.status 
        FROM industry_success_stories iss 
        JOIN industries i ON iss.industry_id = i.id 
        WHERE i.slug = ? AND iss.status = 1 AND i.slug != ''");
    mysqli_stmt_bind_param($stmt, "s", $slug);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $successStories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $successStories[] = $row;
    }
    $storyCount = count($successStories);
?>
    <!-- Client Success Stories -->
    <section class="py-4 bg-white">

        <div class="container">
    
            <div class="text-center mb-4">
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                    Client Success Stories
                </span>
                <h2 class="mt-2 mb-1 fw-bold">
                    Real Brands.
                    <span class="text-danger">Real Success.</span>
                </h2>
                <p class="text-secondary small mb-0">
                    See how our solutions are helping businesses
                    protect products and build customer trust.
                </p>
            </div>
    
            <?php if ($storyCount > 0): ?>
            <!-- Carousel -->
            <div id="successStories" class="carousel slide" data-bs-ride="carousel">
    
                <div class="carousel-inner" style="height:350px;">
    
                    <?php foreach ($successStories as $index => $story): ?>
                    <div class="carousel-item h-100 <?php echo $index === 0 ? 'active' : ''; ?>">
    
                        <div class="row g-0 mx-auto h-100 shadow border rounded-4 overflow-hidden" style="max-width:1100px;">
    
                            <!-- Image -->
                            <div class="col-lg-6 h-100">
                                <img src="<?php echo BASE_URL .'industry/success-stories/'. htmlspecialchars($story['image']); ?>"
                                    class="w-100 h-100 object-fit-cover"
                                    alt="<?php echo htmlspecialchars($story['heading']); ?>">
                            </div>
    
                            <!-- Content -->
                            <div class="col-lg-6 h-200 p-4 p-lg-5 d-flex flex-column justify-content-center bg-body-tertiary">
    
                                <small class="text-danger fw-bold">
                                    <?php echo htmlspecialchars($story['small_heading']); ?>
                                </small>
    
                                <h3 class="fw-bold mt-2 mb-2">
                                    <?php echo htmlspecialchars($story['heading']); ?>
                                </h3>
    
                                <p class="text-secondary mb-3">
                                    "<?php echo htmlspecialchars($story['description']); ?>"
                                </p>
    
                                <div class="d-flex gap-3">
                                    <div class="bg-white border rounded-3 px-3 py-2 shadow-sm">
                                        <div class="fw-bold text-danger fs-5"><?php echo htmlspecialchars($story['stat1_value']); ?></div>
                                        <small class="text-secondary"><?php echo htmlspecialchars($story['stat1_label']); ?></small>
                                    </div>
    
                                    <div class="bg-white border rounded-3 px-3 py-2 shadow-sm">
                                        <div class="fw-bold text-danger fs-5"><?php echo htmlspecialchars($story['stat2_value']); ?></div>
                                        <small class="text-secondary"><?php echo htmlspecialchars($story['stat2_label']); ?></small>
                                    </div>
                                </div>
    
                            </div>
    
                        </div>
    
                    </div>
                    <?php endforeach; ?>
    
                </div>
    
                <!-- Controls -->
                <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
    
                    <button class="btn btn-sm btn-outline-secondary rounded-circle"
                        type="button" data-bs-target="#successStories" data-bs-slide="prev">
                        ←
                    </button>
    
                    <span class="small text-secondary px-2" id="storyCounter">
                        01 / <?php echo str_pad($storyCount, 2, '0', STR_PAD_LEFT); ?>
                    </span>
    
                    <button class="btn btn-sm btn-outline-secondary rounded-circle"
                        type="button" data-bs-target="#successStories" data-bs-slide="next">
                        →
                    </button>
    
                </div>
    
            </div>
            <?php else: ?>
                <p class="text-center text-secondary">No success stories available.</p>
            <?php endif; ?>
    
        </div>
    
    </section>


</main>

<hr>
<script>

document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll(
        '.industry-product-tab');

    const slides = document.querySelectorAll(
        '.industry-product-slide');

    const prevButton = document.getElementById(
        'industryProductPrev');

    const nextButton = document.getElementById(
        'industryProductNext');

    const progress = document.getElementById(
        'industryProductProgress');

    const tabsContainer = document.getElementById(
        'industryProductTabs');



    if (!slides.length) {
        return;
    }

    let currentProduct = 0;
    function showIndustryProduct(index) {


        if (index < 0) {
            index = slides.length - 1;
        }

        if (index >= slides.length) {
            index = 0;
        }


        currentProduct = index;
        slides.forEach(function (slide) {

            slide.classList.add('hidden');
            slide.classList.remove('block');

        });


        const selectedSlide = document.querySelector(
            '[data-product-slide="' + index + '"]');

        if (selectedSlide) {
            selectedSlide.classList.remove('hidden');
            selectedSlide.classList.add('block');

        }


        tabs.forEach(function (tab, tabIndex) {

            tab.classList.remove(
                'bg-red-600',
                '!text-white',
                '!border-red-600',
                'shadow-lg');

            if (tabIndex === index) {

                tab.classList.add(
                    'bg-red-600',
                    '!text-white',
                    '!border-red-600',
                    'shadow-lg');

            }

        });



        if (progress) {
            const percentage = ((index + 1) / slides.length) * 100;
            progress.style.width = percentage + '%';
        }


        if (tabs[index]) {
            tabs[index].scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'center'
            });

        }

    }

    tabs.forEach(function (tab, index) {

        tab.addEventListener('click', function () {

            showIndustryProduct(index);

        });

    });

    if (nextButton) {
        nextButton.addEventListener('click', function () {
            showIndustryProduct(
                currentProduct + 1
            );
        });

    }

    if (prevButton) {

        prevButton.addEventListener('click', function () {
            showIndustryProduct(
                currentProduct - 1
            );

        });

    }



    document.addEventListener('keydown', function (event) {

        if (event.target.tagName === 'INPUT' ||
            event.target.tagName === 'TEXTAREA') {
            return;
        }


        if (event.key === 'ArrowRight') {
            showIndustryProduct(
                currentProduct + 1);

        }


        if (event.key === 'ArrowLeft') {
            showIndustryProduct(currentProduct - 1);

        }

    });


    let touchStartX = 0;
    let touchEndX = 0;


    const productViewer = document.getElementById(
        'industryProductSlides');


    if (productViewer) {
        productViewer.addEventListener('touchstart',
            function (event) {

                touchStartX =
                    event.changedTouches[0].screenX;

            },
            {
                passive: true
            }
        );


        productViewer.addEventListener('touchend',
            function (event) {

                touchEndX =
                    event.changedTouches[0].screenX;

                const difference =
                    touchStartX - touchEndX;

                if (difference > 50) {

                    showIndustryProduct(
                        currentProduct + 1
                    );

                }

                if (difference < -50) {

                    showIndustryProduct(
                        currentProduct - 1
                    );

                }

            },
            {
                passive: true
            }
        );

    }



    showIndustryProduct(0);

});

</script>
<?php include '../footer.php'; ?>