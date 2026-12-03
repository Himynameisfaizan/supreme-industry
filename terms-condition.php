<?php
$P = ['title' => 'Terms & Conditions | Supreme Industry', 'h1' => 'Terms & Conditions', 'updated' => '03 December 2026',
      'desc' => 'Terms and conditions for using the Supreme Industry website and for quotations, orders, delivery and installation of PUF panels and prefabricated buildings.',
      'key'  => 'Supreme Industry terms and conditions, PUF panel order terms, prefabricated building terms'];
ob_start(); ?>
<p>By using this website or placing an order with Supreme Industry, you agree to the terms below. Please read them together with the written quotation or order confirmation we give you for your project.</p>

<h2>1. Products and Website Information</h2>
<p>Images, descriptions and technical details on this website are for general guidance. Colours, finishes, sizes and specifications may vary, and the specification confirmed in your written quotation or approved drawing is what applies to your order.</p>

<h2>2. Quotations</h2>
<p>Quotations are valid for the period stated on them. Prices depend on raw material costs, quantity, size, specification and location, and are final only after we confirm your order in writing.</p>

<h2>3. Orders and Payment</h2>
<ul>
  <li>Payment terms, including any advance, are as stated in the quotation or order confirmation.</li>
  <li>GST and other applicable taxes are charged as per law unless the quotation says otherwise.</li>
  <li>Please share correct billing and delivery details, including GSTIN where applicable, before invoicing.</li>
</ul>

<h2>4. Made-to-Order Products</h2>
<p>Most panels, doors and buildings are made to your size and specification. Production begins after the order is confirmed and any drawings are approved by you, so please check dimensions and specifications carefully before approving.</p>

<h2>5. Delivery, Site Readiness and Installation</h2>
<p>Delivery and installation follow our <a href="shipping-return.php">Shipping &amp; Delivery Policy</a>. The buyer is responsible for site access, a level and ready work area, power and water where needed, and any approvals or permits required for the structure.</p>

<h2>6. Warranty</h2>
<p>Any warranty on products or workmanship is as stated in your written quotation or order confirmation. It does not cover damage caused by misuse, improper storage, changes made by others or events outside normal use.</p>

<h2>7. Cancellations and Refunds</h2>
<p>Cancellations, returns and refunds are covered in our <a href="refund-policy.php">Refund &amp; Cancellation Policy</a>.</p>

<h2>8. Limitation of Liability</h2>
<p>To the extent permitted by law, Supreme Industry is not liable for indirect or consequential losses, such as loss of business or profit. Our liability for any claim is limited to the value of the product or service concerned.</p>

<h2>9. Intellectual Property</h2>
<p>The content, logo, images and designs on this website belong to Supreme Industry and may not be copied or reused for commercial purposes without our written permission.</p>

<h2>10. Governing Law</h2>
<p>These terms are governed by the laws of India. Any dispute is subject to the jurisdiction of the competent courts at Noida, Uttar Pradesh.</p>

<h2>11. Changes to These Terms</h2>
<p>We may update these terms from time to time. The latest version will always be available on this page.</p>
<?php $P['body'] = ob_get_clean(); require __DIR__ . '/includes/policy-page.php';
