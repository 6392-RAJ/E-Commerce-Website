<?php
$slug=$_GET['slug'];
include '../header.php'; 

require_once "../db.php";

$query = mysqli_query($conn,"SELECT sp.slug,sps.type,sps.short_name,sps.name,sps.small_heading,sps.description,sps.image,sps.meta_title,sps.meta_description FROM solution_products sps
    LEFT JOIN solution_pages sp on sp.id=sps.solution_page_id 
    WHERE sps.status=1 and sp.slug='$slug' order by 'id' desc limit 3");
    



$banner="SELECT sb.image,sp.name as solutionname,sp.slug,sb.solution_page_id,sb.heading,sb.description,sb.small_heading,sb.status,hp.name as hpname,hp.description as hpdescription,hp.image as hpimage FROM solution_banners sb
    LEFT JOIN solution_pages sp on sp.id=sb.solution_page_id 
    LEFT JOIN hologram_products hp on sp.id=hp.solution_page_id
    WHERE sb.status=1 and sp.slug='$slug'";

$sql1=mysqli_query($conn,$banner);
$result=mysqli_fetch_assoc($sql1);

?>



<main class="bg-slate-50 pt-16 pb-20 md:pb-0">

    <section class="w-full overflow-hidden">

        <img
            src="<?php echo BASE_URL; ?>solution/<?php  echo $result['image']; ?>"
            alt="Labels That Protect Your Brand"
            class="block h-auto w-full object-cover"
        >

    </section>

    <nav
        aria-label="Breadcrumb"
        class="w-full border-b border-slate-200 bg-white"
    >

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <ol class="flex min-h-12 items-center gap-2 overflow-x-auto whitespace-nowrap py-3 text-sm">

                <!-- Home -->
                <li class="flex shrink-0 items-center gap-2">

                    <a href="/"
                        class="text-slate-500 transition-colors hover:text-red-600">
                        Home
                    </a>

                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>

                </li>


                <!-- Solutions -->
                <!--<li class="flex shrink-0 items-center gap-2">-->

                <!--    <ahref="product/labels.php"-->
                <!--        class="text-slate-500 transition-colors hover:text-red-600">-->
                <!--        Solutions-->
                <!--    </a>-->

                <!--    <span class="material-symbols-outlined text-[18px] text-slate-400">-->
                <!--        chevron_right-->
                <!--    </span>-->

                <!--</li>-->


                <!-- Current Page -->
                <li class="shrink-0 font-semibold text-slate-900"
                    aria-current="page">
                   <?php  echo $result['hpname']; ?>
                </li>

            </ol>

        </div>

    </nav>

    <section class="bg-white py-10 sm:py-12 lg:py-16">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div
                class="grid grid-cols-1 items-center gap-8 md:grid-cols-2 lg:gap-12"
            >


                <!-- LEFT CONTENT -->
                <div>

                    <h2
                        class="mb-5 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl lg:text-5xl"
                    >

                       <?php  echo $result['hpname']; ?>
                        <br>

                        <span class="text-red-600">
                            Solutions
                        </span>

                    </h2>


                    <p
                        class="text-sm leading-7 text-slate-600 sm:text-base lg:text-lg"
                    >
                        <?php echo nl2br(htmlspecialchars($result['hpdescription'])); ?>
                    </p>


               

                </div>



                <!-- RIGHT IMAGE -->
                <div class="flex justify-center">

                    <img
                        src="<?php echo BASE_URL; ?>solution/hologramproducts/<?php  echo $result['hpimage']; ?>"
                        alt="Anti-counterfeiting Hologram"
                        class="h-auto w-full max-w-xl rounded-2xl object-cover shadow-lg"
                    >

                </div>

            </div>

        </div>

    </section>
    
    <section class="relative overflow-hidden bg-white py-16 md:py-24">
    
        <!-- Decorative Background -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-red-50 rounded-full blur-3xl opacity-50"></div>
    
        <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
    
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
    
                <div class="lg:col-span-5">
    
                    <!-- Small Heading -->
                    <div class="flex items-center gap-4 mb-5">
    
                        <span class="text-sm md:text-base font-bold
                                     tracking-[0.25em]
                                     uppercase
                                     text-red-600">
    
                            Why Bajaj Holographics
    
                        </span>
    
                        <span class="w-24 h-px bg-red-500"></span>
    
                    </div>
    
    
                    <!-- Main Heading -->
                    <h2 class="text-4xl sm:text-5xl lg:text-6xl
                               font-black
                               leading-[0.95]
                               tracking-tight
                               text-black">
    
                        Security That
                        <br>
    
                        Makes Your
                        <br>
    
                        <span class="text-red-600">
                            Brand Stronger
                        </span>
    
                    </h2>
    
    
                    <!-- Description -->
                    <p class="mt-7 text-base md:text-lg
                              leading-relaxed
                              text-gray-600
                              max-w-xl">
    
                        Our holographic solutions go beyond appearance —
                        they protect your products, build customer trust
                        and give your brand a powerful edge in the market.
    
                    </p>

    
                    <div class="grid grid-cols-3
                                gap-3
                                md:gap-5
                                mt-9
                                pt-7
                                border-t border-gray-200">
    
    
                        <!-- Trust 1 -->
                        <div class="text-center">
    
                            <div class="mx-auto w-12 h-12 md:w-14 md:h-14
                                        flex items-center justify-center
                                        rounded-full
                                        border-2 border-red-600
                                        text-red-600">
    
                                <!-- Shield Icon -->
                                <svg class="w-6 h-6 md:w-7 md:h-7"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
    
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z">
                                    </path>
    
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M9 12l2 2 4-4">
                                    </path>
    
                                </svg>
    
                            </div>
    
    
                            <p class="mt-3 text-[10px] md:text-xs
                                      font-extrabold
                                      uppercase
                                      leading-tight
                                      text-gray-800">
    
                               <?php  echo $result['solutionname']; ?>
    
                            </p>
    
                        </div>
    
    
                        <!-- Trust 2 -->
                        <div class="text-center
                                    border-l border-gray-300">
    
                            <div class="mx-auto w-12 h-12 md:w-14 md:h-14
                                        flex items-center justify-center
                                        rounded-full
                                        border-2 border-red-600
                                        text-red-600">
    
                                <!-- Premium Icon -->
                                <svg class="w-6 h-6 md:w-7 md:h-7"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
    
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 3l2.5 5.1 5.5.8-4 4 1 5.5-5-2.7-5 2.7 1-5.5-4-4 5.5-.8L12 3z">
                                    </path>
    
                                </svg>
    
                            </div>
    
    
                            <p class="mt-3 text-[10px] md:text-xs
                                      font-extrabold
                                      uppercase
                                      leading-tight
                                      text-gray-800">
    
                                Premium
                                <br>
                                Brand Image
    
                            </p>
    
                        </div>
    
    
                        <!-- Trust 3 -->
                        <div class="text-center
                                    border-l border-gray-300">
    
                            <div class="mx-auto w-12 h-12 md:w-14 md:h-14
                                        flex items-center justify-center
                                        rounded-full
                                        border-2 border-red-600
                                        text-red-600">
    
                                <!-- Handshake Icon -->
                                <svg class="w-6 h-6 md:w-7 md:h-7"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
    
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M8 12l2 2a2 2 0 003 0l1-1">
                                    </path>
    
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M4 10l4-4 4 2 3-1 5 4-3 3">
                                    </path>
    
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M4 10l-2 2 4 5 3-2">
                                    </path>
    
                                </svg>
    
                            </div>
    
    
                            <p class="mt-3 text-[10px] md:text-xs
                                      font-extrabold
                                      uppercase
                                      leading-tight
                                      text-gray-800">
    
                                Trust
                                <br>
                                Everywhere
    
                            </p>
    
                        </div>
    
                    </div>
    
    
                    <div class="relative mt-10 hidden md:block">
    
                        <!-- Red Decorative Shape -->
                        <div class="absolute
                                    -left-16
                                    bottom-0
                                    w-40
                                    h-40
                                    bg-red-600
                                    rounded-tr-[80px]
                                    -z-0">
                        </div>
    
    
                        <!-- Image -->
                        <div class="relative z-10">
    
                            <img
                                src="<?php echo BASE_WEBSITE_URL;  ?>image/solution/hologramproducts/<?php  echo $result['hpimage']; ?>"
                                alt="Holographic Security Foil"
                                class="w-full
                                       max-w-lg
                                       h-[180px]
                                       object-contain
                                       object-left-bottom
                                       drop-shadow-2xl" style="margin-left:140px;">
    
                        </div>
    
    
    
                    </div>
    
                </div>
    
    
                <div class="lg:col-span-7 space-y-5">

    
                    <div class="group relative
                                bg-white
                                rounded-2xl
                                border border-gray-200
                                shadow-sm
                                overflow-hidden
                                hover:shadow-xl
                                hover:-translate-y-1
                                transition-all
                                duration-300">
    
    
                        <div class="flex items-stretch min-h-[190px]">
    
    
                            <!-- Number -->
                            <div class="relative
                                        w-20 md:w-24
                                        flex-shrink-0
                                        bg-red-600
                                        flex items-center justify-center
                                        overflow-hidden">
    
                                <span class="absolute
                                             text-7xl md:text-8xl
                                             font-black
                                             text-white/10
                                             -right-3
                                             top-0">
    
                                    01
    
                                </span>
    
                                <span class="relative
                                             text-2xl md:text-3xl
                                             font-black
                                             text-white">
    
                                    01
    
                                </span>
    
                            </div>
    
    
                            <!-- Icon -->
                            <div class="hidden sm:flex
                                        w-24
                                        items-center
                                        justify-center">
    
                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-gray-50
                                            border border-gray-200
                                            flex items-center justify-center
                                            text-red-600
                                            group-hover:bg-red-50
                                            transition">
    
                                    <svg class="w-8 h-8"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
    
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z">
                                        </path>
    
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M9 12l2 2 4-4">
                                        </path>
    
                                    </svg>
    
                                </div>
    
                            </div>
    
    
                            <!-- Content -->
                            <div class="flex-1
                                        py-6
                                        px-5
                                        md:py-8
                                        md:px-5">
    
                                <h3 class="text-xl md:text-2xl
                                           font-black
                                           leading-tight
                                           text-gray-900">
    
                                    Customizable
    
                                    <span class="text-red-600">
                                        Security Features
                                    </span>
    
                                </h3>
    
    
                                <p class="mt-3
                                          text-sm md:text-base
                                          leading-relaxed
                                          text-gray-500
                                          max-w-xl">
    
                                    Add tailor-made visible or hidden security
                                    features based on your product, application
                                    and security needs.
    
                                </p>
    
                            </div>
    
    
                            <!-- Arrow -->
                            <div class="hidden md:flex
                                        w-20
                                        items-center
                                        justify-center">
    
                                <div class="w-12 h-12
                                            rounded-full
                                            border border-gray-200
                                            flex items-center justify-center
                                            text-red-600
                                            group-hover:bg-red-600
                                            group-hover:text-white
                                            group-hover:border-red-600
                                            transition-all">
    
                                    <svg class="w-5 h-5"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
    
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 12h14M13 6l6 6-6 6">
                                        </path>
    
                                    </svg>
    
                                </div>
    
                            </div>
    
                        </div>
    
                    </div>
    
    
                    <div class="group relative
                                bg-white
                                rounded-2xl
                                border border-gray-200
                                shadow-sm
                                overflow-hidden
                                hover:shadow-xl
                                hover:-translate-y-1
                                transition-all
                                duration-300">
    
    
                        <div class="flex items-stretch min-h-[190px]">
    
    
                            <!-- Number -->
                            <div class="relative
                                        w-20 md:w-24
                                        flex-shrink-0
                                        bg-black
                                        flex items-center justify-center
                                        overflow-hidden">
    
                                <span class="absolute
                                             text-7xl md:text-8xl
                                             font-black
                                             text-white/10
                                             -right-3
                                             top-0">
    
                                    02
    
                                </span>
    
                                <span class="relative
                                             text-2xl md:text-3xl
                                             font-black
                                             text-white">
    
                                    02
    
                                </span>
    
                            </div>
    
    
                            <!-- Icon -->
                            <div class="hidden sm:flex
                                        w-24
                                        items-center
                                        justify-center">
    
                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-gray-50
                                            border border-gray-200
                                            flex items-center justify-center
                                            text-black
                                            group-hover:bg-gray-100
                                            transition">
    
                                    <svg class="w-8 h-8"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
    
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M13 3L4 14h7l-1 7 10-12h-7l0-6z">
                                        </path>
    
                                    </svg>
    
                                </div>
    
                            </div>
    
    
                            <!-- Content -->
                            <div class="flex-1
                                        py-6
                                        px-5
                                        md:py-8
                                        md:px-5">
    
                                <h3 class="text-xl md:text-2xl
                                           font-black
                                           leading-tight
                                           text-gray-900">
    
                                    Enhanced
    
                                    <span class="text-red-600">
                                        Durability
                                    </span>
    
                                </h3>
    
    
                                <p class="mt-3
                                          text-sm md:text-base
                                          leading-relaxed
                                          text-gray-500
                                          max-w-xl">
    
                                    Holographic security features are designed
                                    for lasting performance, helping protect
                                    products from tampering and unauthorized
                                    alteration.
    
                                </p>
    
                            </div>
    
    
                            <!-- Arrow -->
                            <div class="hidden md:flex
                                        w-20
                                        items-center
                                        justify-center">
    
                                <div class="w-12 h-12
                                            rounded-full
                                            border border-gray-200
                                            flex items-center justify-center
                                            text-red-600
                                            group-hover:bg-red-600
                                            group-hover:text-white
                                            group-hover:border-red-600
                                            transition-all">
    
                                    <svg class="w-5 h-5"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
    
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 12h14M13 6l6 6-6 6">
                                        </path>
    
                                    </svg>
    
                                </div>
    
                            </div>
    
                        </div>
    
                    </div>
    
    
                    <div class="group relative
                                bg-white
                                rounded-2xl
                                border border-gray-200
                                shadow-sm
                                overflow-hidden
                                hover:shadow-xl
                                hover:-translate-y-1
                                transition-all
                                duration-300">
    
    
                        <div class="flex items-stretch min-h-[190px]">
    
    
                            <!-- Number -->
                            <div class="relative
                                        w-20 md:w-24
                                        flex-shrink-0
                                        bg-red-600
                                        flex items-center justify-center
                                        overflow-hidden">
    
                                <span class="absolute
                                             text-7xl md:text-8xl
                                             font-black
                                             text-white/10
                                             -right-3
                                             top-0">
    
                                    03
    
                                </span>
    
                                <span class="relative
                                             text-2xl md:text-3xl
                                             font-black
                                             text-white">
    
                                    03
    
                                </span>
    
                            </div>
    
    
                            <!-- Icon -->
                            <div class="hidden sm:flex
                                        w-24
                                        items-center
                                        justify-center">
    
                                <div class="w-16 h-16
                                            rounded-2xl
                                            bg-gray-50
                                            border border-gray-200
                                            flex items-center justify-center
                                            text-red-600
                                            group-hover:bg-red-50
                                            transition">
    
                                    <svg class="w-8 h-8"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
    
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M8 7V4m0 0H5m3 0l-4 4m12 9v3m0 0h3m-3 0l4-4M4 17l4 4m0 0v-3m0 3H5m15-14l-4-4m0 0v3m0-3h3">
                                        </path>
    
                                    </svg>
    
                                </div>
    
                            </div>
    
    
                            <!-- Content -->
                            <div class="flex-1
                                        py-6
                                        px-5
                                        md:py-8
                                        md:px-5">
    
                                <h3 class="text-xl md:text-2xl
                                           font-black
                                           leading-tight
                                           text-gray-900">
    
                                    Versatile
    
                                    <span class="text-red-600">
                                        Solutions
                                    </span>
    
                                </h3>
    
    
                                <p class="mt-3
                                          text-sm md:text-base
                                          leading-relaxed
                                          text-gray-500
                                          max-w-xl">
    
                                    Suitable for a wide range of industries
                                    including Pharma, FMCG, Automotive,
                                    Banking and more.
    
                                </p>
    
                            </div>
    
    
                            <!-- Arrow -->
                            <div class="hidden md:flex
                                        w-20
                                        items-center
                                        justify-center">
    
                                <div class="w-12 h-12
                                            rounded-full
                                            border border-gray-200
                                            flex items-center justify-center
                                            text-red-600
                                            group-hover:bg-red-600
                                            group-hover:text-white
                                            group-hover:border-red-600
                                            transition-all">
    
                                    <svg class="w-5 h-5"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
    
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 12h14M13 6l6 6-6 6">
                                        </path>
    
                                    </svg>
    
                                </div>
    
                            </div>
    
                        </div>
    
                    </div>
    
                    <div class="relative
                                mt-7
                                rounded-2xl
                                bg-red-50
                                border border-red-100
                                px-6
                                py-5
                                md:px-8
                                md:py-6
                                overflow-hidden">
    
                        <div class="absolute
                                    left-0
                                    top-0
                                    bottom-0
                                    w-1
                                    bg-red-600">
                        </div>
    
    
                        <div class="flex flex-col
                                    md:flex-row
                                    md:items-center
                                    md:justify-between
                                    gap-4">
    
                            <p class="text-base md:text-lg
                                      italic
                                      font-medium
                                      text-gray-800">
    
                                “Advanced holography.
                                A safer tomorrow for your brand.”
    
                            </p>
    
    
                            <div class="flex items-center gap-3">
    
                                <span class="w-10 h-px bg-red-600"></span>
    
                                <span class="text-xs
                                             font-black
                                             tracking-[0.25em]
                                             text-red-600
                                             whitespace-nowrap">
    
                                    BAJAJ HOLOGRAPHICS
    
                                </span>
    
                            </div>
    
                        </div>
    
                    </div>
    
    
                </div>
    
            </div>
    
        </div>
    
    </section>

    <section class="bg-slate-50 py-10 sm:py-12 lg:py-16">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            <!-- SECTION HEADER -->
            <div
                class="mb-8 flex flex-col gap-4 md:mb-10 md:flex-row md:items-end md:justify-between"
            >

                <div>

                    <h2
                        class="text-2xl font-bold text-slate-900 sm:text-3xl md:text-4xl"
                    >
                            <?php  echo $result['solutionname']; ?>
                        <span class="text-red-600">
                            Products
                        </span>
                    </h2>


                    <p class="mt-2 text-sm text-slate-600 sm:text-base">
                        Explore our range of security labels, films, and packaging
                        solutions.
                    </p>

                </div>


                <!--<a-->
                <!--    href="products.php"-->
                <!--    class="inline-flex w-fit items-center text-sm font-semibold text-red-600 transition-colors hover:text-red-700 sm:text-base">-->

                <!--    View All Security Products-->

                <!--    <span class="material-symbols-outlined ml-1 text-[18px]">-->
                <!--        arrow_forward-->
                <!--    </span>-->

                <!--</a>-->

            </div>



            <!-- PRODUCT GRID -->
            <div
                class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">

                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php while ($product = mysqli_fetch_assoc($query)): ?>


                        <div
                            class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">


                            <!-- IMAGE -->
                            <div
                                class="relative h-48 overflow-hidden bg-slate-100 sm:h-52 lg:h-56">

                                <img
                                    src="<?php echo BASE_URL; ?>solution/products/<?php  echo htmlspecialchars($product['image']) ?>"
                                    alt="<?php echo  htmlspecialchars($product['name']) ?>"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">


                                <!-- SECURE BADGE -->
                                <span
                                    class="absolute right-3 top-3 rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white sm:right-4 sm:top-4 sm:text-xs"
                                >
                                    <?php  echo $product['type']; ?>
                                </span>

                            </div>

                            <div
                                class="flex flex-1 flex-col p-4 sm:p-5 lg:p-6">

                                
                                <span
                                    class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-slate-400 sm:text-xs">

                                     <?php  echo $product['short_name'] ?>

                                </span>
                                
                                <h3
                                    class="mb-2 text-lg font-bold text-slate-900 sm:text-xl">
                                    <?= htmlspecialchars($product['name']) ?>
                                </h3>

                               
                                <p
                                    class="line-clamp-2 text-sm leading-relaxed text-slate-600">
                                        <?php  echo $product['small_heading']; ?>
                                </p>

                                <div class="mt-auto pt-5">

                                    <a
                                        href="product.php?slug=<?= urlencode($product['slug']) ?>"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 transition duration-300 hover:border-red-600 hover:bg-red-600 hover:text-white sm:text-sm">

                                        Product

                                        <!--<span class="material-symbols-outlined text-[16px]">-->
                                        <!--    chevron_right-->
                                        <!--</span>-->

                                    </a>

                                </div>

                            </div>

                        </div>


                    <?php endwhile; ?>


                <?php else: ?>


                    <!-- NO PRODUCTS -->
                    <div
                        class="col-span-full rounded-2xl border border-slate-200 bg-white py-12 text-center">

                        <p class="text-sm text-slate-500 sm:text-base">
                            No products available at the moment.
                        </p>

                    </div>


                <?php endif; ?>

            </div>

        </div>

    </section>
    

</main>



    <section class="bg-white py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-950 px-6 py-8 sm:px-10 sm:py-10">

                <!-- Subtle accent -->
                <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-red-600/10"></div>

                <div class="relative flex flex-col gap-7 lg:flex-row lg:items-center lg:justify-between">

                    <!-- Content -->
                    <div>
                        <div class="mb-3 flex items-center gap-2">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                            <span class="text-xs font-bold uppercase tracking-[0.18em] text-red-400">
                                Enquire Now
                            </span>
                        </div>

                        <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Ready to protect your products?
                        </h2>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">
                            Connect with our team to discuss authentication and
                            anti-counterfeiting solutions for your brand.
                        </p>
                    </div>

                    <!-- Contact Options -->
                    <div class="flex flex-wrap gap-3">

                        <!-- EMAIL -->
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=sales%40bajajholographics.com"
                            target="_blank"rel="noopener noreferrer"
                      class="group inline-flex items-center gap-2 rounded-lg bg-white px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-red-600 hover:text-black">
                        <i class="fa-solid fa-envelope text-[15px]"></i>
                        <span>Email</span>
                        <span class="transition-transform group-hover:translate-x-0.5"
                        </span>
                    </a>

                        <!-- PHONE -->
                    <a href="tel:+919810156578"class="group inline-flex items-center gap-2 rounded-lg border border-slate-700 px-4 py-3 text-sm font-semibold text-white transition hover:border-red-500 hover:bg-red-600">
                      <i class="fa-solid fa-phone text-[14px]"></i>
                      <span>Call</span>
                      <span class="transition-transform group-hover:translate-x-0.5">→
                      </span>
                    </a>


                     <!-- WHATSAPP -->
                    <a href="https://wa.me/919810156578"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group inline-flex items-center gap-2 rounded-lg border border-slate-700 px-4 py-3 text-sm font-semibold text-white transition hover:border-red-500 hover:bg-red-600">

                        <i class="fa-brands fa-whatsapp text-[17px]"></i>

                        <span>WhatsApp</span>
                        <span class="transition-transform group-hover:translate-x-0.5">→</span>
                    </a>

                    </div>

                </div>

            </div>

        </div>
    </section>



<?php include '../footer.php'; ?>