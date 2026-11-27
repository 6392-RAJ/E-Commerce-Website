<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

require_once __DIR__ . '/header.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/db.php';

$query = mysqli_query(
    $conn,
    "SELECT name, slug, icon, image, status
     FROM category
     WHERE status = 1 AND slug != '' AND image != ''
     ORDER BY id DESC
     LIMIT 10"
);
if (!$query) {
    error_log('Homepage category query failed: ' . mysqli_error($conn));
}
?>
    
<section class="w-full bg-white overflow-hidden mt-14">

    <!-- Banner Slider -->
    <div id="bannerSlider"
        class="flex w-full transition-transform duration-700 ease-in-out">

       <?php

        $sql = "SELECT banner FROM home_banners WHERE banner != '' AND status = 1 ORDER BY id DESC LIMIT 3";
        
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            error_log('Homepage banner query failed: ' . mysqli_error($conn));
        }

        while ($result && ($row = mysqli_fetch_assoc($result))) {

        ?>
        
            <div class="w-full flex-shrink-0">
                <img
                    src="<?= BASE_URL; ?>home/banner/<?= htmlspecialchars($row['banner']); ?>"
                    alt="Bajaj Holographics - Advanced Hologram Solutions"
                    class="block w-full h-auto max-w-none object-contain">
            </div>
        
        <?php
        }
        ?>

    </div>

    <div
        class="relative
               -mt-8
               md:-mt-10
               flex
               items-center
               justify-center
               gap-2
               z-20">

        <button
            type="button"
            onclick="showBanner(0)"
            id="bannerDot0" class="w-10
                 h-2 rounded-full bg-red-600
                   transition-all
                   duration-300"></button>


        <button
            type="button"
            onclick="showBanner(1)"
            id="bannerDot1" class="w-2
                h-2 rounded-full
                   bg-gray-300
                   transition-all
                   duration-300"></button>

    </div>

</section>


  <!-- Clean & Elegant Corporate Stats Bar -->
    <section class="w-full py-8 lg:py-10 2xl:py-12 bg-white border-y border-slate-100">
        <div class="w-full max-w-[1800px] mx-auto px-6 lg:px-10 2xl:px-16">
    
            <div class="w-full grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8
                        divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
    
                <div class="w-full pt-4 sm:pt-0 px-4 text-center">
    
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        <span class="text-[11px] font-medium uppercase tracking-wider text-slate-400">
                            Legacy
                        </span>
                    </div>
    
                    <div class="text-3xl sm:text-4xl font-semibold text-slate-800 tracking-normal flex items-baseline justify-center">
                        <span class="counter" data-target="32">0</span>
                        <span class="text-red-600 font-normal ml-0.5">+</span>
                    </div>
    
                    <p class="mt-1 text-sm font-medium text-slate-700">
                        Years of Experience
                    </p>
    
                    <p class="text-xs text-slate-400">
                        Excellence in Innovation
                    </p>
    
                </div>
    
    
                <!-- Stat 2 -->
                <div class="w-full pt-4 sm:pt-0 px-4 text-center">
    
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        <span class="text-[11px] font-medium uppercase tracking-wider text-slate-400">
                            Clientele
                        </span>
                    </div>
    
                    <div class="text-3xl sm:text-4xl font-semibold text-slate-800 tracking-normal flex items-baseline justify-center">
                        <span class="counter" data-target="8260">0</span>
                        <span class="text-red-600 font-normal ml-0.5">+</span>
                    </div>
    
                    <p class="mt-1 text-sm font-medium text-slate-700">
                        Satisfied Customers
                    </p>
    
                    <p class="text-xs text-slate-400">
                        Trust & Reliability Worldwide
                    </p>
    
                </div>
    
    
                <!-- Stat 3 -->
                <div class="w-full pt-4 lg:pt-0 px-4 text-center">
    
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        <span class="text-[11px] font-medium uppercase tracking-wider text-slate-400">
                            Global Reach
                        </span>
                    </div>
    
                    <div class="text-3xl sm:text-4xl font-semibold text-slate-800 tracking-normal flex items-baseline justify-center">
                        <span class="counter" data-target="155">0</span>
                        <span class="text-red-600 font-normal ml-0.5">+</span>
                    </div>
    
                    <p class="mt-1 text-sm font-medium text-slate-700">
                        Countries Served
                    </p>
    
                    <p class="text-xs text-slate-400">
                        Active Presence Worldwide
                    </p>
    
                </div>
    
    
                <!-- Stat 4 -->
                <div class="w-full pt-4 lg:pt-0 px-4 text-center">
    
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        <span class="text-[11px] font-medium uppercase tracking-wider text-slate-400">
                            Ecosystem
                        </span>
                    </div>
    
                    <div class="text-3xl sm:text-4xl font-semibold text-slate-800 tracking-normal flex items-baseline justify-center">
                        <span class="counter" data-target="130">0</span>
                        <span class="text-red-600 font-normal ml-0.5">+</span>
                    </div>
    
                    <p class="mt-1 text-sm font-medium text-slate-700">
                        International Partners
                    </p>
    
                    <p class="text-xs text-slate-400">
                        Strategic Alliances
                    </p>
    
                </div>
    
            </div>
    
        </div>
    </section>
    

<!-- Hide Scrollbar -->
<style>
    /* Hide scrollbar */
    #productsSlider {
        scrollbar-width: none;
        -ms-overflow-style: none;
        scroll-behavior: smooth;
        scroll-snap-type: x mandatory;
    }

    #productsSlider::-webkit-scrollbar {
        display: none;
    }

    /* Desktop: 4 full cards */
    #productsSlider .product-card {
        flex: 0 0 calc((100% - 72px) / 4);
        min-width: 0;
        scroll-snap-align: start;
    }

    /* Tablet: 2 full cards */
    @media (max-width: 767px) {
        #productsSlider .product-card {
            flex-basis: calc((100% - 16px) / 2);
        }
    }

    /* Mobile: 1 full card */
    @media (max-width: 480px) {
        #productsSlider .product-card {
            flex-basis: 100%;
        }
    }

    /* Arrow disabled state */
    #productsPrev:disabled,
    #productsNext:disabled {
        opacity: 0.35;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>

<!-- Our - Product Section -->
<section class="w-full py-12 bg-gray-50 overflow-hidden">

    <!-- Heading -->
    <div class="w-full max-w-7xl mx-auto px-4 -mt-8">
        <div class="text-center mb-10">
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900">
                Our <span class="text-red-600">Products</span>
            </h2>

            <p class="max-w-3xl mx-auto mt-4 text-base md:text-lg leading-relaxed text-gray-600">
                Advanced solutions for anti-counterfeiting, packaging, labelling, and engagement.
            </p>
        </div>
    </div>

    <?php
    $products = [];

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $products[] = $row;
        }
    }
    ?>

    <!-- Slider Wrapper -->
    <div class="w-full max-w-[1600px] mx-auto px-3 sm:px-6 lg:px-10 -mt-8">

        <div class="flex items-center gap-2 sm:gap-4">

            <!-- LEFT ARROW -->
            <button
                type="button"
                id="productsPrev"
                aria-label="Previous products"
                class="shrink-0 w-9 h-9 sm:w-11 sm:h-11 md:w-12 md:h-12
                       rounded-full bg-white text-gray-900
                       border border-gray-300 shadow-md
                       flex items-center justify-center
                       hover:bg-red-600 hover:text-white hover:border-red-600
                       transition-colors duration-300"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 md:w-6 md:h-6"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- PRODUCTS VIEWPORT -->
            <div class="flex-1 min-w-0 overflow-hidden">
                <div
                    id="productsSlider"
                    class="flex gap-4 sm:gap-6 overflow-x-auto scroll-smooth py-4 px-1"
                >

                    <?php foreach ($products as $product) { ?>

                        <!-- Product Card -->
                        <div class="product-card">

                            <div class="group/card relative h-[350px] md:h-[420px]
                                        overflow-hidden rounded-2xl bg-black
                                        border border-gray-200 shadow-md
                                        hover:-translate-y-1 hover:shadow-xl
                                        transition-all duration-300">

                                <!-- Product Image -->
                                <a
                                    href="product/subcategory.php?slug=<?= urlencode($product['slug']) ?>"
                                    class="absolute inset-0 block"
                                >
                                    <img
                                        src="image/category/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover/card:scale-110"
                                    >
                                </a>

                                <!-- Image Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t
                                            from-black/80 via-black/20 to-transparent
                                            pointer-events-none">
                                </div>

                                <!-- Red Top Border -->
                                <div class="absolute top-0 left-0 right-0 h-1
                                            bg-red-600 scale-x-0 origin-left
                                            group-hover/card:scale-x-100
                                            transition-transform duration-500">
                                </div>

                                <!-- Product Details -->
                                <div class="absolute left-0 right-0 bottom-0 p-4 md:p-6 text-white">

                                    <h3 class="text-xl md:text-2xl font-extrabold leading-tight line-clamp-2">
                                        <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <?php if (!empty($product['category'])) { ?>
                                        <p class="mt-2 text-xs uppercase tracking-wide text-white/75">
                                            <?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                    <?php } ?>

                                    <a
                                        href="product/subcategory.php?slug=<?= urlencode($product['slug']) ?>"
                                        class="inline-flex items-center justify-center mt-4 px-5 py-2 rounded-full bg-white text-gray-900 text-sm font-bold hover:bg-red-700 hover:text-white transition-all duration-300"
                                    >
                                        View
                                    </a>

                                </div>
                            </div>
                        </div>

                    <?php } ?>

                </div>
            </div>

            <!-- RIGHT ARROW -->
            <button
                type="button"
                id="productsNext"
                aria-label="Next products"
                class="shrink-0 w-9 h-9 sm:w-11 sm:h-11 md:w-12 md:h-12
                       rounded-full bg-white text-gray-900
                       border border-gray-300 shadow-md
                       flex items-center justify-center
                       hover:bg-red-600 hover:text-white hover:border-red-600
                       transition-colors duration-300"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 md:w-6 md:h-6"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 5l7 7-7 7"/>
                </svg>
            </button>

        </div>
    </div>

</section>           
    <hr>
   <!-- Solutions Section -->
    <section class="w-full py-10 bg-violet">
    
        <!-- Section Heading -->
        <div class="relative
           w-full
           px-[clamp(1rem,3vw,4rem)]">
    
            <div class="text-center">
    
                <h2 class="text-3xl md:text-4xl font-bold mt-1 text-white">
    
                    <span class="text-black">
                        Our
                    </span>
    
                    <span class="text-red-600">
                        Solutions
                    </span>
    
                </h2>
    
                  <p class="text-black-300 text-base md:text-lg max-w-3xl mx-auto mt-3 mb-3 leading-relaxed">
                    Innovative security and authentication solutions designed to protect
                    brands, products and consumers from counterfeiting and unauthorized duplication.
                </p>
    
            </div>
    
        </div>
    
    
        <!-- Solutions Cards -->
        <div class="relative w-full px-[clamp(1rem,3vw,4rem)]">
    
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $solutions="select name,image,status,slug,heading,icon from solution_pages where status =1 and slug!='' order by name asc limit 3";
            $result = mysqli_query($conn, $solutions);
            if (!$result) {
                error_log('Homepage solutions query failed: ' . mysqli_error($conn));
            }
            while ($result && ($row = mysqli_fetch_assoc($result))) {
           
                
            ?>
                <div class="group relative overflow-hidden rounded-2xl
                            bg-white border border-gray-800
                            shadow-sm hover:shadow-xl
                            hover:-translate-y-1
                            hover:border-red-600
                            transition-all duration-300">

                    <div class="h-64 overflow-hidden relative">
                        <img class="w-full h-full object-cover
                                   transition-transform duration-500
                                   group-hover:scale-110"
                            src="<?php echo BASE_URL; ?>solution/<?php echo htmlspecialchars($row['image']); ?>"
                            alt="Anti-counterfeiting Solutions">

                        <div class="absolute inset-0
                            bg-gradient-to-t from-black/70
                            via-black/10 to-transparent">
                        </div>
    
                    </div>
    
                    <a href="/solutions/anti-counterfeiting.php?slug=<?php echo urlencode($row['slug']); ?>" class="inline-flex items-center gap-2 
                            text-red-600 font-semibold hover:text-red-700 
                            transition-colors">
                    <div class="p-6">
    
                        <div class="flex items-start gap-3 mb-4">
    
                            <div class="w-10 h-10 rounded-lg
                                        bg-red-50
                                        flex items-center justify-center
                                        text-red-600
                                        shrink-0">
    
                                <span class="material-symbols-outlined">
                                   <?php echo htmlspecialchars($row['icon']); ?>
                                </span>
    
                            </div>
    
                            <h3 class="text-xl font-bold text-slate-900 leading-snug">
                               <?php echo htmlspecialchars($row['name']); ?>
                            </h3>
    
                        </div>
    
                        <p class="text-slate-600 text-sm md:text-base leading-relaxed mb-6">
                           <?php echo htmlspecialchars($row['heading']); ?>
                        </p>
    
                             Explore Solution
                        <span class="material-symbols-outlined text-[18px] 
                        transition-transform  group-hover:translate-x-1">
                         arrow_forward
                         </span>
                         
                    </div>
                    
                  </a>
                  
                </div>
                <?php
                    }
                ?>
            </div>
    
        </div>
    
    </section>
 
    <!-- Infrastructure Section -->
<section class="w-full py-16 bg-white">

    <div class="relative
       w-full
       px-[clamp(1rem,3vw,4rem)]">

        <!-- Section Heading -->
        <div class="text-center max-w-4xl mx-auto mb-10">

            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold leading-tight">
                <span class="text-black">
                    State-of-the-art
                </span>

                <span class="text-red-600">
                    Infrastructure
                </span>
            </h2>

            <p class="text-slate-600 text-base md:text-lg mt-4 leading-relaxed">
                With the latest technologies at our disposal, our modern
                manufacturing facility delivers high-quality products with
                precision, efficiency and consistency.
            </p>

        </div>


        <!-- Slider -->
        <div id="infrastructureSlider"
            class="relative overflow-hidden rounded-2xl bg-black">

            <!-- Slides Container -->
            <div id="infrastructureTrack"
                class="flex transition-transform duration-700 ease-in-out">

                <?php
                $sql = "SELECT image, main_heading, heading FROM infrastructure_sliders WHERE image != '' AND status = 1 ORDER BY id DESC LIMIT 4";

                $result = mysqli_query($conn, $sql);
                $infra_slides = [];

                if (!$result) {
                    error_log('Homepage infrastructure query failed: ' . mysqli_error($conn));
                } else {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $infra_slides[] = $row;
                    }
                    mysqli_free_result($result);
                }

                foreach ($infra_slides as $row) {
                ?>

                    <!-- Slide -->
                    <div class="infrastructure-slide min-w-full relative">

                        <img src="<?= BASE_URL; ?>infrastructure/<?= htmlspecialchars($row['image']); ?>"
                            alt="<?= htmlspecialchars($row['main_heading']); ?>"
                            class="w-full h-[320px] md:h-[500px] object-cover">

                        <!-- Overlay -->
                        <div class="absolute inset-0
                                    bg-gradient-to-t
                                    from-black/80
                                    via-black/20
                                    to-transparent">
                        </div>

                        <!-- Caption -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">

                            <span class="text-red-500 text-sm font-semibold
                                         uppercase tracking-widest">
                                Infrastructure
                            </span>

                            <h3 class="text-white text-2xl md:text-4xl
                                       font-bold mt-2">
                                <?= htmlspecialchars($row['main_heading']); ?>
                            </h3>

                            <p class="text-gray-300 mt-2 max-w-2xl text-sm md:text-base">
                                <?= htmlspecialchars($row['heading']); ?>
                            </p>

                        </div>

                    </div>

                <?php
                }
                ?>

            </div>


            <!-- Previous Button -->
            <button
                type="button"
                id="infrastructurePrev"
                class="absolute left-4 top-1/2 -translate-y-1/2
                       w-11 h-11 md:w-12 md:h-12
                       rounded-full
                       bg-black/60
                       border border-white/30
                       text-white
                       flex items-center justify-center
                       hover:bg-red-600
                       hover:border-red-600
                       transition-all duration-300"
            >

                <span class="material-symbols-outlined">
                    arrow_back
                </span>

            </button>


            <!-- Next Button -->
            <button
                type="button"
                id="infrastructureNext"
                class="absolute right-4 top-1/2 -translate-y-1/2
                       w-11 h-11 md:w-12 md:h-12
                       rounded-full
                       bg-black/60
                       border border-white/30
                       text-white
                       flex items-center justify-center
                       hover:bg-red-600
                       hover:border-red-600
                       transition-all duration-300"
            >

                <span class="material-symbols-outlined">
                    arrow_forward
                </span>

            </button>


            <!-- Indicators -->
            <div id="infrastructureDots"
                class="absolute bottom-5 left-1/2
                       -translate-x-1/2
                       flex items-center gap-2">

                <?php foreach ($infra_slides as $i => $row) { ?>

                    <button
                        type="button"
                        data-slide="<?= $i; ?>"
                        class="infrastructure-dot <?= $i === 0 ? 'w-8 bg-red-600' : 'w-2 bg-white/60'; ?> h-1.5 rounded-full transition-all duration-300">
                    </button>

                <?php } ?>

            </div>

        </div>

    </div>

</section>
    
    <!-- ================================
     OUR EXPERTISE SECTION
    ================================ -->
    
    <?php
    
       // Fetch active industries
       $industryQuery = mysqli_query($conn,"SELECT id, name, slug,image FROM industries WHERE status = 1  AND slug != '' ORDER BY id ASC");
    
    $industries = [];
    
    if ($industryQuery) {
        while ($row = mysqli_fetch_assoc($industryQuery)) {
            $industries[] = $row;
        }
    }
    
    $industryCount = count($industries);
    
    ?>
   

    <section class="w-full py-8 md:py-10 bg-violet overflow-hidden" id="expertise">
    
        <div class="relative w-full px-[clamp(1rem,3vw,4rem)]">
    
            <!-- Heading -->
            <div class="text-center max-w-3xl mx-auto mb-7">
    
                <h2 class="text-3xl md:text-4xl font-bold text-black mt-2">
                    Our
                    <span class="text-red-600">Expertise</span>
                    Across Industries
                </h2>
    
                <p class="text-gray-600 text-sm md:text-base leading-relaxed">
                    Delivering reliable holographic, authentication and
                    brand protection solutions across a wide range of industries.
                </p>
    
            </div>
    
    
            <?php if ($industryCount > 0): ?>
    
                <!-- Slider -->
                <div class="relative px-0 md:px-8">
    
                    <!-- Viewport -->
                    <div class="overflow-hidden">
    
                        <!-- Track -->
                        <div id="expertiseTrack"
                            class="flex gap-4 transition-transform duration-500 ease-in-out">
    
                            <?php foreach ($industries as $index => $industry): ?>
    
                                <div class="expertise-slide flex-shrink-0
                                    w-full sm:w-[calc(50%-8px)]
                                    lg:w-[calc(25%-12px)]">
    
                                    <div class="group bg-white
                                        border border-gray-300
                                        overflow-hidden
                                        hover:border-red-600
                                        transition-all duration-300">
    
                                        <!-- Image -->
                                        <div class="h-[245px] md:h-[270px]
                                            bg-white flex items-center justify-center
                                            overflow-hidden">
    
                                            <a href="industry/index.php?slug=<?=  $industry['slug']; ?>">
    
                                                <img src="<?php echo BASE_URL ?>industry/<?php echo $industry['image'];?>"
                                                    alt="<?= htmlspecialchars($industry['name']) ?>"
                                                    class="w-full h-full object-contain
                                                    group-hover:scale-105
                                                    transition-transform duration-500">
    
                                            </a>
    
                                        </div>
    
    
                                        <!-- Industry Name -->
                                        <div class="border-t border-gray-200
                                            min-h-[75px]
                                            flex items-center justify-center
                                            px-3 py-4">
    
                                            <h3 class="text-lg md:text-xl
                                                font-medium text-black
                                                text-center
                                                group-hover:text-red-600
                                                transition-colors">
                                                <?= htmlspecialchars($industry['name']) ?>
                                            </h3>
    
                                        </div>
    
                                    </div>
    
                                </div>
    
                            <?php endforeach; ?>
    
                        </div>
    
                    </div>
    
    
                    <?php if ($industryCount > 4): ?>
    
                        <!-- LEFT ARROW -->
                        <button
                            type="button"
                            id="expertisePrev"
                            class="absolute left-0 top-1/2
                            -translate-y-1/2
                            w-10 h-10 md:w-11 md:h-11
                            rounded-full
                            bg-red-600 text-white
                            flex items-center justify-center
                            shadow-md
                            hover:bg-black
                            transition-all duration-300
                            z-20"
                            aria-label="Previous industry">
    
                            <span class="material-symbols-outlined text-[22px]">
                                arrow_back
                            </span>
    
                        </button>
    
    
                        <!-- RIGHT ARROW -->
                        <button type="button"
                            id="expertiseNext"
                            class="absolute right-0 top-1/2
                            -translate-y-1/2
                            w-10 h-10 md:w-11 md:h-11
                            rounded-full
                            bg-red-600 text-white
                            flex items-center justify-center
                            shadow-md
                            hover:bg-black
                            transition-all duration-300
                            z-20"
                            aria-label="Next industry">
    
                            <span class="material-symbols-outlined text-[22px]">
                                arrow_forward
                            </span>
    
                        </button>
    
                    <?php endif; ?>
    
                </div>
    
    
                <!-- Dots -->
                <?php if ($industryCount > 4): ?>
    
                    <div id="expertiseDots"
                        class="flex justify-center gap-2 mt-5"
                    ></div>
    
                <?php endif; ?>
    
    
            <?php else: ?>
    
                <!-- No Industries -->
                <div class="text-center py-10">
    
                    <p class="text-gray-500">
                        No industries available.
                    </p>
    
                </div>
    
            <?php endif; ?>
    
        </div>
    
    </section>

    <!-- =================
    
      CERTIFICATIONS & MEMBERSHIPS
    ================= -->
    <section id="certifications" class="w-full bg-white py-3 md:py-4 lg:py-5 overflow-hidden">

        <div class="w-full px-[clamp(1rem,3vw,4rem)]">


            <!-- ================= HEADER ================= -->
            <div class="text-center mb-5 md:mb-6">

                <!-- Top Label -->
                <div class="flex items-center justify-center gap-2.5 mb-3">

                    <span class="w-8 md:w-12 h-[2px] bg-red-600"></span>

                    <span class="text-[11px] md:text-xs font-bold uppercase
        tracking-[0.3em] text-gray-500">
                        Our Credentials
                    </span>

                    <span class="w-8 md:w-12 h-[2px] bg-red-600"></span>

                </div>


                <!-- Heading -->
                <h2 class="text-[clamp(1.7rem,3vw,3rem)]
       font-black leading-none tracking-tight
       text-gray-900">
                    Certifications &
                    <span class="text-red-600">
                        Memberships
                    </span>
                </h2>


                <!-- Description -->
                <p class="mx-auto mt-3 max-w-3xl text-[clamp(0.9rem,1.1vw,1.1rem)]
        leading-relaxed text-gray-600">
                    Our global certifications, accreditations and industry
                    memberships represent our commitment to quality, security,
                    innovation and trusted standards.
                </p>

            </div>


            <!-- ================= TABS ================= -->
            <div class="flex justify-center mb-7 md:mb-8">

                <div
                    class="inline-flex rounded-full border border-gray-200
            bg-gray-100 p-1">

                    <button type="button" id="certTab"
                        onclick="showCredentialTab('certifications')"

                        class="rounded-full bg-black text-white px-5
            md:px-7 py-2 md:py-2.5 text-xs md:text-sm
            font-bold transition-all duration-300">
                        Certifications & Accreditations
                    </button>


                    <button type="button" id="membershipTab"
                        onclick="showCredentialTab('memberships')"
                    class="rounded-full px-5 md:px-7 py-2 md:py-2.5
                       text-xs md:text-sm font-bold text-gray-600
                       transition-all duration-300">
                        Memberships
                    </button>

                </div>

            </div>

            <!-- CERTIFICATIONS -->

            <div id="certificationsContent">

                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,270px),1fr))] gap-5">


                    <!-- ================= CARD 1 ================= -->
                    <?php 
                    $certificate="Select type,code,name,label,image,description,status from certifications_memberships where type='certification' and status=1 ORDER BY id ASC";
                    $result=mysqli_query($conn,$certificate);
                    if (!$result) {
                        error_log('Homepage certifications query failed: ' . mysqli_error($conn));
                    }
                    $i = 1;
                    while ($result && ($row = mysqli_fetch_assoc($result))) {
                    ?>
                    
                    <div class="group relative overflow-hidden rounded-3xl
                        border border-gray-300 bg-white transition-all
                       duration-500  hover:border-red-600
                       hover:shadow-[0_18px_45px_rgba(0,0,0,0.10)]
                       hover:-translate-y-2">

                        <!-- Red Corner -->
                        <div class="absolute top-0 left-0
                           h-14 w-14 bg-red-600
                           [clip-path:polygon(0_0,100%_0,0_100%)]"></div>


                        <!-- Top Number -->
                        <span class="absolute top-4
                           right-4 text-[11px]
                           font-black tracking-[0.2em]
                            text-gray-300 group-hover:text-red-600
                            transition-colors duration-300">
                            <?php echo $i++; ?>
                        </span>


                        <div class="p-5 md:p-6">
                            <!-- Logo Area -->
                            <div class="relative
                               mx-auto flex h-32 w-32
                               md:h-36 md:w-36 items-center
                               justify-center rounded-full
                               border-2 border-gray-200
                               bg-gray-50 p-6 transition-all
                               duration-500 group-hover:border-red-600
                               group-hover:bg-white group-hover:scale-105">

                                <img src="<?= BASE_URL; ?>certifications-memberships/<?php echo htmlspecialchars($row['image']); ?>"
                                    alt="<?php echo htmlspecialchars($row['image']); ?>"

                                    class="max-h-full
                                   max-w-full
                                   object-contain">

                            </div>


                            <!-- Small Red Line -->
                            <div class="flex justify-center mt-4">

                                <span
                                    class="h-1
                                   w-8
                                   rounded-full
                                   bg-red-600"></span>

                            </div>


                            <!-- Certification Code -->
                            <div
                                class="mt-5
                               text-center
                               text-xs
                               font-black
                               uppercase
                               tracking-[0.2em]
                               text-red-600">
                               <?php echo htmlspecialchars($row['code']); ?>
                            </div>


                            <!-- Title -->
                            <h3
                                class="mt-2
                               text-center
                               text-lg md:text-xl
                               font-extrabold
                               leading-snug
                               text-gray-900">
                               <?php echo htmlspecialchars($row['name']); ?>
                            </h3>


                            <!-- Footer -->
                            <div
                                class="mt-6
                               border-t
                               border-gray-100
                               pt-3

                               flex
                               items-center
                               justify-center
                               gap-2">

                                <span
                                    class="material-symbols-outlined
                                   text-red-600
                                   text-lg">
                                    verified
                                </span>

                                <span
                                    class="text-xs
                                   font-semibold
                                   text-gray-400">
                                   <?php echo htmlspecialchars($row['label']); ?>
                                </span>

                            </div>

                        </div>

                    </div>
                    <?php
                    }
                    ?>
                    

                </div>

            </div>


            <!-- MEMBERSHIPS -->

            <div id="membershipsContent"
                class="hidden">

                <div class="grid
                   grid-cols-[repeat(auto-fit,minmax(min(100%,280px),1fr))]
                   gap-5">

                    <!-- ASPA -->
                    <?php 
                    $membership="Select type,code,name,label,image,description,status from certifications_memberships where type='membership' and status=1 ORDER BY id ASC";
                    $resultmem=mysqli_query($conn,$membership);
                    if (!$resultmem) {
                        error_log('Homepage memberships query failed: ' . mysqli_error($conn));
                    }
                    $i = 1;
                    while ($resultmem && ($row = mysqli_fetch_assoc($resultmem))) {
                    ?>
                    <div class="group
                       relative
                       overflow-hidden
                       rounded-3xl
                       border
                       border-gray-300
                       bg-white
                       p-5
                       transition-all
                       duration-500
                       hover:border-red-600
                       hover:shadow-xl
                       hover:-translate-y-2">

                        <div class="mx-auto
                           flex h-32 w-32
                           md:h-36 md:w-36
                           items-center
                           justify-center
                           rounded-full
                           border-2
                           border-gray-200
                           bg-gray-50
                           p-6
                           group-hover:border-red-600
                           transition-all
                           duration-500">

                            <img src="<?= BASE_URL; ?>certifications-memberships/<?php echo htmlspecialchars($row['image']); ?>"
                                alt="<?php echo htmlspecialchars($row['image']); ?>"
                                class="max-h-full max-w-full object-contain">

                        </div>


                        <div class="mt-5
                           text-center
                           text-xs
                           font-black
                           uppercase
                           tracking-[0.2em]
                           text-red-600">
                             <?php echo htmlspecialchars($row['code']); ?>
                        </div>


                        <h3 class="mt-2
                           text-center
                           text-xl
                           font-extrabold
                           text-gray-900">
                            <?php echo htmlspecialchars($row['name']); ?>
                        </h3>

                    </div>
                    <?php } ?>

                </div>

            </div>


            <!-- ================= BOTTOM BRAND LINE ================= -->
            <div class="mt-7 md:mt-8 flex justify-center">

                <div class="inline-flex
                   items-center
                   gap-2.5
                   rounded-full
                   border
                   border-gray-200
                   bg-gray-50
                   px-5
                   py-2.5">

                    <span class="h-2
                       w-2 rounded-full bg-red-600">
                    </span>

                    <span class="text-xs
                       md:text-sm
                       font-semibold
                       tracking-wide
                       text-gray-600">
                        Quality • Security • Innovation • Trust
                    </span>

                </div>

            </div>

        </div>

    </section>


<!--End CTA Section -->

    <section class="w-full py-10 md:py-12 bg-violet relative overflow-hidden">
    <div class="relative w-full px-[clamp(1rem,3vw,4rem)]4">

        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-8">

            <!-- Our Partners -->
            <span class="inline-block px-4 py-1 mb-3 rounded-full bg-holo-cyan/10 border border-holo-cyan/30 text-primary font-label-md text-xs tracking-wider uppercase">
                Our Partners
            </span>

            <h3 class="font-display-lg text-3xl md:text-4xl text-primary mb-3 font-bold tracking-tight">
                Trusted by
                <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-holo-cyan via-primary to-holo-violet">
                    10,000+ Brands
                </span>
            </h3>

            <p class="font-body-md text-on-surface-variant">
                Powering security, authenticity, and trust for the world's leading enterprises across
                pharmaceuticals, automotive, and FMCG sectors.
            </p>
        </div>

        <!-- Slider Viewport -->
        <div class="relative w-full max-w-8xl mx-auto overflow-hidden px-4 sm:px-6 md:px-10 lg:px-16 py-3">
        
            <!-- Inner Slider Track -->
            <div id="cleanLogoTrack" class="w-full flex items-center justify-between gap-8 md:gap-12">
        
                <!-- Logo 1: Syngenta -->
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/syngeta1.png" alt="Syngenta"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <!-- Logo 2: Emami -->
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 1.png" alt="Emami"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <!-- Logo 3: Asian Paints -->
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 2.png" alt="Asian Paints"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <!-- Logo 4: Lupin -->
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 3.png" alt="Lupin"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <!-- Logo 5: Hero -->
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 4.png" alt="Hero"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <!-- Logo 6: Bridgestone -->
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 5.png" alt="Bridgestone"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <!-- Logo 7: ITC -->
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 6.png" alt="ITC"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 7.png" alt="Zepto"
                        class="max-h-full max-w-full object-contain">
                </div>
        
                <div class="flex-shrink-0 w-[140px] md:w-[180px] h-14 md:h-16 flex justify-center items-center">
                    <img src="<?php echo BASE_URL; ?>partner/logo 8.png" alt="Swiggy"
                        class="max-h-full max-w-full object-contain">
                </div>
        
            </div>
        </div>

<!-- Slick / Pagination Dots -->
        <div class="flex items-center justify-center gap-3 mt-4" id="sliderDots">
        
        </div>

        <!-- Trust Badges -->
        <!--<div-->
        <!--    class="mt-6 text-center flex flex-wrap items-center justify-center gap-6 text-on-surface-variant/70 font-label-md text-xs uppercase tracking-wider">-->

        <!--    <span class="flex items-center gap-1.5">-->
        <!--        <span class="w-1.5 h-1.5 rounded-full bg-holo-cyan"></span>-->
        <!--        Pharmaceutical-->
        <!--    </span>-->

        <!--    <span class="flex items-center gap-1.5">-->
        <!--        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>-->
        <!--        Automotive-->
        <!--    </span>-->

        <!--    <span class="flex items-center gap-1.5">-->
        <!--        <span class="w-1.5 h-1.5 rounded-full bg-holo-violet"></span>-->
        <!--        Government & Retail-->
        <!--    </span>-->

        <!--</div>-->

    </div>
</section>

<!--<section class="p:10">-->

<!--    <div class"container">-->

<!--        <img src="<?php echo BASE_URL;?>maps/world.png" -->

<!--        alt="" class="p:10;">-->

<!--    </div>-->

<!--</section>-->

        <section class="w-full py-5 bg-white">
            <div class="container">
                <!-- Main Centered Heading -->
                <div class="row text-center mb-5">
                    <div class="col-12">
                        <h2 class="display-6 fw-bold text-dark">
                            We Serve In <span class="text-danger">These Countries</span>
                        </h2>
                    </div>
                </div>
        
                <!-- Stats Counter Row (Horizontal Align) -->
                <div class="row text-center justify-content-center align-items-center mb-5 g-4">
                    <!-- Item 1 -->
                    <div class="col-12 col-md-4 border-end">
                        <div class="display-4 fw-bold text-danger mb-1">
                            8,260+
                        </div>
                        <div class="fs-5 text-secondary">
                            Satisfied Customers
                        </div>
                    </div>
        
                    <!-- Item 2 -->
                    <div class="col-12 col-md-4 border-end">
                        <div class="display-4 fw-bold text-danger mb-1">
                            155+
                        </div>
                        <div class="fs-5 text-secondary">
                            Countries Served
                        </div>
                    </div>
        
                    <!-- Item 3 -->
                    <div class="col-12 col-md-4">
                        <div class="display-4 fw-bold text-danger mb-1">
                            130+
                        </div>
                        <div class="fs-5 text-secondary">
                            International Partners
                        </div>
                    </div>
                </div>
        
                <!-- World Map Image -->
                <div class="row justify-content-center">
                    <div class="col-12 text-center">
                        <img src="<?php echo BASE_URL;?>maps/map_4.jpeg" alt="World Map" class="img-fluid">
                    </div>
                </div>
            </div>
        </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>