<?php
// Founder ke certificate ki INFORMATION (certificate ki image dikhani nahi hai). Sirf yahin edit karein.
// 'verified' => true tabhi karein jab certificate issuing institute (iisdt.in) se verify kar liya ho.
$fq = [
    'name'       => 'Mr. Vineet Vats',
    'role'       => 'Founder & Director',
    'course'     => 'Certificate in Modular Construction Specialist',
    'duration'   => 'Three Months',
    'grade'      => 'O (Outstanding)',
    'institute'  => 'Indian Institute of Skill Development Training (IISDT)',
    'cert_no'    => '129820',
    'issued'     => '24 November 2026',
    'reg_no'     => 'U80904MP2017PTC044731',
    'verify_url' => 'https://www.iisdt.in',
    'verified'   => false,
];
if (!defined('FQ_CSS')): define('FQ_CSS', 1); ?>
<style>
.fq{margin-top:60px}
.fq-card{display:grid;grid-template-columns:1.2fr 1fr;gap:34px;background:#fff;border:1px solid var(--line);border-left:4px solid var(--amber);padding:30px 34px;box-shadow:0 2px 14px rgba(0,0,0,.06)}
.fq-main p{font-size:14px;color:var(--muted);margin-bottom:12px}
.fq-badges{display:flex;flex-wrap:wrap;gap:8px;margin:14px 0}
.fq-badges span{font-size:12.5px;padding:6px 12px;background:#fff8e6;border:1px solid #f1d58a;color:#6b4e00}
.fq-badges .ok{background:#eaf7ee;border-color:#b9e3c7;color:#1d6b3b}
.fq-main .fq-note{font-size:12.5px}.fq-note a{color:var(--amber-d);text-decoration:underline}
.fq-list{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px;align-content:start}
.fq-list dt{font-size:11.5px;color:#888;text-transform:uppercase;letter-spacing:.06em}
.fq-list dd{font-size:15px;font-weight:500;line-height:1.35}
.fq-list .w{grid-column:1/-1}
@media(max-width:900px){.fq-card{grid-template-columns:1fr;padding:24px 20px}}
@media(max-width:480px){.fq-list{grid-template-columns:1fr}}
</style>
<?php endif; ?>
<section class="fq rv"><div class="wrap fq-card">
  <div class="fq-main">
    <h2 class="h-ico">Founder's Professional Certification</h2>
    <p><b><?= e($fq['name']) ?></b>, <?= e($fq['role']) ?> of Supreme Industry, has successfully completed the <b><?= e($fq['course']) ?></b>, a <?= e(strtolower($fq['duration'])) ?> course from the <?= e($fq['institute']) ?>, and passed the assessment with grade <b><?= e($fq['grade']) ?></b>.</p>
    <p>The certificate describes the institute as an ISO certified, government registered skill development training and vocational education organization, a unit of Surewin India Mart Private Limited (MCA Reg. No. <?= e($fq['reg_no']) ?>), accredited by GSDCI, QAHE and ACTD.</p>
    <div class="fq-badges">
      <span>ISO Certified Institute</span>
      <span>Govt. Registered Organization</span>
      <span>GSDCI · QAHE · ACTD Accredited</span>
      <?php if (!empty($fq['verified'])): ?><span class="ok">✔ Verified</span><?php endif; ?>
    </div>
    <p class="fq-note">Details as printed on the certificate. <a href="<?= e($fq['verify_url']) ?>" target="_blank" rel="noopener nofollow">Verify with the issuing institute →</a></p>
  </div>
  <dl class="fq-list">
    <div class="w"><dt>Awarded To</dt><dd><?= e($fq['name']) ?>, <?= e($fq['role']) ?></dd></div>
    <div class="w"><dt>Course</dt><dd><?= e($fq['course']) ?></dd></div>
    <!-- <div><dt>Duration</dt><dd><?= e($fq['duration']) ?></dd></div> -->
    <div><dt>Grade</dt><dd><?= e($fq['grade']) ?></dd></div>
    <div class="w"><dt>Issued By</dt><dd><?= e($fq['institute']) ?></dd></div>
    <div><dt>Certificate No.</dt><dd><?= e($fq['cert_no']) ?></dd></div>
    <div><dt>Date of Issue</dt><dd><?= e($fq['issued']) ?></dd></div>
  </dl>
</div></section>