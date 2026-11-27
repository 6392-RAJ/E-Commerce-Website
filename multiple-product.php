<?php include'header.php'; ?>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .hero-grid {
            background-image:
                linear-gradient(rgba(220, 38, 38, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(220, 38, 38, 0.06) 1px, transparent 1px);
            background-size: 45px 45px;
        }

        .security-card {
            transition: all 0.3s ease;
        }

        .security-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.10);
        }

        .red-line {
            background: linear-gradient(
                90deg,
                #991b1b,
                #dc2626,
                #ef4444,
                #991b1b
            );
        }
    </style>
</head>

<body class="bg-white text-slate-900">

    <!-- =========================================
         HERO
    ========================================== -->

    <section class="relative overflow-hidden bg-black text-white">

        <div class="absolute inset-0 hero-grid opacity-40"></div>

        <div class="absolute -top-40 -right-40 w-96 h-96 bg-red-600/20 rounded-full blur-3xl"></div>

        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-red-900/20 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-20 lg:py-28">

            <div class="max-w-4xl">

                <div class="inline-flex items-center gap-2 px-4 py-2 mb-6 rounded-full border border-red-500/40 bg-red-600/10 text-red-400 text-xs font-semibold tracking-widest uppercase">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    Security • Branding • Authentication
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-bold tracking-tight leading-tight">
                    Intelligent
                    <span class="text-red-500">
                        Labels
                    </span>
                    for a Secure Future
                </h1>

                <p class="mt-6 text-lg lg:text-xl text-slate-300 max-w-3xl leading-relaxed">
                    Transforming simple identification into intelligent security
                    and powerful brand authentication with advanced label and
                    holographic technologies.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row gap-4">

                    <a
                        href="#label-types"
                        class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition"
                    >
                        Explore Label Solutions
                    </a>

                    <a
                        href="#hologram-solutions"
                        class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg border border-white/30 hover:bg-white hover:text-black text-white font-semibold transition"
                    >
                        Explore Holograms
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================
         INTRO
    ========================================== -->

    <section class="py-16 lg:py-20 bg-white">

        <div class="max-w-5xl mx-auto px-6 text-center">

            <span class="text-red-600 text-sm font-bold uppercase tracking-widest">
                Bajaj Holographics
            </span>

            <h2 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-bold text-black">
                What is a Label?
            </h2>

            <div class="w-16 h-1 red-line mx-auto mt-5 mb-6"></div>

            <p class="text-slate-600 text-lg leading-relaxed">
                A label is a piece of material, often adhesive, used to carry
                information, identify a product, or provide crucial security
                and branding for your goods.
            </p>

        </div>

    </section>


    <!-- =========================================
         LABEL TYPES
    ========================================== -->

    <section
        id="label-types"
        class="py-16 lg:py-20 bg-slate-50"
    >

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center max-w-3xl mx-auto mb-12">

                <span class="text-red-600 text-sm font-bold uppercase tracking-widest">
                    Label Solutions
                </span>

                <h2 class="mt-3 text-3xl sm:text-4xl font-bold text-black">
                    Labels Designed for Every Requirement
                </h2>

                <p class="mt-4 text-slate-600">
                    From everyday product identification to advanced
                    anti-counterfeiting solutions, choose the right label
                    technology for your application.
                </p>

            </div>


            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">


                <!-- Plain Labels -->

                <article class="security-card bg-white rounded-2xl border border-slate-200 p-7">

                    <div class="w-12 h-12 rounded-xl bg-black text-white flex items-center justify-center font-bold text-lg">
                        01
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-black">
                        Plain Labels
                    </h3>

                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Simple blank labels ready for variable data printing,
                        primarily used for standard item identification and
                        information tracking.
                    </p>

                    <ul class="mt-5 space-y-2 text-sm text-slate-600">

                        <li>• Blank thermal rolls for shipping addresses</li>
                        <li>• White paper sheets for price marking</li>
                        <li>• Clear vinyl stickers for window decals</li>
                        <li>• Removable labels for temporary promotions</li>

                    </ul>

                </article>


                <!-- Printed Labels -->

                <article class="security-card bg-white rounded-2xl border border-slate-200 p-7">

                    <div class="w-12 h-12 rounded-xl bg-red-600 text-white flex items-center justify-center font-bold text-lg">
                        02
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-black">
                        Printed Labels
                    </h3>

                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Pre-printed labels featuring fixed information,
                        branding, or color logos for consistent product
                        presentation.
                    </p>

                    <ul class="mt-5 space-y-2 text-sm text-slate-600">

                        <li>• Ingredient and nutritional facts</li>
                        <li>• Full-color brand and logo stickers</li>
                        <li>• Warning and hazard symbols</li>
                        <li>• Sequential barcode labels</li>
                        <li>• Appliance instruction labels</li>

                    </ul>

                </article>


                <!-- Security Labels -->

                <article class="security-card bg-white rounded-2xl border border-slate-200 p-7">

                    <div class="w-12 h-12 rounded-xl bg-black text-white flex items-center justify-center font-bold text-lg">
                        03
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-black">
                        Security Labels
                    </h3>

                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Tamper-evident solutions designed to prevent
                        unauthorized removal, alteration, and fraudulent use.
                    </p>

                    <ul class="mt-5 space-y-2 text-sm text-slate-600">

                        <li>• VOID residue warranty labels</li>
                        <li>• Frangible pharmaceutical seals</li>
                        <li>• Water-sensitive labels</li>
                        <li>• Destructible vinyl labels</li>
                        <li>• Invisible UV authentication markings</li>

                    </ul>

                </article>


            </div>

        </div>

    </section>


    <!-- =========================================
         HOLOGRAM SOLUTIONS
    ========================================== -->

    <section
        id="hologram-solutions"
        class="py-16 lg:py-24 bg-black text-white"
    >

        <div class="max-w-7xl mx-auto px-6">

            <div class="max-w-3xl mb-12">

                <span class="text-red-500 text-sm font-bold uppercase tracking-widest">
                    Advanced Holography
                </span>

                <h2 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-bold">
                    Holographic Security Solutions
                </h2>

                <p class="mt-5 text-slate-400 text-lg">
                    Advanced optical technologies designed to strengthen
                    authentication, brand protection, and anti-counterfeiting.
                </p>

            </div>


            <div class="grid md:grid-cols-2 gap-6">


                <!-- General Hologram -->

                <article class="security-card rounded-2xl border border-white/10 bg-white/5 p-7">

                    <span class="text-red-500 text-sm font-bold">
                        04
                    </span>

                    <h3 class="mt-3 text-2xl font-bold">
                        Hologram Labels
                    </h3>

                    <p class="mt-3 text-slate-400 leading-relaxed">
                        Premium labels that use light diffraction to create
                        bright, complex, multi-dimensional images for instant,
                        high-level brand authentication.
                    </p>

                    <div class="mt-6">

                        <p class="text-xs uppercase tracking-wider text-red-400 font-semibold mb-3">
                            Applications
                        </p>

                        <ul class="space-y-2 text-sm text-slate-300">

                            <li>• Warranty seals on certified electronics</li>
                            <li>• Authenticity stickers for branded apparel</li>
                            <li>• Security strips on government documents</li>
                            <li>• Promotional scratch-off seals</li>
                            <li>• High-value packaging seals</li>

                        </ul>

                    </div>

                </article>


                <!-- 2D / 3D -->

                <article class="security-card rounded-2xl border border-white/10 bg-white/5 p-7">

                    <span class="text-red-500 text-sm font-bold">
                        05
                    </span>

                    <h3 class="mt-3 text-2xl font-bold">
                        2D / 3D Hologram Labels
                    </h3>

                    <p class="mt-3 text-slate-400 leading-relaxed">
                        Specialized labels featuring distinct visual layers
                        that appear to shift and display depth when viewed
                        from different angles.
                    </p>

                    <div class="mt-6">

                        <p class="text-xs uppercase tracking-wider text-red-400 font-semibold mb-3">
                            Applications
                        </p>

                        <ul class="space-y-2 text-sm text-slate-300">

                            <li>• Certificates of authenticity</li>
                            <li>• ID cards and driver's licenses</li>
                            <li>• Currency and banknote security foils</li>
                            <li>• Pharmaceutical security seals</li>
                            <li>• Anti-counterfeit event tickets</li>

                        </ul>

                    </div>

                </article>


                <!-- Dot Matrix -->

                <article class="security-card rounded-2xl border border-white/10 bg-white/5 p-7">

                    <span class="text-red-500 text-sm font-bold">
                        06
                    </span>

                    <h3 class="mt-3 text-2xl font-bold">
                        Dot Matrix Holograms
                    </h3>

                    <p class="mt-3 text-slate-400 leading-relaxed">
                        Holograms created using laser-based pixel structures,
                        delivering high-resolution imagery, kinetic movement,
                        and exceptional visual brilliance.
                    </p>

                    <div class="mt-6">

                        <p class="text-xs uppercase tracking-wider text-red-400 font-semibold mb-3">
                            Applications
                        </p>

                        <ul class="space-y-2 text-sm text-slate-300">

                            <li>• Master security seals</li>
                            <li>• High-end promotional labels</li>
                            <li>• Financial instruments</li>
                            <li>• Corporate identification badges</li>

                        </ul>

                    </div>

                </article>


                <!-- E-Beam -->

                <article class="security-card rounded-2xl border border-white/10 bg-white/5 p-7">

                    <span class="text-red-500 text-sm font-bold">
                        07
                    </span>

                    <h3 class="mt-3 text-2xl font-bold">
                        E-Beam Holograms
                    </h3>

                    <p class="mt-3 text-slate-400 leading-relaxed">
                        Electron beam lithography enables extremely small and
                        complex features, supporting covert micro-text and
                        advanced anti-counterfeiting security.
                    </p>

                    <div class="mt-6">

                        <p class="text-xs uppercase tracking-wider text-red-400 font-semibold mb-3">
                            Applications
                        </p>

                        <ul class="space-y-2 text-sm text-slate-300">

                            <li>• Government documents and passports</li>
                            <li>• Bank card security overlays</li>
                            <li>• Military and defense components</li>
                            <li>• Pharmaceutical nano-text security</li>

                        </ul>

                    </div>

                </article>


            </div>

        </div>

    </section>


    <!-- =========================================
         SECURITY BANNER
    ========================================== -->

    <section class="py-16 bg-white">

        <div class="max-w-6xl mx-auto px-6">

            <div class="relative overflow-hidden rounded-3xl bg-red-700 p-8 md:p-12">

                <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-black/10"></div>

                <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

                    <div class="max-w-2xl">

                        <p class="text-red-100 text-sm font-semibold uppercase tracking-widest">
                            Secure Your Brand
                        </p>

                        <h2 class="mt-2 text-3xl md:text-4xl font-bold text-white">
                            Turn Every Label Into a Layer of Security
                        </h2>

                        <p class="mt-4 text-red-100 leading-relaxed">
                            From simple identification to advanced holographic
                            authentication, Bajaj Holographics delivers solutions
                            designed for modern security requirements.
                        </p>

                    </div>

                    <a
                        href="#"
                        class="shrink-0 inline-flex items-center justify-center px-7 py-3.5 bg-black hover:bg-slate-900 text-white rounded-lg font-semibold transition"
                    >
                        Contact Our Team
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================
         FOOTER CTA
    ========================================== -->

    <section class="py-14 bg-slate-50 border-t border-slate-200">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <h2 class="text-3xl md:text-4xl font-bold text-black">
                Choose the Right Security Technology
            </h2>

            <p class="mt-4 text-slate-600">
                Explore advanced labeling and holographic solutions
                tailored to your product, industry, and security needs.
            </p>

            <a
                href="#"
                class="inline-flex mt-7 px-7 py-3.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition"
            >
                Get in Touch
            </a>

        </div>

    </section>

<?php include'footer.php'; ?>