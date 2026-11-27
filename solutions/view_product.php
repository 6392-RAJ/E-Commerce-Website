<?php include '../header.php'; ?>
<style>

/*  HERO BANNER*/

.premium-banner {
    position: relative;
    width: 100%;
    overflow: hidden;
    background: #f5eee5;
    line-height: 0;
}


/*BANNER IMAGE*/

.premium-banner-image {
    display: block;
    width: 100%;
    height: auto;
    max-width: none;
    object-fit: cover;
}


/* HERO CONTENT */

.premium-hero-content {
    position: absolute;
    
    top: 4.2%;

    left: 50%;

    transform: translateX(-50%);

    width: 100%;

    display: flex;
    justify-content: center;
    align-items: flex-start;

    z-index: 10;

    pointer-events: none;
}


/* HEADING CONTAINER */

.premium-heading-wrapper {

    width: min(38%, 500px);

    display: flex;
    flex-direction: column;
    align-items: center;

    text-align: center;

    padding: 0;

    filter: drop-shadow(0 2px 5px rgba(255,255,255,0.30));
    
    transform: translateX(-4%);

}


/* MAIN HEADING */

.premium-heading {

    margin: 0;

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    
    font-size: clamp(
        22px,
        2.55vw,
        44px
    );

    line-height: 1.06;

    font-weight: 700;

    letter-spacing: -1.1px;

    color: #171717;

    text-align: center;

    
    text-wrap: balance;

    
    max-width: 100%;

    overflow-wrap: break-word;

    word-break: normal;

    
    text-shadow:
        0 1px 1px rgba(255,255,255,0.75),
        0 2px 5px rgba(0,0,0,0.08);
}


/* PREMIUM DIVIDER */

.premium-divider {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 100%;

    gap: 11px;

    margin-top: 13px;

    opacity: 0.95;
}


/* DIVIDER LINES */

.premium-divider span {

    display: block;

    width: clamp(
        35px,
        4.5vw,
        72px
    );

    height: 1px;

    background: linear-gradient(
        to right,
        transparent,
        #b07a2a 35%,
        #b07a2a 65%,
        transparent
    );
}


/* CENTER GOLD DIAMOND */

.premium-divider i {

    display: flex;

    align-items: center;
    justify-content: center;

    width: 12px;
    height: 12px;

    font-style: normal;

    font-size: 8px;

    color: #b07a2a;

    line-height: 1;

    text-shadow:
        0 1px 2px rgba(176,122,42,0.25);
}


/* LARGE DESKTOP */

@media (min-width: 1440px) {

    .premium-hero-content {
        top: 4.5%;
    }

    .premium-heading-wrapper {
        width: min(36%, 520px);
    }

    .premium-heading {
        font-size: clamp(
            30px,
            2.45vw,
            46px
        );
    }

    .premium-divider {
        margin-top: 15px;
    }

}


/* LAPTOP / DESKTOP */

@media (max-width: 1439px) and (min-width: 1025px) {

    .premium-hero-content {
        top: 4%;
    }

    .premium-heading-wrapper {
        width: min(38%, 480px);
    }

    .premium-heading {
        font-size: clamp(
            24px,
            2.5vw,
            42px
        );
    }

}


/*TABLET */

@media (max-width: 1024px) and (min-width: 769px) {

    .premium-hero-content {
        top: 4%;
    }

    .premium-heading-wrapper {
        width: 39%;
    }

    .premium-heading {

        font-size: clamp(
            20px,
            3vw,
            34px
        );

        line-height: 1.08;

        letter-spacing: -0.7px;
    }

    .premium-divider {

        margin-top: 9px;

        gap: 8px;
    }

    .premium-divider span {
        width: 42px;
    }

}


/* =========================================================
   MOBILE
   ========================================================= */

@media (max-width: 768px) {

    .premium-hero-content {
        top: 4%;
    }

    .premium-heading-wrapper {

        /*
           Mobile par thoda wider because
           screen chhoti hoti hai.
        */
        width: 52%;

    }

    .premium-heading {

        font-size: clamp(
            16px,
            4.2vw,
            27px
        );

        line-height: 1.08;

        letter-spacing: -0.45px;

        text-shadow:
            0 1px 2px rgba(255,255,255,0.8),
            0 2px 4px rgba(0,0,0,0.07);
    }

    .premium-divider {

        margin-top: 7px;

        gap: 6px;
    }

    .premium-divider span {

        width: 28px;

    }

    .premium-divider i {

        width: 9px;
        height: 9px;

        font-size: 6px;

    }

}


/* =========================================================
   SMALL MOBILE
   ========================================================= */

@media (max-width: 480px) {

    .premium-hero-content {
        top: 3.5%;
    }

    .premium-heading-wrapper {

        width: 58%;

    }

    .premium-heading {

        font-size: clamp(
            14px,
            4vw,
            21px
        );

        line-height: 1.08;

        letter-spacing: -0.25px;

    }

    .premium-divider {

        margin-top: 5px;

        gap: 5px;

    }

    .premium-divider span {

        width: 20px;

    }

    .premium-divider i {

        font-size: 5px;

    }

}


/* =========================================================
   VERY SMALL DEVICES
   ========================================================= */

@media (max-width: 360px) {

    .premium-hero-content {
        top: 3%;
    }

    .premium-heading-wrapper {
        width: 62%;
    }

    .premium-heading {

        font-size: 14px;

        letter-spacing: -0.2px;

    }

    .premium-divider {
        margin-top: 4px;
    }

}

</style>
<section class="w-full bg-white overflow-hidden mt-14">

    <!-- STATIC PREMIUM HERO BANNER -->

    <div class="premium-banner relative w-full">

        <!-- Banner Image -->
        <img
            src="<?php echo BASE_URL; ?>banner/premium-packaging-banner.png"
            alt="Premium Packaging Solutions"
            class="premium-banner-image"
        >

        <!-- EDITABLE HERO CONTENT-->

        <div class="premium-hero-content">

            <div class="premium-heading-wrapper">

                <!-- ADMIN PANEL SE SIRF IS TEXT KO CHANGE KARNA HAI -->
                <h1 id="heroHeading" class="premium-heading">
                    Packaging for a Brighter Tomorrow
                </h1>

                <!-- Premium Divider -->
                <div class="premium-divider">

                    <span></span>

                    <i>◆</i>

                    <span></span>

                </div>

            </div>

        </div>

    </div>


    <!-- BREADCRUMB -->

    <nav
        aria-label="Breadcrumb"
        class="w-full bg-white border-b border-slate-200"
    >

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <ol
                class="flex items-center gap-2 min-h-12 py-3
                       overflow-x-auto whitespace-nowrap text-sm"
            >

                <!-- Home -->
                <li class="flex items-center gap-2 shrink-0">

                    <a
                        href="/"
                        class="text-slate-500 hover:text-red-600 transition-colors"
                    >
                        Home
                    </a>

                    <span
                        class="material-symbols-outlined
                               text-[18px] text-slate-400"
                    >
                        chevron_right
                    </span>

                </li>


                <!-- Product -->
                <li class="flex items-center gap-2 shrink-0">

                    <a
                        href="/test_holographic/product/labels.php"
                        class="text-slate-500 hover:text-red-600 transition-colors"
                    >
                        Product
                    </a>

                    <span
                        class="material-symbols-outlined
                               text-[18px] text-slate-400"
                    >
                        chevron_right
                    </span>

                </li>


                <!-- Current Page -->
                <li
                    class="font-semibold text-slate-900 shrink-0"
                    aria-current="page"
                >
                    Product
                </li>

            </ol>

        </div>

    </nav>

</section>

<section class="bg-slate-50 py-10 sm:py-12 lg:py-16">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">



        <!-- PRODUCT GRID -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">


            <!-- PRODUCT 1 -->
            <div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                <!-- IMAGE -->
                <div class="relative h-48 overflow-hidden bg-slate-100 sm:h-52 lg:h-56">

                    <img
                        src="images/security-label.jpg"
                        alt="Security Labels"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    >

                    <span class="absolute right-3 top-3 rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white sm:right-4 sm:top-4 sm:text-xs">
                        Security
                    </span>

                </div>


                <!-- CONTENT -->
                <div class="flex flex-1 flex-col p-4 sm:p-5 lg:p-6">

                    <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-slate-400 sm:text-xs">
                        Security Label
                    </span>

                    <h3 class="mb-2 text-lg font-bold text-slate-900 sm:text-xl">
                        Tamper Evident Labels
                    </h3>

                    <p class="line-clamp-2 text-sm leading-relaxed text-slate-600">
                        High-quality tamper evident labels designed to protect products
                        from unauthorized opening and counterfeiting.
                    </p>

                    <div class="mt-auto pt-5">

                        <a
                            href="product.html"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 transition duration-300 hover:border-red-600 hover:bg-red-600 hover:text-white sm:text-sm"
                        >
                            View Specification

                            <span class="material-symbols-outlined text-[16px]">
                                chevron_right
                            </span>
                        </a>

                    </div>

                </div>

            </div>


            <!-- PRODUCT 2 -->
            <div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                <div class="relative h-48 overflow-hidden bg-slate-100 sm:h-52 lg:h-56">

                    <img
                        src="images/security-film.jpg"
                        alt="Security Film"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    >

                    <span class="absolute right-3 top-3 rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white sm:right-4 sm:top-4 sm:text-xs">
                        Film
                    </span>

                </div>


                <div class="flex flex-1 flex-col p-4 sm:p-5 lg:p-6">

                    <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-slate-400 sm:text-xs">
                        Security Film
                    </span>

                    <h3 class="mb-2 text-lg font-bold text-slate-900 sm:text-xl">
                        Security Packaging Film
                    </h3>

                    <p class="line-clamp-2 text-sm leading-relaxed text-slate-600">
                        Durable security films offering protection, authentication,
                        and tamper resistance for various applications.
                    </p>

                    <div class="mt-auto pt-5">

                        <a
                            href="product.html"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 transition duration-300 hover:border-red-600 hover:bg-red-600 hover:text-white sm:text-sm"
                        >
                            View Specification

                            <span class="material-symbols-outlined text-[16px]">
                                chevron_right
                            </span>
                        </a>

                    </div>

                </div>

            </div>


            <!-- PRODUCT 3 -->
            <div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                <div class="relative h-48 overflow-hidden bg-slate-100 sm:h-52 lg:h-56">

                    <img
                        src="images/security-packaging.jpg"
                        alt="Security Packaging"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    >

                    <span class="absolute right-3 top-3 rounded-full bg-red-600 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white sm:right-4 sm:top-4 sm:text-xs">
                        Packaging
                    </span>

                </div>


                <div class="flex flex-1 flex-col p-4 sm:p-5 lg:p-6">

                    <span class="mb-1 block text-[10px] font-semibold uppercase tracking-wider text-slate-400 sm:text-xs">
                        Packaging
                    </span>

                    <h3 class="mb-2 text-lg font-bold text-slate-900 sm:text-xl">
                        Security Packaging
                    </h3>

                    <p class="line-clamp-2 text-sm leading-relaxed text-slate-600">
                        Secure packaging solutions designed to prevent tampering,
                        counterfeiting, and unauthorized access.
                    </p>

                    <div class="mt-auto pt-5">

                        <a
                            href="product.html"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 transition duration-300 hover:border-red-600 hover:bg-red-600 hover:text-white sm:text-sm"
                        >
                            View Specification

                            <span class="material-symbols-outlined text-[16px]">
                                chevron_right
                            </span>

                        </a>

                    </div>

                </div>

            </div>


        </div>    

    </div>

</section>


<?php include '../footer.php';  ?>