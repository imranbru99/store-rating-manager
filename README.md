# Silverworks

Silverworks in Riyadh: For retail in Riyadh, Silverworks uses Store Rating Manager instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Silverworks](docs/screenshots/dashboard.svg)

Store Rating Manager is the retail desk Silverworks runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverworks
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0072`
- Three roles: owner, lead, and floor
- Sample rows that name Silverworks and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 172 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverworks uses Store Rating Manager to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0072`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverworks only.

## Books

### Store Rating Manager

Table `b0072_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Store Rating Manager record 1 · Omar Farouk · Silverworks · 1408.00
- Store Rating Manager record 2 · Layla Rahal · Silverworks · 1432.00
- Store Rating Manager record 3 · Hassan Farouk · Silverworks · 1456.00
- Store Rating Manager record 4 · Yara Rahal · Silverworks · 1480.00

### Accounts · Store Rating Manager

Table `b0072_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Amount** (`money_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Store Rating Manager party 1 · Karim Farouk · Silverworks · 1419.00
- Store Rating Manager party 2 · Hiba Rahal · Silverworks · 1443.00
- Store Rating Manager party 3 · Samir Farouk · Silverworks · 1467.00
- Store Rating Manager party 4 · Dina Rahal · Silverworks · 1491.00

### Money · Silverworks

Table `b0072_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Store Rating Manager cash 1 · Rashid Farouk · Silverworks · 1430.00
- Store Rating Manager cash 2 · Salma Rahal · Silverworks · 1454.00
- Store Rating Manager cash 3 · Farid Farouk · Silverworks · 1478.00
- Store Rating Manager cash 4 · Amira Rahal · Silverworks · 1502.00

### Crew · Riyadh

Table `b0072_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Store Rating Manager crew 1 · Omar Farouk Silverworks · Silverworks · 1441.00
- Store Rating Manager crew 2 · Layla Rahal Silverworks · Silverworks · 1465.00
- Store Rating Manager crew 3 · Hassan Farouk Silverworks · Silverworks · 1489.00
- Store Rating Manager crew 4 · Yara Rahal Silverworks · Silverworks · 1513.00

### Suppliers · Store Rating Manager

Table `b0072_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Store Rating Manager supply 1 · Karim Farouk Silverworks · Silverworks · 1452.00
- Store Rating Manager supply 2 · Hiba Rahal Silverworks · Silverworks · 1476.00
- Store Rating Manager supply 3 · Samir Farouk Silverworks · Silverworks · 1500.00
- Store Rating Manager supply 4 · Dina Rahal Silverworks · Silverworks · 1524.00

### Diary · Silverworks

Table `b0072_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Store Rating Manager diary 1 · Rashid Farouk Silverworks · Silverworks · 1463.00
- Store Rating Manager diary 2 · Salma Rahal Silverworks · Silverworks · 1487.00
- Store Rating Manager diary 3 · Farid Farouk Silverworks · Silverworks · 1511.00
- Store Rating Manager diary 4 · Amira Rahal Silverworks · Silverworks · 1535.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverworks Owner | admin@example.com | password | Every book, settings, and users |
| Omar Farouk Silverworks | manager@store-rating-manager.test | password | Money, crew, and suppliers |
| Layla Rahal Silverworks | staff@store-rating-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Store Rating Manager**. The first sample already there is “Store Rating Manager record 1 · Omar Farouk · Silverworks”.
3. The lead checks **Money · Silverworks** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Store Rating Manager**.
5. The day closes with a line on **Diary · Silverworks**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverworks uses it for the desk assistant: draft a reply, summarize **Diary · Silverworks**, or turn a retail note into a customer message in the language of Saudi Arabia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Silverworks uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `SILV-0072`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Store Rating Manager stay readable in the local script. A post, a knowledge article, or a record title from **Store Rating Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverworks in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

