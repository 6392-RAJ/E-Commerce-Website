<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/xml; charset=utf-8');

$base = 'https://www.bajajholographics.com';
$urls = [
    '/',
    '/contact_us.php',
    '/solutions/anti-counterfeiting.php?slug=anti-counterfeiting',
    '/solutions/anti-counterfeiting.php?slug=brand-protection',
    '/solutions/anti-counterfeiting.php?slug=product-authentication',
    '/solutions/anti-counterfeiting.php?slug=packaging-labelling',
    '/solutions/anti-counterfeiting.php?slug=digital-solutions',
    '/industry/index.php?slug=agrochemical',
    '/industry/index.php?slug=fmcg',
    '/industry/index.php?slug=home-appliances',
    '/industry/index.php?slug=medicine-and-healthcare',
    '/industry/index.php?slug=automotive',
    '/knowledge_centre/career.php',
    '/knowledge_centre/our-infra.php',
    '/knowledge_centre/news.php',
    '/knowledge_centre/case-studies.php',
    '/knowledge_centre/blog.php',
];

$dynamic = [
    ['category',         '/product/subcategory.php'],
    ['sub_category',     '/product/sub-sub-category.php'],
    ['sub_sub_category', '/product/products.php'],
    ['products',         '/product/single-product.php'],
];

foreach ($dynamic as [$table, $path]) {
    $res = mysqli_query($conn, "SELECT slug FROM `$table` WHERE status = 1 AND slug != ''");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $urls[] = $path . '?slug=' . urlencode($row['slug']);
        }
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach (array_unique($urls) as $u) {
    echo '  <url><loc>' . htmlspecialchars($base . $u, ENT_XML1) . '</loc></url>' . "\n";
}
echo '</urlset>';