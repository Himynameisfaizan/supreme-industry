<?php
require_once __DIR__ . '/includes/functions.php';

// Active custom pages (admin ke custom_pages table se)
$pages = q("SELECT page_title, breadcrumb_title, slug_url, meta_desc, LEFT(content, 800) AS excerpt
            FROM custom_pages WHERE status = 1 AND slug_url <> '' ORDER BY id DESC");

// SEO: meta / page_schemas table me 'location.php' ki row ho to wahi, warna ye defaults
$m   = page_meta('location.php') ?: [];
$url = CANONICAL_BASE . '/location.php';
$items = [];
foreach ($pages as $i => $p) $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => trim($p['breadcrumb_title']) ?: $p['page_title'],
                                         'url' => CANONICAL_BASE . '/page.php?slug=' . rawurlencode($p['slug_url'])];
$seo = [
    'title'  => $m['meta_title'] ?? 'Our Presence | PUF Panel & Prefab Building Supply Locations | Supreme Industry',
    'desc'   => $m['meta_desc']  ?? 'Explore the cities and services where Supreme Industry supplies and installs PUF/PIR insulated panels, cold storage, clean rooms and prefabricated buildings.',
    'key'    => $m['meta_key']   ?? 'Supreme Industry presence, PUF panel supplier locations, prefabricated building manufacturer India, cold storage panels Noida',
    'schema' => page_schema('location.php') ?: json_encode(['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'CollectionPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => 'Our Presence - Supreme Industry', 'inLanguage' => 'en-IN',
         'isPartOf' => ['@type' => 'WebSite', 'name' => 'Supreme Industry', 'url' => CANONICAL_BASE . '/'], 'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items]],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => CANONICAL_BASE . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our Presence', 'item' => $url]]],
    ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG),
];
require_once __DIR__ . '/includes/header.php';
banner('Our Presence', 'Our Presence');
?>
<style>
.lgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px}
.lcard{display:flex;flex-direction:column;gap:8px;background:#fff;border:1px solid var(--line);border-top:3px solid var(--amber);padding:24px 22px;transition:transform .35s var(--ease),box-shadow .35s}
.lcard:hover{transform:translateY(-5px);box-shadow:0 12px 26px rgba(0,0,0,.1)}
.lico{width:44px;height:44px;border-radius:50%;background:var(--amber);display:grid;place-items:center;margin-bottom:6px}
.lcard h3{font-size:18px;font-weight:500;line-height:1.3;transition:color .25s}.lcard:hover h3{color:var(--amber-d)}
.lcard p{font-size:13.5px;color:var(--muted)}
.lsearch input{width:100%;max-width:460px;font:inherit;font-size:14px;padding:12px 16px;border:1px solid #d9d9d9;transition:border-color .25s,box-shadow .25s}
.lsearch input:focus{outline:0;border-color:var(--amber);box-shadow:0 0 0 3px rgba(255,180,0,.22)}
.lhead{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap}
.lnote{font-size:13.5px;color:var(--muted)}
.lempty{display:none;text-align:center;padding:40px 10px}.lempty h3{font-size:20px;font-weight:500;margin-bottom:6px}.lempty p{color:var(--muted);margin-bottom:14px}
@media(max-width:1024px){.lgrid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.lgrid{grid-template-columns:1fr}}
</style>
<main>
<section class="wrap sec" style="padding-top:20px">
  <div class="lhead rv">
    <div>
      <h2 class="h-ico">Where We Serve</h2>
      <p class="rich" style="max-width:680px">Supreme Industry supplies and installs PUF/PIR insulated panels, cold storage, clean rooms and prefabricated buildings for clients across the country. Explore our city and service pages below.</p>
    </div>
    <?php if ($pages): ?><div class="lsearch"><input type="search" id="locSearch" placeholder="Search city or service..." aria-label="Search locations and pages"></div><?php endif; ?>
  </div>

  <?php if ($pages): ?>
  <p class="lnote" style="margin-top:22px">Showing <b id="locCount"><?= count($pages) ?></b> page<?= count($pages) === 1 ? '' : 's' ?></p>
  <div class="lgrid rv" id="locGrid">
    <?php foreach ($pages as $p):
        $t = trim((string)$p['breadcrumb_title']) ?: trim((string)$p['page_title']) ?: 'Supply Location';
        $d = trim((string)$p['meta_desc']) ?: plain($p['excerpt'], 140);
        $d = $d !== '' ? plain($d, 140) : 'PUF insulated panels and prefabricated building solutions from Supreme Industry.'; ?>
      <a class="lcard" href="<?= e($site) ?>page.php?slug=<?= e(rawurlencode($p['slug_url'])) ?>" data-s="<?= e(mb_strtolower($t . ' ' . $p['page_title'] . ' ' . $d)) ?>">
        <span class="lico" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="#fff"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.500A2.500 2.500 0 1 1 12 6.500a2.500 2.500 0 0 1 0 5z"/></svg></span>
        <h3><?= e($t) ?></h3>
        <p><?= e($d) ?></p>
        <span class="more">VIEW DETAILS →</span>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="lempty" id="locNone">
    <h3>No matching page found</h3>
    <p>Even if your city is not listed, we can supply and install across India. Tell us your requirement and we will get back to you.</p>
    <a class="btn" href="<?= e($site) ?>contact-us.php">CONTACT US <span>→</span></a>
  </div>
  <?php else: ?>
  <div class="lempty rv" style="display:block">
    <h3>Location pages coming soon</h3>
    <p>Our city and service pages will appear here as soon as they are published. Meanwhile, talk to our team about your project.</p>
    <a class="btn" href="<?= e($site) ?>contact-us.php">CONTACT US <span>→</span></a>
  </div>
  <?php endif; ?>
</section>

<section class="wrap sec rv" style="padding-top:10px">
  <div class="assure">
    <div><b>24+ Years</b><p>of hands-on industry experience behind every project.</p></div>
    <div><b>On-Time Handover</b><p>Fixed schedules and site teams that stay accountable.</p></div>
    <div><b>Pan-India Installation</b><p>Our own crew manufactures, delivers and installs.</p></div>
  </div>
</section>

<section class="cta rv"><div class="wrap">
  <h2>Looking for PUF panels or a prefab building in your city?</h2>
  <a class="btn" href="<?= e($site) ?>contact-us.php">GET A QUOTE <span>→</span></a>
</div></section>
</main>
<script>
(function () {
  var inp = document.getElementById('locSearch'); if (!inp) return;
  var cards = [].slice.call(document.querySelectorAll('#locGrid .lcard')), cnt = document.getElementById('locCount'), none = document.getElementById('locNone');
  inp.addEventListener('input', function () {
    var q = inp.value.trim().toLowerCase(), n = 0;
    cards.forEach(function (c) { var ok = !q || (c.getAttribute('data-s') || '').indexOf(q) > -1; c.style.display = ok ? '' : 'none'; if (ok) n++; });
    cnt.textContent = n; none.style.display = n ? 'none' : 'block';
  });
})();
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
