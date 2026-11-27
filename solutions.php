<?php

include 'header.php';
require_once 'config/config.php';
require_once 'db.php';

?>

<!-- ================= SOLUTIONS PAGE ================= -->
<br><br>
<main class="w-full bg-white">

<!-- ================= SOLUTION HERO ================= -->
<section class="relative w-full overflow-hidden">

    <!-- Hero Image -->
    <div class="relative w-full">

        <img
            src="<?= BASE_URL; ?>solution/solution_banner.png"
            alt="Anti-Counterfeiting Solutions"
            class="block
                   w-full
                   h-[300px]
                   sm:h-[340px]
                   md:h-[420px]
                   lg:h-[500px]
                   object-cover"
        >


    </div>


    <!-- ================= BREADCRUMB ================= -->
    <div
        class="w-full
               bg-gray-50
               border-b
               border-gray-200"
    >


    </div>

</section>


    <!-- ================= SOLUTIONS ================= -->
    <section
        class="w-full
               bg-white
               py-16
               md:py-20
               lg:py-10"
    >

        <div
            class="w-full
                   px-[clamp(1rem,3vw,4rem)]"
        >

            <!-- Section Intro -->
            <div
                class="mb-12
                       text-center"
            >

                <div
                    class="mb-3
                           flex
                           items-center
                           justify-center
                           gap-3"
                >

                    <span
                        class="h-[2px]
                               w-8
                               bg-red-600"
                    ></span>

                    <span
                        class="text-xs
                               font-bold
                               uppercase
                               tracking-[0.25em]
                               text-gray-500"
                    >
                        Explore Our Expertise
                    </span>

                    <span
                        class="h-[2px]
                               w-8
                               bg-red-600"
                    ></span>

                </div>


                <h2
                    class="text-[clamp(2rem,3.5vw,3.5rem)]
                           font-black
                           leading-tight
                           text-gray-900"
                >
                    Three Ways We
                    <span class="text-red-600">
                        Secure Brands
                    </span>
                </h2>

            </div>


            <!-- ================= SOLUTION GRID ================= -->
            <div
                class="grid
                       grid-cols-[repeat(auto-fit,minmax(min(100%,300px),1fr))]
                       gap-6
                       lg:gap-8"
            >


                <!-- ================================================= -->
                <!-- SOLUTION 1 -->
                <!-- ================================================= -->

                <a
                    href="/test_holographic/solutions/anti-counterfeiting.php"
                    class="group
                           relative
                           overflow-hidden
                           rounded-3xl

                           border
                           border-gray-200

                           bg-white

                           shadow-sm

                           hover:-translate-y-2
                           hover:border-red-600
                           hover:shadow-[0_20px_50px_rgba(0,0,0,0.10)]

                           transition-all
                           duration-500"
                >

                    <!-- Red Top -->
                    <div
                        class="absolute
                               left-0
                               top-0
                               h-1
                               w-0
                               bg-red-600
                               group-hover:w-full
                               transition-all
                               duration-500"
                    ></div>


                    <!-- Number -->
                    <span
                        class="absolute
                               right-6
                               top-4

                               text-6xl

                               font-black

                               text-gray-100

                               group-hover:text-red-50

                               transition-colors
                               duration-500"
                    >
                        01
                    </span>


                    <!-- Image -->
                    <div
                        class="relative
                               h-64
                               overflow-hidden
                               bg-black"
                    >

                        <img
                            src="<?= BASE_URL; ?>solution/solution1.avif"
                            alt="Anti-Counterfeiting Solutions"
                            class="h-full
                                   w-full
                                   object-cover

                                   transition-transform
                                   duration-700

                                   group-hover:scale-110"
                        >


                        <!-- Overlay -->
                        <div
                            class="absolute
                                   inset-0
                                   bg-gradient-to-t
                                   from-black/80
                                   via-black/20
                                   to-transparent"
                        ></div>


                        <!-- Icon -->
                        <div
                            class="absolute
                                   bottom-5
                                   left-6

                                   flex
                                   h-12
                                   w-12
                                   items-center
                                   justify-center

                                   rounded-xl

                                   bg-red-600

                                   text-white

                                   shadow-lg"
                        >

                            <span
                                class="material-symbols-outlined"
                            >
                                shield
                            </span>

                        </div>

                    </div>


                    <!-- Content -->
                    <div class="p-6 md:p-7">

                        <!--<span-->
                        <!--    class="text-[11px]-->
                        <!--           font-black-->
                        <!--           uppercase-->
                        <!--           tracking-[0.2em]-->
                        <!--           text-red-600"-->
                        <!-->-->
                        <!--    Solution 01-->
                        <!--</span>-->


                        <h3
                            class="mt-2
                                   text-2xl
                                   font-black
                                   leading-tight
                                   text-gray-900"
                        >
                            Anti-Counterfeiting Solutions
                        </h3>


                        <p
                            class="mt-4
                                   text-sm
                                   leading-relaxed
                                   text-gray-600"
                        >
                            Advanced security solutions designed to protect
                            products against counterfeiting, duplication
                            and tampering.
                        </p>


                        <div
                            class="mt-6
                                   flex
                                   items-center
                                   gap-2
                                   text-sm
                                   font-bold
                                   text-red-600"
                        >

                            Explore Solution

                            <span
                                class="material-symbols-outlined
                                       text-[19px]
                                       transition-transform
                                       duration-300
                                       group-hover:translate-x-1"
                            >
                                arrow_forward
                            </span>

                        </div>

                    </div>

                </a>


                <!-- ================================================= -->
                <!-- SOLUTION 2 -->
                <!-- ================================================= -->

                <a
                    href="/test_holographic/solutions/brand-protection.php"
                    class="group
                           relative
                           overflow-hidden
                           rounded-3xl

                           border
                           border-gray-200

                           bg-white

                           shadow-sm

                           hover:-translate-y-2
                           hover:border-red-600
                           hover:shadow-[0_20px_50px_rgba(0,0,0,0.10)]

                           transition-all
                           duration-500"
                >

                    <!-- Red Top -->
                    <div
                        class="absolute
                               left-0
                               top-0
                               h-1
                               w-0
                               bg-red-600
                               group-hover:w-full
                               transition-all
                               duration-500"
                    ></div>


                    <!-- Number -->
                    <span
                        class="absolute
                               right-6
                               top-4
                               text-6xl
                               font-black
                               text-gray-100
                               group-hover:text-red-50
                               transition-colors
                               duration-500"
                    >
                        02
                    </span>


                    <!-- Image -->
                    <div
                        class="relative
                               h-64
                               overflow-hidden
                               bg-black"
                    >

                        <img
                            src="<?= BASE_URL; ?>solution/solution2.avif"
                            alt="Brand Protection"
                            class="h-full
                                   w-full
                                   object-cover

                                   transition-transform
                                   duration-700

                                   group-hover:scale-110"
                        >


                        <div
                            class="absolute
                                   inset-0
                                   bg-gradient-to-t
                                   from-black/80
                                   via-black/20
                                   to-transparent"
                        ></div>


                        <div
                            class="absolute
                                   bottom-5
                                   left-6

                                   flex
                                   h-12
                                   w-12
                                   items-center
                                   justify-center

                                   rounded-xl

                                   bg-red-600

                                   text-white

                                   shadow-lg"
                        >

                            <span
                                class="material-symbols-outlined"
                            >
                                verified_user
                            </span>

                        </div>

                    </div>


                    <!-- Content -->
                    <div class="p-6 md:p-7">

                        <!--<span-->
                        <!--    class="text-[11px]-->
                        <!--           font-black-->
                        <!--           uppercase-->
                        <!--           tracking-[0.2em]-->
                        <!--           text-red-600"-->
                        <!-->-->
                        <!--    Solution 02-->
                        <!--</span>-->


                        <h3
                            class="mt-2
                                   text-2xl
                                   font-black
                                   leading-tight
                                   text-gray-900"
                        >
                            Brand Protection
                        </h3>


                        <p
                            class="mt-4
                                   text-sm
                                   leading-relaxed
                                   text-gray-600"
                        >
                            Build stronger brand trust with security,
                            authentication and protection solutions that
                            help defend your brand identity.
                        </p>


                        <div
                            class="mt-6
                                   flex
                                   items-center
                                   gap-2
                                   text-sm
                                   font-bold
                                   text-red-600"
                        >

                            Explore Solution

                            <span
                                class="material-symbols-outlined
                                       text-[19px]
                                       transition-transform
                                       duration-300
                                       group-hover:translate-x-1"
                            >
                                arrow_forward
                            </span>

                        </div>

                    </div>

                </a>


                <!-- ================================================= -->
                <!-- SOLUTION 3 -->
                <!-- ================================================= -->

                <a
                    href="/test_holographic/solutions/product-authentication.php"
                    class="group
                           relative
                           overflow-hidden
                           rounded-3xl

                           border
                           border-gray-200

                           bg-white

                           shadow-sm

                           hover:-translate-y-2
                           hover:border-red-600
                           hover:shadow-[0_20px_50px_rgba(0,0,0,0.10)]

                           transition-all
                           duration-500"
                >

                    <!-- Red Top -->
                    <div
                        class="absolute
                               left-0
                               top-0
                               h-1
                               w-0
                               bg-red-600
                               group-hover:w-full
                               transition-all
                               duration-500"
                    ></div>


                    <!-- Number -->
                    <span
                        class="absolute
                               right-6
                               top-4
                               text-6xl
                               font-black
                               text-gray-100
                               group-hover:text-red-50
                               transition-colors
                               duration-500"
                    >
                        03
                    </span>


                    <!-- Image -->
                    <div
                        class="relative
                               h-64
                               overflow-hidden
                               bg-black"
                    >

                        <img
                            src="<?= BASE_URL; ?>solution/solution3.avif"
                            alt="Product Authentication"
                            class="h-full
                                   w-full
                                   object-cover

                                   transition-transform
                                   duration-700

                                   group-hover:scale-110"
                        >


                        <div
                            class="absolute
                                   inset-0
                                   bg-gradient-to-t
                                   from-black/80
                                   via-black/20
                                   to-transparent"
                        ></div>


                        <div
                            class="absolute
                                   bottom-5
                                   left-6

                                   flex
                                   h-12
                                   w-12
                                   items-center
                                   justify-center

                                   rounded-xl

                                   bg-red-600

                                   text-white

                                   shadow-lg"
                        >

                            <span
                                class="material-symbols-outlined"
                            >
                                qr_code_scanner
                            </span>

                        </div>

                    </div>


                    <!-- Content -->
                    <div class="p-6 md:p-7">

                        <!--<span-->
                        <!--    class="text-[11px]-->
                        <!--           font-black-->
                        <!--           uppercase-->
                        <!--           tracking-[0.2em]-->
                        <!--           text-red-600"-->
                        <!-->-->
                        <!--    Solution 03-->
                        <!--</span>-->


                        <h3
                            class="mt-2
                                   text-2xl
                                   font-black
                                   leading-tight
                                   text-gray-900"
                        >
                            Product Authentication
                        </h3>


                        <p
                            class="mt-4
                                   text-sm
                                   leading-relaxed
                                   text-gray-600"
                        >
                            Help customers verify genuine products through
                            secure authentication technologies and
                            intelligent verification experiences.
                        </p>


                        <div
                            class="mt-6
                                   flex
                                   items-center
                                   gap-2
                                   text-sm
                                   font-bold
                                   text-red-600"
                        >

                            Explore Solution

                            <span
                                class="material-symbols-outlined
                                       text-[19px]
                                       transition-transform
                                       duration-300
                                       group-hover:translate-x-1"
                            >
                                arrow_forward
                            </span>

                        </div>

                    </div>

                </a>

            </div>

        </div>

    </section>


    <!-- ================= WHY SOLUTIONS ================= -->
    <section
        class="w-full
               py-16
               md:py-20" style="background-color: #f5f8f8;"
    >

        <div
            class="w-full
                   px-[clamp(1rem,3vw,4rem)]
                   text-center"
        >

            <span
                class="text-xs
                       font-bold
                       uppercase
                       tracking-[0.3em]
                       text-red-500"
            >
                Protect • Authenticate • Trust
            </span>


            <h2
                class="mt-4
                       text-[clamp(2rem,4vw,3.5rem)]
                       font-black
                       leading-tight
                       text-black"
            >
                One Partner.
                <span class="text-red-600">
                    Complete Protection.
                </span>
            </h2>


            <p
                class="mx-auto
                       mt-5
                       max-w-3xl
                       text-white-400
                       leading-relaxed"
            >
                From physical security to product verification,
                our solutions work together to protect brands,
                products and consumers.
            </p>


            <a
                href="/test_holographic/contact.php"
                class="mt-8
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

                       hover:!bg-white
                        hover:!text-black

                       transition-all
                       duration-300"
            >

                Talk to Our Experts

                <span class="material-symbols-outlined text-lg">
                    arrow_forward
                </span>

            </a>

        </div>

    </section>

</main>
<hr>

<?php include 'footer.php'; ?>