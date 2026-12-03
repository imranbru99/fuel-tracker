# Fieldline

In Manila, Fieldline runs Fuel Tracker as the daily book of the fleet, from the first quote to the paid invoice.

![Dashboard of Fieldline](docs/screenshots/dashboard.svg)

Fuel Tracker is the transport desk Fieldline runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldline
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0458`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldline and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 558 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldline uses Fuel Tracker to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0458`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldline only.

## Books

### Fuel Tracker

Table `b0458_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Run note** (`run_note`, text)
- **Amount** (`money_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Fuel Tracker record 1 · Hana Kim Fieldline · Fieldline · 3942.00
- Fuel Tracker record 2 · Kenji Park Fieldline · Fieldline · 3966.00
- Fuel Tracker record 3 · Mei Kim Fieldline · Fieldline · 3990.00
- Fuel Tracker record 4 · Sora Park Fieldline · Fieldline · 4014.00

### Accounts · Fuel Tracker

Table `b0458_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Reference** (`reference_code`, string)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Fuel Tracker party 1 · Minh Kim Fieldline · Fieldline · 3953.00
- Fuel Tracker party 2 · Aya Park Fieldline · Fieldline · 3977.00
- Fuel Tracker party 3 · Wei Kim Fieldline · Fieldline · 4001.00
- Fuel Tracker party 4 · Haruto Park Fieldline · Fieldline · 4025.00

### Money · Fieldline

Table `b0458_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Fuel Tracker cash 1 · Linh Kim Fieldline · Fieldline · 3964.00
- Fuel Tracker cash 2 · Jiwoo Park Fieldline · Fieldline · 3988.00
- Fuel Tracker cash 3 · An Kim Fieldline · Fieldline · 4012.00
- Fuel Tracker cash 4 · Riku Park Fieldline · Fieldline · 4036.00

### Crew · Manila

Table `b0458_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Fuel Tracker crew 1 · Hana Kim Fieldline · Fieldline · 3975.00
- Fuel Tracker crew 2 · Kenji Park Fieldline · Fieldline · 3999.00
- Fuel Tracker crew 3 · Mei Kim Fieldline · Fieldline · 4023.00
- Fuel Tracker crew 4 · Sora Park Fieldline · Fieldline · 4047.00

### Suppliers · Fuel Tracker

Table `b0458_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Fuel Tracker supply 1 · Minh Kim Fieldline · Fieldline · 3986.00
- Fuel Tracker supply 2 · Aya Park Fieldline · Fieldline · 4010.00
- Fuel Tracker supply 3 · Wei Kim Fieldline · Fieldline · 4034.00
- Fuel Tracker supply 4 · Haruto Park Fieldline · Fieldline · 4058.00

### Diary · Fieldline

Table `b0458_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Fuel Tracker diary 1 · Linh Kim Fieldline · Fieldline · 3997.00
- Fuel Tracker diary 2 · Jiwoo Park Fieldline · Fieldline · 4021.00
- Fuel Tracker diary 3 · An Kim Fieldline · Fieldline · 4045.00
- Fuel Tracker diary 4 · Riku Park Fieldline · Fieldline · 4069.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldline Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Fieldline | manager@fuel-tracker.test | password | Money, crew, and suppliers |
| Kenji Park Fieldline | staff@fuel-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Fuel Tracker**. The first sample already there is “Fuel Tracker record 1 · Hana Kim Fieldline · Fieldline”.
3. The lead checks **Money · Fieldline** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Fuel Tracker**.
5. The day closes with a line on **Diary · Fieldline**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldline uses it for the desk assistant: draft a reply, summarize **Diary · Fieldline**, or turn a transport note into a customer message in the language of Philippines.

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

Fieldline uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `FIEL-0458`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Fuel Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Fuel Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldline in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

