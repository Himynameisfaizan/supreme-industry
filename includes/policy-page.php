<?php
// Policy pages ka common layout. Page $P (title, desc, key, h1, updated, body) set karke ise require karta hai.
require_once __DIR__ . '/functions.php';
$u   = basename($_SERVER['SCRIPT_NAME']);
$m   = page_meta($u) ?: [];                       // DB me row ho to wahi meta, warna page ka default
$url = CANONICAL_BASE . '/' . $u;
$seo = ['title' => $m['meta_title'] ?? $P['title'], 'desc' => $m['meta_desc'] ?? $P['desc'], 'key' => $m['meta_key'] ?? $P['key']];
$seo['schema'] = page_schema($u) ?: json_encode(['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $P['h1'] . ' - Supreme Industry', 'description' => $seo['desc'], 'inLanguage' => 'en-IN',
     'isPartOf' => ['@type' => 'WebSite', 'name' => 'Supreme Industry', 'url' => CANONICAL_BASE . '/']],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => CANONICAL_BASE . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $P['h1'], 'item' => $url]]],
]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
require_once __DIR__ . '/header.php';

$links = ['privacy-policy.php' => 'Privacy Policy', 'terms-condition.php' => 'Terms & Conditions', 'refund-policy.php' => 'Refund & Cancellation', 'shipping-return.php' => 'Shipping & Delivery'];
$addr  = $C['address'] ?? 'Unit No. 603-604 6th Floor Tower B Bhutani Alphathum, Sector 90 Noida (UP) Pin code 201305.';
$mail  = $C['email'] ?? 'supremeindustry.in@gmail.com';
banner($P['h1'], $P['h1']);
?>
<main>
<section class="wrap pd">
  <article class="rv">
    <p class="bmeta">Last updated: <?= e($P['updated']) ?></p>
    <div class="rich policy"><?= $P['body'] ?></div>
    <div class="cbox">
      <h3>Supreme Industry</h3>
      <p><b>Address:</b> <?= e($addr) ?></p>
      <p><b>Phone:</b> <a href="tel:<?= e(preg_replace('/[^+\d]/', '', $phone)) ?>"><?= e($phone) ?></a></p>
      <p><b>Email:</b> <a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a></p>
    </div>
  </article>
  <aside class="aside rv">
    <div class="sbox"><h3>Legal &amp; Policies</h3>
      <ul class="pnav"><?php foreach ($links as $f => $l): ?><li><a href="<?= e($site . $f) ?>" class="<?= $u === $f ? 'on' : '' ?>"><?= e($l) ?><i>→</i></a></li><?php endforeach; ?></ul>
    </div>
    <div class="sbox"><h3>Need Help?</h3>
      <p style="font-size:13.5px;color:var(--muted);margin-bottom:10px">Questions about a quotation, order or delivery? Talk to our team.</p>
      <a class="btn" href="<?= e($site) ?>contact-us.php">CONTACT US <span>→</span></a>
    </div>
  </aside>
</section>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>
