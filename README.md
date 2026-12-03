# Supreme Industry website

```
supreme-industry/
├── index.php            Home
├── about.php            About Us      (about_us, about_sections, certificates)
├── contact-us.php       Contact Us    (contacts, inquiries)
├── career.php           Career        (career)
├── products.php         Products list (products; ?cat=<category slug> filter)
├── product-details.php  Product page  (?slug=, enquiry form -> inquiries, related products)
├── .htaccess            www + https redirect, config/includes block
├── config/connect.php   DB connection + $site
├── includes/
│   ├── functions.php    DB helpers, forms, flash, CSRF
│   ├── header.php       SEO head (meta, canonical www, schema) + navbar
│   ├── footer.php
│   └── fssai.php        FSSAI info card (name / licence no. yahin se edit)
├── assets/              css/style.css, js/main.js, img/
├── uploads/             banners, about_us, categories, products, blogs,
│                        testimonials, certificates, logo, gallery
├── database/
│   └── supreme-content.sql   About + Our Team ka asli Supreme content
└── admin/               Certificates CRUD -> copy into your existing admin panel
    ├── show-certificates.php
    ├── add-certificates.php
    ├── edit_certificates.php
    ├── certificate-form.php
    └── certificate-functions.php
```

Blogs: blogs.php (list + pagination), blog.php?slug= (detail). SEO SQL: database/seo-blogs.sql
Not built yet: our-presence.php, privacy-policy.php, terms-and-conditions.php.
Per-page SEO comes from `meta` + `page_schemas` (matched on `page_url`, e.g. `about.php`).

## Image paths (admin panel se)
Website root par hai, uploads admin ke andar: `admin/uploads/...` (banners, logo, categories, certificates, about),
blogs `admin/assets/img/...`. Naye pages me `aimg('admin/', $file, 'uploads/')` use karein (includes/functions.php).

Policy pages: privacy-policy.php, terms-condition.php, refund-policy.php, shipping-return.php (layout: includes/policy-page.php). 404.php = custom error page (.htaccess ErrorDocument).
