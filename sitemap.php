<?php
/**
 * XML sitemap generator  ->  https://www.supremeindustry.in/sitemap.xml
 * .htaccess me ye rule chahiye (sabse upar):  RewriteRule ^sitemap\.xml$ sitemap.php [L]
 * URLs bilkul wahi hain jo har page ke <link rel="canonical"> me aate hain.
 */
ob_start();
include_once __DIR__ . '/config/connect.php';          // $conn, $local, $site
ob_end_clean();                                        // connect.php ka koi bhi output XML me na aaye
@ini_set('display_errors', '0');                       // connect.php display_errors on karta hai, yahan band
error_reporting(0);

header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: noindex, follow');

// Live: hamesha https://www...  |  Localhost: aapka $site
$base = !empty($local) ? $site : 'https://www.supremeindustry.in/';

function x($s) { return htmlspecialchars((string)$s, ENT_XML1 | ENT_QUOTES, 'UTF-8'); }
function rows($sql) {
    global $conn;
    try { $r = $conn->query($sql); return $r ? $r->fetch_all(MYSQLI_ASSOC) : []; } catch (Throwable $e) { return []; }
}
function lastmod($raw) {   // sahi date ho tabhi do, warna lastmod nahi (galat lastmod se behtar hai na dena)
    $t = strtotime((string)$raw);
    return ($raw && $t && substr((string)$raw, 0, 4) !== '0000') ? date('Y-m-d', $t) : '';
}
$seen = [];
function put($loc, $lm, $freq, $prio) {
    global $seen;
    if (isset($seen[$loc])) return;
    $seen[$loc] = true;
    echo "  <url>\n    <loc>" . x($loc) . "</loc>\n";
    if ($lm !== '') echo "    <lastmod>" . x($lm) . "</lastmod>\n";
    echo "    <changefreq>" . x($freq) . "</changefreq>\n    <priority>" . x($prio) . "</priority>\n  </url>\n";
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// 1. Home
put($base, date('Y-m-d', @filemtime(__DIR__ . '/index.php') ?: time()), 'daily', '1.0');

// 2. Static pages (sirf wahi jo folder me maujood hain -> koi 404 nahi)
$static = [
    'about.php'           => ['monthly', '0.8'],
    'products.php'        => ['daily',   '0.9'],
    'blogs.php'           => ['weekly',  '0.8'],
    'location.php'        => ['weekly',  '0.7'],
    'contact-us.php'      => ['monthly', '0.7'],
    'career.php'          => ['monthly', '0.6'],
    'privacy-policy.php'  => ['yearly',  '0.3'],
    'terms-condition.php' => ['yearly',  '0.3'],
    'refund-policy.php'   => ['yearly',  '0.3'],
    'shipping-return.php' => ['yearly',  '0.3'],
];
foreach ($static as $file => $f) {
    if (is_file(__DIR__ . '/' . $file)) put($base . $file, date('Y-m-d', filemtime(__DIR__ . '/' . $file)), $f[0], $f[1]);
}

// 3. Products -> product-details.php?slug=
foreach (rows("SELECT slug_url FROM products WHERE status = 1 AND slug_url <> '' ORDER BY display_order, id") as $r)
    put($base . 'product-details.php?slug=' . rawurlencode(trim($r['slug_url'])), '', 'weekly', '0.9');

// 4. Categories -> products.php?cat=
foreach (rows("SELECT slug_url FROM categories WHERE status = 1 AND slug_url <> '' ORDER BY display_order, id") as $r)
    put($base . 'products.php?cat=' . rawurlencode(trim($r['slug_url'])), '', 'weekly', '0.6');

// 5. Blogs -> blog.php?slug=
foreach (rows("SELECT slug, created_at FROM blogs WHERE status = 1 AND slug <> '' ORDER BY blog_id DESC") as $r)
    put($base . 'blog.php?slug=' . rawurlencode(trim($r['slug'])), lastmod($r['created_at']), 'monthly', '0.7');

// 6. Custom pages (Our Presence) -> page.php?slug=
foreach (rows("SELECT slug_url, created_at FROM custom_pages WHERE status = 1 AND slug_url <> '' ORDER BY id DESC") as $r)
    put($base . 'page.php?slug=' . rawurlencode(trim($r['slug_url'])), lastmod($r['created_at']), 'monthly', '0.7');

echo "</urlset>\n";
