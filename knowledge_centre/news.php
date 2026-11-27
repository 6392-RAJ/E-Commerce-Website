<?php include '../header.php'; ?>

<main class="bg-[#f8f9fb]">

    <!-- =========================================================
         NEWS BANNER — UNCHANGED
    ========================================================== -->
    
<section class="w-full m-0 p-0 overflow-hidden">
    <img
        src="<?php echo BASE_WEBSITE_URL; ?>image/solution/news.png"
        alt="News"
        width="2048"
        height="682"
        class="block w-full h-auto max-w-none m-0 p-0">
</section>



    <!--  BREADCRUMB — UNCHANGED -->
    <nav
        aria-label="Breadcrumb"
        class="w-full border-b border-slate-200 bg-white">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <ol
                class="flex min-h-12 items-center gap-2 overflow-x-auto whitespace-nowrap py-3 text-sm">

                <li class="flex shrink-0 items-center gap-2">

                    <a
                        href="/test_holographic/"
                        class="text-slate-500 transition-colors hover:text-red-600">
                        Home
                    </a>

                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>

                </li>

                <!--<li class="flex shrink-0 items-center gap-2">-->

                <!--  <a-->
                <!--     href="<?php echo BASE_WEBSITE_URL; ?>"-->
                <!--     class="text-slate-500 transition-colors hover:text-red-600">-->
                <!--     Knowledge Centre-->
                <!--  </a>-->

                <!--    <span class="material-symbols-outlined text-[18px] text-slate-400">-->
                <!--        chevron_right-->
                <!--    </span>-->

                <!--</li>-->

                <li
                    class="shrink-0 font-semibold text-slate-900"
                    aria-current="page">
                    News
                </li>

            </ol>

        </div>

    </nav>



    <!-- NEWS CONTENT -->
    <section class="py-5">

        <div class="container">

            <!-- NEWS GRID -->
            <div class="row g-4 align-items-stretch">


                <!-- CARD 1 -->
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="group overflow-hidden rounded-3 border bg-white h-100 d-flex flex-column">

                <img
                src="<?php echo BASE_WEBSITE_URL; ?>image/solution/news_1.png"
                alt="Company News" class="w-100 object-fit-cover"
                 style="height: 180px;">

                        <div class="p-4 d-flex flex-column flex-grow-1">

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="text-danger small fw-semibold">
                                    Company
                                </span>

                                <span class="text-secondary small">
                                    Sep 01, 2026
                                </span>

                            </div>

                            <h2 class="h5 mt-3 mb-2">
                                Latest news and updates from our company
                            </h2>

                            <p class="text-secondary small mb-3">
                                Discover the latest developments, announcements and updates from our team.
                            </p>

                            <a href="#"
                                class="mt-auto inline-flex items-center justify-center gap-2 rounded-md border border-red-600 bg-red-600 px-4 py-2 text-sm fw-semibold text-white text-decoration-none">
                                Read article <span>→</span>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- CARD 2 -->
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="group overflow-hidden rounded-3 border bg-white h-100 d-flex flex-column">

                 <img
                     src="<?php echo BASE_WEBSITE_URL; ?>image/solution/news_1.png"
                       alt="Company News" class="w-100 object-fit-cover"
                         style="height: 180px;">

                        <div class="p-4 d-flex flex-column flex-grow-1">

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="text-danger small fw-semibold">
                                    Product
                                </span>

                                <span class="text-secondary small">
                                    Aug 28, 2026
                                </span>

                            </div>

                            <h2 class="h5 mt-3 mb-2">
                                New product updates and improvements
                            </h2>

                            <p class="text-secondary small mb-3">
                                Learn about the latest improvements and new features.
                            </p>

                            <a href="#"
                                class="mt-auto inline-flex items-center justify-center gap-2 rounded-md border border-red-600 bg-red-600 px-4 py-2 text-sm fw-semibold text-white text-decoration-none">
                                Read article <span>→</span>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- CARD 3 -->
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="group overflow-hidden rounded-3 border bg-white h-100 d-flex flex-column">

            <img
                src="<?php echo BASE_WEBSITE_URL; ?>image/solution/news_1.png"
                alt="Company News" class="w-100 object-fit-cover"
                 style="height: 180px;">

                        <div class="p-4 d-flex flex-column flex-grow-1">

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="text-danger small fw-semibold">
                                    Industry
                                </span>

                                <span class="text-secondary small">
                                    Aug 22, 2026
                                </span>

                            </div>

                            <h2 class="h5 mt-3 mb-2">
                                Insights and trends shaping our industry
                            </h2>

                            <p class="text-secondary small mb-3">
                                Explore useful insights and trends in our industry.
                            </p>

                            <a href="#"
                                class="mt-auto inline-flex items-center justify-center gap-2 rounded-md border border-red-600 bg-red-600 px-4 py-2 text-sm fw-semibold text-white text-decoration-none">
                                Read article <span>→</span>
                            </a>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </section>



</main>

<?php include '../footer.php'; ?>