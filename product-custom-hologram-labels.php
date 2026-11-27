<?php  include 'header.php'; ?>

<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Breadcrumb Navigation -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        <nav class="flex text-sm text-gray-500">
            <a href="index.php" class="hover:text-primary">Home</a>
            <span class="mx-2">/</span>
            <span id="breadcrumb-title" class="text-gray-900 font-medium">Product Detail</span>
        </nav>
    </div>

    <!-- Product Details Section -->
    <section class="max-w-7xl mx-auto px-4 pb-16">
        <div id="product-container"
            class="bg-white rounded-3xl p-6 md:p-10 border border-gray-200 shadow-sm grid grid-cols-1 lg:grid-cols-2 gap-12">

            <!-- Product Gallery Image -->
            <div class="flex flex-col gap-4">
                <div class="aspect-[4/3] bg-gray-100 rounded-2xl overflow-hidden border border-gray-100">
                    <img id="p-image" src="" alt="Product Image" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Product Info -->
            <div class="flex flex-col justify-between">
                <div>
                    <!-- Category Tag -->
                    <span id="p-category"
                        class="text-xs font-bold uppercase tracking-widest text-primary bg-blue-50 px-3 py-1 rounded-full">
                        CATEGORY
                    </span>

                    <!-- Product Title -->
                    <h1 id="p-title" class="text-3xl md:text-4xl font-bold text-gray-900 mt-4">
                        Product Title
                    </h1>

                    <!-- Price Section -->
                    <div class="flex items-baseline gap-3 mt-4">
                        <span id="p-price" class="text-3xl font-extrabold text-primary">₹0</span>
                        <span id="p-unit" class="text-sm text-gray-500">/ 1000 pcs</span>
                    </div>

                    <!-- Short Description -->
                    <p id="p-description" class="text-gray-600 mt-4 text-base leading-relaxed">
                        Product full description goes here...
                    </p>

                    <!-- Key Specifications / Features -->
                    <div class="mt-6 border-t border-b border-gray-100 py-4">
                        <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">Key Features</h3>
                        <ul id="p-features" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-gray-600">
                            <!-- Features will be populated by JS -->
                        </ul>
                    </div>
                </div>

                <!-- Quantity & Actions -->
                <div class="mt-8 space-y-4">
                    <div class="flex items-center gap-4">
                        <label class="text-sm font-semibold text-gray-700">Quantity (Units):</label>
                        <select id="p-quantity"
                            class="border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-primary focus:outline-none">
                            <option value="1">1 Set</option>
                            <option value="2">2 Sets</option>
                            <option value="5">5 Sets</option>
                            <option value="10">10 Sets</option>
                        </select>
                    </div>

                    <div class="flex gap-4">
                        <button onclick="handleAddToCart()"
                            class="flex-1 py-4 rounded-xl bg-primary text-white font-bold text-center hover:opacity-90 transition shadow-lg shadow-blue-900/20">
                            🛒 Add to Cart
                        </button>
                        <a href="contact.html"
                            class="px-6 py-4 rounded-xl border border-primary text-primary font-bold hover:bg-blue-50 transition text-center">
                            Inquire Now
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- JavaScript logic -->
<?php  include 'footer.php'; ?>