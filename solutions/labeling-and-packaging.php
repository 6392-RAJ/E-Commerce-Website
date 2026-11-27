<?php

include '../header.php'; 

require_once "../db.php";

$query = mysqli_query($conn,"SELECT * FROM products WHERE status = 1 
     ORDER BY id DESC LIMIT 3");
?>



<main class="bg-slate-50 pt-16 pb-20 md:pb-0">

    <section class="w-full overflow-hidden">

        <img
            src="<?php echo BASE_URL; ?>solution/breadcum-banner.png"
            alt="Labels That Protect Your Brand"
            class="block h-auto w-full object-cover"
        >

    </section>

    <nav
        aria-label="Breadcrumb"
        class="w-full border-b border-slate-200 bg-white"
    >

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <ol
                class="flex min-h-12 items-center gap-2 overflow-x-auto whitespace-nowrap py-3 text-sm"
            >

                <!-- Home -->
                <li class="flex shrink-0 items-center gap-2">

                    <a
                        href="/"
                        class="text-slate-500 transition-colors hover:text-red-600"
                    >
                        Home
                    </a>

                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>

                </li>


                <!-- Solutions -->
                <li class="flex shrink-0 items-center gap-2">

                    <a
                        href="/product/labels.php"
                        class="text-slate-500 transition-colors hover:text-red-600"
                    >
                        Solutions
                    </a>

                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>

                </li>


                <!-- Current Page -->
                <li
                    class="shrink-0 font-semibold text-slate-900"
                    aria-current="page"
                >
                    labeling-and-packaging Solutions
                </li>

            </ol>

        </div>

    </nav>



    <!-- =========================================================
         ANTI-COUNTERFEITING SOLUTIONS
    ========================================================== -->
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

                        Labeling and Packaging
                        <br>

                        <span class="text-red-600">
                            Solutions
                        </span>

                    </h2>


                    <p
                        class="text-sm leading-7 text-slate-600 sm:text-base lg:text-lg"
                    >
                        Bajaj Holographics delivers advanced holographic solutions
                        that help brands enhance product security, authenticity,
                        and visual appeal. Counterfeiting can impact revenue,
                        consumer trust, and brand reputation, making reliable
                        authentication essential for businesses seeking to protect
                        their products and maintain market credibility.
                    </p>


                    <p
                        class="mt-5 text-sm leading-7 text-slate-600 sm:text-base lg:text-lg"
                    >
                        At Bajaj Holographics, we combine advanced holographic
                        technology, innovative security features, and technical
                        expertise to develop effective anti-counterfeiting solutions.
                        Our multi-layered holographic solutions help brands
                        strengthen product authentication, prevent duplication,
                        protect consumers, and maintain the integrity of their
                        products across diverse markets.
                    </p>

                </div>



                <!-- RIGHT IMAGE -->
                <div class="flex justify-center">

                    <img
                        src="<?php echo BASE_URL; ?>solution/3.jpg"
                        alt="Anti-counterfeiting Hologram"
                        class="h-auto w-full max-w-xl rounded-2xl object-cover shadow-lg"
                    >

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
                        Labeling and Packaging
                        <span class="text-red-600">
                            Products
                        </span>
                    </h2>


                    <p class="mt-2 text-sm text-slate-600 sm:text-base">
                        Explore our range of security labels, films, and packaging
                        solutions.
                    </p>

                </div>


                <a
                    href="products.php"
                    class="inline-flex w-fit items-center text-sm font-semibold text-red-600 transition-colors hover:text-red-700 sm:text-base">

                    View All Security Products

                    <span class="material-symbols-outlined ml-1 text-[18px]">
                        arrow_forward
                    </span>

                </a>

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
                                    src="<?php echo BASE_URL; ?>solution/<?= htmlspecialchars($product['image']) ?>"
                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">


                                <!-- SECURE BADGE -->
                                <span
                                    class="absolute right-3 top-3 rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white sm:right-4 sm:top-4 sm:text-xs"
                                >
                                    Secure
                                </span>

                            </div>



                            <!-- PRODUCT CONTENT -->
                            <div
                                class="flex flex-1 flex-col p-4 sm:p-5 lg:p-6">

                                <!-- CATEGORY -->
                                <span
                                    class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-slate-400 sm:text-xs">

                                    <?= !empty($product['category'])
                                        ? htmlspecialchars($product['category'])
                                        : 'Security Packaging' ?>

                                </span>
                                <!-- PRODUCT NAME -->
                                <h3
                                    class="mb-2 text-lg font-bold text-slate-900 sm:text-xl">
                                    <?= htmlspecialchars($product['name']) ?>
                                </h3>

                                <!-- DESCRIPTION -->
                                <p
                                    class="line-clamp-2 text-sm leading-relaxed text-slate-600">
                                    Tamper-resistant security product built to
                                    prevent unauthorized replication and product
                                    diversion.
                                </p>


                                <!-- BUTTON -->
                                <div class="mt-auto pt-5">

                                    <a
                                        href="product.php?slug=<?= urlencode($product['slug']) ?>"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 transition duration-300 hover:border-red-600 hover:bg-red-600 hover:text-white sm:text-sm">

                                        View Specification

                                        <span class="material-symbols-outlined text-[16px]">
                                            chevron_right
                                        </span>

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


    <section class="bg-white py-10 sm:py-12 lg:py-16">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


            <!-- SECTION HEADER -->
            <div class="mb-8 md:mb-10">

                <h2
                    class="text-2xl font-bold text-slate-900 sm:text-3xl md:text-4xl"
                >

                    Key Advantages of

                    <span class="text-red-600">
                        Holograms
                    </span>

                </h2>


                <p class="mt-2 text-sm text-slate-600 sm:text-base">
                    Discover how anti-counterfeiting holograms protect your
                    brand and products.
                </p>

            </div>



            <?php


            $advantages = [

                [
                    'title' => 'High Security & Anti-Cloning',

                    'category' => 'Authentication',

                    'badge' => 'Unclonable',

                    'image' => 'https://image.made-in-china.com/2f0j00RyIhOPaghmzl/One-Time-Use-Anti-Counterfeiting-Label-Hologram-Security-Sticker.jpg',

                    'description' =>
                        'Created using optical master lithography, making them virtually impossible to replicate or scan using conventional tools.'
                ],

                [
                    'title' => 'Tamper-Evident Security',

                    'category' => 'Tamper Protection',

                    'badge' => 'Self-Destruct',

                    'image' => 'https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcS3as-QQgIq584WE6yaMcfrXOpI-mdguEsR_ei-3dIJLp9ARsyufbCs_65V4Q3LU5QTdwa47ObHso5AdeY',

                    'description' =>
                        'Attempts to peel or tamper with the hologram cause it to self-destruct or leave a clear void residue, preventing reuse.'
                ],

                [
                    'title' => 'Instant Visual Verification',

                    'category' => 'Brand Protection',

                    'badge' => 'Instant Check',

                    'image' => 'https://encrypted-tbn0.gstatic.com/licensed-image?q=tbn:ANd9GcT0huXpLJTc7Ss7FmyowB7J6v8JFW8l1h8ge_iPcgbTysCxDKcdwfPFazYvTDP6iVq_C0QUXOUEEDZ_XYY',

                    'description' =>
                        'Allows consumers and inspectors to authenticate genuine products instantly using natural light refractions and 3D effects.'
                ]

            ];

            ?>



            <!-- ADVANTAGE GRID -->
            <div
                class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6"
            >


                <?php if (!empty($advantages)): ?>


                    <?php foreach ($advantages as $item): ?>


                        <!-- ADVANTAGE CARD -->
                        <div
                            class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        >


                            <!-- IMAGE -->
                            <div
                                class="relative h-48 overflow-hidden bg-slate-100 sm:h-52 lg:h-56"
                            >

                                <img
                                    src="<?= htmlspecialchars($item['image']) ?>"
                                    alt="<?= htmlspecialchars($item['title']) ?>"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                >


                                <!-- BADGE -->
                                <span
                                    class="absolute right-3 top-3 rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white sm:right-4 sm:top-4 sm:text-xs"
                                >

                                    <?= htmlspecialchars($item['badge']) ?>

                                </span>

                            </div>



                            <!-- CONTENT -->
                            <div
                                class="flex flex-1 flex-col p-4 sm:p-5 lg:p-6"
                            >


                                <!-- CATEGORY -->
                                <span
                                    class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-slate-400 sm:text-xs"
                                >

                                    <?= htmlspecialchars($item['category']) ?>

                                </span>


                                <!-- TITLE -->
                                <h3
                                    class="mb-2 text-lg font-bold text-slate-900 sm:text-xl"
                                >

                                    <?= htmlspecialchars($item['title']) ?>

                                </h3>


                                <!-- DESCRIPTION -->
                                <p
                                    class="line-clamp-3 text-sm leading-relaxed text-slate-600"
                                >

                                    <?= htmlspecialchars($item['description']) ?>

                                </p>


                                <!-- BUTTON -->
                                <div class="mt-auto pt-5">

                                    <a
                                        href="advantage-details.php"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 transition duration-300 hover:border-red-600 hover:bg-red-600 hover:text-white sm:text-sm"
                                    >

                                        View Technical Specs

                                        <span class="material-symbols-outlined text-[16px]">
                                            chevron_right
                                        </span>

                                    </a>

                                </div>

                            </div>

                        </div>


                    <?php endforeach; ?>


                <?php else: ?>


                    <!-- NO ADVANTAGES -->
                    <div
                        class="col-span-full rounded-2xl border border-slate-200 bg-white py-12 text-center"
                    >

                        <p class="text-sm text-slate-500 sm:text-base">
                            No advantages data available at the moment.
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
                        <a href="mailto:info@bajajholographics.com"
                            class="group inline-flex items-center gap-2 rounded-lg bg-white px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-red-600 hover:text-white">

                            <i class="fa-solid fa-envelope text-[15px]"></i>

                            <span>Email</span>
                            <span class="transition-transform group-hover:translate-x-0.5">→</span>
                        </a>


                        <!-- PHONE -->
                        <a href="tel:+911140511234"
                            class="group inline-flex items-center gap-2 rounded-lg border border-slate-700 px-4 py-3 text-sm font-semibold text-white transition hover:border-red-500 hover:bg-red-600">

                            <i class="fa-solid fa-phone text-[14px]"></i>

                            <span>Call</span>
                            <span class="transition-transform group-hover:translate-x-0.5">→</span>
                        </a>


                        <!-- WHATSAPP -->
                        <a href="https://wa.me/911140511234"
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