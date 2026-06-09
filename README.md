# engine — lightweight JSON-based CMS

A minimalist **PHP** website engine with no database. Page content is stored in JSON files, and an admin panel lets you edit content without touching code. Ships with **3 ready-to-use industry templates** (dental clinic, hair salon, modular home manufacturer).

![PHP](https://img.shields.io/badge/PHP-8.0+-777bb4?logo=php)
![No Database](https://img.shields.io/badge/Storage-JSON_files-orange)
![Apache](https://img.shields.io/badge/Server-Apache_%2B_.htaccess-d22128?logo=apache)
![License](https://img.shields.io/badge/License-MIT-green)

---

## Philosophy

- **No database** — everything lives in `admin/data/` (JSON + uploads)
- **Easy deploy** — just a LAMP/XAMPP server, no Composer, no migrations
- **Content separate from code** — templates are HTML/PHP, data is JSON, the admin panel glues them together
- **Hot-swap templates** — pick a template, copy `templates/` and `data/`, deploy

---

## What's in the repo

```
engine/
├── index.php             # Homepage (loads data/pages/home.json + templates/homepage.php)
├── page.php              # Subpage routing by slug
├── sitemap.php           # Auto-generated sitemap.xml
├── robots.php            # robots.txt
├── style.css             # Global styles
├── animate.js            # Scroll animations
├── .htaccess             # Pretty URLs + security rules
│
├── admin/                # ADMIN PANEL
│   ├── setup.php         # First-run wizard (generates password hash)
│   ├── login.php         # Login
│   ├── dashboard.php     # Panel home
│   ├── editor.php        # Page editor (form built from schema.json)
│   ├── media.php         # Upload manager
│   ├── messages.php      # Contact form submissions
│   ├── settings.php      # Global settings
│   ├── account.php       # Change admin password
│   ├── config.example.php  # Config template (copy to config.php)
│   ├── data/             # ⚠️ Runtime data (gitignored)
│   │   ├── pages.json    # Page list
│   │   ├── schema.json   # Editor field definitions
│   │   ├── pages/*.json  # Per-page content
│   │   └── settings.json # Global settings
│   ├── lib/              # Libraries (Engine.php, Auth, i18n, Upload, ...)
│   └── vendor/htmlpurifier/  # HTML sanitization for admin-entered content
│
├── templates/            # PHP templates that render pages
│   ├── homepage.php
│   ├── subpage.php
│   └── 404.php
│
├── uploads/              # ⚠️ User uploads (gitignored)
│
├── template-dentist/       # TEMPLATE: dental clinic
├── template-hair-salon/    # TEMPLATE: hair salon
└── template-modular-homes/ # TEMPLATE: modular home manufacturer
```

> **All data in the templates is fictional** (Acme Dental, Acme Hair Studio, Acme ModularHomes). Addresses, phone numbers, and emails are placeholders (`+48 000 000 000`, `kontakt@example.com`). Everything is designed to be edited in the admin panel after deployment.

---

## Templates

### `template-dentist/` — Dental clinic
- Homepage with sections: hero, intro, service list
- Subpages: About, Contact, Promotions
- Editable fields: hero, body (HTML), service list with descriptions

### `template-hair-salon/` — Hair salon
- Hero + about + service grid + portfolio gallery
- Subpages: Services, Pricing (table), Booking (with form), Contact
- Editable fields: richer schema (eyebrows, headings, galleries, pricing)

### `template-modular-homes/` — Modular home manufacturer
- Hero + stats + model grid + process (steps) + about
- Subpages: About, Projects, Contact
- Editable fields: models with parameters (area, price_from), process steps

Each template is **standalone** — it has its own `index.php`, `page.php`, `data/`, `templates/`, and `style.css`.

---

## Quick start

```bash
# 1. Clone the repo
git clone https://github.com/mirekdev07/CMS-Engine.git
cd CMS-Engine

# 2. Pick a template and copy its data to the root (or keep the current one)
cp -r template-dentist/data admin/data
cp -r template-dentist/templates ./templates
cp template-dentist/style.css ./style.css
cp template-dentist/animate.js ./animate.js

# 3. Configure the admin panel
cp admin/config.example.php admin/config.php
# (edit admin_login if you want)

# 4. Deploy to an Apache server with mod_rewrite (XAMPP, LAMP, MAMP)
# Open /admin/setup.php in your browser — it generates the password hash and writes it to config.php

# 5. Log in at: /admin/login.php
```

### Server requirements

- **PHP 8.0+**
- **Apache** with `mod_rewrite` (or equivalent nginx rules)
- **Write access** to `admin/data/` and `uploads/`
- `ext-json`, `ext-mbstring`

---

## How the engine connects data with the template

```php
// index.php / page.php — example
require_once __DIR__ . '/admin/lib/Engine.php';
$engine = new Engine(__DIR__ . '/admin/data');

$page = $engine->loadPage('home');          // Loads admin/data/pages/home.json
$meta = $engine->getPageMeta('home');        // Field list from pages.json
require __DIR__ . '/templates/homepage.php'; // Renders the template
```

Inside a template you get a `$page` array with field values — output them via `htmlspecialchars()` (for plain text) or directly (for HTML fields, already sanitized by HTMLPurifier on the admin side).

---

## Security

- **HTMLPurifier** in `admin/vendor/` sanitizes every HTML field on save
- **`.htaccess`** blocks direct access to `admin/data/`, `admin/lib/`, `uploads/*.php`
- **Password hashing** via `password_hash()` (bcrypt) in the setup wizard
- **Sessions** with `session_timeout` in `config.php` (default 4h)
- **Upload validation** — extension whitelist (`allowed_image_ext`), size limit (`max_upload_mb`)
- Secrets: `admin/config.php` is gitignored — the repo only contains `admin/config.example.php`

---

## Roadmap

- [ ] Multi-template: pick a template from the panel instead of copying files
- [ ] Backup/restore `admin/data/` from the panel
- [ ] Smart render cache based on JSON mtime
- [ ] Static HTML export (use the engine as an SSG)
- [ ] Per-page i18n (English + Polish in one JSON file)

---

## License

**MIT** — see [LICENSE](./LICENSE). Free to use, modify, and distribute, including commercially.

> HTMLPurifier (`admin/vendor/htmlpurifier/`) is bundled separately under LGPL 2.1.
