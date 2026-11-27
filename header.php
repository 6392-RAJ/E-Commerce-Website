<?php
date_default_timezone_set('Asia/Kolkata');

// START SESSION FIRST
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => 'bajajholographics.com',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/config/config.php";

$cartCount = 0;
$sessionId = session_id();

$sql = "SELECT COUNT(*) AS total_products FROM cart WHERE session_id = ?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $sessionId);

    if (mysqli_stmt_execute($stmt)) {
        $totalProducts = 0;
        if (mysqli_stmt_bind_result($stmt, $totalProducts) && mysqli_stmt_fetch($stmt)) {
            $cartCount = (int)$totalProducts;
        }
    } else {
        error_log("Cart count query failed: " . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
}

/* ================= SEO: slug se dynamic data ================= */
if (!function_exists('seoLoad')) {
    function seoLoad($conn, $table, $slug) {
        $s   = mysqli_real_escape_string($conn, $slug);
        $res = mysqli_query($conn, "SELECT * FROM `$table` WHERE slug = '$s' LIMIT 1");
        return $res ? mysqli_fetch_assoc($res) : null;
    }
}

$seoSlug   = trim($_GET['slug'] ?? '');
$seoScript = $_SERVER['SCRIPT_NAME'];

$seoMap = [
    '/product/single-product.php'   => ['products',         ' | Bajaj Holographics'],
    '/product/products.php'         => ['sub_sub_category', ' | Bajaj Holographics'],
    '/product/sub-sub-category.php' => ['sub_category',     ' | Bajaj Holographics'],
    '/product/subcategory.php'      => ['category',         ' Manufacturer in India | Bajaj Holographics'],
];

if (empty($pageTitle) && $seoSlug !== '') {

    if (isset($seoMap[$seoScript])) {
        $seoRow = seoLoad($conn, $seoMap[$seoScript][0], $seoSlug);

        if ($seoRow) {
            $seoPlain  = trim(strip_tags($seoRow['description'] ?? ''));
            $pageTitle = !empty($seoRow['meta_title'])
                ? $seoRow['meta_title']
                : ($seoRow['name'] ?? '') . $seoMap[$seoScript][1];
            $pageDesc  = !empty($seoRow['meta_description'])
                ? $seoRow['meta_description']
                : mb_strimwidth($seoPlain, 0, 155, '...');
            $robots    = $seoRow['robots'] ?? '';
            $ogTitle   = $seoRow['og_title'] ?? '';
            $ogDesc    = $seoRow['og_description'] ?? '';
            $ogType    = $seoRow['og_type'] ?? '';

            if ($seoMap[$seoScript][0] === 'products') {
                $seoImg = !empty($seoRow['og_image']) ? $seoRow['og_image'] : ($seoRow['image'] ?? '');
                if ($seoImg !== '') {
                    $ogImage = 'https://www.bajajholographics.com/image/products/' . $seoImg;
                }
            }
        }
    }

    // Mapping nahi hai ya row nahi mili: slug se hi naam bana lo
    if (empty($pageTitle)) {
        $pageTitle = ucwords(str_replace('-', ' ', $seoSlug)) . ' | Bajaj Holographics';
    }
}

/* ================= SEO DEFAULTS ================= */
$siteUrl     = 'https://www.bajajholographics.com';
$siteName    = 'Bajaj Holographics';
$defaultDesc = 'Holographic security solutions for brand protection.';
$defaultImg  = $siteUrl . '/image/logo/lOGO_2.png';

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentQs   = ($seoSlug !== '') ? '?slug=' . urlencode($seoSlug) : '';

$seoTitle   = !empty($pageTitle) ? $pageTitle : 'Bajaj Holographics | Secure Future';
$seoDesc    = !empty($pageDesc) ? $pageDesc : $defaultDesc;
$seoRobots  = !empty($robots) ? $robots : 'index, follow';
$seoCanon   = !empty($canonical) ? $canonical : $siteUrl . $currentPath . $currentQs;
$seoOgTitle = !empty($ogTitle) ? $ogTitle : $seoTitle;
$seoOgDesc  = !empty($ogDesc) ? $ogDesc : $seoDesc;
$seoOgType  = !empty($ogType) ? $ogType : 'website';
$seoOgImage = !empty($ogImage) ? $ogImage : $defaultImg;

/* Organization schema (sirf homepage par) */
$orgSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => 'Bajaj Holographics India Pvt Ltd',
    'url'      => $siteUrl . '/',
    'logo'     => $defaultImg,
    'email'    => 'sales@bajajholographics.com',
    'telephone'=> '+91-9667134561',
    'address'  => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => 'Unit No-820, Tower-A, SPAZE-IT PARK, Sector-49, Sohna Road',
        'addressLocality' => 'Gurugram',
        'addressRegion'   => 'Haryana',
        'postalCode'      => '122018',
        'addressCountry'  => 'IN'
    ],
    'sameAs' => [
        'https://www.instagram.com/bajaj_holographics_01/'
    ]
];
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title><?= htmlspecialchars($seoTitle); ?></title>
    <meta name="description" content="<?= htmlspecialchars($seoDesc); ?>">
    <meta name="robots" content="<?= htmlspecialchars($seoRobots); ?>">
    <link rel="canonical" href="<?= htmlspecialchars($seoCanon); ?>">
    <?= $extraHead ?? ''; ?>

    <!-- Open Graph -->
    <meta property="og:site_name" content="<?= htmlspecialchars($siteName); ?>">
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="<?= htmlspecialchars($seoOgType); ?>">
    <meta property="og:title" content="<?= htmlspecialchars($seoOgTitle); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seoOgDesc); ?>">
    <meta property="og:url" content="<?= htmlspecialchars($seoCanon); ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seoOgImage); ?>">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($seoOgTitle); ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seoOgDesc); ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($seoOgImage); ?>">

    <?php if ($currentPath === '/' || $currentPath === '/index.php'): ?>
    <script type="application/ld+json"><?= json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php endif; ?>

    <?php if (!empty($productSchema)): ?>
    <script type="application/ld+json"><?= json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php endif; ?>

    <link rel="icon" type="image/png" href="<?= $siteUrl; ?>/image/logo/bajaj-logo.png">
    <link rel="apple-touch-icon" href="<?= $siteUrl; ?>/image/logo/bajaj-logo.png">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Inter:wght@400;500&family=JetBrains+Mono:wght@500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">



    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary-fixed": "#d5e3ff",
                        "error-container": "#ffdad6",
                        "surface-container-high": "#e8e8e8",
                        "on-primary": "#ffffff",
                        "outline": "#727782",
                        "primary-container": "#00519a",
                        "secondary": "#516600",
                        "tertiary": "#1f1ab3",
                        "surface-container-low": "#f3f3f3",
                        "holo-violet": "#A855F7",
                        "inverse-primary": "#a7c8ff",
                        "primary-fixed-dim": "#a7c8ff",
                        "on-secondary-fixed": "#161e00",
                        "holo-silver": "#E2E8F0",
                        "surface-tint": "#1e5fa8",
                        "tertiary-container": "#3a3bc9",
                        "surface-variant": "#e2e2e2",
                        "on-secondary-fixed-variant": "#3c4d00",
                        "on-tertiary-container": "#bebfff",
                        "surface": "#f9f9f9",
                        "on-error": "#ffffff",
                        "surface-bright": "#f9f9f9",
                        "on-primary-fixed": "#001c3b",
                        "deep-navy": "#004696",
                        "on-secondary-container": "#566c00",
                        "on-background": "#1a1c1c",
                        "primary": "#003a71",
                        "inverse-surface": "#2f3131",
                        "on-tertiary-fixed-variant": "#2f2ebe",
                        "on-primary-container": "#a3c6ff",
                        "background": "#f9f9f9",
                        "inverse-on-surface": "#f1f1f1",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed": "#e1e0ff",
                        "on-tertiary-fixed": "#07006c",
                        "secondary-container": "#c9f246",
                        "holo-cyan": "#22D3EE",
                        "on-surface-variant": "#424751",
                        "surface-container": "#eeeeee",
                        "secondary-fixed": "#c9f246",
                        "on-error-container": "#93000a",
                        "surface-dim": "#dadada",
                        "outline-variant": "#c2c6d3",
                        "secondary-fixed-dim": "#aed529",
                        "surface-container-highest": "#e2e2e2",
                        "on-surface": "#1a1c1c",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#004788",
                        "error": "#ba1a1a",
                        "tertiary-fixed-dim": "#c0c1ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "container-max": "1280px",
                        "gutter": "24px",
                        "unit": "8px",
                        "margin-desktop": "40px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "headline-lg-mobile": ["Montserrat"],
                        "body-lg": ["Inter"],
                        "display-lg": ["Montserrat"],
                        "label-md": ["JetBrains Mono"],
                        "headline-md": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "label-sm": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "56px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "20px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "500"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "fontWeight": "600"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "500"
                        }]
                    }
                },
            },
        }
    </script> 
    
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-card {
            background: rgba(249, 249, 249, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.5);
        }

        .iridescent-border {
            border: 1px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(to right, #E2E8F0, #22D3EE, #A855F7);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }

        .shimmer-hover:hover {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.2) 50%, rgba(255, 255, 255, 0) 100%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        .shimmer-bg {
            background: linear-gradient(135deg,
                    #b7201d,
                    #db3b32 40%,
                    #fd8b7d,
                    #db3b32 60%,
                    #b7201d) 0 0 / 300% 300%;
            animation: shimmer-bg 4s infinite;
        }

        @keyframes shimmer-bg {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
    </style>
    <style>
        body {
           min-height: 100dvh;
        }
    </style>
    <style>

html,
body {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

* {
    box-sizing: border-box;
}

img {
    max-width: 100%;
}

.hero-section img {
    width: 100%;
    height: auto;
    display: block;
}

.healthcare-section {
    width: 100%;
}

.healthcare-section h2 {
    line-height: 1.1;
    overflow-wrap: break-word;
}

.healthcare-section p {
    line-height: 1.7;
}

.solution-card {
    width: 100%;
}

.solution-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
}

#successStories .carousel-inner {
    height: auto !important;
}

#successStories .carousel-item {
    height: auto !important;
}

.success-story-card {
    width: 100%;
    max-width: 1100px;
    margin: auto;
}

.success-story-image {
    width: 100%;
    height: 350px;
}

.success-story-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.success-story-content {
    min-height: 350px;
}

@media (max-width: 767px) {

    #mainNavigation.mobile-open {
        display: flex !important;

        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        right: 0 !important;

        flex-direction: column !important;
        align-items: stretch !important;

        width: 100% !important;
        max-height: calc(100vh - 56px);

        overflow-y: auto;

        gap: 0 !important;

        background: #fff;

        padding: 10px 15px 20px;

        border-top: 1px solid #e5e7eb;

        box-shadow: 0 10px 30px rgba(0,0,0,.15);

        z-index: 99999 !important;
    }


    /* Home and Contact */
    #mainNavigation.mobile-open > a {
        display: flex !important;

        width: 100% !important;

        padding: 14px 10px !important;

        font-size: 15px !important;

        color: #1e293b !important;

        border-bottom: 1px solid #eee;
    }


    /* Products / Solutions / Industry / Knowledge Centre */
    #mainNavigation.mobile-open > div {
        position: static !important;

        width: 100% !important;
    }


    /* Dropdown buttons */
    #mainNavigation.mobile-open > div > button {
        width: 100% !important;

        display: flex !important;

        align-items: center !important;

        justify-content: space-between !important;

        padding: 14px 10px !important;

        font-size: 15px !important;

        color: #1e293b !important;

        border: 0 !important;

        border-bottom: 1px solid #eee;

        background: transparent;
    }


    /* Dropdown itself */
    #mainNavigation.mobile-open > div > div {
        position: static !important;

        left: auto !important;
        top: auto !important;

        transform: none !important;

        width: 100% !important;

        margin: 0 !important;

        border: 0 !important;

        border-left: 2px solid #dc2626 !important;

        border-radius: 0 !important;

        box-shadow: none !important;

        background: #fafafa !important;

        padding: 5px !important;

        z-index: auto !important;
    }


    /* Dropdown links */
    #mainNavigation.mobile-open > div > div a {
        display: flex !important;

        width: 100% !important;

        padding: 11px 10px !important;

        font-size: 14px !important;

        border-radius: 6px;

        color: #334155 !important;
    }


    #mainNavigation.mobile-open > div > div a:hover {
        background: #fef2f2 !important;
        color: #dc2626 !important;
    }
}

@media (max-width: 767px) {

    #mainNavigation {
        position: absolute !important;

        top: 100% !important;
        left: 0 !important;
        right: 0 !important;

        width: 100% !important;

        flex-direction: column !important;
        align-items: stretch !important;

        gap: 0 !important;

        background: #ffffff !important;

        padding: 10px 15px 20px !important;

        max-height: calc(100vh - 56px);

        overflow-y: auto;

        z-index: 99999 !important;

        box-shadow: 0 10px 30px rgba(0,0,0,.15);
    }

    #mainNavigation > a {
        width: 100% !important;
        padding: 14px 10px !important;
        border-bottom: 1px solid #eeeeee;
    }

    #mainNavigation > div {
        width: 100% !important;
        position: static !important;
    }

    #mainNavigation > div > button {
        width: 100% !important;

        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;

        padding: 14px 10px !important;

        border-bottom: 1px solid #eeeeee;
    }

    #mainNavigation > div > div {
        position: static !important;

        transform: none !important;

        width: 100% !important;

        margin: 0 !important;

        box-shadow: none !important;

        border-left: 2px solid #dc2626 !important;

        border-radius: 0 !important;

        padding: 5px !important;
    }

    #mainNavigation > div > div a {
        width: 100% !important;
        padding: 10px !important;
    }
}
</style>


</head>

<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
    
<!-- ================= HEADER ================= -->
<header class="fixed top-0 left-0 w-full z-50
           bg-white/95 backdrop-blur-xl
           border-b border-slate-200
           shadow-sm
           h-14 md:h-16">

    <div class="flex items-center justify-between
               px-4 md:px-6
               h-full
               w-full
               max-w-container-max
               mx-auto">
        <a href="/"
            class="flex items-center shrink-0">

            <img src="<?php echo BASE_URL; ?>logo/lOGO_2.png"
                alt="Bajaj Holographics"
                class="h-8 sm:h-9 md:h-11
                       w-auto
                       object-contain
                       ml-2 md:ml-5">

        </a>

        <nav id="mainNavigation" class="hidden md:flex items-center gap-4 lg:gap-7 mobile-navigation">
        
            <a href="/"
                class="text-xs lg:text-sm
                       font-semibold
                       text-slate-800
                       hover:text-red-600
                       transition-colors">
                Home
            </a>
        
            <div class="relative">
        
                <button type="button"
                    onclick="toggleDesktopDropdown('desktopProductsMenu', 'desktopProductsArrow')"
                    class="flex
                           items-center
                           gap-0
                           text-xs
                           lg:text-sm
                           font-medium
                           text-slate-500
                           hover:text-red-600
                           transition-colors">
                    Products
                    <span
                        id="desktopProductsArrow"
                        class="material-symbols-outlined
                               text-[17px]
                               transition-transform
                               duration-200">
                        
                    </span>
                    <i class="bi bi-chevron-down"></i>
        
                </button>
                
                <div id="desktopProductsMenu"
                    class="hidden
                           absolute
                           left-1/2
                           top-full
                           -translate-x-1/2
                           mt-2
                           w-72
                           rounded-2xl
                           border
                           border-slate-200
                           bg-white
                           shadow-2xl
                           z-[100]">

                    <div class="p-2">
                        
                        <?php

                        $sql = "SELECT name, slug, icon, status
                                FROM `category`
                                WHERE status = '1'
                                AND slug != ''
                                AND icon != ''
                                ORDER BY name ASC";
                        
                        $query = mysqli_query($conn, $sql);
                        
                        if (!$query) {
                            error_log("Category query failed: " . mysqli_error($conn));
                            $query = false;
                        }
                        ?>
                        
                        <?php while ($query && ($category = mysqli_fetch_assoc($query))) { ?>
                        
                            <a href="<?php echo BASE_WEBSITE_URL; ?>product/subcategory.php?slug=<?php echo urlencode($category['slug']); ?>"
                                class="flex items-center gap-3 rounded-xl px-3 py-3 hover:bg-red-50 transition-colors">
                        
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600">
                        
                                    <span class="material-symbols-outlined text-[18px]">
                                        <?php echo htmlspecialchars($category['icon']); ?>
                                    </span>
                        
                                </span>
                        
                                <span class="text-sm font-medium text-slate-700 hover:text-red-600">
                        
                                    <?php echo htmlspecialchars($category['name']); ?>
                        
                                </span>
                        
                            </a>
                        
                        <?php } ?>
        
                    </div>
        
                </div>
        
            </div>
        
            <!-- ================= SOLUTIONS ================= -->
            <div class="relative">
        
                <button
                    type="button"
                    onclick="toggleDesktopDropdown('desktopSolutionsMenu', 'desktopSolutionsArrow')"
                    class="flex
                           items-center
                           gap-0
                           text-xs
                           lg:text-sm
                           font-medium
                           text-slate-500
                           hover:text-red-600
                           transition-colors">
        
                    Solutions
        
                    <span
                        id="desktopSolutionsArrow"
                        class="material-symbols-outlined
                               text-[17px]
                               transition-transform
                               duration-200">
                        
                    </span>
                    
                    <i class="bi bi-chevron-down"></i>
        
                </button>
        
        
                <!-- ================= SOLUTIONS DROPDOWN ================= -->
                <div
                    id="desktopSolutionsMenu"
                    class="hidden
                           absolute
                           left-1/2
                           top-full
                           -translate-x-1/2
                           mt-2
                           w-80
                           rounded-2xl
                           border
                           border-slate-200
                           bg-white
                           shadow-2xl
                           z-[100]">
        
                    <div class="p-2">
                        <?php
                        $query="SELECT name,icon,slug,status FROM `solution_pages` WHERE status=1 and slug!='' and name!=''";
                        $data=mysqli_query($conn,$query);
                        
                        while($row=mysqli_fetch_assoc($data)){
                        ?>
                       
                        <a href="<?php echo BASE_WEBSITE_URL; ?>solutions/anti-counterfeiting.php?slug=<?php echo urlencode($row['slug']); ?>"
                            class="flex
                                   items-start
                                   gap-3
                                   rounded-xl
                                   px-3
                                   py-3
                                   hover:bg-red-50
                                   transition-colors">
        
                            <span class="flex
                                       h-10
                                       w-10
                                       shrink-0
                                       items-center
                                       justify-center
                                       rounded-lg
                                       bg-red-50
                                       text-red-600">
                                <span class="material-symbols-outlined">
                                    <?php echo htmlspecialchars($row['icon'],
                                                ENT_QUOTES,'UTF-8');
                                    ?>
                                </span>
                            </span>
        
                            <span>
                                <span
                                    class="block
                                    mt-2
                                           text-sm
                                           font-bold
                                           text-slate-800">
                                    <?php echo htmlspecialchars($row['name'],
                                            ENT_QUOTES,'UTF-8');
                                    ?>
                                </span>
                            </span>
        
                        </a>
                        <?php
                            }
                        ?>
                    </div>
        
                </div>
        
            </div>
        
            <!-- ================= INDUSTRY ================= -->
            <div class="relative">
            
                <button
                    type="button"
                    onclick="toggleDesktopDropdown('desktopIndustryMenu', 'desktopIndustryArrow')"
                    class="flex
                           items-center
                           gap-0
                           text-xs
                           lg:text-sm
                           font-medium
                           text-slate-500
                           hover:text-red-600
                           transition-colors">
            
                    Industry
            
                    <span
                        id="desktopIndustryArrow"
                        class="material-symbols-outlined
                               text-[17px]
                               transition-transform
                               duration-200">
                        
                    </span>
                    <i class="bi bi-chevron-down"></i>
            
                </button>
            
                <!-- ================= INDUSTRY DROPDOWN ================= -->
                <div
                    id="desktopIndustryMenu"
                    class="hidden
            
                           absolute
                           left-1/2
                           top-full
                           -translate-x-1/2
                           mt-2
                           w-72
                           rounded-2xl
                           border
                           border-slate-200
                           bg-white
                           shadow-2xl
                           z-[100]">
            
                    <div class="p-2">
            
                     <?php
                     $industry="Select name,icon,slug,status from industries where status=1 and icon!='' ";
                     $result= mysqli_query($conn,$industry); 
                    //  print_r($row); 
                    //  exit();
                    
                    while($row=mysqli_fetch_assoc($result)){
                        
                    // print_r($row['name']);
                     ?>
                        <a
                            href="<?php echo BASE_WEBSITE_URL; ?>industry/index.php?slug=<?php echo htmlspecialchars($row['slug']); ?>"
                            class="flex
                                   items-center
                                   gap-3
                                   rounded-xl
                                   px-3
                                   py-3
                                   hover:bg-red-50
                                   transition-colors">
            
                            <span class="flex
                                       h-9
                                       w-9
                                       shrink-0
                                       items-center
                                       justify-center
                                       rounded-lg
                                       bg-red-50
                                       text-red-600">
                                <span class="material-symbols-outlined text-[18px]">
                                    <?php echo $row['icon']; ?>
                                </span>
                            </span>
            
                            <span
                                class="text-sm
                                       font-medium
                                       text-slate-700
                                       hover:text-red-600">
                                <?php echo $row['name']; ?>
                            </span>
            
                        </a>
                        <?php
                        }
                        ?>
            
                    </div>
            
                </div>
            
            </div>
            

        <!-- ================= KNOWLEDGE CENTRE ================= -->
            <div class="relative">
            
                <button
                    type="button"
                    onclick="toggleDesktopDropdown('desktopKnowledgeMenu', 'desktopKnowledgeArrow')"
                    class="flex items-center text-xs lg:text-sm font-medium text-slate-500
                    hover:text-red-600 transition-colors">
                    Knowledge Centre
            
                    <span id="desktopKnowledgeArrow" class="material-symbols-outlined text-[17px]
                              transition-transformduration-200">
                    </span>
                    <i class="bi bi-chevron-down"></i>
                </button>
            
                <!-- ================= KNOWLEDGE CENTRE DROPDOWN ================= -->
                <div id="desktopKnowledgeMenu"
                    class="hidden absolute left-1/2 top-full -translate-x-1/2 mt-2
                     w-72 rounded-2xl border border-slate-200 bg-white shadow-2xl z-[100]">
            
                    <div class="p-2">
            
            
                        <!-- ================= CAREER ================= -->
                        
                        <a href="<?php echo BASE_WEBSITE_URL; ?>knowledge_centre/career.php"
                            class="flex items-center gap-3 rounded-xl px-3 py-3
                            hover:bg-red-50 transition-colors">
            
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg
                              bg-red-50 text-red-600">
            
                                <span class="material-symbols-outlined text-[18px]">
                                    work
                                </span>
            
                            </span>
            
                            <span class="text-sm font-medium text-slate-700 hover:text-red-600">
                                Career 
                            </span>
            
                        </a>
            
            
                        <!-- ================= INFRASTRUCTURE ================= -->
                        <a href="<?php echo BASE_WEBSITE_URL; ?>knowledge_centre/our-infra.php"
                            class="flex items-center gap-3 rounded-xl px-3 py-3
                            hover:bg-red-50 transition-colors">
            
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg
                              bg-red-50 text-red-600">
            
                                <span class="material-symbols-outlined text-[18px]">
                                    domain
                                </span>
            
                            </span>
            
                            <span class="text-sm font-medium text-slate-700 hover:text-red-600">
                                Infrastructure
                            </span>
            
                        </a>
            
            
                        <!-- ================= NEWS ================= -->
                        <a href="<?php echo BASE_WEBSITE_URL; ?>knowledge_centre/news.php"
                         class="flex items-center gap-3 rounded-xl px-3 py-3 hover:bg-red-50
                         transition-colors">
            
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center
                             rounded-lg bg-red-50 text-red-600">
            
                                <span class="material-symbols-outlined text-[18px]">
                                    newspaper
                                </span>
            
                            </span>
            
                            <span class="text-sm font-medium text-slate-700 hover:text-red-600">
                                News
                            </span>
            
                        </a>
            
            
                    <!-- ================= CASE STUDIES ================= -->
                        <a href="<?php echo BASE_WEBSITE_URL; ?>knowledge_centre/case-studies.php"
                            class="flex
                                   items-center
                                   gap-3
                                   rounded-xl
                                   px-3
                                   py-3
                                   hover:bg-red-50
                                   transition-colors">
            
                            <span
                                class="flex
                                       h-9
                                       w-9
                                       shrink-0
                                       items-center
                                       justify-center
                                       rounded-lg
                                       bg-red-50
                                       text-red-600">
            
                                <span class="material-symbols-outlined text-[18px]">
                                    menu_book
                                </span>
            
                            </span>
            
                            <span
                                class="text-sm
                                       font-medium
                                       text-slate-700
                                       hover:text-red-600">
                                Case Studies
                            </span>
            
                        </a>
            
            
                        <!-- ================= BLOG ================= -->
                        <a href="<?php echo BASE_WEBSITE_URL; ?>knowledge_centre/blog.php"
                            class="flex
                                   items-center
                                   gap-3
                                   rounded-xl
                                   px-3
                                   py-3
                                   hover:bg-red-50
                                   transition-colors">
            
                            <span
                                class="flex
                                       h-9
                                       w-9
                                       shrink-0
                                       items-center
                                       justify-center
                                       rounded-lg
                                       bg-red-50
                                       text-red-600">
            
                                <span class="material-symbols-outlined text-[18px]">
                                    article
                                </span>
            
                            </span>
            
                            <span
                                class="text-sm
                                       font-medium
                                       text-slate-700
                                       hover:text-red-600">
                                Blog
                            </span>
            
                        </a>
            
            
                    </div>
            
                </div>
            
            </div>
        
            <!-- ================= CONTACT ================= -->
            <a href="<?php echo BASE_WEBSITE_URL; ?>contact_us.php"
                class="text-xs lg:text-sm
                       font-medium
                       text-slate-500
                       hover:text-red-600
                       transition-colors">
                Contact 
            </a>
            
            <!-- ADMIN LOGIN - MOBILE -->
            <a href="<?= BASE_WEBSITE_URL; ?>admin/login"
                class="md:hidden flex items-center gap-3
                       w-full
                       px-3 py-3
                       text-sm
                       font-semibold
                       text-slate-700
                       hover:bg-red-50
                       hover:text-red-600
                       transition-colors
                       border-top border-gray-200">
            
                <span class="material-symbols-outlined text-red-600">
                    admin_panel_settings
                </span>
            
                <span>
                    Admin Login
                </span>
            
            </a>
            
        
        </nav>

          <!-- ================= RIGHT ACTIONS ================= -->
            <div class="flex items-center gap-2 ml-3">
            
                <!-- ================= CART ================= -->
                <a href="<?php echo BASE_WEBSITE_URL; ?>product/cart.php"
                   class="relative
                          flex items-center justify-center
                          w-5 h-5
                          rounded-full
                          text-slate-700
                          hover:bg-red-50
                          hover:text-red-600
                          transition-all duration-200"
                   aria-label="Shopping Cart">
            
                    <i class="bi bi-cart3 text-[20px]"></i>
            
                    <?php if ($cartCount > 0) { ?>
                        <span class="absolute
                                     -top-3
                                     -right-2
                                     min-w-[18px]
                                     h-[18px]
                                     px-1
                                     flex
                                     items-center
                                     justify-center
                                     rounded-full
                                     bg-red-600
                                     text-white
                                     text-[10px]
                                     font-bold
                                     leading-none
                                     border-2
                                     border-white">
                            <?php echo $cartCount; ?>
                        </span>
                    <?php } ?>
            
                </a>
            
            
               <!-- ================= USER ACCOUNT ================= -->
               <div class="relative hidden md:block">

                <?php if (isset($_SESSION['user_id'])): ?>
            
                    <button type="button"
                        onclick="toggleAccountDropdown()"
                        class="flex items-center gap-2
                               px-2 py-1.5
                               rounded-lg
                               hover:bg-red-50
                               transition-all duration-200">
            
                        <!-- USER ICON -->
                        <span class="flex items-center justify-center
                                   w-9 h-9
                                   rounded-full
                                   bg-red-50
                                   text-red-600">
                            <i class="bi bi-person-fill text-[20px]"></i>
                        </span>
            
                        <!-- USER NAME -->
                        <span class="hidden lg:block
                                   max-w-[120px]
                                   truncate
                                   text-sm
                                   font-semibold
                                   text-slate-700">
                            <?php
                            echo htmlspecialchars(substr($_SESSION['user_name'] ?? 'U', 0, 1));
                            ?>
                        </span>
            
                        <i class="bi bi-chevron-down text-xs text-slate-500"></i>
            
                    </button>
            
                    <div id="accountMenu"
                        class="hidden
                               absolute
                               right-0
                               top-full
                               mt-2
                               w-60
                               bg-white
                               rounded-xl
                               shadow-xl
                               border border-slate-200
                               z-[100]
                               overflow-hidden">
            
                        <!-- USER INFORMATION -->
                         <a href="<?= BASE_WEBSITE_URL; ?>profile.php"
                           class="flex items-center gap-3 px-4 py-3
                                  hover:bg-red-50 transition">
                            <i class="fa-regular fa-user w-5 text-red-500"></i>
                            <span class="text-sm font-medium text-slate-700">
                                My Profile
                            </span>
                        </a>
                    
                        <a href="<?= BASE_WEBSITE_URL; ?>product/orders.php"
                           class="flex items-center gap-3 px-4 py-3
                                  hover:bg-red-50 transition">
                            <i class="fa-solid fa-box w-5 text-red-500"></i>
                            <span class="text-sm font-medium text-slate-700">
                                My Orders
                            </span>
                        </a>
                    
                        <a href="<?= BASE_WEBSITE_URL; ?>product/wishlist.php"
                           class="flex items-center gap-3 px-4 py-3
                                  hover:bg-red-50 transition">
                            <i class="fa-regular fa-heart w-5 text-red-500"></i>
                            <span class="text-sm font-medium text-slate-700">
                                Wishlist
                            </span>
                        </a>
                    
                        <div class="border-t border-slate-100 my-1"></div>
                    
                        <a href="<?= BASE_WEBSITE_URL; ?>logout.php"
                           class="flex items-center gap-3 px-4 py-3
                                  hover:bg-red-50 transition">
                            <i class="fa-solid fa-right-from-bracket w-5 text-red-500"></i>
                            <span class="text-sm font-medium text-red-600">
                                Logout
                            </span>
                        </a>
            
                    </div>
            
            
                <?php else: ?>

                    <!-- NOT LOGGED IN -->

                    <button type="button"
                        onclick="toggleAccountDropdown()"
                        class="flex
                               items-center
                               justify-center
                               w-10
                               h-10
                               rounded-full
                               text-slate-700
                               hover:bg-red-50
                               hover:text-red-600
                               transition-all duration-200"
                        aria-label="Account">
            
                        <i class="bi bi-person-circle text-[20px]"></i>
            
                    </button>

                    <!-- LOGIN DROPDOWN -->

            
                    <div id="accountMenu"
                        class="hidden
                               absolute
                               right-0
                               top-full
                               mt-2
                               w-60
                               bg-white
                               rounded-xl
                               shadow-xl
                               border border-slate-200
                               z-[100]
                               overflow-hidden">
            
            
                        <!-- USER LOGIN -->
                        <a href="<?php echo BASE_WEBSITE_URL; ?>login.php"
                            class="flex
                                   items-center
                                   gap-3
                                   px-4
                                   py-3
                                   text-sm
                                   font-medium
                                   text-slate-700
                                   hover:bg-red-50
                                   hover:text-red-600
                                   transition-colors">
            
                            <span class="w-9 h-9
                                       rounded-lg
                                       bg-red-50
                                       text-red-600
                                       flex
                                       items-center
                                       justify-center">
                                <i class="bi bi-person text-[19px]"></i>
                            </span>
            
                            <span>
                                User Login
                            </span>
            
                        </a>
            
            
                        <!-- ADMIN LOGIN -->
                        <a
                            href="<?php echo BASE_WEBSITE_URL; ?>admin/login"
                            class="flex
                                   items-center
                                   gap-3
                                   px-4
                                   py-3
                                   text-sm
                                   font-medium
                                   text-slate-700
                                   hover:bg-red-50
                                   hover:text-red-600
                                   transition-colors"
                        >
            
                            <span
                                class="w-9 h-9
                                       rounded-lg
                                       bg-red-50
                                       text-red-600
                                       flex
                                       items-center
                                       justify-center"
                            >
                                <i class="bi bi-shield-lock text-[19px]"></i>
                            </span>
            
                            <span>
                                Admin Login
                            </span>
            
                        </a>
            
                    </div>
            
                <?php endif; ?>
            
            </div>
            
            
                <!-- ================= MOBILE MENU ================= -->
                <button type="button"
                        onclick="openMobileNavigation()"
                        id="mobileMenuButton"
                        aria-label="Open menu"
                        aria-expanded="false"
                        class="md:hidden
                               w-10 h-10
                               flex items-center justify-center
                               rounded-full
                               text-slate-700
                               hover:bg-red-50
                               hover:text-red-600
                               transition-all duration-200">
            
                    <span id="mobileMenuIcon"
                          class="material-symbols-outlined text-[27px]">
                        menu
                    </span>
            
                </button>
            
            </div>

        </div>

    </div>

</header>
<script>

function openMobileNavigation() {
    var nav = document.getElementById("mainNavigation");
    var button = document.getElementById("mobileMenuButton");
    var icon = document.getElementById("mobileMenuIcon");

    if (!nav) {
        console.error("mainNavigation not found");
        return;
    }

    var isOpen = nav.classList.contains("mobile-open");

    if (isOpen) {

        nav.classList.remove("mobile-open");
        nav.classList.add("hidden");

        if (button) {
            button.setAttribute("aria-expanded", "false");
            button.setAttribute("aria-label", "Open menu");
        }

        if (icon) {
            icon.textContent = "menu";
        }

    } else {

        nav.classList.remove("hidden");
        nav.classList.add("mobile-open");

        if (button) {
            button.setAttribute("aria-expanded", "true");
            button.setAttribute("aria-label", "Close menu");
        }

        if (icon) {
            icon.textContent = "close";
        }
    }
}

function toggleDesktopDropdown(menuId, arrowId) {

    const menu = document.getElementById(menuId);
    const arrow = document.getElementById(arrowId);

    if (!menu) {
        console.error('Dropdown not found:', menuId);
        return;
    }

    const isHidden = menu.classList.contains('hidden');
    closeAllDropdowns(menuId);

    if (isHidden) {

        menu.classList.remove('hidden');

        if (arrow) {
            arrow.classList.add('rotate-180');
        }

    } else {

        menu.classList.add('hidden');

        if (arrow) {
            arrow.classList.remove('rotate-180');
        }
    }
}

function closeAllDropdowns(exceptId = null) {

    const dropdowns = [
        {
            menu: 'desktopProductsMenu',
            arrow: 'desktopProductsArrow'
        },
        {
            menu: 'desktopSolutionsMenu',
            arrow: 'desktopSolutionsArrow'
        },
        {
            menu: 'desktopIndustryMenu',
            arrow: 'desktopIndustryArrow'
        },
        {
            menu: 'desktopKnowledgeMenu',
            arrow: 'desktopKnowledgeArrow'
        }
    ];

    dropdowns.forEach(item => {

        if (item.menu === exceptId) {
            return;
        }

        const menu = document.getElementById(item.menu);
        const arrow = document.getElementById(item.arrow);

        if (menu) {
            menu.classList.add('hidden');
        }

        if (arrow) {
            arrow.classList.remove('rotate-180');
        }
    });
}

document.addEventListener('click', function(event) {

    const nav = document.getElementById('mainNavigation');

    if (!nav) {
        return;
    }

    const clickedInsideNav = nav.contains(event.target);
    const clickedMobileButton =
        document.getElementById('mobileMenuButton')?.contains(event.target);

    if (!clickedInsideNav && !clickedMobileButton) {
        closeAllDropdowns();
    }
});

window.addEventListener('resize', function() {

    const nav = document.getElementById('mainNavigation');
    const button = document.getElementById('mobileMenuButton');
    const icon = document.getElementById('mobileMenuIcon');

    if (!nav) {
        return;
    }

    if (window.innerWidth >= 768) {

        nav.classList.remove('mobile-open');
        nav.classList.remove('hidden');

        if (button) {
            button.setAttribute('aria-expanded', 'false');
        }

        if (icon) {
            icon.textContent = 'menu';
        }

    } else {

        /* On mobile initially keep menu closed */
        if (!nav.classList.contains('mobile-open')) {
            nav.classList.add('hidden');
        }
    }
});

function toggleAccountDropdown() {

    const menu = document.getElementById('accountMenu');

    if (!menu) {
        return;
    }

    menu.classList.toggle('hidden');
}

</script>
