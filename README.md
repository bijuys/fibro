# Fibrodreamz – WordPress Theme

A custom, plugin-free WordPress theme for **Fibrodreamz** (mattress & furniture manufacturer, Manjeri, Malappuram, Kerala – est. 1996). Pink & white design, fully responsive.

- Theme source: [`fibrodreamz/`](fibrodreamz/)
- Installable package: [`dist/fibrodreamz.zip`](dist/fibrodreamz.zip)

## Install

1. WordPress admin → **Appearance → Themes → Add New → Upload Theme** → choose `dist/fibrodreamz.zip` → **Activate**.
2. Go to **Fibrodreamz → Setup & Demo Content** → **Import demo content**. This creates all pages, menus, categories, 18 sample products (with placeholder images), hero slides, locations and sample testimonials, and sets the home page.
3. Work through the checklist on that screen (logo, phone, WhatsApp, addresses, real products and photos).

Requirements: WordPress 6.0+, PHP 7.4+ (GD extension for the generated demo images).

## Before going live – replace placeholders

| What | Where |
|---|---|
| Logo | Appearance → Customize → Site Identity |
| Phone `+91 90000 00000`, WhatsApp `919000000000`, email, hours | Fibrodreamz → Settings → General |
| Social links (demo sets platform home pages) | Fibrodreamz → Settings → Social Media |
| Factory / showroom addresses, phones, emails, map location | Locations |
| Form recipients & CC addresses (default: site admin email) | Fibrodreamz → Settings → Forms & Email |
| **Sample testimonials** ("Sample Customer A…") | Testimonials – delete them; an admin notice reminds you while they're published |
| Sample products, prices, images | Products (or *Remove sample content* on the Setup screen) |
| Hero slide images | Hero Slides |
| Google Analytics 4 ID | Fibrodreamz → Settings → Chat, WhatsApp & Analytics |

Install an SMTP plugin (e.g. WP Mail SMTP) so enquiry emails are delivered reliably. Every submission is also saved under **Enquiries** in the admin, so nothing is lost if email fails.

## What's included (mapped to the brief)

**Home page** – top bar (phone, email, hours, socials) · header with branding, search bar (live product suggestions), call & WhatsApp buttons · responsive nav with dropdowns and mobile drawer · hero slider (autoplay, arrows, dots, swipe) · trust strip · category mosaic with banners · 3 offer banners + best-deal products · featured products · "Why Choose FibroDreamz?" · testimonials · wholesale call-to-action.

**Footer** – branding + about + contact, **4 menu columns** (Appearance → Menus → Footer Column 1–4; column title = menu name), social links, copyright.

**About Us** (template *About Us*) – intro from the page editor; established, location, vision, mission, core values, what we manufacture (coir, latex, spring, foam), made for home/institution/medical, related & other products. All editable in *Fibrodreamz → Settings → About Us*.

**Categories** (template *Categories*) – every product category with thumbnail, description, product count and sub-categories. Each category has a **thumbnail** and a **banner** image (Products → Categories).

**Products** (`/products/`) – cards show thumbnail, name, MRP (struck), selling price, % off, saving and badge. Filters: search (name or SKU), category, type/material, usage, price range (+ quick ranges), "on offer only". Sorting: recommended, newest, price ↑/↓, biggest discount, name. Pagination. Category/type pages (`/product-category/…`) use the same listing with a banner.

**Product details** – large image + thumbnails (hover zoom, swipe), name, SKU, short description, MRP, selling price, % off, sizes, warranty, Features tab (lines become a tick list; `Label: Value` lines become a specification table; `#` lines become sub-headings), Description tab, Warranty tab, **Related products** (hand-picked, else complementary items) and **Similar products** (same category/type). Enquire on WhatsApp (product name + SKU + link prefilled), send enquiry (prefills the contact form), call.

**Wholesale** (template *Wholesale*) – dealer / distributor / bulk order sections, how-it-works steps, enquiry form: name, email, phone, enquiry type, business, city, **products dropdown**, quantity, message, **captcha**.

**Testimonials** (template *Testimonials*) – grid with optional photo (initials if none), name, place, job, star rating. Visitors can submit one (optional photo upload, **captcha**); it arrives as *Pending* for approval.

**Contact** (template *Contact*) – multiple locations, each a **factory or showroom** with address, phones, emails, hours, embedded Google Map and directions; filter tabs. Contact form (captcha) sent to the configured address **with CCs**. Social links (Facebook, Instagram, YouTube, LinkedIn).

**Other**
- Pink & white theme, Poppins/Inter fonts, accessible (keyboard, focus states, reduced motion).
- Search bar with live suggestions; product search matches SKU.
- **Chat window**: built-in support chat (quick topics, "request call back" saved as an enquiry + emailed, or "send on WhatsApp"). Paste a Tawk.to / Crisp / Zoho snippet in settings to use a live-chat service instead.
- **WhatsApp**: floating button, header button, per-product enquiry buttons, all with prefilled messages.
- **Google Analytics 4**: enter the Measurement ID; tracks page views plus WhatsApp/phone/email clicks, searches, chat opens and form leads (staff logins aren't tracked).
- Captcha: built-in math captcha (works with page caching, single-use, honeypot + rate limiting) or Google reCAPTCHA v2.
- SEO: product & organisation structured data (schema.org).

## Admin overview

| Menu | Purpose |
|---|---|
| Fibrodreamz → Settings | Contact details, social, home page texts & offers, About Us, form emails/CC, captcha, chat, WhatsApp, Analytics |
| Fibrodreamz → Setup & Demo Content | One-click setup, checklist, remove sample content |
| Products | Products, Categories (thumbnail + banner), Types / Materials, Usage |
| Hero Slides | Home slider (image, heading, text, two buttons, order) |
| Testimonials | Approve / edit testimonials |
| Locations | Factories, showrooms, offices |
| Enquiries | Every contact, wholesale and chat submission |

## Files

```
fibrodreamz/
  style.css, functions.php
  header.php, footer.php, front-page.php, page.php, index.php, single.php, search.php, 404.php, searchform.php
  archive-fd_product.php, taxonomy.php, single-fd_product.php
  template-about.php, template-categories.php, template-wholesale.php, template-testimonials.php, template-contact.php
  template-parts/ product-card.php, testimonial-card.php, post-card.php
  inc/ helpers, setup, post-types, meta-boxes, settings, product-query, forms, integrations, demo-content
  assets/css/ main.css, admin.css     assets/js/ main.js, admin.js
```
