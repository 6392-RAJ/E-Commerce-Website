<?php include '../header.php'; ?>

<style>
    #expertise .expertise-slide img {
        width: 100% !important;
        height: 100% !important;
        display: block;
        object-fit: cover !important;
        object-position: center !important;
    }

    #expertise .expertise-slide>div {
        width: 100%;
    }

    @media (max-width: 639px) {
        #expertise .expertise-slide img {
            object-fit: cover !important;
        }
    }
</style>

<main class="bg-[#f8f9fb]">

    <!-- NEWS BANNER -->
    <section class="w-full m-0 p-0 overflow-hidden">
        <img src="<?php echo BASE_WEBSITE_URL; ?>image/banner/infra-banner.png"
        alt="Infrastructure" width="2048" height="682" class="block w-full h-auto max-w-none m-0 p-0">
    </section>


    <!--  BREADCRUMB -->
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

                <!--    <a-->
                <!--      href="<?php echo BASE_WEBSITE_URL; ?>"-->
                <!--     class="text-slate-500 transition-colors hover:text-red-600">-->
                <!--      Knowledge Centre-->
                <!--   </a>-->

                <!--    <span class="material-symbols-outlined text-[18px] text-slate-400">-->
                <!--        chevron_right-->
                <!--    </span>-->

                <!--</li>-->

                <li
                    class="shrink-0 font-semibold text-slate-900"
                    aria-current="page">
                    Infrastructure
                </li>

            </ol>

        </div>

    </nav>



    <!-- TECHNOLOGY & INFRASTRUCTURE -->
    <section class="py-5">

        <div class="container">

            <div class="row align-items-center g-5">

                <!-- LEFT CONTENT -->
                <div class="col-12 col-lg-6">

                    <span class="text-danger small fw-semibold text-uppercase">
                        Technology & Infrastructure
                    </span>

                    <h2 class="display-6 fw-semibold mt-3 mb-3">
                        Built on Technology. <br>
                        Driven by Precision.
                    </h2>

                    <p class="text-secondary mb-4">
                        Bajaj Holographics combines advanced technology,
                        modern infrastructure, and precise manufacturing
                        to deliver secure and high-quality holographic solutions.
                    </p>

                    <div class="row g-3">

                        <div class="col-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-semibold mb-1">
                                    Advanced Technology
                                </h3>
                                <p class="small text-secondary mb-0">
                                    Modern systems for precision and consistency.
                                </p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-semibold mb-1">
                                    Quality Focused
                                </h3>
                                <p class="small text-secondary mb-0">
                                    Strict processes for reliable product quality.
                                </p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-semibold mb-1">
                                    Efficient Production
                                </h3>
                                <p class="small text-secondary mb-0">
                                    Optimized processes that reduce waste and downtime.
                                </p>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-semibold mb-1">
                                    Secure Solutions
                                </h3>
                                <p class="small text-secondary mb-0">
                                    Holographic solutions built for brand protection.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>


                <!-- RIGHT IMAGE -->
                <div class="col-12 col-lg-6">

            <div class="overflow-hidden rounded-4">
        <img src="<?php echo BASE_WEBSITE_URL; ?>image/infrastructure/State-of-the-art-Infrastructure-1.webp"
           alt="Bajaj Holographics Technology and Infrastructure"
           class="w-100 img-fluid"
            style="height: 480px; object-fit: cover;">
</div>

                </div>

            </div>

        </div>

    </section>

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
            <div
                id="infrastructureSlider"
                class="relative overflow-hidden rounded-2xl bg-black">

                <!-- Slides Container -->
                <div
                    id="infrastructureTrack"
                    class="flex transition-transform duration-700 ease-in-out">

                    <!-- Slide 1 -->
                    <div class="infrastructure-slide min-w-full relative">

                        <img
                            src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-1.webp"
                            alt="Advanced Manufacturing Technology"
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
                                Advanced Manufacturing Technology
                            </h3>

                            <p class="text-gray-300 mt-2 max-w-2xl text-sm md:text-base">
                                Modern production systems designed to deliver
                                consistent quality and precision.
                            </p>

                        </div>

                    </div>


                    <!-- Slide 2 -->
                    <div class="infrastructure-slide min-w-full relative">

                        <img
                            src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-2.webp"
                            alt="High Precision Printing"
                            class="w-full h-[320px] md:h-[500px] object-cover">

                        <div class="absolute inset-0
                                    bg-gradient-to-t
                                    from-black/80
                                    via-black/20
                                    to-transparent">
                        </div>

                        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">

                            <span class="text-red-500 text-sm font-semibold
                                         uppercase tracking-widest">
                                Infrastructure
                            </span>

                            <h3 class="text-white text-2xl md:text-4xl
                                       font-bold mt-2">
                                High-Precision Printing
                            </h3>

                            <p class="text-gray-300 mt-2 max-w-2xl text-sm md:text-base">
                                Precision printing capabilities for secure,
                                high-quality product identification.
                            </p>

                        </div>

                    </div>


                    <!-- Slide 3 -->
                    <div class="infrastructure-slide min-w-full relative">

                        <img
                            src="<?php echo BASE_URL; ?>/infrastructure/State-of-the-art-Infrastructure-3.webp"
                            alt="Holographic Production"
                            class="w-full h-[320px] md:h-[500px] object-cover">

                        <div class="absolute inset-0
                                    bg-gradient-to-t
                                    from-black/80
                                    via-black/20
                                    to-transparent">
                        </div>

                        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">

                            <span class="text-red-500 text-sm font-semibold
                                         uppercase tracking-widest">
                                Infrastructure
                            </span>

                            <h3 class="text-white text-2xl md:text-4xl
                                       font-bold mt-2">
                                Holographic Production
                            </h3>

                            <p class="text-gray-300 mt-2 max-w-2xl text-sm md:text-base">
                                Specialized manufacturing capabilities for
                                advanced holographic security products.
                            </p>

                        </div>

                    </div>


                    <!-- Slide 4 -->
                    <div class="infrastructure-slide min-w-full relative">

                        <img
                            src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-6.webp"
                            alt="Quality Control Facility"
                            class="w-full h-[320px] md:h-[500px] object-cover">

                        <div class="absolute inset-0
                                    bg-gradient-to-t
                                    from-black/80
                                    via-black/20
                                    to-transparent">
                        </div>

                        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">

                            <span class="text-red-500 text-sm font-semibold
                                         uppercase tracking-widest">
                                Infrastructure
                            </span>

                            <h3 class="text-white text-2xl md:text-4xl
                                       font-bold mt-2">
                                Quality Control &amp; Inspection
                            </h3>

                            <p class="text-gray-300 mt-2 max-w-2xl text-sm md:text-base">
                                Advanced inspection processes ensure every product
                                meets stringent quality standards.
                            </p>

                        </div>

                    </div>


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
                           transition-all duration-300">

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
                           transition-all duration-300">

                    <span class="material-symbols-outlined">
                        arrow_forward
                    </span>

                </button>


                <!-- Indicators -->
                <div
                    id="infrastructureDots"
                    class="absolute bottom-5 left-1/2
                           -translate-x-1/2
                           flex items-center gap-2">

                    <button
                        type="button"
                        data-slide="0"
                        class="infrastructure-dot w-8 h-1.5 rounded-full bg-red-600 transition-all duration-300">
                    </button>

                    <button
                        type="button"
                        data-slide="1"
                        class="infrastructure-dot w-2 h-1.5 rounded-full bg-white/60 transition-all duration-300">
                    </button>

                    <button
                        type="button"
                        data-slide="2"
                        class="infrastructure-dot w-2 h-1.5 rounded-full bg-white/60 transition-all duration-300">
                    </button>

                    <button
                        type="button"
                        data-slide="3"
                        class="infrastructure-dot w-2 h-1.5 rounded-full bg-white/60 transition-all duration-300">
                    </button>

                    <button
                        type="button"
                        data-slide="4"
                        class="infrastructure-dot w-2 h-1.5 rounded-full bg-white/60 transition-all duration-300">
                    </button>

                </div>

            </div>

        </div>

    </section>



    <!--  OUR EXPERTISE SECTION-->

    <section class="w-full py-8 md:py-10 bg-violet overflow-hidden" id="expertise">

        <div class="relative
       w-full
       px-[clamp(1rem,3vw,4rem)]">

            <!--Heading -->
            <div class="text-center max-w-3xl mx-auto mb-7">

                <h2 class="text-3xl md:text-4xl font-bold text-black mt-2">
                    Our
                    <span class="text-red-600">Advanced</span>
                    Holographic Projection System
                </h2>

                <p class="text-gray-600 text-sm md:text-base leading-relaxed ">
                    Delivering reliable holographic, authentication and
                    brand protection solutions across a wide range of industries.
                </p>

            </div>


            <!--Slider -->
            <div class="relative px-0 md:px-8">

                <!--Viewport -->
                <div class="overflow-hidden">

                    <!--Track -->
                    <div
                        id="expertiseTrack"
                        class="flex gap-4 transition-transform duration-500 ease-in-out">


                        <!--================= CARD 1 ================= -->

                        <div
                            class="expertise-slide flex-shrink-0
                    w-full sm:w-[calc(50%-8px)]
                    lg:w-[calc(25%-12px)]">

                            <div
                                class="group bg-white
                        border border-gray-300
                        overflow-hidden
                        hover:border-red-600
                        transition-all duration-300">

                                <!--Image -->
                                <div class="h-[220px] sm:h-[240px] md:h-[280px] lg:h-[300px]
                                    bg-white flex items-center justify-center
                                    overflow-hidden">

                                    <img
                                        src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-1.webp"
                                        alt="Agrochemicals"
                                        class="w-full h-full object-cover
                                group-hover:scale-105
                                transition-transform duration-500">

                                </div>

                                <!--Name -->
                                <div
                                    class="border-t border-gray-200
                            min-h-[75px]
                            flex items-center justify-center
                            px-3 py-4">

                                    <h3
                                        class="text-lg md:text-xl
                                font-medium text-black
                                text-center
                                group-hover:text-red-600
                                transition-colors">
                                        Sequin punching machine
                                    </h3>

                                </div>

                            </div>

                        </div>


                        <!--================= CARD 2 ================= -->

                        <div
                            class="expertise-slide flex-shrink-0
                    w-full sm:w-[calc(50%-8px)]
                    lg:w-[calc(25%-12px)]">

                            <div
                                class="group bg-white
                        border border-gray-300
                        overflow-hidden
                        hover:border-red-600
                        transition-all duration-300">

                                <div class="h-[220px] sm:h-[240px] md:h-[280px] lg:h-[300px]
                                    bg-white flex items-center justify-center
                                    overflow-hidden">

                                    <img
                                        src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-2.webp"
                                        alt="FMCG"
                                        class="w-full h-full object-cover
                                group-hover:scale-105
                                transition-transform duration-500">

                                </div>

                                <div
                                    class="border-t border-gray-200
                            min-h-[75px]
                            flex items-center justify-center
                            px-3 py-4">

                                    <h3
                                        class="text-lg md:text-xl
                                font-medium text-black
                                text-center
                                group-hover:text-red-600
                                transition-colors">
                                        Tape slitting machine
                                    </h3>

                                </div>

                            </div>

                        </div>


                        <!--================= CARD 3 ================= -->

                        <div
                            class="expertise-slide flex-shrink-0
                    w-full sm:w-[calc(50%-8px)]
                    lg:w-[calc(25%-12px)]">

                            <div
                                class="group bg-white
                        border border-gray-300
                        overflow-hidden
                        hover:border-red-600
                        transition-all duration-300">

                                <div class="h-[220px] sm:h-[240px] md:h-[280px] lg:h-[300px]
                                    bg-white flex items-center justify-center
                                    overflow-hidden">

                                    <img
                                        src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-3.webp"
                                        alt="Home Appliances"
                                        class="w-full h-full object-cover
                                group-hover:scale-105
                                transition-transform duration-500">

                                </div>

                                <div
                                    class="border-t border-gray-200
                            min-h-[75px]
                            flex items-center justify-center
                            px-3 py-4">

                                    <h3
                                        class="text-lg md:text-xl
                                font-medium text-black
                                text-center
                                group-hover:text-red-600
                                transition-colors">
                                        Core cutting machine
                                    </h3>

                                </div>

                            </div>

                        </div>


                        <!--================= CARD 4 ================= -->

                        <div
                            class="expertise-slide flex-shrink-0
                    w-full sm:w-[calc(50%-8px)]
                    lg:w-[calc(25%-12px)]">

                            <div
                                class="group bg-white
                        border border-gray-300
                        overflow-hidden
                        hover:border-red-600
                        transition-all duration-300">

                                <div class="h-[220px] sm:h-[240px] md:h-[280px] lg:h-[300px]
                                    bg-white flex items-center justify-center
                                    overflow-hidden">

                                    <img
                                        src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-6.webp"
                                        alt="Medicine and Healthcare"
                                        class="w-full h-full object-cover
                                group-hover:scale-105
                                transition-transform duration-500">

                                </div>

                                <div
                                    class="border-t border-gray-200
                            min-h-[75px]
                            flex items-center justify-center
                            px-3 py-4">

                                    <h3
                                        class="text-lg md:text-xl
                                font-medium text-black
                                text-center
                                group-hover:text-red-600
                                transition-colors">
                                        Embossing machine
                                    </h3>

                                </div>

                            </div>

                        </div>


                        <!--================= CARD 5 ================= -->

                        <div
                            class="expertise-slide flex-shrink-0
                    w-full sm:w-[calc(50%-8px)]
                    lg:w-[calc(25%-12px)]">

                            <div
                                class="group bg-white
                        border border-gray-300
                        overflow-hidden
                        hover:border-red-600
                        transition-all duration-300">

                                <div class="h-[220px] sm:h-[240px] md:h-[280px] lg:h-[300px]
                                    bg-white flex items-center justify-center
                                    overflow-hidden">

                                    <img
                                        src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-1.webp"
                                        alt="Automotive"
                                        class="w-full h-full object-cover
                                group-hover:scale-105
                                transition-transform duration-500">

                                </div>

                                <div
                                    class="border-t border-gray-200
                            min-h-[75px]
                            flex items-center justify-center
                            px-3 py-4">

                                    <h3
                                        class="text-lg md:text-xl
                                font-medium text-black
                                text-center
                                group-hover:text-red-600
                                transition-colors">
                                      Numbering Machine
                                    </h3>

                                </div>

                            </div>

                        </div>

                        <!--================= CARD 6 ================= -->

                        <div
                            class="expertise-slide flex-shrink-0
                    w-full sm:w-[calc(50%-8px)]
                    lg:w-[calc(25%-12px)]">

                            <div
                                class="group bg-white
                        border border-gray-300
                        overflow-hidden
                        hover:border-red-600
                        transition-all duration-300">

                                <div class="h-[220px] sm:h-[240px] md:h-[280px] lg:h-[300px]
                                    bg-white flex items-center justify-center
                                    overflow-hidden">

                                    <img
                                        src="<?php echo BASE_URL; ?>infrastructure/State-of-the-art-Infrastructure-2.webp"
                                        alt="Automotive"
                                        class="w-full h-full object-cover
                                group-hover:scale-105
                                transition-transform duration-500">

                                </div>

                                <div
                                    class="border-t border-gray-200
                            min-h-[75px]
                            flex items-center justify-center
                            px-3 py-4">

                                    <h3
                                        class="text-lg md:text-xl
                                font-medium text-black
                                text-center
                                group-hover:text-red-600
                                transition-colors">
                                        Master shooting machine
                                    </h3>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!--LEFT ARROW -->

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
            z-20">

                    <span class="material-symbols-outlined text-[22px]">
                        arrow_back
                    </span>

                </button>


                <!--RIGHT ARROW -->

                <button
                    type="button"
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
            z-20">

                    <span class="material-symbols-outlined text-[22px]">
                        arrow_forward
                    </span>

                </button>

            </div>


            <!--Dots -->

            <div
                id="expertiseDots"
                class="flex justify-center gap-2 mt-5"></div>

        </div>

    </section>



</main>

<?php include '../footer.php'; ?>