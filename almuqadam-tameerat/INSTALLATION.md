# Al-Muqadam Tameerat — Custom WordPress Theme Installation Guide

## 1. Upload & Activate Theme
1. Log in to your WordPress Admin Dashboard (`https://yoursite.com/wp-admin`).
2. Go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Select **`almuqadam-tameerat.zip`** and click **Install Now → Activate**.

## 2. Run One-Click Demo Setup
1. In the left WordPress Admin sidebar, click **AMT Settings → 1-Click Demo Setup**.
2. Click **Run 1-Click Demo Setup Now**.
3. This automatically:
   - Imports all **5 construction photos**, **6 official client crests**, and **3 director headshots** into the Media Library.
   - Seeds all **13 Projects**, **16 Equipment/Fleet units**, **6 Clients**, and **3 Board of Directors**.
   - Creates all **8 Pages** (`Home`, `About Us`, `Services`, `Projects`, `Equipments`, `Careers`, `Contact Us`, `Privacy Policy`), assigns templates, builds the Primary & Footer menus, and sets `Home` as the Static Front Page.

## 3. Turn Any Feature ON / OFF (Features & Modules Control Center)
Go to **AMT Settings → Features & Modules** to toggle any module independently:
- **BOQ / Tender & CV File Upload** — Secure PDF/DOCX/XLSX uploads (max 5MB) on Quote Modal, Contact Page, and Careers Page (emailed + saved in Admin Inquiries).
- **Downloadable Company Profile (PDF)** — Upload your PDF in AMT Settings; button automatically appears in CTA Desk & Footer when enabled.
- **Floating WhatsApp Direct Desk + Office Hours** — Editable WhatsApp number, pre-filled greeting, and Islamabad office timings.
- **Project Full-Screen Gallery Lightbox** — Keyboard-navigable full-screen photo viewer on Single Project pages.
- **Project Before / After Comparison Slider** — Interactive drag comparison slider when Before & After photos are added in a Project's Meta Box.
- **Equipment Grid / Table View Toggle + Photos** — Visitors switch between Table View and Photo Card Grid View with Availability status badges.
- **Admin Lead Status Tracker & CSV Export** — Track inquiry status (`New`, `Contacted`, `Proposal Sent`, `Won`, `Closed`), add internal notes, and export all leads to CSV with 1 click.
- **Locally Bundled GSAP & Lenis + Smooth Scroll Toggle** — Zero external CDN dependency (`assets/js/vendor/`).
- **WhatsApp & LinkedIn Rich Previews (OpenGraph)** — Automatic `og:title`, `og:description`, and `og:image` share cards.

## 4. Customize Everything Without Code
- **AMT Settings → Branding & Colors** (1-Click Theme Color Presets): Switch instantly between 3 balanced-light corporate palettes — **Industrial Amber & Warm Stone**, **Sovereign Navy & Architectural Brass**, and **Margalla Forest & Terracotta** — or enable a custom accent hex override.
- **AMT Settings** (Sidebar): Edit Hero text/images, About Manifesto & Sector Tabs, 4 Core Services & preview images, 4-Step Execution Process, HSE Policy, Split CTA Banner, Office Address, Phone, Emails, LinkedIn, and Google Maps Embed URL.
- **Appearance → Customize → Al-Muqadam Theme Options**: Live visual preview for Logo, Theme Color Preset, Accent Override, Hero headline/photo, and Contact details.
- **Sidebar Post Types**:
  - **Projects** — Add/edit projects, set Location, Client, Spec Tags, Homepage Featured toggle, and Multi-Image Gallery.
  - **Equipment & Fleet** — Manage machinery units, manufacturers, and categories.
  - **Trusted Clients** — Manage client logos & sector subtitles in the homepage marquee.
  - **Board of Directors** — Manage leadership headshots, titles, badges, and bios.
  - **Careers / Jobs** — Post vacancies with auto-expiry deadlines.
  - **Inquiries & Leads** — Every submission from the Contact Page and Careers form is saved here automatically.

## 5. Recommended Live Hosting Checklist (for `almuqadam.com`)
1. **Disable Debug Output (`wp-config.php`):**
   ```php
   define( 'WP_DEBUG', false );
   define( 'WP_DEBUG_DISPLAY', false );
   ```
   *(Stops server path leaks and fixes `wp-sitemap.xml`.)*
2. **Permalinks:** Go to **Settings → Permalinks**, select **Post name**, and click **Save Changes**.
3. **Email Delivery:** Install **WP Mail SMTP** (free) and connect `info@almuqadam.com` so form notifications land in the inbox reliably.
4. **Cleanup Old Plugins:** Deactivate/remove broken `Elementor`, `Elementor Pro`, `Astra`, and expired `AWSM Job Openings` once verified on staging.
