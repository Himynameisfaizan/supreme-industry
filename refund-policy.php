<?php
$P = ['title' => 'Refund & Cancellation Policy | Supreme Industry', 'h1' => 'Refund & Cancellation Policy', 'updated' => '03 December 2026',
      'desc' => 'Cancellation, replacement and refund terms for PUF panels, clean room products and prefabricated buildings ordered from Supreme Industry.',
      'key'  => 'Supreme Industry refund policy, cancellation policy, PUF panel order cancellation'];
ob_start(); ?>
<p>Most of our products are made to your size and specification, so our cancellation and refund terms are built around that. This policy applies together with the written quotation or order confirmation for your project.</p>

<div class="callout"><b>Please check before approving:</b> the drawings and specifications you approve are the basis for production. Checking dimensions, panel thickness, finish and quantity at this stage avoids most problems later.</div>

<h2>Part A: Order Cancellation</h2>
<h3>1. Before Order Confirmation</h3>
<p>You may withdraw an enquiry or quotation at any time before you confirm the order, at no charge.</p>
<h3>2. After Confirmation, Before Production</h3>
<p>If production or material procurement has not started, you may cancel by writing to us. Any advance paid is refunded after deducting costs already incurred, such as design, drawings and material booking.</p>
<h3>3. After Production or Dispatch Has Started</h3>
<p>Made-to-order products cannot be cancelled once production has started. Orders that have been dispatched cannot be cancelled.</p>

<h2>Part B: Returns, Replacement and Refunds</h2>
<h3>1. Change of Mind</h3>
<p>Because products are made to order, we do not accept returns for a change of mind or a change in your project requirements.</p>
<h3>2. Eligible Claims</h3>
<p>We will review a claim if:</p>
<ul>
  <li>the product delivered differs from the specification confirmed in your order or approved drawing;</li>
  <li>there is a manufacturing defect; or</li>
  <li>the goods arrive damaged in transit, or the quantity is short against the invoice and transport receipt.</li>
</ul>
<h3>3. How to Report a Claim</h3>
<p>Please write to us within <b>48 hours of delivery</b> with clear photographs or a short video, your invoice number and a copy of the transport receipt. Any damage should also be noted on the receipt at the time of unloading.</p>
<h3>4. Resolution</h3>
<p>After verifying the claim, which may include a site visit, we will repair, replace or issue a credit note or refund, depending on the findings.</p>
<h3>5. Refund Timeline</h3>
<p>Approved refunds are processed to your original payment method or bank account within <b>7 to 10 working days</b>.</p>
<h3>6. What Is Not Covered</h3>
<p>Damage caused by improper storage or handling, installation or changes by others, or normal wear and tear is not covered.</p>
<?php $P['body'] = ob_get_clean(); require __DIR__ . '/includes/policy-page.php';
