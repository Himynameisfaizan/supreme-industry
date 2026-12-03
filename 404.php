<?php
http_response_code(404);
require_once __DIR__ . '/includes/functions.php';
$seo = ['title' => '404 Page Not Found | Supreme Industry', 'desc' => 'The page you are looking for could not be found. Explore PUF panels and prefabricated building solutions from Supreme Industry.',
        'key' => '', 'schema' => '', 'path' => '404.php', 'robots' => 'noindex, nofollow'];
require_once __DIR__ . '/includes/header.php';
$wp = preg_replace('/\D/', '', $C['wp_number'] ?? '') ?: '918743062634';
$chips = ['about.php' => 'About Us', 'products.php' => 'Our Products', 'blogs.php' => 'Blogs', 'career.php' => 'Career', 'contact-us.php' => 'Contact Us'];
?>
<main>
<section class="wrap e404">
  <div class="code">4<span>0</span>4</div>
  <h1>Page Not Found</h1>
  <p>The page you are looking for may have been moved, renamed or typed incorrectly. Use the links below to explore our PUF panels and prefabricated building solutions, or talk to our team directly.</p>
  <div class="e-actions">
    <a class="btn" href="<?= e($site) ?>">BACK TO HOME <span>→</span></a>
    <a class="btn dk" href="<?= e($site) ?>products.php">VIEW PRODUCTS <span>→</span></a>
    <a class="btn dk" href="https://wa.me/<?= e($wp) ?>" target="_blank" rel="noopener">WHATSAPP US <span>→</span></a>
  </div>
  <div class="chips"><?php foreach ($chips as $f => $l): ?><a href="<?= e($site . $f) ?>"><?= e($l) ?></a><?php endforeach; ?></div>
</section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
