# Clearfield

In Nairobi, Clearfield runs Professional Contract Manager as the daily book of the office, from the first quote to the paid invoice.

![Dashboard of Clearfield](docs/screenshots/dashboard.svg)

Professional Contract Manager is the professional services desk Clearfield runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Clearfield
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0674`
- Three roles: owner, lead, and floor
- Sample rows that name Clearfield and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 774 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Clearfield uses Professional Contract Manager to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0674`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Clearfield only.

## Books

### Professional Contract Manager

Table `b0674_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Reference** (`reference_code`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Professional Contract Manager record 1 · Amara Abebe Clearfield · Clearfield · 3246.00
- Professional Contract Manager record 2 · Chika Adebayo Clearfield · Clearfield · 3270.00
- Professional Contract Manager record 3 · Kwame Abebe Clearfield · Clearfield · 3294.00
- Professional Contract Manager record 4 · Amina Adebayo Clearfield · Clearfield · 3318.00

### Accounts · Professional Contract Manager

Table `b0674_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Professional Contract Manager party 1 · Jelani Abebe Clearfield · Clearfield · 3257.00
- Professional Contract Manager party 2 · Zuri Adebayo Clearfield · Clearfield · 3281.00
- Professional Contract Manager party 3 · Kofi Abebe Clearfield · Clearfield · 3305.00
- Professional Contract Manager party 4 · Ayo Adebayo Clearfield · Clearfield · 3329.00

### Money · Clearfield

Table `b0674_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional Contract Manager cash 1 · Imani Abebe Clearfield · Clearfield · 3268.00
- Professional Contract Manager cash 2 · Thabo Adebayo Clearfield · Clearfield · 3292.00
- Professional Contract Manager cash 3 · Nia Abebe Clearfield · Clearfield · 3316.00
- Professional Contract Manager cash 4 · Sefu Adebayo Clearfield · Clearfield · 3340.00

### Crew · Nairobi

Table `b0674_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Professional Contract Manager crew 1 · Amara Abebe Clearfield · Clearfield · 3279.00
- Professional Contract Manager crew 2 · Chika Adebayo Clearfield · Clearfield · 3303.00
- Professional Contract Manager crew 3 · Kwame Abebe Clearfield · Clearfield · 3327.00
- Professional Contract Manager crew 4 · Amina Adebayo Clearfield · Clearfield · 3351.00

### Suppliers · Professional Contract Manager

Table `b0674_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional Contract Manager supply 1 · Jelani Abebe Clearfield · Clearfield · 3290.00
- Professional Contract Manager supply 2 · Zuri Adebayo Clearfield · Clearfield · 3314.00
- Professional Contract Manager supply 3 · Kofi Abebe Clearfield · Clearfield · 3338.00
- Professional Contract Manager supply 4 · Ayo Adebayo Clearfield · Clearfield · 3362.00

### Diary · Clearfield

Table `b0674_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Professional Contract Manager diary 1 · Imani Abebe Clearfield · Clearfield · 3301.00
- Professional Contract Manager diary 2 · Thabo Adebayo Clearfield · Clearfield · 3325.00
- Professional Contract Manager diary 3 · Nia Abebe Clearfield · Clearfield · 3349.00
- Professional Contract Manager diary 4 · Sefu Adebayo Clearfield · Clearfield · 3373.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Clearfield Owner | admin@example.com | password | Every book, settings, and users |
| Amara Abebe Clearfield | manager@professional-contract-manager.test | password | Money, crew, and suppliers |
| Chika Adebayo Clearfield | staff@professional-contract-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Contract Manager**. The first sample already there is “Professional Contract Manager record 1 · Amara Abebe Clearfield · Clearfield”.
3. The lead checks **Money · Clearfield** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Professional Contract Manager**.
5. The day closes with a line on **Diary · Clearfield**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Clearfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Clearfield uses it for the desk assistant: draft a reply, summarize **Diary · Clearfield**, or turn a professional services note into a customer message in the language of Kenya.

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

Clearfield uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `CLEA-0674`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Contract Manager stay readable in the local script. A post, a knowledge article, or a record title from **Professional Contract Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Clearfield in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

