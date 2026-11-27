<?php include '../header.php'; ?>
<main class="bg-slate-50/50 pt-16 pb-20 md:pb-0">

    <!-- HERO BANNER -->
     <section class="w-full overflow-hidden">
        <img
            src="<?php echo BASE_URL; ?>solution/banner.jpeg"
            alt="Labels That Protect Your Brand"
            class="block h-auto w-full object-cover"> 
    </section> 

    

    <!-- BREADCRUMB NAVIGATION -->
    <nav aria-label="Breadcrumb" class="w-full border-b border-slate-200/80 bg-white/80 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <ol class="flex min-h-12 items-center gap-2 overflow-x-auto whitespace-nowrap py-3 text-sm">
                <li class="flex shrink-0 items-center gap-2">
                    <a href="/test_holographic/" class="text-slate-500 transition-colors hover:text-red-600">Home</a>
                    <span class="material-symbols-outlined text-[18px] text-slate-400">chevron_right</span>
                </li>
                <!--<li class="flex shrink-0 items-center gap-2">-->
                <!--    <a href="/test_holographic/" class="text-slate-500 transition-colors hover:text-red-600">Knowledge Centre</a>-->
                <!--    <span class="material-symbols-outlined text-[18px] text-slate-400">chevron_right</span>-->
                <!--</li>-->
                <li class="shrink-0 font-semibold text-slate-900" aria-current="page">Case Studies</li>
            </ol>
        </div>
    </nav>

    <!-- MAIN SECTION -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        <!-- HEADER WITH CATEGORY FILTERS -->
        <div class="mx-auto mb-12 max-w-2xl text-center">
            <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600 ring-1 ring-red-500/10">
                Success Stories
            </span>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Real Problems. Smart Solutions.
            </h1>
            <p class="mt-3 text-base text-slate-600">
                Discover how we helped global brands safeguard their products against counterfeiting.
            </p>

            <!-- WORKING FILTER BUTTONS -->
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <button onclick="filterCategory('all')" id="btn-all" class="filter-btn rounded-full bg-slate-900 px-4 py-1.5 text-xs font-medium text-white shadow-sm">All Stories</button>
                <button onclick="filterCategory('pharma')" id="btn-pharma" class="filter-btn rounded-full bg-white px-4 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50">Pharma</button>
                <button onclick="filterCategory('auto')" id="btn-auto" class="filter-btn rounded-full bg-white px-4 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50">FMCG</button>
                <button onclick="filterCategory('packaging')" id="btn-packaging" class="filter-btn rounded-full bg-white px-4 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50">Packaging</button>
            </div>
        </div>

        <!-- FEATURED CASE STUDY (Category: pharma) -->
        <div class="case-card group relative mb-12 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:shadow-lg" data-category="pharma">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="relative h-64 lg:col-span-7 lg:h-auto">
                    <img src="https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcR6tDqCxLzc2YE9uHHxCyMOKLI31WTs5dFDsMTc8f1ylz1_o8FsNw0BkrLASp3fLS1WEr39hDjGoyhbsX8" alt="Featured Case Study" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
                <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-5">
                    <div>
                        <span class="inline-block rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-600">
                            Featured Story
                        </span>
                        <h2 class="mt-4 text-2xl font-bold text-slate-900 group-hover:text-red-600 transition-colors">
                            Global Brand Saved $2M from Counterfeit Goods
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Using high-security holographic QR codes, counterfeit distribution was eliminated, restoring 100% customer trust.
                        </p>
                    </div>
                    <div class="mt-6 pt-6 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-500">5 min read</span>
                        <a href="#" class="inline-flex items-center gap-1 text-sm font-semibold text-red-600 hover:gap-2 transition-all">
                            Read Full Story <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- CASE STUDIES GRID -->
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">

            <!-- Card 1 (Category: pharma) -->
            <div class="case-card group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md" data-category="pharma">
                <div class="overflow-hidden">
                    <img src="https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcQPAjV6vtiUN-mDOzB3RM0w4r_n32KMjUfrQubgSj8I72Ejt9zoRJ88Yne-WwEqEOtkxb8SgnDqyTzQ4ZE" alt="Pharma Security" class="h-48 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                </div>
                <div class="flex flex-1 flex-col justify-between p-6">
                    <div>
                        <span class="inline-block rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600">Pharma Security</span>
                        <h3 class="mt-3 text-lg font-bold text-slate-900 group-hover:text-red-600 transition-colors">
                            Preventing Fake Medicine Distribution
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Reduced counterfeit medicine sales by 95% using specialized security labels and tracking system.
                        </p>
                    </div>
                    <a href="#" class="mt-6 inline-flex items-center gap-1 text-sm font-semibold text-red-600 hover:gap-2 transition-all">
                        Read Story <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 2 (Category: auto) -->
            <div class="case-card group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md" data-category="auto">
                <div class="overflow-hidden">
                    <img src="https://szimagetech.com/wp-content/uploads/2023/01/tamper-proof-hologram-stickers-for-automotive-industry.jpg" alt="Auto Parts Safety" class="h-48 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                </div>
                <div class="flex flex-1 flex-col justify-between p-6">
                    <div>
                        <span class="inline-block rounded-md bg-purple-50 px-2.5 py-1 text-xs font-medium text-purple-600">Auto Parts</span>
                        <h3 class="mt-3 text-lg font-bold text-slate-900 group-hover:text-red-600 transition-colors">
                            Automotive Parts Brand Protection
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            QR-code enabled security labels allowed customers to instantly verify genuine parts on mobile.
                        </p>
                    </div>
                    <a href="#" class="mt-6 inline-flex items-center gap-1 text-sm font-semibold text-red-600 hover:gap-2 transition-all">
                        Read Story <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Card 3 (Category: packaging) -->
            <div class="case-card group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md" data-category="packaging">
                <div class="overflow-hidden">
                    <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcQcf4CVQHdljecmGPBvWimwYAVdPIAadGEWx4mkRqzja0QttOTs3pMe3v64Ou0vpqrhsCO3hP5FGLKCrP4" alt="Tamper Evident Seals" class="h-48 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                </div>
                <div class="flex flex-1 flex-col justify-between p-6">
                    <div>
                        <span class="inline-block rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-600">Smart Packaging</span>
                        <h3 class="mt-3 text-lg font-bold text-slate-900 group-hover:text-red-600 transition-colors">
                            Tamper-Evident Security Seals
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Custom void seals instantly expose any unauthorized opening attempt during shipment transit.
                        </p>
                    </div>
                    <a href="#" class="mt-6 inline-flex items-center gap-1 text-sm font-semibold text-red-600 hover:gap-2 transition-all">
                        Read Story <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>

        </div>
    </section>

</main>

<!-- SIMPLE JAVASCRIPT FOR BUTTON CLICK FILTERING -->
<script>
    function filterCategory(category) {
        // 1. Get all cards and buttons
        const cards = document.querySelectorAll('.case-card');
        const buttons = document.querySelectorAll('.filter-btn');

        // 2. Hide or Show cards based on selected category
        cards.forEach(card => {
            if (category === 'all' || card.getAttribute('data-category') === category) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });

        // 3. Update button colors (Active state change)
        buttons.forEach(btn => {
            btn.className = 'filter-btn rounded-full bg-white px-4 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50';
        });

        const activeBtn = document.getElementById('btn-' + category);
        if (activeBtn) {
            activeBtn.className = 'filter-btn rounded-full bg-slate-900 px-4 py-1.5 text-xs font-medium text-white shadow-sm';
        }
    }
</script>

<?php include '../footer.php'; ?>