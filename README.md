# engine — lekki silnik CMS oparty na plikach JSON

Minimalistyczny silnik stron internetowych w **PHP**, bez bazy danych. Treść stron jest przechowywana w plikach JSON, a panel administracyjny pozwala edytować zawartość bez znajomości kodu. Dołączone są **3 gotowe szablony branżowe** (gabinet stomatologiczny, salon fryzjerski, producent domów modułowych).

![PHP](https://img.shields.io/badge/PHP-8.0+-777bb4?logo=php)
![No Database](https://img.shields.io/badge/Storage-JSON_files-orange)
![Apache](https://img.shields.io/badge/Server-Apache_%2B_.htaccess-d22128?logo=apache)
![License](https://img.shields.io/badge/License-MIT-green)

---

## Filozofia

- **Zero bazy danych** — wszystko trzyma się w `admin/data/` (JSON + uploady)
- **Łatwy deploy** — wystarczy serwer LAMP/XAMPP, bez Composera, bez migracji
- **Treść osobno od kodu** — szablony są HTML/PHP, dane to JSON, panel admina łączy jedno z drugim
- **Hot-swap szablonu** — wybierasz template, kopiujesz `templates/` i `data/`, deployujesz

---

## Co jest w repo

```
engine/
├── index.php             # Strona główna (ładuje data/pages/home.json + templates/homepage.php)
├── page.php              # Routing podstron po slug
├── sitemap.php           # Automatyczny sitemap.xml
├── robots.php            # robots.txt
├── style.css             # Style globalne
├── animate.js            # Animacje on-scroll
├── .htaccess             # Pretty URLs + reguły bezpieczeństwa
│
├── admin/                # PANEL ADMINISTRACYJNY
│   ├── setup.php         # Kreator pierwszego uruchomienia (hash hasła)
│   ├── login.php         # Logowanie
│   ├── dashboard.php     # Strona główna panelu
│   ├── editor.php        # Edytor stron (formularz z polami wg schema.json)
│   ├── media.php         # Menedżer uploadów
│   ├── messages.php      # Wiadomości z formularzy kontaktowych
│   ├── settings.php      # Ustawienia globalne
│   ├── account.php       # Zmiana hasła administratora
│   ├── config.example.php  # Wzór konfiguracji (skopiuj do config.php)
│   ├── data/             # ⚠️ Dane runtime (gitignored)
│   │   ├── pages.json    # Lista stron
│   │   ├── schema.json   # Definicja pól dla edytora
│   │   ├── pages/*.json  # Treść każdej strony
│   │   └── settings.json # Ustawienia globalne
│   ├── lib/              # Biblioteki (Engine.php, Auth, i18n, Upload, ...)
│   └── vendor/htmlpurifier/  # Sanityzacja HTML wprowadzanego przez admina
│
├── templates/            # Szablony PHP renderujące strony
│   ├── homepage.php
│   ├── subpage.php
│   └── 404.php
│
├── uploads/              # ⚠️ Uploady userów (gitignored)
│
├── template-dentist/       # SZABLON: gabinet stomatologiczny
├── template-hair-salon/    # SZABLON: salon fryzjerski
└── template-modular-homes/ # SZABLON: producent domów modułowych
```

> **Wszystkie dane w szablonach są fikcyjne** (Acme Dental, Acme Hair Studio, Acme ModularHomes). Adresy, telefony, e-maile to placeholdery (`+48 000 000 000`, `kontakt@example.com`). Wszystko zaprojektowane do edycji w panelu admina po wdrożeniu.

---

## Szablony

### `template-dentist/` — Gabinet stomatologiczny
- Strona główna z sekcjami: hero, wprowadzenie, lista usług
- Podstrony: O nas, Kontakt, Promocje
- Pola edytowalne: hero, body (HTML), lista usług z opisami

### `template-hair-salon/` — Salon fryzjerski
- Hero + about + grid usług + galeria realizacji
- Podstrony: Usługi, Cennik (tabela), Rezerwacja (z formularzem), Kontakt
- Pola edytowalne: bogatszy schemat (eyebrows, headings, galleries, pricing)

### `template-modular-homes/` — Producent domów modułowych
- Hero + statystyki + grid modeli + proces (kroki) + about
- Podstrony: O nas, Realizacje, Kontakt
- Pola edytowalne: modele z parametrami (area, price_from), kroki procesu

Każdy szablon to **standalone** — ma własny `index.php`, `page.php`, `data/`, `templates/`, `style.css`.

---

## Quick start

```bash
# 1. Sklonuj repo
git clone https://github.com/<user>/engine.git
cd engine

# 2. Wybierz szablon i skopiuj jego dane na root (albo zostaw aktualny)
cp -r template-dentist/data admin/data
cp -r template-dentist/templates ./templates
cp template-dentist/style.css ./style.css
cp template-dentist/animate.js ./animate.js

# 3. Skonfiguruj panel admina
cp admin/config.example.php admin/config.php
# (edytuj admin_login w razie potrzeby)

# 4. Wystaw na serwer Apache z mod_rewrite (XAMPP, LAMP, MAMP)
# Z poziomu przeglądarki otwórz /admin/setup.php — wygeneruje hash hasła i wpisze do config.php

# 5. Loguj się: /admin/login.php
```

### Wymagania serwera

- **PHP 8.0+**
- **Apache** z `mod_rewrite` (lub równoważne reguły w nginx)
- **Pisemny dostęp** do `admin/data/` i `uploads/`
- `ext-json`, `ext-mbstring`

---

## Jak silnik łączy dane z szablonem

```php
// index.php / page.php — przykład
require_once __DIR__ . '/admin/lib/Engine.php';
$engine = new Engine(__DIR__ . '/admin/data');

$page = $engine->loadPage('home');          // Wczytuje admin/data/pages/home.json
$meta = $engine->getPageMeta('home');        // Lista pól z pages.json
require __DIR__ . '/templates/homepage.php'; // Renderuje template
```

W szablonie masz tablicę `$page` z wartościami pól — wystawiasz je przez `htmlspecialchars()` (dla zwykłego tekstu) lub bezpośrednio (dla pól typu HTML, już zsanityzowanych przez HTMLPurifier po stronie admina).

---

## Bezpieczeństwo

- **HTMLPurifier** w `admin/vendor/` sanityzuje wszystkie pola HTML przy zapisie
- **`.htaccess`** blokuje bezpośredni dostęp do `admin/data/`, `admin/lib/`, `uploads/*.php`
- **Hash hasła** generowany przez `password_hash()` (bcrypt) w kreatorze setup
- **Sesje** z `session_timeout` w `config.php` (domyślnie 4h)
- **Walidacja uploadów** — whitelist rozszerzeń (`allowed_image_ext`), limit MB (`max_upload_mb`)
- Sekrety: `admin/config.php` w `.gitignore` — repo zawiera tylko `admin/config.example.php`

---

## Roadmap / rozszerzenia

- [ ] Wieloszablon: wybór szablonu z panelu zamiast kopiowania plików
- [ ] Backup/restore `admin/data/` z panelu
- [ ] Wieloletni cache renderingu (smart cache na podstawie mtime JSON-ów)
- [ ] Eksport statycznego HTML (silnik jako SSG)
- [ ] i18n stron (polski + angielski w jednym pliku JSON)

---

## Licencja

MIT. HTMLPurifier (`admin/vendor/htmlpurifier/`) — LGPL 2.1.
