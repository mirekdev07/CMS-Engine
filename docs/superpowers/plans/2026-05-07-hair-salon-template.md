# Studio Fryzur Aneta Proć — Hair Salon Template Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a professional, light/airy template for a hair salon ("Studio Fryzur Aneta Proć") with 5 pages (home, services, pricing, booking, contact), smooth scroll/hover animations, image-forward design, working booking form integrated with the existing messages inbox.

**Architecture:** Reuse the existing universal admin panel + `Engine.php` helper. Add a new template package in `/template-hair-salon/` that mirrors the structure of `/template-modular-homes/` (same conventions: `index.php`, `page.php`, `templates/*.php`, `style.css`, `animate.js`, `.htaccess`, `data/`). Extend `submit-message.php` to also capture optional booking-specific fields (`service`, `preferred_date`) so the booking form on `/rezerwacja` writes into the existing messages inbox. Install by copying template files to project root + `data/*` to `admin/data/`.

**Tech Stack:** PHP 8.1+, vanilla JS (IntersectionObserver), Google Fonts (Fraunces serif + Inter sans), Apache mod_rewrite, no build step. No new dependencies.

**Design language:** Warm cream background `#FAF7F4`, deep brown-black text `#2A1A18`, caramel accent `#C8956F`, dusty rose secondary `#E8C5C5`. Display font: Fraunces (italic editorial). Body: Inter. Lots of whitespace. Image-forward (8 user-supplied photos). Smooth scroll reveals + hover-lift cards + parallax-ish hero image pan.

**No automated tests** (project preference). Each task ends with a manual verification step.

**Project root:** `C:/xampp/htdocs/engine/` (XAMPP). Public URL: `http://localhost/engine/`.

---

## File Structure

After this plan is executed, the following will exist:

```
/                                       (project root)
├── index.php                           (replaces ModuloHaus root entry — copy of template-hair-salon/index.php)
├── page.php                            (replaces ModuloHaus page handler)
├── style.css                           (replaces ModuloHaus styling — light salon theme)
├── animate.js                          (reveals + counter — same shape as ModuloHaus)
├── .htaccess                           (rewrite rules — identical to ModuloHaus)
├── templates/
│   ├── homepage.php                    (salon homepage)
│   ├── subpage.php                     (universal subpage with optional pricing table + booking form)
│   └── 404.php                         (light salon 404)
│
├── template-hair-salon/                (canonical copy preserved here for re-installation)
│   ├── (mirrors all of the above)
│   ├── templates/
│   │   ├── homepage.php
│   │   ├── subpage.php
│   │   └── 404.php
│   └── data/
│       ├── schema.json
│       ├── pages.json
│       └── pages/
│           ├── home.json
│           ├── uslugi.json
│           ├── cennik.json
│           ├── rezerwacja.json
│           └── kontakt.json
│
├── admin/                              (universal panel — no changes, except api/submit-message.php)
│   ├── api/submit-message.php          (extended: also accepts `service` + `preferred_date`)
│   └── data/
│       ├── schema.json                 (replaced with hair-salon version)
│       ├── pages.json                  (replaced)
│       └── pages/
│           ├── home.json               (replaced)
│           ├── uslugi.json             (new)
│           ├── cennik.json             (new)
│           ├── rezerwacja.json         (new)
│           └── kontakt.json            (replaced)
│
└── uploads/
    ├── sf-logo.webp                    (copied from img/logo.webp)
    ├── sf-hero.webp                    (copied from img/1.webp)
    └── sf-style-{2..7}.webp            (copied from img/2.webp..7.webp)
```

**Existing files NOT modified by this plan:** anything in `/admin/` other than `api/submit-message.php` (panel is universal, we don't touch it), the existing ModuloHaus snapshot in `/template-modular-homes/`, the dentist data backup in `/template-dentist/`.

---

## Phase 1: Setup (Tasks 1-2)

### Task 1: Copy salon images to /uploads/

Source images live in `C:/Users/drgger/Desktop/engine/img/` (8 files: `logo.webp`, `1.webp` … `7.webp`). They need to be copied into the running install's `/uploads/` directory with semantic names so they show up in the panel's media library.

**Files:**
- Copy: `C:/Users/drgger/Desktop/engine/img/logo.webp` → `C:/xampp/htdocs/engine/uploads/sf-logo.webp`
- Copy: `C:/Users/drgger/Desktop/engine/img/1.webp` → `C:/xampp/htdocs/engine/uploads/sf-hero.webp`
- Copy: `C:/Users/drgger/Desktop/engine/img/2.webp` → `C:/xampp/htdocs/engine/uploads/sf-style-2.webp`
- Copy: `C:/Users/drgger/Desktop/engine/img/3.webp` → `C:/xampp/htdocs/engine/uploads/sf-style-3.webp`
- Copy: `C:/Users/drgger/Desktop/engine/img/4.webp` → `C:/xampp/htdocs/engine/uploads/sf-style-4.webp`
- Copy: `C:/Users/drgger/Desktop/engine/img/5.webp` → `C:/xampp/htdocs/engine/uploads/sf-style-5.webp`
- Copy: `C:/Users/drgger/Desktop/engine/img/6.webp` → `C:/xampp/htdocs/engine/uploads/sf-style-6.webp`
- Copy: `C:/Users/drgger/Desktop/engine/img/7.webp` → `C:/xampp/htdocs/engine/uploads/sf-style-7.webp`

- [ ] **Step 1: Copy all 8 files via shell**

```bash
cd "C:/xampp/htdocs/engine"
cp "C:/Users/drgger/Desktop/engine/img/logo.webp" uploads/sf-logo.webp
cp "C:/Users/drgger/Desktop/engine/img/1.webp" uploads/sf-hero.webp
for i in 2 3 4 5 6 7; do
    cp "C:/Users/drgger/Desktop/engine/img/${i}.webp" "uploads/sf-style-${i}.webp"
done
```

- [ ] **Step 2: Verify all 8 files present**

```bash
ls -la "C:/xampp/htdocs/engine/uploads/" | grep '^[^.].*sf-'
```

Expected: 8 entries: `sf-logo.webp`, `sf-hero.webp`, `sf-style-2.webp` through `sf-style-7.webp`.

---

### Task 2: Create template directory skeleton

**Files:**
- Create directories: `template-hair-salon/`, `template-hair-salon/templates/`, `template-hair-salon/data/`, `template-hair-salon/data/pages/`

- [ ] **Step 1: Create directory tree**

```bash
cd "C:/xampp/htdocs/engine"
mkdir -p template-hair-salon/templates template-hair-salon/data/pages
```

- [ ] **Step 2: Verify**

```bash
ls -d "C:/xampp/htdocs/engine/template-hair-salon"/*/
```

Expected: `template-hair-salon/data/`, `template-hair-salon/templates/`.

---

## Phase 2: Schema + Content (Tasks 3-8)

### Task 3: Schema definition

The schema declares two page templates (`homepage` and `subpage`) and lists which templates the client can add via the panel. Subpage carries optional fields for a pricing table and a booking-form toggle so the same template handles `/uslugi`, `/cennik`, `/rezerwacja`, `/kontakt`.

**Files:**
- Create: `template-hair-salon/data/schema.json`

- [ ] **Step 1: Write schema**

```json
{
    "site": {
        "name": "Studio Fryzur Aneta Proć",
        "default_locale": "pl"
    },
    "templates": {
        "homepage": {
            "label": "Strona główna",
            "fields": {
                "hero_eyebrow":     { "type": "text",     "label": "Hero: eyebrow (mała etykieta)" },
                "hero_headline":    { "type": "text",     "label": "Hero: nagłówek (użyj _kursywa_ do wyróżnienia)", "required": true },
                "hero_subtitle":    { "type": "textarea", "label": "Hero: podtytuł" },
                "hero_image":       { "type": "image",    "label": "Hero: zdjęcie tła" },
                "cta_text":         { "type": "text",     "label": "Hero CTA: tekst" },
                "cta_url":          { "type": "url",      "label": "Hero CTA: link" },

                "about_eyebrow":    { "type": "text",     "label": "O nas: eyebrow" },
                "about_heading":    { "type": "text",     "label": "O nas: nagłówek" },
                "about_body":       { "type": "richtext", "label": "O nas: treść" },
                "about_image":      { "type": "image",    "label": "O nas: zdjęcie" },

                "services_eyebrow": { "type": "text",     "label": "Usługi: eyebrow" },
                "services_heading": { "type": "text",     "label": "Usługi: nagłówek" },
                "services_intro":   { "type": "textarea", "label": "Usługi: opis" },
                "services": {
                    "type": "list",
                    "label": "Lista usług (kafelków)",
                    "item_label_field": "name",
                    "fields": {
                        "name":        { "type": "text",     "label": "Nazwa usługi", "required": true },
                        "description": { "type": "textarea", "label": "Krótki opis" },
                        "icon_letter": { "type": "text",     "label": "Litera ikony (np. S)" }
                    }
                },

                "gallery_eyebrow": { "type": "text",     "label": "Galeria: eyebrow" },
                "gallery_heading": { "type": "text",     "label": "Galeria: nagłówek" },
                "gallery_intro":   { "type": "textarea", "label": "Galeria: opis" },
                "gallery": {
                    "type": "list",
                    "label": "Galeria zdjęć",
                    "item_label_field": "caption",
                    "fields": {
                        "image":   { "type": "image", "label": "Zdjęcie", "required": true },
                        "caption": { "type": "text",  "label": "Podpis (alt + tooltip)" }
                    }
                },

                "testimonials_heading": { "type": "text", "label": "Opinie: nagłówek" },
                "testimonials": {
                    "type": "list",
                    "label": "Opinie klientek",
                    "item_label_field": "author",
                    "fields": {
                        "quote":  { "type": "textarea", "label": "Treść opinii", "required": true },
                        "author": { "type": "text",     "label": "Autor (np. Anna K.)" }
                    }
                },

                "cta_banner_heading": { "type": "text", "label": "CTA banner: nagłówek" },
                "cta_banner_text":    { "type": "textarea", "label": "CTA banner: krótki tekst" },
                "cta_banner_btn":     { "type": "text", "label": "CTA banner: przycisk" },
                "cta_banner_url":     { "type": "url",  "label": "CTA banner: link" },

                "meta_title":       { "type": "text",     "label": "SEO: Tytuł" },
                "meta_description": { "type": "textarea", "label": "SEO: Opis" }
            }
        },
        "subpage": {
            "label": "Podstrona",
            "fields": {
                "title":             { "type": "text",     "label": "Tytuł", "required": true },
                "intro":             { "type": "textarea", "label": "Wstęp" },
                "hero_image":        { "type": "image",    "label": "Zdjęcie nagłówka" },
                "body":              { "type": "richtext", "label": "Treść" },

                "pricing":           {
                    "type": "list",
                    "label": "Tabela cen (opcjonalna — wypełnij na stronie cennika)",
                    "item_label_field": "name",
                    "fields": {
                        "name":     { "type": "text", "label": "Nazwa usługi" },
                        "duration": { "type": "text", "label": "Czas trwania (np. 60 min)" },
                        "price":    { "type": "text", "label": "Cena (np. 150 zł)" }
                    }
                },

                "show_booking_form": { "type": "text",     "label": "Pokaż formularz rezerwacji?", "help": "Wpisz 'tak' żeby pod treścią pojawił się formularz." },
                "embed_url":         { "type": "embed",    "label": "Embed (Mapa Google na kontakt)" },

                "meta_title":        { "type": "text",     "label": "SEO: Tytuł" },
                "meta_description":  { "type": "textarea", "label": "SEO: Opis" }
            }
        }
    },
    "user_addable_templates": ["subpage"]
}
```

- [ ] **Step 2: Verify JSON is valid**

```bash
php -r "json_decode(file_get_contents('C:/xampp/htdocs/engine/template-hair-salon/data/schema.json'), true) === null ? exit(1) : print('OK');"
```

Expected: `OK`.

---

### Task 4: pages.json (page registry)

**Files:**
- Create: `template-hair-salon/data/pages.json`

- [ ] **Step 1: Write pages registry**

```json
[
    { "slug": "home",        "template": "homepage", "label": "Strona główna", "deletable": false },
    { "slug": "uslugi",      "template": "subpage",  "label": "Usługi",        "deletable": false },
    { "slug": "cennik",      "template": "subpage",  "label": "Cennik",        "deletable": false },
    { "slug": "rezerwacja",  "template": "subpage",  "label": "Rezerwacja",    "deletable": false },
    { "slug": "kontakt",     "template": "subpage",  "label": "Kontakt",       "deletable": false }
]
```

- [ ] **Step 2: Verify**

```bash
php -r "var_dump(json_decode(file_get_contents('C:/xampp/htdocs/engine/template-hair-salon/data/pages.json'), true));" | head -3
```

Expected: array with 5 entries.

---

### Task 5: home.json — homepage content

**Files:**
- Create: `template-hair-salon/data/pages/home.json`

- [ ] **Step 1: Write content**

```json
{
    "hero_eyebrow": "Studio Fryzur",
    "hero_headline": "Twoja fryzura. _Twoja historia._",
    "hero_subtitle": "Profesjonalne strzyżenia, koloryzacja i pielęgnacja w sercu miasta. Zaufaj specjalistce z 12-letnim doświadczeniem.",
    "hero_image": "/uploads/sf-hero.webp",
    "cta_text": "Zarezerwuj wizytę",
    "cta_url": "/rezerwacja",

    "about_eyebrow": "O studiu",
    "about_heading": "Włosy to nie tylko fryzura — to wyraz siebie.",
    "about_body": "<p>Cześć, jestem <strong>Aneta Proć</strong>. Od ponad 12 lat tworzę fryzury, które nie tylko ładnie wyglądają, ale przede wszystkim pasują do Twojej twarzy, stylu życia i osobowości.</p><p>W moim studiu pracuję wyłącznie na sprawdzonych kosmetykach profesjonalnych: <em>Wella</em>, <em>L'Oréal Professionnel</em> i <em>Olaplex</em>. Każda wizyta zaczyna się od konsultacji — bo dobra fryzura to ta, która działa również w domu.</p>",
    "about_image": "/uploads/sf-style-3.webp",

    "services_eyebrow": "Co oferuję",
    "services_heading": "Pełen zakres usług fryzjerskich.",
    "services_intro": "Od klasycznego strzyżenia, przez zaawansowaną koloryzację, po regenerację Olaplex i stylizacje na specjalne okazje.",
    "services": [
        { "name": "Strzyżenie",           "description": "Damskie, męskie i dziecięce. Zawsze poprzedzone konsultacją kształtu twarzy.", "icon_letter": "S" },
        { "name": "Koloryzacja",          "description": "Pełna paleta technik: balayage, ombre, sombre, foliowanie, refleksy.",          "icon_letter": "K" },
        { "name": "Regeneracja Olaplex",  "description": "Profesjonalny zabieg odbudowujący strukturę włosa od wewnątrz.",                "icon_letter": "O" },
        { "name": "Upięcia ślubne",       "description": "Stylizacje na śluby, wesela i sesje zdjęciowe. Próbne układanie wcześniej.",     "icon_letter": "U" }
    ],

    "gallery_eyebrow": "Realizacje",
    "gallery_heading": "Inspiracje z mojego studia.",
    "gallery_intro": "Wybór z ostatnich miesięcy. Każda fryzura — historia jednej klientki.",
    "gallery": [
        { "image": "/uploads/sf-style-2.webp", "caption": "Balayage w odcieniach miodu" },
        { "image": "/uploads/sf-style-3.webp", "caption": "Klasyczny bob" },
        { "image": "/uploads/sf-style-4.webp", "caption": "Ciepłe blondy" },
        { "image": "/uploads/sf-style-5.webp", "caption": "Stylizacja ślubna" },
        { "image": "/uploads/sf-style-6.webp", "caption": "Koloryzacja jednolita" },
        { "image": "/uploads/sf-style-7.webp", "caption": "Cięcie warstwowe" }
    ],

    "testimonials_heading": "Co mówią klientki.",
    "testimonials": [
        { "quote": "Pierwszy raz w życiu wyszłam od fryzjera dokładnie z taką fryzurą jaką sobie wymarzyłam. Aneta po prostu rozumie, czego się chce.", "author": "Magda K., klientka od 3 lat" },
        { "quote": "Po dwóch nieudanych próbach koloryzacji w innych miejscach trafiłam do Anety i… wreszcie blond bez żółci. Robię się tu i basta.",     "author": "Kasia W." },
        { "quote": "Przyszłam na ślub z mamą. Obie wyszłyśmy zadowolone, czesanie wytrzymało cały dzień bez poprawek.",                                  "author": "Joanna P." }
    ],

    "cta_banner_heading": "Gotowa na zmianę?",
    "cta_banner_text": "Wolne terminy w przyszłym tygodniu. Zarezerwuj online lub zadzwoń.",
    "cta_banner_btn": "Zarezerwuj wizytę",
    "cta_banner_url": "/rezerwacja",

    "meta_title": "Studio Fryzur Aneta Proć — strzyżenia, koloryzacja, Olaplex",
    "meta_description": "Profesjonalny salon fryzjerski. 12 lat doświadczenia, kosmetyki Wella i L'Oréal Professionnel. Zarezerwuj wizytę online."
}
```

- [ ] **Step 2: Verify file is valid JSON**

```bash
php -r "json_decode(file_get_contents('C:/xampp/htdocs/engine/template-hair-salon/data/pages/home.json'), true) === null ? exit(1) : print('OK');"
```

Expected: `OK`.

---

### Task 6: uslugi.json — services subpage

**Files:**
- Create: `template-hair-salon/data/pages/uslugi.json`

- [ ] **Step 1: Write content**

```json
{
    "title": "Usługi",
    "intro": "Pełen zakres usług fryzjerskich. Każda wizyta zaczyna się od bezpłatnej konsultacji.",
    "hero_image": "/uploads/sf-style-2.webp",
    "body": "<h2>Strzyżenia</h2><p>Strzyżenia damskie, męskie i dziecięce. Każde poprzedzone <strong>konsultacją kształtu twarzy i kondycji włosów</strong>. Po wizycie otrzymasz instrukcję jak ułożyć fryzurę w domu — żeby działała nie tylko w studiu.</p><p>Cena zależy od długości i techniki. Pełna lista w zakładce <a href=\"/cennik\">Cennik</a>.</p><h2>Koloryzacja</h2><p>W studiu wykonujemy:</p><ul><li><strong>Balayage</strong> — naturalne refleksy, nieliniowe rozjaśnienie</li><li><strong>Ombre / sombre</strong> — przejście kolorystyczne od ciemniejszych nasad</li><li><strong>Foliowanie / refleksy</strong> — klasyczne techniki precyzyjne</li><li><strong>Koloryzacja jednolita</strong> — pełne pokrycie odrostu, zmiana koloru bazowego</li><li><strong>Tonowanie</strong> — neutralizacja żółci, korekta odcienia</li></ul><h2>Regeneracja Olaplex</h2><p>Trzystopniowy zabieg odbudowujący strukturę włosa od wewnątrz, na poziomie wiązań disiarczkowych. Idealny po koloryzacji, dla włosów osłabionych, suchych lub łamliwych. Efekt widoczny po pierwszej wizycie, kumuluje się przy regularnych sesjach.</p><h2>Upięcia ślubne i okolicznościowe</h2><p>Stylizacje na śluby, wesela, chrzciny, sesje zdjęciowe. Standardowo organizujemy <strong>spotkanie próbne</strong> 1-2 tygodnie przed wydarzeniem — żeby w dniu uroczystości było tylko ładnie, bez stresu.</p><h2>Pielęgnacja domowa</h2><p>W studiu prowadzę punkt sprzedaży kosmetyków profesjonalnych Wella, L'Oréal i Olaplex. Doradzam zestaw dopasowany do typu Twoich włosów — bez przepłacania.</p>",
    "show_booking_form": "",
    "meta_title": "Usługi — Studio Fryzur Aneta Proć",
    "meta_description": "Strzyżenia, koloryzacja, regeneracja Olaplex, upięcia ślubne. Pełna oferta usług fryzjerskich."
}
```

- [ ] **Step 2: Verify**

```bash
php -r "json_decode(file_get_contents('C:/xampp/htdocs/engine/template-hair-salon/data/pages/uslugi.json'), true) === null ? exit(1) : print('OK');"
```

Expected: `OK`.

---

### Task 7: cennik.json — pricing subpage

**Files:**
- Create: `template-hair-salon/data/pages/cennik.json`

The `pricing` field (a list) is filled here so the subpage template renders a styled price table.

- [ ] **Step 1: Write content**

```json
{
    "title": "Cennik",
    "intro": "Ceny orientacyjne. Finalna kwota ustalana po konsultacji — zależy od długości i kondycji włosów.",
    "hero_image": "/uploads/sf-style-4.webp",
    "body": "<p>Wszystkie ceny zawierają <strong>mycie, odżywkę i suszenie</strong> chyba że zaznaczono inaczej. Płatność gotówką, kartą lub BLIKiem. Studio nie wystawia faktur VAT.</p><p>Pierwsza wizyta? <a href=\"/rezerwacja\">Zarezerwuj online</a> — zapytamy o długość włosów i preferencje, żeby przygotować dokładną wycenę.</p>",
    "pricing": [
        { "name": "Strzyżenie damskie",         "duration": "45-60 min", "price": "od 120 zł" },
        { "name": "Strzyżenie męskie",          "duration": "30-40 min", "price": "od 70 zł" },
        { "name": "Strzyżenie dziecięce",       "duration": "30 min",    "price": "od 60 zł" },
        { "name": "Modelowanie / suszenie",     "duration": "30 min",    "price": "od 60 zł" },
        { "name": "Koloryzacja jednolita",      "duration": "90 min",    "price": "od 200 zł" },
        { "name": "Refleksy / pasemka",         "duration": "120 min",   "price": "od 280 zł" },
        { "name": "Balayage / ombre",           "duration": "180 min",   "price": "od 380 zł" },
        { "name": "Tonowanie",                  "duration": "30 min",    "price": "od 90 zł" },
        { "name": "Regeneracja Olaplex (3-step)","duration": "60 min",   "price": "180 zł" },
        { "name": "Upięcie ślubne (próbne + dzień ślubu)", "duration": "2 × 60 min", "price": "450 zł" }
    ],
    "show_booking_form": "",
    "meta_title": "Cennik — Studio Fryzur Aneta Proć",
    "meta_description": "Ceny strzyżeń, koloryzacji, regeneracji Olaplex i upięć ślubnych. Studio Fryzur Aneta Proć."
}
```

- [ ] **Step 2: Verify**

```bash
php -r "json_decode(file_get_contents('C:/xampp/htdocs/engine/template-hair-salon/data/pages/cennik.json'), true) === null ? exit(1) : print('OK');"
```

Expected: `OK`.

---

### Task 8: rezerwacja.json — booking subpage

The booking page sets `show_booking_form: "tak"` so the subpage template renders the booking form below the body.

**Files:**
- Create: `template-hair-salon/data/pages/rezerwacja.json`

- [ ] **Step 1: Write content**

```json
{
    "title": "Rezerwacja wizyty",
    "intro": "Wypełnij formularz — odpiszę w ciągu 24 godzin z propozycją terminu.",
    "hero_image": "/uploads/sf-style-5.webp",
    "body": "<h2>Jak działa rezerwacja</h2><p><strong>1. Wypełnij formularz</strong> poniżej. Wybierz interesującą Cię usługę i preferowany termin.</p><p><strong>2. Otrzymasz odpowiedź</strong> z propozycją konkretnego dnia i godziny w ciągu maksymalnie 24h.</p><p><strong>3. Potwierdź termin</strong> — i już, czekamy na Ciebie w studiu.</p><h2>Wolisz zadzwonić?</h2><p>Telefon: <a href=\"tel:+48600100200\">+48 600 100 200</a><br>Pon-Pt 9:00-19:00, Sobota 9:00-15:00.</p>",
    "show_booking_form": "tak",
    "meta_title": "Rezerwacja wizyty — Studio Fryzur Aneta Proć",
    "meta_description": "Zarezerwuj wizytę w Studio Fryzur Aneta Proć. Online lub telefonicznie. Odpowiedź w 24h."
}
```

- [ ] **Step 2: Verify**

```bash
php -r "json_decode(file_get_contents('C:/xampp/htdocs/engine/template-hair-salon/data/pages/rezerwacja.json'), true) === null ? exit(1) : print('OK');"
```

Expected: `OK`.

---

### Task 9: kontakt.json — contact subpage

**Files:**
- Create: `template-hair-salon/data/pages/kontakt.json`

- [ ] **Step 1: Write content**

```json
{
    "title": "Kontakt",
    "intro": "Studio Fryzur Aneta Proć — w sercu miasta. Wpadnij na kawę i konsultację.",
    "hero_image": "/uploads/sf-style-6.webp",
    "body": "<h2>Adres</h2><p>ul. Świętojańska 45/3<br>81-393 Gdynia</p><h2>Kontakt</h2><p><strong>Telefon:</strong> <a href=\"tel:+48600100200\">+48 600 100 200</a><br><strong>E-mail:</strong> <a href=\"mailto:kontakt@studioaneta.pl\">kontakt@studioaneta.pl</a><br><strong>Instagram:</strong> <a href=\"https://instagram.com/studioaneta\" target=\"_blank\" rel=\"noopener\">@studioaneta</a></p><h2>Godziny otwarcia</h2><ul><li>Poniedziałek – Piątek: 9:00 – 19:00</li><li>Sobota: 9:00 – 15:00</li><li>Niedziela: zamknięte</li></ul><h2>Jak dojechać</h2><p>Studio mieści się w centrum Gdyni, 5 minut pieszo od Skweru Kościuszki. Najbliższy parking podziemny: Centrum Riviera (wejście od ul. Władysława IV). Dojazd autobusami 119, 510, R z Dworca Głównego.</p>",
    "show_booking_form": "",
    "embed_url": "",
    "meta_title": "Kontakt — Studio Fryzur Aneta Proć, Gdynia",
    "meta_description": "ul. Świętojańska 45/3, Gdynia. +48 600 100 200. Pon-Pt 9-19, Sobota 9-15."
}
```

- [ ] **Step 2: Verify**

```bash
php -r "json_decode(file_get_contents('C:/xampp/htdocs/engine/template-hair-salon/data/pages/kontakt.json'), true) === null ? exit(1) : print('OK');"
```

Expected: `OK`.

---

## Phase 3: Styling + animations (Tasks 10-11)

### Task 10: style.css — light salon design language

**Files:**
- Create: `template-hair-salon/style.css`

**Design tokens:**
- bg `#FAF7F4`, surface `#FFFFFF`, text `#2A1A18`, muted `#7C6F6B`, border `#E8E0D6`
- Primary accent (caramel) `#C8956F`, secondary (dusty rose) `#E8C5C5`
- Display font: `Fraunces` (Google Fonts), italic for emphasis
- Body font: `Inter`

- [ ] **Step 1: Write the CSS**

```css
/* Studio Fryzur Aneta Proć — light, editorial salon style */

:root {
    --bg:           #FAF7F4;
    --surface:      #FFFFFF;
    --surface-2:    #F4EFE8;
    --border:       #E8E0D6;
    --border-bright:#D9CDB9;
    --text:         #2A1A18;
    --text-muted:   #7C6F6B;
    --text-light:   #B5A89F;
    --accent:       #C8956F;
    --accent-dark:  #A87750;
    --accent-soft:  rgba(200, 149, 111, 0.10);
    --rose:         #E8C5C5;
    --rose-soft:    rgba(232, 197, 197, 0.18);

    --font-display: 'Fraunces', Georgia, 'Times New Roman', serif;
    --font-body:    'Inter', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;

    --shadow-sm: 0 1px 3px rgba(42, 26, 24, 0.04);
    --shadow-md: 0 8px 24px rgba(42, 26, 24, 0.08);
    --shadow-lg: 0 24px 64px rgba(42, 26, 24, 0.12);

    --max-w:    1240px;
    --gutter:   clamp(1.2rem, 4vw, 3rem);
    --section-y: clamp(5rem, 10vw, 8rem);
}

* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
    margin: 0;
    background: var(--bg);
    color: var(--text);
    font-family: var(--font-body);
    font-size: 16px;
    line-height: 1.65;
    -webkit-font-smoothing: antialiased;
    text-rendering: optimizeLegibility;
}
img { max-width: 100%; height: auto; display: block; }
a { color: var(--accent-dark); text-decoration: none; transition: color 0.2s; }
a:hover { color: var(--text); }
::selection { background: var(--rose); color: var(--text); }

/* Reveal animations */
.reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}
.reveal.is-visible { opacity: 1; transform: translateY(0); }
.reveal-delay-1 { transition-delay: 0.08s; }
.reveal-delay-2 { transition-delay: 0.16s; }
.reveal-delay-3 { transition-delay: 0.24s; }
.reveal-delay-4 { transition-delay: 0.32s; }
.reveal-delay-5 { transition-delay: 0.40s; }
.reveal-delay-6 { transition-delay: 0.48s; }

/* ─────────────── Header ─────────────── */
.site-header {
    position: sticky; top: 0; z-index: 50;
    background: rgba(250, 247, 244, 0.85);
    backdrop-filter: saturate(180%) blur(14px);
    -webkit-backdrop-filter: saturate(180%) blur(14px);
    border-bottom: 1px solid var(--border);
}
.site-header-inner {
    max-width: var(--max-w); margin: 0 auto;
    padding: 1.1rem var(--gutter);
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.5rem;
}
.site-brand {
    font-family: var(--font-display);
    font-weight: 500;
    font-size: 1.45rem;
    color: var(--text);
    letter-spacing: -0.005em;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: 0.6em;
    line-height: 1.1;
}
.site-brand .logo {
    width: 38px; height: 38px;
    border-radius: 50%;
    object-fit: cover;
    background: var(--surface-2);
}
.site-brand-text { display: inline-block; }
.site-brand-text small {
    display: block;
    font-family: var(--font-body);
    font-size: 0.62rem;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.18em;
    font-weight: 500;
    margin-top: 0.15em;
}
.site-nav { display: flex; align-items: center; gap: 1.8rem; }
.site-nav a {
    color: var(--text);
    font-size: 0.92rem;
    font-weight: 500;
    position: relative;
    padding: 0.2em 0;
}
.site-nav a:not(.cta)::after {
    content: '';
    position: absolute;
    bottom: -3px; left: 0; right: 0;
    height: 1px;
    background: var(--accent);
    transform: scaleX(0); transform-origin: right;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.site-nav a:not(.cta):hover::after { transform: scaleX(1); transform-origin: left; }
.site-nav a.cta {
    background: var(--text);
    color: var(--bg);
    padding: 0.7em 1.4em;
    border-radius: 999px;
    font-weight: 500;
    transition: background 0.25s, transform 0.25s;
}
.site-nav a.cta:hover { background: var(--accent-dark); color: #fff; transform: translateY(-1px); }

/* ─────────────── Hero ─────────────── */
.hero {
    position: relative;
    padding: clamp(3rem, 7vw, 6rem) var(--gutter) clamp(4rem, 9vw, 7rem);
    overflow: hidden;
}
.hero-inner {
    max-width: var(--max-w); margin: 0 auto;
    display: grid;
    grid-template-columns: 1.05fr 1fr;
    gap: clamp(2rem, 5vw, 5rem);
    align-items: center;
}
.hero-eyebrow {
    font-size: 0.78rem;
    color: var(--accent-dark);
    text-transform: uppercase;
    letter-spacing: 0.22em;
    font-weight: 500;
    margin-bottom: 1.5rem;
    display: inline-flex; align-items: center; gap: 0.7em;
    animation: hero-fade 1s 0.05s both;
}
.hero-eyebrow::before {
    content: ''; width: 32px; height: 1px; background: var(--accent);
}
.hero h1 {
    font-family: var(--font-display);
    font-weight: 400;
    font-size: clamp(2.4rem, 6vw, 4.8rem);
    line-height: 1.0;
    letter-spacing: -0.02em;
    margin: 0 0 1.4rem;
    animation: hero-fade 1s 0.15s both;
}
.hero h1 em {
    font-style: italic;
    font-weight: 300;
    color: var(--accent-dark);
}
.hero .subtitle {
    font-size: 1.1rem;
    color: var(--text-muted);
    max-width: 36em;
    margin: 0 0 2.4rem;
    animation: hero-fade 1s 0.3s both;
}
.hero-cta-row {
    display: flex; align-items: center; gap: 1.2rem; flex-wrap: wrap;
    animation: hero-fade 1s 0.45s both;
}
@keyframes hero-fade {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
}

.btn {
    display: inline-flex; align-items: center; gap: 0.5em;
    padding: 0.95em 1.8em;
    font-family: var(--font-body);
    font-size: 0.95rem;
    font-weight: 500;
    border-radius: 999px;
    border: 1px solid transparent;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.btn-primary {
    background: var(--text); color: var(--bg);
}
.btn-primary:hover { background: var(--accent-dark); color: #fff; transform: translateY(-2px); box-shadow: var(--shadow-md); }
.btn-primary .arrow { transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
.btn-primary:hover .arrow { transform: translateX(4px); }
.btn-ghost { background: transparent; color: var(--text); border-color: var(--border-bright); }
.btn-ghost:hover { color: var(--accent-dark); border-color: var(--accent); }

.hero-visual {
    position: relative;
    aspect-ratio: 4 / 5;
    border-radius: 6px;
    overflow: hidden;
    background: var(--surface-2);
    box-shadow: var(--shadow-lg);
}
.hero-visual img {
    width: 100%; height: 100%;
    object-fit: cover;
    animation: hero-pan 28s ease-in-out infinite alternate;
}
@keyframes hero-pan {
    from { transform: scale(1.04) translate(-1%, 0); }
    to   { transform: scale(1.10) translate(2%, -2%); }
}

/* ─────────────── Section eyebrows + headings ─────────────── */
.section-eyebrow {
    font-size: 0.78rem;
    color: var(--accent-dark);
    text-transform: uppercase;
    letter-spacing: 0.22em;
    font-weight: 500;
    margin: 0 0 1rem;
}
.section-heading {
    font-family: var(--font-display);
    font-weight: 400;
    font-size: clamp(2rem, 4.5vw, 3.4rem);
    line-height: 1.1;
    letter-spacing: -0.018em;
    margin: 0 0 1rem;
    max-width: 22ch;
}
.section-heading em { font-style: italic; font-weight: 300; color: var(--accent-dark); }

/* ─────────────── About section ─────────────── */
.about {
    padding: var(--section-y) var(--gutter);
    background: var(--surface);
}
.about-inner {
    max-width: var(--max-w); margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: clamp(2rem, 5vw, 5rem);
    align-items: center;
}
.about-image {
    aspect-ratio: 3 / 4;
    border-radius: 6px;
    overflow: hidden;
    background: var(--surface-2);
}
.about-image img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 8s cubic-bezier(0.16, 1, 0.3, 1);
}
.about:hover .about-image img { transform: scale(1.04); }
.about-body {
    font-size: 1.05rem;
    line-height: 1.85;
    color: var(--text);
}
.about-body p { margin: 1.2em 0; }
.about-body p:first-child { margin-top: 0; }
.about-body strong { color: var(--accent-dark); font-weight: 500; }
.about-body em { color: var(--text); font-style: italic; }

/* ─────────────── Services ─────────────── */
.services {
    padding: var(--section-y) var(--gutter);
}
.services-inner { max-width: var(--max-w); margin: 0 auto; }
.services-header { text-align: center; margin-bottom: clamp(2.5rem, 5vw, 4rem); }
.services-header h2, .services-header .section-heading { margin-left: auto; margin-right: auto; }
.services-header p {
    color: var(--text-muted);
    font-size: 1.05rem;
    margin: 1rem auto 0;
    max-width: 50ch;
}
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
}
.service {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 2rem 1.8rem 1.8rem;
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s, box-shadow 0.4s;
}
.service:hover { transform: translateY(-5px); border-color: var(--border-bright); box-shadow: var(--shadow-md); }
.service-icon {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: var(--accent-soft);
    color: var(--accent-dark);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--font-display);
    font-style: italic;
    font-weight: 500;
    font-size: 1.25rem;
    margin-bottom: 1.2rem;
}
.service h3 {
    font-family: var(--font-display);
    font-weight: 500;
    font-size: 1.4rem;
    line-height: 1.2;
    margin: 0 0 0.5rem;
    letter-spacing: -0.005em;
}
.service p { margin: 0; color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; }

/* ─────────────── Gallery ─────────────── */
.gallery {
    padding: var(--section-y) var(--gutter);
    background: var(--surface);
}
.gallery-inner { max-width: var(--max-w); margin: 0 auto; }
.gallery-header { text-align: center; margin-bottom: clamp(2.5rem, 5vw, 4rem); }
.gallery-header .section-heading { margin-left: auto; margin-right: auto; }
.gallery-header p { color: var(--text-muted); font-size: 1.05rem; margin: 1rem auto 0; max-width: 50ch; }
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1rem;
}
.gallery-item {
    position: relative;
    aspect-ratio: 4 / 5;
    border-radius: 6px;
    overflow: hidden;
    background: var(--surface-2);
}
.gallery-item:nth-child(3n+2) { aspect-ratio: 4 / 6; }
.gallery-item:nth-child(5n+3) { aspect-ratio: 4 / 4; }
.gallery-item img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 1.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.gallery-item:hover img { transform: scale(1.06); }
.gallery-item .caption {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 1.2rem 1rem 1rem;
    background: linear-gradient(to top, rgba(42, 26, 24, 0.65), transparent);
    color: #fff;
    font-size: 0.85rem;
    font-weight: 500;
    opacity: 0;
    transform: translateY(8px);
    transition: opacity 0.4s, transform 0.4s;
}
.gallery-item:hover .caption { opacity: 1; transform: translateY(0); }

/* ─────────────── Testimonials ─────────────── */
.testimonials {
    padding: var(--section-y) var(--gutter);
    background: var(--surface-2);
}
.testimonials-inner { max-width: var(--max-w); margin: 0 auto; }
.testimonials-header { text-align: center; margin-bottom: clamp(2.5rem, 5vw, 4rem); }
.testimonials-header .section-heading { margin-left: auto; margin-right: auto; }
.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}
.testimonial {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 2rem 1.8rem;
    position: relative;
}
.testimonial::before {
    content: '"';
    position: absolute;
    top: -10px; left: 1.4rem;
    font-family: var(--font-display);
    font-size: 4rem;
    color: var(--accent);
    line-height: 1;
    font-weight: 600;
}
.testimonial-quote {
    font-family: var(--font-display);
    font-style: italic;
    font-weight: 400;
    font-size: 1.1rem;
    line-height: 1.55;
    color: var(--text);
    margin: 0 0 1.2rem;
}
.testimonial-author {
    font-size: 0.85rem;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-weight: 500;
}
.testimonial-author::before {
    content: ''; display: inline-block;
    width: 24px; height: 1px;
    background: var(--accent);
    vertical-align: middle;
    margin-right: 0.7em;
    transform: translateY(-2px);
}

/* ─────────────── CTA banner ─────────────── */
.cta-banner {
    padding: var(--section-y) var(--gutter);
    background: var(--text);
    color: var(--bg);
    text-align: center;
    position: relative;
    overflow: hidden;
}
.cta-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 50% 100%, var(--rose-soft), transparent 60%);
    pointer-events: none;
}
.cta-banner-inner { position: relative; max-width: 720px; margin: 0 auto; }
.cta-banner h2 {
    font-family: var(--font-display);
    font-weight: 400;
    font-size: clamp(2rem, 4.5vw, 3rem);
    line-height: 1.15;
    letter-spacing: -0.015em;
    margin: 0 0 1rem;
    color: var(--bg);
}
.cta-banner p { color: rgba(250, 247, 244, 0.78); font-size: 1.1rem; margin: 0 0 2.4rem; }
.cta-banner .btn-primary { background: var(--bg); color: var(--text); }
.cta-banner .btn-primary:hover { background: var(--accent); color: var(--text); }

/* ─────────────── Subpage ─────────────── */
.subpage-hero {
    padding: clamp(3rem, 7vw, 6rem) var(--gutter) clamp(2rem, 4vw, 3rem);
    text-align: center;
}
.subpage-hero-inner { max-width: 900px; margin: 0 auto; }
.subpage-hero h1 {
    font-family: var(--font-display);
    font-weight: 400;
    font-size: clamp(2.4rem, 5vw, 3.8rem);
    line-height: 1.05;
    letter-spacing: -0.018em;
    margin: 0 auto 1rem;
    max-width: 18ch;
}
.subpage-hero h1 em { font-style: italic; color: var(--accent-dark); }
.subpage-hero .intro {
    color: var(--text-muted);
    font-size: 1.15rem;
    line-height: 1.6;
    max-width: 56ch;
    margin: 0 auto;
}
.subpage-hero img.hero-image {
    border-radius: 6px;
    margin: 3rem auto 0;
    max-width: 1100px; width: 100%;
    aspect-ratio: 21 / 9;
    object-fit: cover;
    box-shadow: var(--shadow-lg);
}
.subpage-body {
    max-width: 720px;
    margin: 0 auto;
    padding: clamp(2.5rem, 5vw, 4rem) var(--gutter) clamp(2rem, 4vw, 3rem);
    font-size: 1.05rem;
    color: var(--text);
    line-height: 1.85;
}
.subpage-body > *:first-child { margin-top: 0; }
.subpage-body p { margin: 1.2em 0; }
.subpage-body h2 {
    font-family: var(--font-display);
    font-weight: 500;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    color: var(--text);
    letter-spacing: -0.005em;
    margin: 2.4em 0 0.6em;
}
.subpage-body h3 {
    font-family: var(--font-display);
    font-weight: 500;
    font-size: 1.3rem;
    color: var(--text);
    margin: 1.6em 0 0.4em;
}
.subpage-body ul, .subpage-body ol { padding-left: 1.5em; margin: 1em 0; }
.subpage-body li { margin: 0.5em 0; }
.subpage-body strong { color: var(--accent-dark); font-weight: 500; }
.subpage-body a { color: var(--accent-dark); text-decoration: underline; text-underline-offset: 4px; text-decoration-color: var(--accent); }
.subpage-body a:hover { color: var(--text); }

/* ─────────────── Pricing table (subpage) ─────────────── */
.pricing-table-wrap {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 var(--gutter) clamp(3rem, 6vw, 5rem);
}
.pricing-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}
.pricing-table tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.2s;
}
.pricing-table tr:last-child { border-bottom: 0; }
.pricing-table tr:hover { background: var(--surface-2); }
.pricing-table td {
    padding: 1.1em 1.4em;
    font-size: 1rem;
    color: var(--text);
    vertical-align: middle;
}
.pricing-table td:nth-child(1) {
    font-family: var(--font-display);
    font-weight: 500;
    font-size: 1.1rem;
}
.pricing-table td:nth-child(2) {
    color: var(--text-muted);
    font-size: 0.92rem;
    text-align: center;
    white-space: nowrap;
}
.pricing-table td:nth-child(3) {
    color: var(--accent-dark);
    font-weight: 500;
    text-align: right;
    white-space: nowrap;
}

/* ─────────────── Booking form ─────────────── */
.booking-form-wrap {
    max-width: 720px;
    margin: 0 auto;
    padding: 0 var(--gutter) clamp(4rem, 8vw, 6rem);
}
.booking-form {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 2.4rem 2.4rem 2rem;
    box-shadow: var(--shadow-sm);
}
.booking-form h2 {
    font-family: var(--font-display);
    font-weight: 500;
    font-size: 1.6rem;
    color: var(--text);
    margin: 0 0 1.8em;
    letter-spacing: -0.005em;
    text-align: center;
}
.booking-form .bf-honeypot {
    position: absolute; left: -9999px;
    width: 1px; height: 1px; overflow: hidden;
}
.booking-form .bf-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
.booking-form label {
    display: block;
    font-size: 0.78rem;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    font-weight: 500;
    margin-bottom: 1.1em;
}
.booking-form input,
.booking-form select,
.booking-form textarea {
    display: block;
    width: 100%;
    margin-top: 0.4em;
    padding: 0.75em 0.9em;
    background: var(--bg);
    border: 1px solid var(--border-bright);
    border-radius: 6px;
    color: var(--text);
    font-family: var(--font-body);
    font-size: 1rem;
    line-height: 1.5;
    text-transform: none;
    letter-spacing: 0;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.booking-form input:focus,
.booking-form select:focus,
.booking-form textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-soft);
}
.booking-form .bf-actions {
    display: flex;
    align-items: center;
    gap: 1.2em;
    margin-top: 0.6em;
    flex-wrap: wrap;
}
.booking-form .bf-status {
    font-size: 0.92rem;
    color: var(--text-muted);
}
.booking-form .bf-status.success { color: #16A34A; }
.booking-form .bf-status.error   { color: #DC2626; }

@media (max-width: 640px) {
    .booking-form { padding: 1.8rem 1.5rem; }
    .booking-form .bf-row { grid-template-columns: 1fr; }
}

/* ─────────────── Embed (maps) ─────────────── */
.embed-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid var(--border);
    background: var(--surface-2);
    margin: 1.5em 0;
}
.embed-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }

/* ─────────────── Footer ─────────────── */
.site-footer {
    background: var(--text);
    color: rgba(250, 247, 244, 0.7);
    padding: clamp(3rem, 6vw, 5rem) var(--gutter) 2rem;
    font-size: 0.95rem;
}
.site-footer-inner {
    max-width: var(--max-w); margin: 0 auto;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: clamp(2rem, 5vw, 4rem);
    margin-bottom: 3rem;
}
.site-footer .brand {
    font-family: var(--font-display);
    font-weight: 400;
    font-size: 1.5rem;
    color: var(--bg);
    margin-bottom: 1rem;
    display: inline-block;
    letter-spacing: -0.005em;
}
.site-footer p { margin: 0; max-width: 36ch; line-height: 1.7; }
.site-footer h4 {
    color: var(--bg);
    font-family: var(--font-body);
    font-weight: 500;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    margin: 0 0 1rem;
}
.site-footer ul { list-style: none; margin: 0; padding: 0; }
.site-footer li { margin: 0.5rem 0; }
.site-footer a { color: rgba(250, 247, 244, 0.7); transition: color 0.2s; }
.site-footer a:hover { color: var(--accent); }
.site-footer-bottom {
    border-top: 1px solid rgba(250, 247, 244, 0.12);
    padding-top: 1.5rem;
    text-align: center;
    color: rgba(250, 247, 244, 0.45);
    font-size: 0.82rem;
}

/* ─────────────── 404 ─────────────── */
.notfound {
    max-width: 600px; margin: 0 auto;
    padding: clamp(4rem, 10vw, 8rem) var(--gutter);
    text-align: center;
}
.notfound .code {
    font-family: var(--font-display);
    font-style: italic;
    font-weight: 300;
    font-size: clamp(6rem, 14vw, 10rem);
    line-height: 1;
    color: var(--accent);
    margin-bottom: 1rem;
    letter-spacing: -0.04em;
}
.notfound h1 {
    font-family: var(--font-display);
    font-weight: 400;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    margin: 0 0 1rem;
}
.notfound p { color: var(--text-muted); margin: 0 0 2rem; }

/* ─────────────── Mobile ─────────────── */
@media (max-width: 880px) {
    .site-header-inner { padding: 0.9rem var(--gutter); }
    .site-nav { gap: 1.2rem; }
    .site-nav a:not(.cta) { display: none; }
    .hero-inner { grid-template-columns: 1fr; gap: 2.5rem; }
    .hero-visual { aspect-ratio: 4 / 3; max-height: 400px; }
    .about-inner { grid-template-columns: 1fr; gap: 2rem; }
    .about-image { max-height: 480px; aspect-ratio: 4 / 5; }
    .gallery-grid { grid-template-columns: 1fr 1fr; }
    .gallery-item, .gallery-item:nth-child(3n+2), .gallery-item:nth-child(5n+3) { aspect-ratio: 3 / 4; }
    .testimonials-grid { grid-template-columns: 1fr; }
    .site-footer-inner { grid-template-columns: 1fr; gap: 2rem; }
}

@media (max-width: 480px) {
    .gallery-grid { grid-template-columns: 1fr; }
}
```

- [ ] **Step 2: Manual visual verification (after install)**

Will be verified end-to-end after Task 16 (install). For now just confirm file exists:

```bash
wc -l "C:/xampp/htdocs/engine/template-hair-salon/style.css"
```

Expected: ~580 lines.

---

### Task 11: animate.js — scroll reveals

**Files:**
- Create: `template-hair-salon/animate.js`

- [ ] **Step 1: Write JS**

```javascript
// Studio Fryzur Aneta Proć — scroll reveals + booking form submit
(function() {
    'use strict';

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.reveal').forEach(function(el) { observer.observe(el); });
        });
    } else {
        // Fallback: show everything
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.reveal').forEach(function(el) { el.classList.add('is-visible'); });
        });
    }

    // Booking form submit (also handles plain contact form via .contact-form class)
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (!form.classList || (!form.classList.contains('booking-form') && !form.classList.contains('contact-form'))) return;
        e.preventDefault();
        var status = form.querySelector('[data-bf-status]') || form.querySelector('[data-cf-status]');
        if (status) { status.textContent = 'Wysyłanie...'; status.className = (status.classList.contains('bf-status') ? 'bf-status' : 'cf-status'); }
        var fd = new FormData(form);
        fetch(form.action, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var base = (status && status.classList.contains('bf-status')) ? 'bf-status' : 'cf-status';
                if (data && data.ok) {
                    if (status) { status.textContent = data.message || 'Wysłane'; status.className = base + ' success'; }
                    form.reset();
                } else {
                    if (status) { status.textContent = (data && data.error) || 'Błąd'; status.className = base + ' error'; }
                }
            })
            .catch(function() {
                var base = (status && status.classList.contains('bf-status')) ? 'bf-status' : 'cf-status';
                if (status) { status.textContent = 'Błąd sieci'; status.className = base + ' error'; }
            });
    });
})();
```

- [ ] **Step 2: Syntax check**

```bash
node --check "C:/xampp/htdocs/engine/template-hair-salon/animate.js"
```

Expected: no output (means clean parse).

---

## Phase 4: PHP entry files (Tasks 12-15)

### Task 12: index.php + page.php + .htaccess

**Files:**
- Create: `template-hair-salon/index.php`
- Create: `template-hair-salon/page.php`
- Create: `template-hair-salon/.htaccess`

- [ ] **Step 1: Write `template-hair-salon/index.php`**

```php
<?php
declare(strict_types=1);
require_once __DIR__ . '/admin/lib/Engine.php';
$engine = new Engine(__DIR__ . '/admin/data');

$page = $engine->loadPage('home');
if (!$page) {
    http_response_code(500);
    echo 'Brak strony głównej. Skontaktuj się z administratorem.';
    exit;
}
$meta = $engine->getPageMeta('home');
require __DIR__ . '/templates/homepage.php';
```

- [ ] **Step 2: Write `template-hair-salon/page.php`**

```php
<?php
declare(strict_types=1);
require_once __DIR__ . '/admin/lib/Engine.php';
$engine = new Engine(__DIR__ . '/admin/data');

$slug = (string)($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug) || $slug === 'home') {
    http_response_code(404);
    require __DIR__ . '/templates/404.php';
    exit;
}
$meta = $engine->getPageMeta($slug);
if (!$meta) {
    http_response_code(404);
    require __DIR__ . '/templates/404.php';
    exit;
}
$page = $engine->loadPage($slug) ?: [];
$template = (string)($meta['template'] ?? '');
$tplFile = __DIR__ . '/templates/' . $template . '.php';
if (!file_exists($tplFile)) {
    http_response_code(500);
    echo 'Template file missing: ' . htmlspecialchars($template, ENT_QUOTES, 'UTF-8');
    exit;
}
require $tplFile;
```

- [ ] **Step 3: Write `template-hair-salon/.htaccess`**

```apache
# Public site rewrites
RewriteEngine On

RewriteCond %{REQUEST_FILENAME} -f [OR]
RewriteCond %{REQUEST_FILENAME} -d
RewriteRule ^ - [L]

RewriteRule ^(admin|uploads)(/.*)?$ - [L]

RewriteRule ^sitemap\.xml$ sitemap.php [L]
RewriteRule ^robots\.txt$ robots.php [L]

RewriteRule ^([a-z0-9-]+)/?$ page.php?slug=$1 [L,QSA]
```

- [ ] **Step 4: PHP syntax check all three files**

```bash
php -l "C:/xampp/htdocs/engine/template-hair-salon/index.php"
php -l "C:/xampp/htdocs/engine/template-hair-salon/page.php"
```

Expected: `No syntax errors detected` for each.

---

### Task 13: templates/homepage.php

**Files:**
- Create: `template-hair-salon/templates/homepage.php`

- [ ] **Step 1: Write the full homepage template**

```php
<?php
// templates/homepage.php — Studio Fryzur Aneta Proć
$siteName  = $engine->getSiteName();
$navPages  = $engine->navPages();
$home      = url('/') === '' ? '/' : url('/');
$metaTitle = trim((string)($page['meta_title'] ?? '')) ?: $siteName;
$metaDesc  = trim((string)($page['meta_description'] ?? '')) ?: (string)($page['hero_subtitle'] ?? '');

function emph(string $s): string {
    $escaped = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    return preg_replace('/_(.+?)_/u', '<em>$1</em>', $escaped);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
    <?php engine_render_head($engine, $metaTitle, $metaDesc, (string)($page['hero_image'] ?? '')); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(url('/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="site-header-inner">
        <a href="<?= htmlspecialchars($home) ?>" class="site-brand">
            <img src="<?= htmlspecialchars(url('/uploads/sf-logo.webp')) ?>" alt="" class="logo">
            <span class="site-brand-text">
                Aneta Proć
                <small>Studio Fryzur</small>
            </span>
        </a>
        <nav class="site-nav">
            <?php foreach ($navPages as $p): ?>
                <a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label'] ?? '') ?></a>
            <?php endforeach; ?>
            <?php if (!empty($page['cta_url']) && !empty($page['cta_text'])): ?>
                <a href="<?= htmlspecialchars(url($page['cta_url'])) ?>" class="cta"><?= htmlspecialchars($page['cta_text']) ?></a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero-inner">
        <div class="hero-text">
            <?php if (!empty($page['hero_eyebrow'])): ?>
                <span class="hero-eyebrow"><?= htmlspecialchars($page['hero_eyebrow']) ?></span>
            <?php endif; ?>
            <h1><?= emph((string)($page['hero_headline'] ?? '')) ?></h1>
            <?php if (!empty($page['hero_subtitle'])): ?>
                <p class="subtitle"><?= htmlspecialchars($page['hero_subtitle']) ?></p>
            <?php endif; ?>
            <?php if (!empty($page['cta_text']) && !empty($page['cta_url'])): ?>
                <div class="hero-cta-row">
                    <a href="<?= htmlspecialchars(url($page['cta_url'])) ?>" class="btn btn-primary">
                        <?= htmlspecialchars($page['cta_text']) ?>
                        <span class="arrow" aria-hidden="true">→</span>
                    </a>
                    <?php if ($navPages): $first = $navPages[0]; ?>
                        <a href="<?= htmlspecialchars(url('/' . $first['slug'])) ?>" class="btn btn-ghost"><?= htmlspecialchars($first['label']) ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="hero-visual">
            <?php if (!empty($page['hero_image'])): ?>
                <img src="<?= htmlspecialchars(url($page['hero_image'])) ?>" alt="<?= htmlspecialchars((string)($page['hero_image_alt'] ?? '')) ?>">
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($page['about_body'])): ?>
<section class="about">
    <div class="about-inner">
        <div class="reveal">
            <?php if (!empty($page['about_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['about_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['about_heading'] ?? '')) ?></h2>
            <div class="about-body"><?= $page['about_body'] ?></div>
        </div>
        <div class="about-image reveal reveal-delay-2">
            <?php if (!empty($page['about_image'])): ?>
                <img src="<?= htmlspecialchars(url($page['about_image'])) ?>" alt="<?= htmlspecialchars((string)($page['about_image_alt'] ?? '')) ?>">
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['services']) && is_array($page['services'])): ?>
<section class="services">
    <div class="services-inner">
        <header class="services-header reveal">
            <?php if (!empty($page['services_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['services_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['services_heading'] ?? '')) ?></h2>
            <?php if (!empty($page['services_intro'])): ?>
                <p><?= htmlspecialchars($page['services_intro']) ?></p>
            <?php endif; ?>
        </header>
        <div class="services-grid">
            <?php foreach ($page['services'] as $i => $svc): ?>
                <article class="service reveal reveal-delay-<?= ($i % 4) + 1 ?>">
                    <div class="service-icon"><?= htmlspecialchars($svc['icon_letter'] ?? mb_substr($svc['name'] ?? '?', 0, 1)) ?></div>
                    <h3><?= htmlspecialchars($svc['name'] ?? '') ?></h3>
                    <p><?= htmlspecialchars($svc['description'] ?? '') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['gallery']) && is_array($page['gallery'])): ?>
<section class="gallery">
    <div class="gallery-inner">
        <header class="gallery-header reveal">
            <?php if (!empty($page['gallery_eyebrow'])): ?>
                <p class="section-eyebrow"><?= htmlspecialchars($page['gallery_eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="section-heading"><?= emph((string)($page['gallery_heading'] ?? '')) ?></h2>
            <?php if (!empty($page['gallery_intro'])): ?>
                <p><?= htmlspecialchars($page['gallery_intro']) ?></p>
            <?php endif; ?>
        </header>
        <div class="gallery-grid">
            <?php foreach ($page['gallery'] as $i => $item): ?>
                <figure class="gallery-item reveal reveal-delay-<?= ($i % 6) + 1 ?>">
                    <?php if (!empty($item['image'])): ?>
                        <img src="<?= htmlspecialchars(url($item['image'])) ?>" alt="<?= htmlspecialchars((string)($item['caption'] ?? '')) ?>" loading="lazy">
                    <?php endif; ?>
                    <?php if (!empty($item['caption'])): ?>
                        <figcaption class="caption"><?= htmlspecialchars($item['caption']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['testimonials']) && is_array($page['testimonials'])): ?>
<section class="testimonials">
    <div class="testimonials-inner">
        <header class="testimonials-header reveal">
            <h2 class="section-heading"><?= emph((string)($page['testimonials_heading'] ?? '')) ?></h2>
        </header>
        <div class="testimonials-grid">
            <?php foreach ($page['testimonials'] as $i => $t): ?>
                <article class="testimonial reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                    <p class="testimonial-quote"><?= htmlspecialchars($t['quote'] ?? '') ?></p>
                    <p class="testimonial-author"><?= htmlspecialchars($t['author'] ?? '') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($page['cta_banner_heading'])): ?>
<section class="cta-banner">
    <div class="cta-banner-inner reveal">
        <h2><?= htmlspecialchars($page['cta_banner_heading']) ?></h2>
        <?php if (!empty($page['cta_banner_text'])): ?>
            <p><?= htmlspecialchars($page['cta_banner_text']) ?></p>
        <?php endif; ?>
        <?php if (!empty($page['cta_banner_btn']) && !empty($page['cta_banner_url'])): ?>
            <a href="<?= htmlspecialchars(url($page['cta_banner_url'])) ?>" class="btn btn-primary">
                <?= htmlspecialchars($page['cta_banner_btn']) ?>
                <span class="arrow" aria-hidden="true">→</span>
            </a>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<footer class="site-footer">
    <div class="site-footer-inner">
        <div>
            <div class="brand"><?= htmlspecialchars($siteName) ?></div>
            <p>Profesjonalny salon fryzjerski w sercu Gdyni. Strzyżenia, koloryzacja, regeneracja Olaplex, upięcia ślubne. Wella · L'Oréal Professionnel · Olaplex.</p>
        </div>
        <div>
            <h4>Strony</h4>
            <ul>
                <li><a href="<?= htmlspecialchars($home) ?>">Strona główna</a></li>
                <?php foreach ($navPages as $p): ?>
                    <li><a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4>Kontakt</h4>
            <ul>
                <li>ul. Świętojańska 45/3</li>
                <li>81-393 Gdynia</li>
                <li><a href="tel:+48600100200">+48 600 100 200</a></li>
                <li><a href="mailto:kontakt@studioaneta.pl">kontakt@studioaneta.pl</a></li>
            </ul>
        </div>
    </div>
    <div class="site-footer-bottom">
        © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. Wszystkie prawa zastrzeżone.
    </div>
</footer>

<script src="<?= htmlspecialchars(url('/animate.js')) ?>" defer></script>
</body>
</html>
```

- [ ] **Step 2: PHP syntax check**

```bash
php -l "C:/xampp/htdocs/engine/template-hair-salon/templates/homepage.php"
```

Expected: `No syntax errors detected`.

---

### Task 14: templates/subpage.php (with pricing table + booking form)

**Files:**
- Create: `template-hair-salon/templates/subpage.php`

- [ ] **Step 1: Write the subpage template**

```php
<?php
// templates/subpage.php — universal salon subpage with optional pricing table + booking form
$siteName  = $engine->getSiteName();
$navPages  = $engine->navPages();
$pageTitle = (string)($page['title'] ?? ($meta['label'] ?? ''));
$home      = url('/') === '' ? '/' : url('/');
$metaTitle = trim((string)($page['meta_title'] ?? '')) ?: ($pageTitle . ' · ' . $siteName);
$metaDesc  = trim((string)($page['meta_description'] ?? '')) ?: (string)($page['intro'] ?? '');
$pricing   = isset($page['pricing']) && is_array($page['pricing']) ? $page['pricing'] : [];
$showBooking = mb_strtolower(trim((string)($page['show_booking_form'] ?? ''))) === 'tak';
$embedUrl  = trim((string)($page['embed_url'] ?? ''));

function sf_emph(string $s): string {
    $escaped = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    return preg_replace('/_(.+?)_/u', '<em>$1</em>', $escaped);
}

function sf_embed_html(string $url): string {
    if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([\w-]{11})#', $url, $m)) {
        return '<div class="embed-frame"><iframe src="https://www.youtube.com/embed/' . $m[1] . '" allowfullscreen frameborder="0"></iframe></div>';
    }
    if (preg_match('#vimeo\.com/(?:video/)?(\d+)#', $url, $m)) {
        return '<div class="embed-frame"><iframe src="https://player.vimeo.com/video/' . $m[1] . '" allowfullscreen frameborder="0"></iframe></div>';
    }
    if (preg_match('#google\.[a-z.]+/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl#i', $url)) {
        return '<div class="embed-frame"><iframe src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" allowfullscreen frameborder="0"></iframe></div>';
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
    <?php engine_render_head($engine, $metaTitle, $metaDesc, (string)($page['hero_image'] ?? '')); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(url('/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="site-header-inner">
        <a href="<?= htmlspecialchars($home) ?>" class="site-brand">
            <img src="<?= htmlspecialchars(url('/uploads/sf-logo.webp')) ?>" alt="" class="logo">
            <span class="site-brand-text">
                Aneta Proć
                <small>Studio Fryzur</small>
            </span>
        </a>
        <nav class="site-nav">
            <?php foreach ($navPages as $p): ?>
                <a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label'] ?? '') ?></a>
            <?php endforeach; ?>
            <a href="<?= htmlspecialchars(url('/rezerwacja')) ?>" class="cta">Zarezerwuj wizytę</a>
        </nav>
    </div>
</header>

<section class="subpage-hero">
    <div class="subpage-hero-inner">
        <p class="section-eyebrow"><?= htmlspecialchars($meta['label'] ?? 'Podstrona') ?></p>
        <h1><?= sf_emph($pageTitle) ?></h1>
        <?php if (!empty($page['intro'])): ?>
            <p class="intro"><?= htmlspecialchars($page['intro']) ?></p>
        <?php endif; ?>
        <?php if (!empty($page['hero_image'])): ?>
            <img class="hero-image reveal" src="<?= htmlspecialchars(url($page['hero_image'])) ?>" alt="<?= htmlspecialchars((string)($page['hero_image_alt'] ?? '')) ?>">
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($page['body'])): ?>
    <section class="subpage-body reveal"><?= $page['body'] ?></section>
<?php endif; ?>

<?php if ($pricing): ?>
<section class="pricing-table-wrap reveal">
    <table class="pricing-table">
        <tbody>
        <?php foreach ($pricing as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['duration'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['price'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php endif; ?>

<?php if ($embedUrl !== ''):
    $embed = sf_embed_html($embedUrl);
    if ($embed): ?>
    <section class="subpage-body reveal" style="margin-top:0;padding-top:0;">
        <?= $embed ?>
    </section>
<?php endif; endif; ?>

<?php if ($showBooking): ?>
<section class="booking-form-wrap reveal">
    <form class="booking-form" method="post" action="<?= htmlspecialchars(url('/admin/api/submit-message')) ?>">
        <input type="hidden" name="_page" value="<?= htmlspecialchars($meta['slug'] ?? '') ?>">
        <input type="hidden" name="_t" value="<?= time() ?>">
        <div class="bf-honeypot" aria-hidden="true"><label>Leave empty<input type="text" name="_hp" tabindex="-1" autocomplete="off"></label></div>

        <h2>Rezerwacja online</h2>

        <div class="bf-row">
            <label>Imię i nazwisko *<input type="text" name="name" required></label>
            <label>Telefon *<input type="tel" name="phone" required></label>
        </div>
        <label>E-mail<input type="email" name="email"></label>

        <label>Usługa
            <select name="service">
                <option value="">— wybierz usługę —</option>
                <option value="Strzyżenie damskie">Strzyżenie damskie</option>
                <option value="Strzyżenie męskie">Strzyżenie męskie</option>
                <option value="Koloryzacja jednolita">Koloryzacja jednolita</option>
                <option value="Refleksy / pasemka">Refleksy / pasemka</option>
                <option value="Balayage / ombre">Balayage / ombre</option>
                <option value="Regeneracja Olaplex">Regeneracja Olaplex</option>
                <option value="Upięcie ślubne">Upięcie ślubne</option>
                <option value="Inna — opisz w wiadomości">Inna — opisz w wiadomości</option>
            </select>
        </label>

        <label>Preferowany termin<input type="date" name="preferred_date"></label>

        <label>Dodatkowe informacje<textarea name="message" rows="4" placeholder="Długość włosów, oczekiwany efekt, alergie, godzina dnia, itp."></textarea></label>

        <div class="bf-actions">
            <button type="submit" class="btn btn-primary">Wyślij rezerwację<span class="arrow" aria-hidden="true">→</span></button>
            <span class="bf-status" data-bf-status></span>
        </div>
    </form>
</section>
<?php endif; ?>

<footer class="site-footer">
    <div class="site-footer-inner">
        <div>
            <div class="brand"><?= htmlspecialchars($siteName) ?></div>
            <p>Profesjonalny salon fryzjerski w sercu Gdyni. Wella · L'Oréal Professionnel · Olaplex.</p>
        </div>
        <div>
            <h4>Strony</h4>
            <ul>
                <li><a href="<?= htmlspecialchars($home) ?>">Strona główna</a></li>
                <?php foreach ($navPages as $p): ?>
                    <li><a href="<?= htmlspecialchars(url('/' . $p['slug'])) ?>"><?= htmlspecialchars($p['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4>Kontakt</h4>
            <ul>
                <li>ul. Świętojańska 45/3</li>
                <li>81-393 Gdynia</li>
                <li><a href="tel:+48600100200">+48 600 100 200</a></li>
                <li><a href="mailto:kontakt@studioaneta.pl">kontakt@studioaneta.pl</a></li>
            </ul>
        </div>
    </div>
    <div class="site-footer-bottom">
        © <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. Wszystkie prawa zastrzeżone.
    </div>
</footer>

<script src="<?= htmlspecialchars(url('/animate.js')) ?>" defer></script>
</body>
</html>
```

- [ ] **Step 2: PHP syntax check**

```bash
php -l "C:/xampp/htdocs/engine/template-hair-salon/templates/subpage.php"
```

Expected: `No syntax errors detected`.

---

### Task 15: templates/404.php

**Files:**
- Create: `template-hair-salon/templates/404.php`

- [ ] **Step 1: Write the 404 template**

```php
<?php
$siteName = $engine->getSiteName();
$home = url('/') === '' ? '/' : url('/');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 · <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></title>
    <?php engine_render_head($engine, '404 · ' . $siteName, ''); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="<?= htmlspecialchars(url('/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="site-header-inner">
        <a href="<?= htmlspecialchars($home) ?>" class="site-brand">
            <img src="<?= htmlspecialchars(url('/uploads/sf-logo.webp')) ?>" alt="" class="logo">
            <span class="site-brand-text">
                Aneta Proć
                <small>Studio Fryzur</small>
            </span>
        </a>
        <nav class="site-nav">
            <a href="<?= htmlspecialchars($home) ?>" class="cta">Strona główna</a>
        </nav>
    </div>
</header>
<main class="notfound">
    <div class="code">404</div>
    <h1>Strona nie znaleziona</h1>
    <p>Strona, której szukasz, nie istnieje albo została przeniesiona.</p>
    <a href="<?= htmlspecialchars($home) ?>" class="btn btn-primary">
        Wróć na stronę główną
        <span class="arrow" aria-hidden="true">→</span>
    </a>
</main>
</body>
</html>
```

- [ ] **Step 2: PHP syntax check**

```bash
php -l "C:/xampp/htdocs/engine/template-hair-salon/templates/404.php"
```

Expected: `No syntax errors detected`.

---

## Phase 5: Server-side booking form support (Task 16)

### Task 16: Extend submit-message.php for booking-specific fields

The booking form submits `service` and `preferred_date` in addition to the standard fields. The current `submit-message.php` only saves `name/email/phone/message`. We extend it to also persist these two fields if present.

**Files:**
- Modify: `admin/api/submit-message.php`

- [ ] **Step 1: Read current implementation**

```bash
cat "C:/xampp/htdocs/engine/admin/api/submit-message.php"
```

Look for the block that builds the message data — currently:
```php
$ok = storage_message_save([
    'page' => $pageSlug,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'ip' => ...
    'user_agent' => ...
]);
```

- [ ] **Step 2: Replace the validation + save block**

Find this section in `admin/api/submit-message.php`:

```php
$name    = trim((string)($_POST['name']    ?? ''));
$email   = trim((string)($_POST['email']   ?? ''));
$phone   = trim((string)($_POST['phone']   ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['error' => t('form.field_required')]);
    exit;
}
```

Replace with (relax `message` requirement so booking form without filled-in message still goes through; require `name` and either `phone` or `message`):

```php
$name           = trim((string)($_POST['name']           ?? ''));
$email          = trim((string)($_POST['email']          ?? ''));
$phone          = trim((string)($_POST['phone']          ?? ''));
$message        = trim((string)($_POST['message']        ?? ''));
$service        = trim((string)($_POST['service']        ?? ''));
$preferredDate  = trim((string)($_POST['preferred_date'] ?? ''));

if ($name === '' || ($message === '' && $phone === '')) {
    http_response_code(400);
    echo json_encode(['error' => t('form.field_required')]);
    exit;
}

// Validate preferred_date if provided (YYYY-MM-DD only)
if ($preferredDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $preferredDate)) {
    $preferredDate = '';
}
```

Then find the `storage_message_save` call and add the new fields:

```php
$ok = storage_message_save([
    'page' => $pageSlug,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'user_agent' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300),
]);
```

Replace with:

```php
$messageData = [
    'page' => $pageSlug,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'user_agent' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300),
];
if ($service !== '')       $messageData['service']        = mb_substr($service, 0, 200);
if ($preferredDate !== '') $messageData['preferred_date'] = $preferredDate;

$ok = storage_message_save($messageData);
```

- [ ] **Step 3: PHP syntax check**

```bash
php -l "C:/xampp/htdocs/engine/admin/api/submit-message.php"
```

Expected: `No syntax errors detected`.

- [ ] **Step 4: Update admin messages display to render new fields**

Modify `admin/assets/panel.js` — find the messages page rendering. Locate the part that builds `hdr`:

```js
var hdr = '<div class="msg-meta">'
    + '<strong>' + escapeHtml(m.name) + '</strong>'
    + (m.email ? ' · <a href="mailto:' + encodeURIComponent(m.email) + '">' + escapeHtml(m.email) + '</a>' : '')
    + (m.phone ? ' · <a href="tel:' + encodeURIComponent(m.phone) + '">' + escapeHtml(m.phone) + '</a>' : '')
    + ' · <span class="msg-when">' + escapeHtml(when) + '</span>'
    + (m.read ? '' : ' · <span class="msg-unread">' + tjs('messages.unread_badge') + '</span>')
    + '</div>';
```

Add right after `var body =` line, BEFORE the actions block, a small block showing service + preferred_date when present:

```js
var booking = '';
if (m.service || m.preferred_date) {
    booking = '<div class="msg-booking">';
    if (m.service)        booking += '<strong>Usługa:</strong> ' + escapeHtml(m.service);
    if (m.service && m.preferred_date) booking += ' · ';
    if (m.preferred_date) booking += '<strong>Preferowany termin:</strong> ' + escapeHtml(m.preferred_date);
    booking += '</div>';
}
```

Then change the article HTML to include `booking` in between `hdr` and `body`:

```js
return '<article class="message-card' + (m.read ? '' : ' unread') + '">' + hdr + booking + body + actions + '</article>';
```

- [ ] **Step 5: Update `admin/api/messages.php` to also return service + preferred_date**

Find the `array_map` block in `admin/api/messages.php`:

```php
$messages = array_map(function($m) {
    return [
        'id'      => $m['_id'] ?? '',
        'ts'      => (int)($m['ts'] ?? 0),
        'read'    => !empty($m['read']),
        'page'    => (string)($m['page'] ?? ''),
        'name'    => (string)($m['name'] ?? ''),
        'email'   => (string)($m['email'] ?? ''),
        'phone'   => (string)($m['phone'] ?? ''),
        'message' => (string)($m['message'] ?? ''),
    ];
}, storage_messages_list());
```

Replace with:

```php
$messages = array_map(function($m) {
    return [
        'id'             => $m['_id'] ?? '',
        'ts'             => (int)($m['ts'] ?? 0),
        'read'           => !empty($m['read']),
        'page'           => (string)($m['page'] ?? ''),
        'name'           => (string)($m['name'] ?? ''),
        'email'          => (string)($m['email'] ?? ''),
        'phone'          => (string)($m['phone'] ?? ''),
        'message'        => (string)($m['message'] ?? ''),
        'service'        => (string)($m['service'] ?? ''),
        'preferred_date' => (string)($m['preferred_date'] ?? ''),
    ];
}, storage_messages_list());
```

- [ ] **Step 6: Add CSS for `.msg-booking` in `admin/assets/panel.css`**

Find `.message-card .msg-body` selector. Add this BEFORE it:

```css
.message-card .msg-booking {
    background: var(--color-primary-soft);
    color: var(--color-primary-dark);
    padding: 0.6em 0.9em;
    border-radius: var(--radius-sm);
    margin-bottom: 0.7em;
    font-size: 0.88rem;
}
.message-card .msg-booking strong { font-weight: 600; }
```

- [ ] **Step 7: Syntax check**

```bash
node --check "C:/xampp/htdocs/engine/admin/assets/panel.js"
php -l "C:/xampp/htdocs/engine/admin/api/messages.php"
```

Expected: clean parse + `No syntax errors detected`.

---

## Phase 6: Install (Task 17)

### Task 17: Install hair-salon template — copy files to root + admin/data/

This replaces the active ModuloHaus install with the salon template. The current ModuloHaus content already lives in `template-modular-homes/` so it's safe.

**Files:**
- Modify (overwrite): `index.php`, `page.php`, `style.css`, `animate.js`, `.htaccess`, `templates/homepage.php`, `templates/subpage.php`, `templates/404.php`
- Modify (overwrite): `admin/data/schema.json`, `admin/data/pages.json`, `admin/data/pages/home.json`, `admin/data/pages/kontakt.json`
- Create: `admin/data/pages/uslugi.json`, `admin/data/pages/cennik.json`, `admin/data/pages/rezerwacja.json`
- Delete: `admin/data/pages/o-nas.json`, `admin/data/pages/realizacje.json` (ModuloHaus-specific, no longer in pages.json)
- Delete: `admin/data/history/` (ModuloHaus history — irrelevant for new content)
- Delete: `admin/data/site.json` (ModuloHaus settings — start fresh)

- [ ] **Step 1: Copy template files to project root**

```bash
cd "C:/xampp/htdocs/engine"
cp template-hair-salon/index.php ./index.php
cp template-hair-salon/page.php ./page.php
cp template-hair-salon/style.css ./style.css
cp template-hair-salon/animate.js ./animate.js
cp template-hair-salon/.htaccess ./.htaccess
cp template-hair-salon/templates/homepage.php ./templates/homepage.php
cp template-hair-salon/templates/subpage.php ./templates/subpage.php
cp template-hair-salon/templates/404.php ./templates/404.php
```

- [ ] **Step 2: Copy data files to admin/data/**

```bash
cp template-hair-salon/data/schema.json ./admin/data/schema.json
cp template-hair-salon/data/pages.json ./admin/data/pages.json
```

- [ ] **Step 3: Remove old ModuloHaus page content**

```bash
rm -f admin/data/pages/o-nas.json
rm -f admin/data/pages/realizacje.json
rm -rf admin/data/history
rm -f admin/data/site.json
```

- [ ] **Step 4: Copy hair-salon page content**

```bash
cp template-hair-salon/data/pages/home.json       ./admin/data/pages/home.json
cp template-hair-salon/data/pages/uslugi.json     ./admin/data/pages/uslugi.json
cp template-hair-salon/data/pages/cennik.json     ./admin/data/pages/cennik.json
cp template-hair-salon/data/pages/rezerwacja.json ./admin/data/pages/rezerwacja.json
cp template-hair-salon/data/pages/kontakt.json    ./admin/data/pages/kontakt.json
```

- [ ] **Step 5: Verify final state**

```bash
ls -la admin/data/pages/
```

Expected exactly 5 files: `cennik.json`, `home.json`, `kontakt.json`, `rezerwacja.json`, `uslugi.json`.

```bash
cat admin/data/pages.json
```

Expected: 5 entries (home, uslugi, cennik, rezerwacja, kontakt).

---

## Phase 7: Smoke test (Task 18)

### Task 18: End-to-end manual smoke test

- [ ] **Step 1: Restart Apache** (XAMPP control panel → Stop / Start)

- [ ] **Step 2: Public site smoke**

Visit each URL and verify:
- `http://localhost/engine/` — homepage with hero + about + services + gallery + testimonials + CTA banner + footer. Hero text fades in. Scroll triggers reveal animations on subsequent sections.
- `http://localhost/engine/uslugi` — services subpage with hero image, intro, body content, no pricing table, no booking form
- `http://localhost/engine/cennik` — pricing subpage with body content + **pricing table** (10 rows). Hover row highlights.
- `http://localhost/engine/rezerwacja` — booking subpage with body content + **booking form** (name, phone, email, service select, preferred_date, message, send button). Form fields focus rings work.
- `http://localhost/engine/kontakt` — contact subpage with body content (address, phone, hours, instructions). No pricing, no form.

- [ ] **Step 3: Booking submission**

On `/rezerwacja`:
1. Fill name = "Test Klientka"
2. Phone = "+48 600 100 200"
3. Email = "test@example.com" (optional)
4. Service = "Strzyżenie damskie"
5. Preferred date = pick a date 2 weeks out
6. Message = "Włosy do ramion, koloryzacja 6 miesięcy temu"
7. Click "Wyślij rezerwację"
8. Expect green status: "Dziękujemy! Wiadomość została wysłana."
9. Form clears.

- [ ] **Step 4: Admin inbox check**

Visit `http://localhost/engine/admin/messages` (login first).

Expected:
- Sidebar shows badge with "1" unread on Wiadomości
- Page lists the test message
- The message card shows the booking strip: "Usługa: Strzyżenie damskie · Preferowany termin: YYYY-MM-DD"
- Mark read button works
- Delete button works (with confirm)

- [ ] **Step 5: Editor smoke**

Login → editor for home → verify all schema fields render correctly:
- hero_eyebrow, hero_headline, hero_subtitle, hero_image, cta_text, cta_url
- about_eyebrow, about_heading, about_body (richtext), about_image
- services_eyebrow/heading/intro + services list (4 items, edit-able)
- gallery_eyebrow/heading/intro + gallery list (6 items)
- testimonials_heading + testimonials list (3 items)
- cta_banner_heading/text/btn/url
- meta_title, meta_description

Edit hero_headline to "Test edycji". Save. Refresh `/`. Verify it shows the new headline.

Restore original via versions dialog ("Historia wersji" → "Przywróć" on most recent entry).

- [ ] **Step 6: Image library + alt text**

In editor, open an image field (e.g. about_image). Click "Z biblioteki" — should show all 8 sf-* images.

In any image field, fill the alt text input. Save. Verify on public site that `<img alt="...">` reflects the value (DevTools Inspect on the image).

- [ ] **Step 7: Done**

All 6 smoke checks pass = MVP done.

---

## Self-Review

**Spec coverage:**
- ✅ Salon name "Studio Fryzur Aneta Proć" — schema.site.name (Task 3)
- ✅ Light design — color tokens in style.css use warm cream + caramel (Task 10)
- ✅ Pages: home, uslugi, cennik, rezerwacja, kontakt — pages.json (Task 4) + content (Tasks 5-9)
- ✅ Smooth animations — `.reveal` + IntersectionObserver (Tasks 10, 11), hero pan, hover lifts on cards/galleries
- ✅ Booking form — Task 8 (rezerwacja content) + Task 14 (subpage rendering) + Task 16 (server)
- ✅ Pricing — Task 7 (cennik content) + Task 14 (subpage table rendering)
- ✅ 8 user images copied — Task 1
- ✅ Logo in header — Task 13/14 (`<img src="/uploads/sf-logo.webp">` in `.site-brand`)

**Placeholders:** Plan contains all literal strings, code, JSON, paths. No "TODO/TBD/similar to Task N". Each step has executable content.

**Type/identifier consistency:**
- `engine_render_head($engine, ...)` — used consistently across homepage.php, subpage.php, 404.php
- `url($path)` — used consistently for all hrefs/srcs
- Schema field names: `hero_headline`, `services`, `gallery`, etc. — match between schema.json (Task 3), content JSON (Tasks 5-9), and templates (Tasks 13-14)
- `show_booking_form` (lowercase, value "tak") — used in schema (Task 3), content (Task 8), template (Task 14)
- Booking form input names: `name, email, phone, service, preferred_date, message, _hp, _t, _page` — match between template (Task 14) and server (Task 16)
- CSS classes: `.booking-form`, `.bf-row`, `.bf-status`, `.bf-actions` — consistent

---

**Plan complete and saved to `docs/superpowers/plans/2026-05-07-hair-salon-template.md`.**

**Two execution options:**

**1. Subagent-Driven (recommended)** — I dispatch a fresh subagent per task, review between tasks, fast iteration.

**2. Inline Execution** — Execute tasks in this session, batch with checkpoints.

**Which approach?**
