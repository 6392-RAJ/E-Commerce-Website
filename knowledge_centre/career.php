<?php include '../header.php'; ?>

<main class="bg-[#f6f6f6]">

    <!-- CAREER BANNER-->
    <!-- CAREER BANNER -->
    <section class="w-full overflow-hidden pt-[64px]">
        <img
            src="https://bajajholographics.in/image/solution/career.png"
            alt="Careers at Bajaj Holographics"
            class="block h-auto w-full">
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
                        href=""
                        class="text-slate-500 transition-colors hover:text-red-600">
                        Home
                    </a>

                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>

                </li>

                <!--<li class="flex shrink-0 items-center gap-2">-->

                <!--    <a-->
                <!--        href=""-->
                <!--        class="text-slate-500 transition-colors hover:text-red-600">-->
                <!--        Knowledge Centre-->
                <!--    </a>-->

                <!--    <span class="material-symbols-outlined text-[18px] text-slate-400">-->
                <!--        chevron_right-->
                <!--    </span>-->

                <!--</li>-->

                <li
                    class="shrink-0 font-semibold text-slate-900"
                    aria-current="page">
                    Career
                </li>

            </ol>

        </div>

    </nav>



    <!-- JOB SECTION -->
    <section class="bg-[#f7f7f7] py-12 sm:py-14 lg:py-16">

        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">


            <!-- SEARCH BAR -->

            <div class="mb-8">

                <div
                    class="group flex w-full items-center rounded-xl border border-slate-200 bg-white p-1.5 shadow-[0_4px_18px_rgba(15,23,42,0.06)] transition-all duration-300 focus-within:border-red-200 focus-within:shadow-[0_6px_25px_rgba(220,38,38,0.10)]">

                    <!-- Search Icon -->
                    <div class="pointer-events-none pl-4 sm:pl-5">

                        <svg
                            class="h-5 w-5 text-slate-400 transition-colors duration-200 group-focus-within:text-red-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="m21 21-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />

                        </svg>

                    </div>


                    <!-- Search Input -->
                    <input
                        type="text"
                        id="jobSearch"
                        autocomplete="off"
                        placeholder="Search jobs, roles or skills..."
                        class="h-12 min-w-0 flex-1 border-0 bg-transparent px-4 text-sm font-medium text-slate-700 outline-none placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:ring-0 sm:h-13">


                    <!-- Search Button -->
                    <button
                        type="button"
                        id="searchButton"
                        class="flex h-12 shrink-0 items-center justify-center gap-2 rounded-lg bg-red-600 px-6 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-red-700 hover:shadow-md sm:px-8">

                        <span>Search</span>

                        <svg
                            class="h-4 w-4 transition-transform duration-200"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 12h14m-6-6 6 6-6 6" />

                        </svg>

                    </button>

                </div>

            </div>


    <!-- JOB GRID -->
            <div
                id="jobList"
                class="grid grid-cols-1 items-stretch gap-5 md:grid-cols-2 lg:grid-cols-3">


                <!-- WEB DEVELOPER -->
                <article
                    class="job-card group flex h-full flex-col rounded-md border border-slate-200 bg-white p-6 shadow-[0_2px_10px_rgba(15,23,42,0.025)] transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-[0_14px_35px_rgba(15,23,42,0.08)]"
                    data-search="web developer website ui ux design html css javascript bootstrap react php node js mysql frontend backend responsive api database">

                    <!-- Status -->
                    <div class="flex justify-end">
                        <span class="h-2 w-2 rounded-full bg-red-600"></span>
                    </div>


                    <!-- Title -->
                    <div class="mt-5 min-h-[54px]">
                        <h2 class="text-[20px] font-bold leading-[1.3] tracking-tight text-slate-900 transition-colors group-hover:text-red-600">
                            Web Developer
                        </h2>
                    </div>


                    <!-- Divider -->
                    <div class="h-px bg-slate-100"></div>


                    <!-- Requirements -->
                    <div class="mt-4 flex-1">
                        <ul class="list-disc space-y-1.5 pl-4 text-[13px] leading-[1.7] text-slate-500">

                            <li>
                                <strong>Qualification:</strong> B.Tech/B.E. (CSE), BCA or MCA
                            </li>

                            <li>
                                <strong>Experience:</strong> Minimum 1–2 years
                            </li>

                            <li>
                                <strong>Frontend:</strong> HTML, CSS, JavaScript, Bootstrap, React.js
                            </li>

                            <li>
                                <strong>Backend:</strong> PHP, Node.js, MySQL
                            </li>

                            <li>
                                <strong>Skills:</strong> Responsive Design, API Integration & Database Management
                            </li>

                            <li>
                                <strong>Deployment:</strong> Git, cPanel, FTP/SFTP, hosting & domain setup for website deployment
                            </li>

                        </ul>
                    </div>


                    <!-- Apply Button -->
                    <a
                        href="apply.php"
                        class="mt-5 flex h-10 w-full shrink-0 items-center justify-center gap-2 rounded bg-red-600 text-[13px] font-semibold text-white transition hover:bg-red-700">

                        Apply Now

                        <svg
                            class="h-4 w-4 transition-transform group-hover:translate-x-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M5 12h14m-6-6 6 6-6 6" />

                        </svg>

                    </a>

                </article>


                <!-- SALES BUSINESS DEVELOPMENT -->
                <article
                    class="job-card group flex h-full flex-col rounded-md border border-slate-200 bg-white p-6 shadow-[0_2px_10px_rgba(15,23,42,0.025)] transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-[0_14px_35px_rgba(15,23,42,0.08)]"
                    data-search="sales business development executive sales marketing business development packaging security holographic holograms tapes films manufacturing">

                    <!-- Status -->
                    <div class="flex justify-end">
                        <span class="h-2 w-2 rounded-full bg-red-600"></span>
                    </div>


                    <!-- Title -->
                    <div class="mt-5 min-h-[54px]">
                        <h2 class="text-[20px] font-bold leading-[1.3] tracking-tight text-slate-900 transition-colors group-hover:text-red-600">
                            Sales Business Development Executive
                        </h2>
                    </div>


                    <!-- Divider -->
                    <div class="h-px bg-slate-100"></div>


                    <!-- Requirements -->
                    <div class="mt-4 flex-1">
                        <ul class="list-disc space-y-1.5 pl-4 text-[13px] leading-[1.7] text-slate-500">

                            <li>
                                <strong>Qualification:</strong> MBA/BBA in Sales, Marketing or related field
                            </li>

                            <li>
                                <strong>Experience:</strong> Minimum 1–2 years in Sales/Business Development
                            </li>

                            <li>
                                <strong>Skills:</strong> Lead Generation, Client Handling & Negotiation
                            </li>

                            <li>
                                <strong>Knowledge:</strong> Sales & Marketing Strategies
                            </li>

                            <li>
                                <strong>Industry:</strong> Packaging, Security & Holographic Solutions
                            </li>

                        </ul>
                    </div>


                    <!-- Apply Button -->
                    <a
                        href="apply.php"
                        class="mt-5 flex h-10 w-full shrink-0 items-center justify-center gap-2 rounded bg-red-600 text-[13px] font-semibold text-white transition hover:bg-red-700">

                        Apply Now

                        <svg
                            class="h-4 w-4 transition-transform group-hover:translate-x-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M5 12h14m-6-6 6 6-6 6" />

                        </svg>

                    </a>

                </article>


                <!-- GRAPHIC DESIGNER -->
                <article
                    class="job-card group flex h-full flex-col rounded-md border border-slate-200 bg-white p-6 shadow-[0_2px_10px_rgba(15,23,42,0.025)] transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-[0_14px_35px_rgba(15,23,42,0.08)]"
                    data-search="graphic designer graphic design graphics visual design photoshop illustrator figma branding creative social media marketing packaging">

                    <!-- Status -->
                    <div class="flex justify-end">
                        <span class="h-2 w-2 rounded-full bg-red-600"></span>
                    </div>


                    <!-- Title -->
                    <div class="mt-5 min-h-[54px]">
                        <h2 class="text-[20px] font-bold leading-[1.3] tracking-tight text-slate-900 transition-colors group-hover:text-red-600">
                            Graphic Designer
                        </h2>
                    </div>


                    <!-- Divider -->
                    <div class="h-px bg-slate-100"></div>


                    <!-- Requirements -->
                    <div class="mt-4 flex-1">
                        <ul class="list-disc space-y-1.5 pl-4 text-[13px] leading-[1.7] text-slate-500">

                            <li>
                                <strong>Qualification:</strong> Diploma/Degree in Graphic Design or related field
                            </li>

                            <li>
                                <strong>Experience:</strong> Minimum 1–2 years in Graphic Design
                            </li>

                            <li>
                                <strong>Tools:</strong> Adobe Photoshop, Illustrator & Figma
                            </li>

                            <li>
                                <strong>Skills:</strong> Branding, Social Media & Marketing Design
                            </li>

                            <li>
                                <strong>Knowledge:</strong> Typography, Layout & Visual Communication
                            </li>

                        </ul>
                    </div>


                    <!-- Apply Button -->
                    <a
                        href="apply.php"
                        class="mt-5 flex h-10 w-full shrink-0 items-center justify-center gap-2 rounded bg-red-600 text-[13px] font-semibold text-white transition hover:bg-red-700">

                        Apply Now

                        <svg
                            class="h-4 w-4 transition-transform group-hover:translate-x-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M5 12h14m-6-6 6 6-6 6" />

                        </svg>

                    </a>

                </article>


                <!-- NO RESULTS -->
                <div
                    id="noJobs"
                    class="col-span-full hidden rounded-md border border-slate-200 bg-white px-6 py-14 text-center">

                    <h3 class="text-base font-semibold text-slate-900">
                        No positions found
                    </h3>

                    <p class="mt-1.5 text-sm text-slate-500">
                        Try searching with a different keyword.
                    </p>

                </div>

            </div>

        </div>

    </section>

</main>


<!-- =============================================================
     SEARCH SCRIPT
============================================================= -->
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const searchInput = document.getElementById("jobSearch");
        const searchButton = document.getElementById("searchButton");
        const jobCards = document.querySelectorAll(".job-card");
        const noJobs = document.getElementById("noJobs");
        const jobCount = document.getElementById("jobCount");


        function searchJobs() {

            const value = searchInput.value
                .toLowerCase()
                .trim();

            let visibleJobs = 0;


            jobCards.forEach(function(card) {

                const searchableText =
                    card.getAttribute("data-search").toLowerCase();

                const matched =
                    value === "" ||
                    searchableText.includes(value);


                if (matched) {

                    card.classList.remove("hidden");
                    visibleJobs++;

                } else {

                    card.classList.add("hidden");

                }

            });


            /* No results */
            if (visibleJobs === 0) {

                noJobs.classList.remove("hidden");

            } else {

                noJobs.classList.add("hidden");

            }


            /* Counter */
            jobCount.textContent = visibleJobs;

        }


        /* Live search */
        searchInput.addEventListener("input", searchJobs);


        /* Search button */
        searchButton.addEventListener("click", searchJobs);


        /* Enter key */
        searchInput.addEventListener("keydown", function(event) {

            if (event.key === "Enter") {
                searchJobs();
            }

        });

    });
</script>


<?php include '../footer.php'; ?>