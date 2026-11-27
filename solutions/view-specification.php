<?php include '../header.php'; ?>

<?php
// ==== EDIT THESE ====
$productTitle = 'General Design';

// Put your product image paths here (first one = main image by default)
$productImages = [
    '/assets/images/products/hologram-1.jpg',
    '/assets/images/products/hologram-2.jpg',
    '/assets/images/products/hologram-3.jpg',
    '/assets/images/products/hologram-4.jpg',
];

// Add/remove as many rows as you want — image height stays fixed regardless (see $imageHeightClass below)
$technicalSpecifications = [
    'Head Type'                    => 'Single Head',
    'Number Of Needles'            => '12',
    'Machine Type'                 => 'Automatic',
    'Types Of Embroidery Machine'  => 'Spangles Machine',
    'Voltage'                      => '220V',
    'Worktable Size'               => '580 × 330 mm',
    'Warranty'                     => '1 Year',
    'Model Name'                   => 'Sweet Embroidery Delight',
];

// Links for the buttons below the image
$youtubeUrl = 'https://www.youtube.com/watch?v=your-video-id';
$pdfUrl     = '/assets/pdf/product-brochure.pdf';

// Local, no-network placeholder (inline SVG). Used only if an image file is missing.
$placeholderSvg = 'data:image/svg+xml;utf8,' . rawurlencode(
    '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">'
    . '<rect width="400" height="300" fill="#f3f4f6"/>'
    . '<g fill="none" stroke="#c7cdd6" stroke-width="8">'
    . '<rect x="130" y="95" width="140" height="105" rx="8"/>'
    . '<circle cx="163" cy="128" r="10"/>'
    . '<path d="M130 178 L172 148 L214 178 L242 152 L270 178" />'
    . '</g>'
    . '<text x="200" y="228" font-family="Arial, sans-serif" font-size="15" fill="#9aa3b2" text-anchor="middle">No Image</text>'
    . '</svg>'
);

// Fixed image height — always looks like "5 specs worth" no matter how many rows are actually in the table
$imageHeightClass = 'h-[260px]';
?>

<div class="mx-auto max-w-6xl px-4 pb-14 pt-16 sm:pt-20">
  <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-md sm:p-6">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:items-stretch">

        <!-- ============ LEFT: IMAGE GALLERY (fixed height, never stretches) ============ -->
        <div class="flex h-full flex-col">

            <div class="flex gap-2.5">

                <!-- Thumbnails -->
                <div class="flex flex-col gap-2">
                    <?php foreach ($productImages as $index => $img): ?>
                        <button
                            type="button"
                            class="thumb-btn h-11 w-11 shrink-0 overflow-hidden rounded-lg border-2 bg-gray-100 transition <?= $index === 0 ? 'border-red-500' : 'border-gray-200 hover:border-gray-300' ?>"
                            data-img="<?= htmlspecialchars($img) ?>"
                            onclick="changeMainImage(this, '<?= htmlspecialchars($img) ?>')"
                        >
                            <img
                                src="<?= htmlspecialchars($img) ?>"
                                class="h-full w-full object-cover"
                                alt="Thumbnail <?= $index + 1 ?>"
                                onerror="if(!this.dataset.fallback){this.dataset.fallback='1';this.src='<?= $placeholderSvg ?>';}"
                            >
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Main Image -->
                <div class="relative <?= $imageHeightClass ?> flex-1 overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                    <span id="imgCounter" class="absolute left-2.5 top-2.5 z-10 rounded-md bg-white/90 px-2 py-1 text-[11px] font-bold text-[#071b3a] shadow-sm">
                        01/<?= str_pad(count($productImages), 2, '0', STR_PAD_LEFT) ?>
                    </span>
                    <img
                        id="mainImage"
                        src="<?= htmlspecialchars($productImages[0] ?? '') ?>"
                        class="h-full w-full object-cover"
                        alt="Product image"
                        onerror="if(!this.dataset.fallback){this.dataset.fallback='1';this.src='<?= $placeholderSvg ?>';}"
                    >
                </div>
            </div>

            <!-- Buttons: pinned to the bottom, any extra space is absorbed above (looks intentional, not accidental) -->
            <div class="mt-auto grid grid-cols-2 gap-3 border-t border-gray-100 pt-4">
                <a
                    href="<?= htmlspecialchars($pdfUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-3 text-[13px] font-semibold text-[#071b3a] shadow-sm transition hover:border-red-300 hover:bg-red-50"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-red-600"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6Zm7 1.5L18.5 9H13V3.5ZM8 13h1.5a1.5 1.5 0 0 1 0 3H8v-3Zm0-1v6h1v-2h.5a2.5 2.5 0 0 0 0-5H8Zm5 0v6h1v-2.2h1.8v-1H14V13h2v-1h-3Zm5 0v6h1v-2h1v-1h-1v-2h1.5v-1H18Z"/></svg>
                    Product PDF
                </a>
                <a
                    href="<?= htmlspecialchars($youtubeUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-3 text-[13px] font-semibold text-[#071b3a] shadow-sm transition hover:border-red-300 hover:bg-red-50"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-red-600"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm-1.6 14.2V7.8L16 12Z"/></svg>
                    Product Video
                </a>
            </div>
        </div>

        <!-- ============ RIGHT: TECHNICAL SPECIFICATIONS ============ -->
        <div>
            <h2 class="mb-3 text-xl font-extrabold text-[#071b3a]">
                <?= htmlspecialchars($productTitle) ?>
            </h2>

            <!-- Heading -->
            <div class="mb-2 flex items-center justify-between">
                <h3 class="text-[13px] font-bold uppercase tracking-wide text-[#071b3a]">
                    Technical Specifications
                </h3>

                <span class="rounded-full bg-red-100 px-3 py-1 text-[10px] font-bold text-red-600">
                    B2B
                </span>
            </div>

            <!-- Specification Paragraph -->
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <p class="text-[13px] leading-relaxed text-[#33415c]">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                </p>
            </div>
        </div>

    </div>
  </div>
</div>

<script>
    function changeMainImage(btn, src) {
        const mainImg = document.getElementById('mainImage');
        mainImg.removeAttribute('data-fallback');
        mainImg.src = src;

        // update counter
        const allThumbs = Array.from(document.querySelectorAll('.thumb-btn'));
        const idx = allThumbs.indexOf(btn) + 1;
        document.getElementById('imgCounter').textContent =
            String(idx).padStart(2, '0') + '/' + String(allThumbs.length).padStart(2, '0');

        // update active border
        allThumbs.forEach(t => {
            t.classList.remove('border-red-500');
            t.classList.add('border-gray-200');
        });
        btn.classList.remove('border-gray-200');
        btn.classList.add('border-red-500');
    }
</script>

<?php include '../footer.php'; ?>