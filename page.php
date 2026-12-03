<?php
require_once __DIR__ . '/includes/functions.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$cp = $slug !== '' ? q1("SELECT * FROM custom_pages WHERE slug_url=? AND status=1 LIMIT 1", 's', [$slug]) : null;
if (!$cp) http_response_code(404);

$title = $bc = '';
if ($cp) {
    $title = trim((string)$cp['page_title']) ?: 'Our Presence';
    $bc    = trim((string)$cp['breadcrumb_title']) ?: $title;
    $self  = $site . 'page.php?slug=' . rawurlencode($cp['slug_url']);
}

// Enquiry form -> inquiries table
$v = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];
$err = '';
if ($cp && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim((string)($_POST[$k] ?? ''));
    $ph = mobile10($v['phone']);
    if (!empty($_POST['website']))                          { flash('success', 'Thank you! We will contact you shortly.'); header('Location: ' . $self); exit; } // honeypot
    elseif (!csrf_ok())                                     $err = 'Session expired. Please reload the page and try again.';
    elseif (mb_strlen($v['name']) < 2)                      $err = 'Please enter your name.';
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email address.';
    elseif (!$ph)                                           $err = 'Please enter a valid 10-digit mobile number.';
    elseif (!rate_ok('cpage'))                              $err = 'Please wait a few seconds before sending again.';
    elseif (run("INSERT INTO inquiries (name, email, phone, subject, message, status) VALUES (?,?,?,?,?,0)", 'sssssi',
        [mb_substr($v['name'], 0, 255), mb_substr($v['email'], 0, 255), $ph, mb_substr('Enquiry: ' . $bc, 0, 255),
         mb_substr($v['message'] ?: 'I am interested in: ' . $title, 0, 3000), 0])) {
        flash('success', 'Thank you! Your enquiry has been received and our team will contact you shortly.');
        header('Location: ' . $self); exit;
    } else $err = 'Something went wrong. Please try again or call us directly.';
}

// SEO: page ka apna meta + schema (raw JSON ya poora <script> tag dono chalte hain); schema na ho to auto
if ($cp) {
    $url  = CANONICAL_BASE . '/page.php?slug=' . rawurlencode($cp['slug_url']);
    $desc = trim((string)$cp['meta_desc']) ?: plain($cp['content'], 155);
    $auto = json_encode(['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $title, 'description' => $desc, 'inLanguage' => 'en-IN',
         'isPartOf' => ['@type' => 'WebSite', 'name' => 'Supreme Industry', 'url' => CANONICAL_BASE . '/']],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => CANONICAL_BASE . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our Presence', 'item' => CANONICAL_BASE . '/location.php'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $bc, 'item' => $url]]],
    ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    $seo = ['title' => trim((string)$cp['meta_title']) ?: $title . ' | Supreme Industry', 'desc' => $desc,
            'key' => trim((string)$cp['meta_key']) ?: $title . ', Supreme Industry, PUF panels, prefabricated buildings',
            'schema' => clean_schema($cp['schema_markup']) ?: $auto, 'path' => 'page.php?slug=' . rawurlencode($cp['slug_url'])];
} else {
    $seo = ['title' => 'Page Not Found | Supreme Industry', 'desc' => '', 'key' => '', 'schema' => '', 'path' => 'location.php', 'robots' => 'noindex, nofollow'];
}
require_once __DIR__ . '/includes/header.php';

$others = $cp ? q("SELECT page_title, breadcrumb_title, slug_url, meta_desc, LEFT(content, 800) AS excerpt FROM custom_pages
                   WHERE status=1 AND slug_url<>'' AND id<>? ORDER BY id DESC LIMIT 3", 'i', [(int)$cp['id']]) : [];
banner($cp ? $title : 'Page Not Found', $cp ? [['Our Presence', $site . 'location.php'], $bc] : [['Our Presence', $site . 'location.php']]);
$su = rawurlencode($canonical); $sn = rawurlencode($title);
?>
<style>
.lgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px}
.lcard{display:flex;flex-direction:column;gap:8px;background:#fff;border:1px solid var(--line);border-top:3px solid var(--amber);padding:24px 22px;transition:transform .35s var(--ease),box-shadow .35s}
.lcard:hover{transform:translateY(-5px);box-shadow:0 12px 26px rgba(0,0,0,.1)}
.lico{width:44px;height:44px;border-radius:50%;background:var(--amber);display:grid;place-items:center;margin-bottom:6px}
.lcard h3{font-size:18px;font-weight:500;line-height:1.3;transition:color .25s}.lcard:hover h3{color:var(--amber-d)}
.lcard p{font-size:13.5px;color:var(--muted)}
.pd .rich h2[id]{scroll-margin-top:90px}.tw{overflow-x:auto;margin:14px 0}.tw table{width:100%;border-collapse:collapse}
@media(max-width:1024px){.lgrid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.lgrid{grid-template-columns:1fr}}
</style>
<main>
<?php if (!$cp): ?>
<section class="wrap sec"><h2>Page not found</h2><p style="margin:10px 0 16px">The page you requested is not available. Explore the places and services we cover.</p>
  <a class="btn" href="<?= e($site) ?>location.php">OUR PRESENCE <span>→</span></a></section>
<?php else: ?>
<section class="wrap pd">
  <article class="rv">
    <div class="rich" id="pageContent"><?= fix_rich($cp['content']) ?></div>
    <div class="share"><b>Social Share:</b>
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $su ?>" target="_blank" rel="noopener" aria-label="Share on Facebook">f</a>
      <a href="https://twitter.com/intent/tweet?url=<?= $su ?>&amp;text=<?= $sn ?>" target="_blank" rel="noopener" aria-label="Share on X">X</a>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $su ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn">in</a>
      <a href="https://wa.me/?text=<?= $sn . '%20' . $su ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp">wa</a>
    </div>
  </article>

  <aside class="aside rv">
    <div class="sbox" id="tocBox" style="display:none"><h3>Quick Page Sections</h3><ul class="pnav" id="tocList"></ul></div>
    <form class="cform" method="post" action="<?= e($self) ?>" novalidate>
      <h2>Get In Touch</h2><p>Share your requirement and our team will get back to you.</p>
      <?= flash_html() ?>
      <?php if ($err): ?><div class="flash error" role="alert"><?= e($err) ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= csrf() ?>">
      <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="fgrid" style="grid-template-columns:1fr">
        <div><label for="cp-name">Your Name*</label><input id="cp-name" name="name" value="<?= e($v['name']) ?>" maxlength="255" required autocomplete="name"></div>
        <div><label for="cp-email">Email*</label><input id="cp-email" type="email" name="email" value="<?= e($v['email']) ?>" maxlength="255" required autocomplete="email"></div>
        <div><label for="cp-phone">Mobile Number*</label><input id="cp-phone" type="tel" name="phone" value="<?= e($v['phone']) ?>" maxlength="14" required autocomplete="tel"></div>
        <div><label for="cp-msg">Message</label><textarea id="cp-msg" name="message" maxlength="3000" style="min-height:90px"><?= e($v['message']) ?></textarea></div>
      </div>
      <button class="btn" type="submit">SEND ENQUIRY <span>→</span></button>
    </form>
  </aside>
</section>

<?php if ($others): ?>
<section class="wrap sec rv">
  <h2 class="h-c h-ico-c">More From Our Presence</h2>
  <div class="lgrid">
    <?php foreach ($others as $p):
        $t = trim((string)$p['breadcrumb_title']) ?: trim((string)$p['page_title']) ?: 'Supply Location';
        $d = trim((string)$p['meta_desc']) ?: plain($p['excerpt'], 140);
        $d = $d !== '' ? plain($d, 140) : 'PUF insulated panels and prefabricated building solutions from Supreme Industry.'; ?>
      <a class="lcard" href="<?= e($site) ?>page.php?slug=<?= e(rawurlencode($p['slug_url'])) ?>">
        <span class="lico" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="#fff"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.500A2.500 2.500 0 1 1 12 6.500a2.500 2.500 0 0 1 0 5z"/></svg></span>
        <h3><?= e($t) ?></h3><p><?= e($d) ?></p><span class="more">VIEW DETAILS →</span>
      </a>
    <?php endforeach; ?>
  </div>
  <p class="h-c" style="margin-top:26px"><a class="btn" href="<?= e($site) ?>location.php">VIEW ALL <span>→</span></a></p>
</section>
<?php endif; ?>
<script>
(function () {   // tables responsive + h2 se auto "Quick Page Sections"
  var box = document.getElementById('pageContent'); if (!box) return;
  [].slice.call(box.querySelectorAll('table')).forEach(function (t) { var w = document.createElement('div'); w.className = 'tw'; t.parentNode.insertBefore(w, t); w.appendChild(t); });
  var hs = box.querySelectorAll('h2'), list = document.getElementById('tocList');
  if (hs.length < 2) return;
  [].slice.call(hs).forEach(function (h, i) {
    var txt = h.textContent.trim(); if (!txt) return;
    h.id = 'cp-sec-' + (i + 1);
    var li = document.createElement('li'), a = document.createElement('a'); a.href = '#' + h.id; a.textContent = txt; li.appendChild(a); list.appendChild(li);
  });
  if (list.children.length) document.getElementById('tocBox').style.display = 'block';
})();
</script>
<?php endif; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
