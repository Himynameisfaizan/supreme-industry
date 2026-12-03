<?php
$P = ['title' => 'Shipping & Delivery Policy | Supreme Industry', 'h1' => 'Shipping & Delivery Policy', 'updated' => '03 December 2026',
      'desc' => 'Dispatch, transport, delivery inspection and installation terms for PUF panels and prefabricated buildings supplied by Supreme Industry.',
      'key'  => 'Supreme Industry shipping policy, PUF panel delivery, prefabricated building transport and installation'];
ob_start(); ?>
<p>Supreme Industry supplies PUF/PIR insulated panels, doors and prefabricated structures across India. This policy explains how dispatch, delivery and installation work. The details of your project are always stated in your written quotation or order confirmation.</p>

<h2>1. Dispatch and Lead Time</h2>
<p>Lead times are given in your quotation or order confirmation. They depend on the product, size, customisation and material availability, and they start after the order is confirmed, drawings are approved and any advance payment is received.</p>

<h2>2. Delivery Coverage</h2>
<p>We deliver across India. Delivery time and freight depend on the destination and the size of the consignment.</p>

<h2>3. Freight and Unloading</h2>
<ul>
  <li>Your quotation states whether rates are ex-works or delivered to your site, and whether freight is included.</li>
  <li>Unless agreed otherwise, unloading at the site, including crane or labour, is arranged by the buyer.</li>
  <li>If you prefer, we can load onto a vehicle that you nominate.</li>
</ul>

<h2>4. Packaging</h2>
<p>Panels, doors and accessories are packed and protected for road transport. Accessories such as fasteners and flashings may be packed separately.</p>

<h2>5. Delivery Inspection</h2>
<p>Please check the package count and condition when the goods are unloaded. Note any damage or shortage on the transport receipt, take photographs, and tell us within <b>48 hours of delivery</b>. See our <a href="refund-policy.php">Refund &amp; Cancellation Policy</a> for how claims are handled.</p>

<h2>6. Site Readiness and Installation</h2>
<p>Where installation is part of your quotation, our team will install as per the agreed scope. Please make sure the site has vehicle access, a level work area, and power and water where needed. Delays caused by a site that is not ready may need rescheduling and extra charges.</p>

<h2>7. Delays Beyond Our Control</h2>
<p>We will inform you promptly if dispatch or delivery is affected by events beyond our control, such as severe weather, strikes, transport restrictions or government orders, and we will work with you on a revised schedule.</p>

<h2>8. Documents</h2>
<p>Each shipment is accompanied by a GST tax invoice, an e-way bill where applicable, and the transport receipt, copies of which we can share on request.</p>
<?php $P['body'] = ob_get_clean(); require __DIR__ . '/includes/policy-page.php';
