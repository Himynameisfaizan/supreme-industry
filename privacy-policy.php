<?php
$P = ['title' => 'Privacy Policy | Supreme Industry', 'h1' => 'Privacy Policy', 'updated' => '03 December 2026',
      'desc' => 'Read how Supreme Industry collects, uses and protects the information you share through our enquiry, contact and career forms.',
      'key'  => 'Supreme Industry privacy policy, data protection, PUF panel manufacturer Noida'];
ob_start(); ?>
<p>Supreme Industry ("we", "us") manufactures and installs PUF/PIR insulated panels and prefabricated building solutions. This policy explains what information we collect through this website, how we use it and the choices you have.</p>

<h2>1. Information We Collect</h2>
<ul>
  <li><b>Enquiry and contact forms:</b> your name, email address, mobile number, subject and the message or project details you send us.</li>
  <li><b>Product enquiries:</b> the product you enquired about along with your contact details.</li>
  <li><b>Career applications:</b> name, email, mobile number, pincode, expected salary and the experience details you provide.</li>
  <li><b>Technical data:</b> IP address, browser type and pages visited, collected through standard server logs and analytics.</li>
</ul>

<h2>2. How We Use Your Information</h2>
<ul>
  <li>To reply to your enquiries and prepare quotations.</li>
  <li>To coordinate site visits, delivery and installation of your project.</li>
  <li>To review job applications and contact suitable candidates.</li>
  <li>To keep the website secure and improve its performance.</li>
  <li>To meet legal, tax and accounting requirements.</li>
</ul>

<h2>3. Sharing of Information</h2>
<p>We do not sell or rent your personal information. We share it only when necessary, and only the part that is needed, with:</p>
<ul>
  <li>transport and installation partners who deliver or install your order;</li>
  <li>service providers that help us run the website, such as hosting and analytics;</li>
  <li>government or legal authorities where the law requires it.</li>
</ul>

<h2>4. Cookies</h2>
<p>This website may use cookies for basic functions, such as keeping a form submission secure, and for analytics. You can turn cookies off in your browser settings, but some features, including our forms, may not work properly.</p>

<h2>5. Security and Retention</h2>
<p>We use reasonable technical and organisational measures to protect your information from unauthorised access or misuse. Enquiry records are kept for as long as needed to respond to you and for business and legal record-keeping. Job applications are kept only for recruitment purposes.</p>

<h2>6. Your Choices</h2>
<p>You may ask us to access, correct or delete the personal information you have shared with us by writing to the email address or calling the number given below.</p>

<h2>7. Third-Party Links</h2>
<p>This website may link to third-party services such as WhatsApp, Facebook or LinkedIn. Their use of your information is governed by their own privacy policies.</p>

<h2>8. Changes to This Policy</h2>
<p>We may update this policy from time to time. The latest version will always be available on this page with the date it was last updated.</p>
<?php $P['body'] = ob_get_clean(); require __DIR__ . '/includes/policy-page.php';
