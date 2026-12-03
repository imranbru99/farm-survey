# Driftpost

In Istanbul, Driftpost runs Farm Survey as the daily book of the farm, from the first quote to the paid invoice.

![Dashboard of Driftpost](docs/screenshots/dashboard.svg)

Farm Survey is the agriculture desk Driftpost runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftpost
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0530`
- Three roles: owner, lead, and floor
- Sample rows that name Driftpost and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 630 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftpost uses Farm Survey to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0530`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftpost only.

## Books

### Farm Survey

Table `b0530_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Field note** (`field_note`, text)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Farm Survey record 1 · Omar Saleh Driftpost · Driftpost · 510.00
- Farm Survey record 2 · Layla Mansour Driftpost · Driftpost · 534.00
- Farm Survey record 3 · Hassan Saleh Driftpost · Driftpost · 558.00
- Farm Survey record 4 · Yara Mansour Driftpost · Driftpost · 582.00

### Accounts · Farm Survey

Table `b0530_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Farm Survey party 1 · Karim Saleh Driftpost · Driftpost · 521.00
- Farm Survey party 2 · Hiba Mansour Driftpost · Driftpost · 545.00
- Farm Survey party 3 · Samir Saleh Driftpost · Driftpost · 569.00
- Farm Survey party 4 · Dina Mansour Driftpost · Driftpost · 593.00

### Money · Driftpost

Table `b0530_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Farm Survey cash 1 · Rashid Saleh Driftpost · Driftpost · 532.00
- Farm Survey cash 2 · Salma Mansour Driftpost · Driftpost · 556.00
- Farm Survey cash 3 · Farid Saleh Driftpost · Driftpost · 580.00
- Farm Survey cash 4 · Amira Mansour Driftpost · Driftpost · 604.00

### Crew · Istanbul

Table `b0530_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Farm Survey crew 1 · Omar Saleh Driftpost · Driftpost · 543.00
- Farm Survey crew 2 · Layla Mansour Driftpost · Driftpost · 567.00
- Farm Survey crew 3 · Hassan Saleh Driftpost · Driftpost · 591.00
- Farm Survey crew 4 · Yara Mansour Driftpost · Driftpost · 615.00

### Suppliers · Farm Survey

Table `b0530_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Farm Survey supply 1 · Karim Saleh Driftpost · Driftpost · 554.00
- Farm Survey supply 2 · Hiba Mansour Driftpost · Driftpost · 578.00
- Farm Survey supply 3 · Samir Saleh Driftpost · Driftpost · 602.00
- Farm Survey supply 4 · Dina Mansour Driftpost · Driftpost · 626.00

### Diary · Driftpost

Table `b0530_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Farm Survey diary 1 · Rashid Saleh Driftpost · Driftpost · 565.00
- Farm Survey diary 2 · Salma Mansour Driftpost · Driftpost · 589.00
- Farm Survey diary 3 · Farid Saleh Driftpost · Driftpost · 613.00
- Farm Survey diary 4 · Amira Mansour Driftpost · Driftpost · 637.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftpost Owner | admin@example.com | password | Every book, settings, and users |
| Omar Saleh Driftpost | manager@farm-survey.test | password | Money, crew, and suppliers |
| Layla Mansour Driftpost | staff@farm-survey.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Survey**. The first sample already there is “Farm Survey record 1 · Omar Saleh Driftpost · Driftpost”.
3. The lead checks **Money · Driftpost** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Farm Survey**.
5. The day closes with a line on **Diary · Driftpost**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftpost uses it for the desk assistant: draft a reply, summarize **Diary · Driftpost**, or turn a agriculture note into a customer message in the language of Turkey.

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

Driftpost uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `DRIF-0530`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Survey stay readable in the local script. A post, a knowledge article, or a record title from **Farm Survey** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftpost in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

