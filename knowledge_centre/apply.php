<?php include '../header.php'; ?>

<main class="bg-[#f6f6f6]">

    <!-- CAREER BANNER -->
    <section class="w-full overflow-hidden pt-[64px]">
        <img
            src="https://bajajholographics.in/image/solution/career.png"
            alt="Careers at Bajaj Holographics"
            class="block h-auto w-full">
    </section> 
    
    <!--  BREADCRUMB ¡ª UNCHANGED -->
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

                <li class="flex shrink-0 items-center gap-2">

                    <a
                     href="<?php echo BASE_WEBSITE_URL; ?>"
                     class="text-slate-500 transition-colors hover:text-red-600">
                     Knowledge Centre
                    </a>

                    <span class="material-symbols-outlined text-[18px] text-slate-400">
                        chevron_right
                    </span>

                </li>

                <li
                    class="shrink-0 font-semibold text-slate-900"
                    aria-current="page">
                    apply
                </li>

            </ol>

        </div>

    </nav>


    <!-- CANDIDATE APPLICATION FORM -->
    <section class="bg-[#f6f6f6] py-6 md:py-8">

        <div class="mx-auto max-w-5xl px-5 lg:px-8">

            <!-- FORM CARD -->
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_10px_40px_rgba(15,23,42,0.06)]">


                <!-- FORM -->
                <form
                    action="career/submit-application.php"
                    method="POST"
                    enctype="multipart/form-data"
                    class="p-5 md:p-6">


                    <!-- PERSONAL DETAILS -->
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 md:grid-cols-2">


                        <!-- FULL NAME -->
                        <div>
                            <label
                                for="name"
                                class="mb-1 block text-[12px] font-semibold text-slate-700">
                                Full Name
                                <span class="text-red-600">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                required
                                autocomplete="name"
                                placeholder="Enter your full name"
                                class="h-10 w-full rounded-md border border-slate-200 bg-white px-4 text-sm text-slate-700 placeholder:text-slate-400 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100">
                        </div>


                        <!-- EMAIL -->
                        <div>
                            <label
                                for="email"
                                class="mb-1 block text-[12px] font-semibold text-slate-700">
                                Email Address
                                <span class="text-red-600">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                autocomplete="email"
                                placeholder="Enter your email address"
                                class="h-10 w-full rounded-md border border-slate-200 bg-white px-4 text-sm text-slate-700 placeholder:text-slate-400 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100">
                        </div>


                        <!-- PHONE -->
                        <div>
                            <label
                                for="phone"
                                class="mb-1 block text-[12px] font-semibold text-slate-700">
                                Phone Number
                                <span class="text-red-600">*</span>
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                required
                                autocomplete="tel"
                                inputmode="numeric"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                placeholder="Enter 10-digit phone number"
                                class="h-10 w-full rounded-md border border-slate-200 bg-white px-4 text-sm text-slate-700 placeholder:text-slate-400 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100">
                        </div>


                        <!-- POSITION -->
                        <div>
                            <label
                                for="position"
                                class="mb-1 block text-[12px] font-semibold text-slate-700">
                                Position Applied For
                                <span class="text-red-600">*</span>
                            </label>

                            <select
                                id="position"
                                name="position"
                                required
                                class="h-10 w-full rounded-md border border-slate-200 bg-white px-4 text-sm text-slate-700 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100">

                                <option value="">
                                    Select a position
                                </option>

                                <option value="Web Developer">
                                    Web Developer
                                </option>

                                <option value="Sales Business Development Executive">
                                    Sales Business Development Executive
                                </option>

                                <option value="Graphic Designer">
                                    Graphic Designer
                                </option>

                            </select>
                        </div>

                    </div>


                    <!-- DIVIDER -->
                    <div class="my-5 h-px bg-slate-100"></div>


                    <!-- RESUME SECTION -->
                    <div>

                        <label
                            for="resume"
                            class="mb-1 block text-[12px] font-semibold text-slate-700">
                            Upload Resume
                            <span class="text-red-600">*</span>
                        </label>

                        <label
                            for="resume"
                            class="group flex min-h-[95px] cursor-pointer flex-col items-center justify-center rounded-md border-2 border-dashed border-slate-200 bg-slate-50 px-6 py-8 text-center transition hover:border-red-300 hover:bg-red-50/30">

                            <!-- Upload Icon -->
                            <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-full bg-red-50 text-red-600">

                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.7"
                                        d="M12 16V4m0 0L7 9m5-5 5 5M5 20h14a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1h-3m-8 0H5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1z" />

                                </svg>

                            </div>


                            <span class="text-xs font-semibold text-slate-700">
                                Click to upload your resume
                            </span>

                            <span class="mt-0.5 text-[10px] text-slate-400">
                                PDF, DOC or DOCX Â· Maximum recommended size: 5 MB
                            </span>


                            <input
                                type="file"
                                id="resume"
                                name="resume"
                                required
                                accept=".pdf,.doc,.docx"
                                class="hidden">

                        </label>

                        <p class="mt-1 text-[10px] text-slate-400">
                            Please upload your latest resume.
                        </p>

                    </div>


                    <!-- DIVIDER -->
                    <div class="my-5 h-px bg-slate-100"></div>


                    <!-- SUBMIT AREA -->
                    <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">

                        <p class="max-w-lg text-[10px] leading-4 text-slate-400">
                            By submitting this application, you confirm that the
                            information provided is accurate and complete.
                        </p>


                        <button
                            type="submit"
                            class="flex h-10 w-full shrink-0 items-center justify-center gap-2 rounded-md bg-red-600 px-8 text-[13px] font-semibold text-white transition hover:bg-red-700 hover:shadow-lg hover:shadow-red-600/20 sm:w-auto">

                            Submit Application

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

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

</main>

<?php include '../footer.php'; ?>