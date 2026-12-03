# Ivoryhouse

Delivery Tracker Manufacturing is the operating desk Ivoryhouse uses in Dhaka for manufacturing work: customers, stock, money, and the people on the plant.

![Dashboard of Ivoryhouse](docs/screenshots/dashboard.svg)

Delivery Tracker Manufacturing is the manufacturing desk Ivoryhouse runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ivoryhouse
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `IVOR-0185`
- Three roles: owner, lead, and floor
- Sample rows that name Ivoryhouse and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 285 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ivoryhouse uses Delivery Tracker Manufacturing to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `IVOR-0185`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ivoryhouse only.

## Books

### Delivery Tracker Manufacturing

Table `b0185_record`.

- **Stop** (`stop_name`, string)
- **Route** (`route_code`, string)
- **Window start** (`window_start`, datetime)
- **Good quantity** (`qty_good`, int)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Delivery Tracker Manufacturing record 1 · Amina Akter Ivoryhouse · Ivoryhouse · 3555.00
- Delivery Tracker Manufacturing record 2 · Yusuf Ali Ivoryhouse · Ivoryhouse · 3579.00
- Delivery Tracker Manufacturing record 3 · Noor Akter Ivoryhouse · Ivoryhouse · 3603.00
- Delivery Tracker Manufacturing record 4 · Farid Ali Ivoryhouse · Ivoryhouse · 3627.00

### Accounts · Delivery Tracker Manufacturing

Table `b0185_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Delivery Tracker Manufacturing party 1 · Hana Akter Ivoryhouse · Ivoryhouse · 3566.00
- Delivery Tracker Manufacturing party 2 · Imran Ali Ivoryhouse · Ivoryhouse · 3590.00
- Delivery Tracker Manufacturing party 3 · Sadia Akter Ivoryhouse · Ivoryhouse · 3614.00
- Delivery Tracker Manufacturing party 4 · Rahim Ali Ivoryhouse · Ivoryhouse · 3638.00

### Money · Ivoryhouse

Table `b0185_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Delivery Tracker Manufacturing cash 1 · Lamia Akter Ivoryhouse · Ivoryhouse · 3577.00
- Delivery Tracker Manufacturing cash 2 · Kabir Ali Ivoryhouse · Ivoryhouse · 3601.00
- Delivery Tracker Manufacturing cash 3 · Nusrat Akter Ivoryhouse · Ivoryhouse · 3625.00
- Delivery Tracker Manufacturing cash 4 · Tariq Ali Ivoryhouse · Ivoryhouse · 3649.00

### Crew · Dhaka

Table `b0185_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Delivery Tracker Manufacturing crew 1 · Amina Akter Ivoryhouse · Ivoryhouse · 3588.00
- Delivery Tracker Manufacturing crew 2 · Yusuf Ali Ivoryhouse · Ivoryhouse · 3612.00
- Delivery Tracker Manufacturing crew 3 · Noor Akter Ivoryhouse · Ivoryhouse · 3636.00
- Delivery Tracker Manufacturing crew 4 · Farid Ali Ivoryhouse · Ivoryhouse · 3660.00

### Suppliers · Delivery Tracker Manufacturing

Table `b0185_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Delivery Tracker Manufacturing supply 1 · Hana Akter Ivoryhouse · Ivoryhouse · 3599.00
- Delivery Tracker Manufacturing supply 2 · Imran Ali Ivoryhouse · Ivoryhouse · 3623.00
- Delivery Tracker Manufacturing supply 3 · Sadia Akter Ivoryhouse · Ivoryhouse · 3647.00
- Delivery Tracker Manufacturing supply 4 · Rahim Ali Ivoryhouse · Ivoryhouse · 3671.00

### Diary · Ivoryhouse

Table `b0185_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Delivery Tracker Manufacturing diary 1 · Lamia Akter Ivoryhouse · Ivoryhouse · 3610.00
- Delivery Tracker Manufacturing diary 2 · Kabir Ali Ivoryhouse · Ivoryhouse · 3634.00
- Delivery Tracker Manufacturing diary 3 · Nusrat Akter Ivoryhouse · Ivoryhouse · 3658.00
- Delivery Tracker Manufacturing diary 4 · Tariq Ali Ivoryhouse · Ivoryhouse · 3682.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ivoryhouse Owner | admin@example.com | password | Every book, settings, and users |
| Amina Akter Ivoryhouse | manager@delivery-tracker-manufacturing.test | password | Money, crew, and suppliers |
| Yusuf Ali Ivoryhouse | staff@delivery-tracker-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Delivery Tracker Manufacturing**. The first sample already there is “Delivery Tracker Manufacturing record 1 · Amina Akter Ivoryhouse · Ivoryhouse”.
3. The lead checks **Money · Ivoryhouse** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Delivery Tracker Manufacturing**.
5. The day closes with a line on **Diary · Ivoryhouse**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ivoryhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ivoryhouse uses it for the desk assistant: draft a reply, summarize **Diary · Ivoryhouse**, or turn a manufacturing note into a customer message in the language of Bangladesh.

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

Ivoryhouse uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `IVOR-0185`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Delivery Tracker Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Delivery Tracker Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ivoryhouse in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

