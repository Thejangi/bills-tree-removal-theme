# Bills Tree Removal Theme

A lightweight, performance-focused WordPress theme built for **Bills Tree Removal**.  
Designed for **fast load times**, **clean SEO structure**, and **lead-generation pages** (calls/forms).

---

## Goals

- High performance (Core Web Vitals mindset)
- SEO-friendly markup & structure (clean templates, semantic HTML)
- Easy to maintain (organized file/folder structure)
- Reusable components (shared template parts)
- Works well with common plugins (forms, SEO plugins, caching)

---

## Tech Stack

- **WordPress Theme Development (PHP)**
- **HTML5** (semantic markup)
- **CSS3** (theme styling)
- **JavaScript** (small enhancements only, keep it lightweight)
- **Optional/Plugin-friendly**: Rank Math / Contact Forms / Performance plugins (WP Rocket, Perfmatters, etc.)

> This theme is intentionally built to stay **lean**: minimal JS, minimal dependencies, and optimized templates.

---

## Folder & File Structure (and why it is organized this way)

> Note: Some file/folder names may slightly differ depending on your final structure.
The purpose and reasoning below is the recommended architecture for this theme.

### Root Theme Files

- **`style.css`**
  - Theme metadata (name, version, author, etc.)
  - Global styles (or imports if the theme separates CSS files)
  - WordPress uses this file to identify the theme.

- **`functions.php`**
  - Theme setup (menus, theme supports, image sizes)
  - Enqueue styles/scripts
  - Register sidebars/widgets
  - Custom helpers/hooks used across templates  
  Central place for theme configuration.

- **`screenshot.png`**
  - Theme preview image shown in WordPress dashboard.

- **`index.php`**
  - WordPress fallback template (required).
  - Used only if no other template matches.

---

## Template Files (Front-end Views)

These files control what users see. WordPress loads them based on the template hierarchy.

- **`header.php` / `footer.php`**
  - Shared layout wrapper for all pages.
  - Keeps site structure consistent and avoids repeating code.

- **`front-page.php` / `home.php`**
  - Home/front page layout.
  - Useful for a service-business homepage with hero, services, CTA blocks.

- **`page.php`**
  - Default page template.

- **`single.php`**
  - Default single post template (blog post layout).

- **`archive.php` / `category.php` / `tag.php`**
  - Archive listing templates.
  - Helps maintain SEO-friendly listing pages with consistent structure.

- **`search.php`**
  - Search results layout.

- **`404.php`**
  - Not found page.

Why separated templates?
Because it improves **SEO control**, **design consistency**, and **performance** (only load what each page needs).

---

## `template-parts/` (Reusable Components)

This folder contains reusable sections that appear in multiple templates, for example:

- `template-parts/hero/hero.php`
- `template-parts/content/content-page.php`
- `template-parts/content/content-single.php`
- `template-parts/components/cta.php`

Why use `template-parts/`?
- Prevents repeating HTML across multiple templates
- Makes updates faster (change once, updates everywhere)
- Keeps templates clean and readable

---

## `assets/` (Static Files)

Used for all static front-end assets.

### Example structure:

- **`assets/css/`**
  - Separate CSS files (optional, if theme isn’t using only style.css)
  - Helps keep styles modular (base, components, pages).

- **`assets/js/`**
  - Small JS enhancements (navigation toggles, sliders, etc.)
  - Keep JS minimal to protect performance.

- **`assets/img/`** or **`assets/images/`**
  - Theme images, icons, patterns.

- **`assets/fonts/`** (optional)
  - Self-hosted fonts for better performance and privacy.

Why use `assets/`?
- Cleaner organization
- Easier caching strategy
- Better maintainability in production

---

## `inc/` (Theme Logic Split)

This folder is used to split `functions.php` into cleaner modular files, such as:

- `inc/setup.php` → theme supports, menus
- `inc/enqueue.php` → scripts/styles enqueue
- `inc/helpers.php` → utility functions
- `inc/customizer.php` → Customizer settings (optional)
- `inc/security.php` → hardening tweaks (optional)

Why use `inc/`?
- Keeps `functions.php` small and readable
- Better separation of responsibilities
- Easier debugging and scaling

> If your theme doesn’t have `inc/` yet, it’s still okay. It’s a best-practice structure for growth.

---

## Forms / Lead Generation

This theme is built for service-business lead generation.  
It is compatible with:
- **GHL embedded forms**
- Contact Form plugins (if used)
- Click-to-call buttons and sticky CTAs

---

## Performance Notes

This theme aims to be fast by design:
- Minimal scripts
- Proper enqueue usage
- Clean template hierarchy usage
- Asset organization for caching and compression

Recommended best practices:
- Use a caching plugin (if needed)
- Serve optimized images (WebP)
- Use a CDN (Cloudflare recommended)

---

## Development Workflow (GitHub)

### First time push
```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/bills-tree-removal-theme.git
git push -u origin main