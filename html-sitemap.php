<?php
require_once __DIR__ . '/includes/functions.php';

$products = q("SELECT pro_name, slug_url FROM products WHERE status=1 AND slug_url<>'' ORDER BY display_order, id");
$cities   = q("SELECT page_title, breadcrumb_title, slug_url FROM custom_pages WHERE status=1 AND slug_url<>''
               ORDER BY COALESCE(NULLIF(breadcrumb_title, ''), page_title)");
$blogs    = q("SELECT title, slug FROM blogs WHERE status=1 AND slug<>'' ORDER BY blog_id DESC");

// SEO: meta / page_schemas me 'html-sitemap.php' ki row ho to wahi, warna defaults
$m   = page_meta('html-sitemap.php') ?: [];
$url = CANONICAL_BASE . '/html-sitemap.php';
$seo = [
    'title'  => $m['meta_title'] ?? 'Sitemap | Supreme Industry',
    'desc'   => $m['meta_desc']  ?? 'Browse all pages, products, blogs and supply locations of Supreme Industry, manufacturer and installer of PUF panels and prefabricated buildings.',
    'key'    => $m['meta_key']   ?? 'Supreme Industry sitemap, PUF panel products, prefabricated buildings, supply locations',
    'schema' => page_schema('html-sitemap.php') ?: json_encode(['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => 'Sitemap - Supreme Industry', 'inLanguage' => 'en-IN',
         'isPartOf' => ['@type' => 'WebSite', 'name' => 'Supreme Industry', 'url' => CANONICAL_BASE . '/']],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => CANONICAL_BASE . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sitemap', 'item' => $url]]],
    ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG),
];
require_once __DIR__ . '/includes/header.php';

$main = ['' => 'Home', 'about.php' => 'About Us', 'products.php' => 'Products', 'career.php' => 'Career', 'contact-us.php' => 'Contact Us',
         'html-sitemap.php' => 'Sitemap', 'privacy-policy.php' => 'Privacy Policy', 'terms-condition.php' => 'Terms & Conditions',
         'location.php' => 'Our Presence', 'refund-policy.php' => 'Refund & Cancellation', 'shipping-return.php' => 'Shipping & Delivery', 'blogs.php' => 'Blogs'];
banner('Sitemap', 'Sitemap');
?>
<style>
.smt{font-size:clamp(26px,3vw,34px);font-weight:500;margin:6px 0 12px}
.sm{display:grid;grid-template-columns:repeat(4,1fr);gap:7px 24px;list-style:none;margin-bottom:22px}
.sm a{display:inline-block;font-size:14.5px;line-height:1.4;transition:color .25s,transform .25s}
.sm a::before{content:"»";margin-right:8px}
.sm a:hover{color:var(--amber-d);transform:translateX(3px)}
.sm.sub{padding-left:16px}
.smh{font-size:16px;font-weight:600;margin:24px 0 10px}.smh::before{content:"» ";margin-right:2px}.smh a:hover{color:var(--amber-d)}
@media(max-width:1024px){.sm{grid-template-columns:repeat(3,1fr)}}
@media(max-width:768px){.sm{grid-template-columns:repeat(2,1fr);gap:7px 16px}}
@media(max-width:480px){.sm{grid-template-columns:1fr}}
</style>
<main>
<section class="wrap sec rv" style="padding-top:10px">
  <h2 class="smt">Sitemap</h2>
  <ul class="sm">
    <?php foreach ($main as $f => $l): ?><li><a href="<?= e($site . $f) ?>"><?= e($l) ?></a></li><?php endforeach; ?>
  </ul>

  <?php if ($products): ?>
  <h3 class="smh"><a href="<?= e($site) ?>products.php">Products</a></h3>
  <ul class="sm sub">
    <?php foreach ($products as $p): ?><li><a href="<?= e($site) ?>product-details.php?slug=<?= e(rawurlencode($p['slug_url'])) ?>"><?= e($p['pro_name']) ?></a></li><?php endforeach; ?>
  </ul>
  <?php endif; ?>

  <h3 class="smh"><a href="<?= e($site) ?>location.php">Our Presence</a></h3>
  <?php if ($cities): ?>
  <h3 class="smh" style="margin-top:6px">Available In Cities</h3>
  <ul class="sm sub">
    <?php foreach ($cities as $c): $t = trim((string)$c['breadcrumb_title']) ?: trim((string)$c['page_title']); ?>
      <li><a href="<?= e($site) ?>page.php?slug=<?= e(rawurlencode($c['slug_url'])) ?>"><?= e($t) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>

  <?php if ($blogs): ?>
  <h3 class="smh"><a href="<?= e($site) ?>blogs.php">Blogs</a></h3>
  <ul class="sm sub">
    <?php foreach ($blogs as $b): ?><li><a href="<?= e($site) ?>blog.php?slug=<?= e(rawurlencode($b['slug'])) ?>"><?= e($b['title']) ?></a></li><?php endforeach; ?>
  </ul>
  <?php endif; ?>
</section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
