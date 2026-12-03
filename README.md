# Brightfield

Brightfield in Santiago: For professional services in Santiago, Brightfield uses Ad Campaign Tracker instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Brightfield](docs/screenshots/dashboard.svg)

Ad Campaign Tracker is the professional services desk Brightfield runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightfield
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0656`
- Three roles: owner, lead, and floor
- Sample rows that name Brightfield and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 756 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightfield uses Ad Campaign Tracker to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0656`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightfield only.

## Books

### Ad Campaign Tracker

Table `b0656_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Billable** (`billable`, bool)
- **Amount** (`money_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Ad Campaign Tracker record 1 · Mateo Pereira Brightfield · Brightfield · 2904.00
- Ad Campaign Tracker record 2 · Sofia Silva Brightfield · Brightfield · 2928.00
- Ad Campaign Tracker record 3 · Camila Pereira Brightfield · Brightfield · 2952.00
- Ad Campaign Tracker record 4 · Andre Silva Brightfield · Brightfield · 2976.00

### Accounts · Ad Campaign Tracker

Table `b0656_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Ad Campaign Tracker party 1 · Lucia Pereira Brightfield · Brightfield · 2915.00
- Ad Campaign Tracker party 2 · Diego Silva Brightfield · Brightfield · 2939.00
- Ad Campaign Tracker party 3 · Valentina Pereira Brightfield · Brightfield · 2963.00
- Ad Campaign Tracker party 4 · Noah Silva Brightfield · Brightfield · 2987.00

### Money · Brightfield

Table `b0656_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Ad Campaign Tracker cash 1 · Isabella Pereira Brightfield · Brightfield · 2926.00
- Ad Campaign Tracker cash 2 · Leo Silva Brightfield · Brightfield · 2950.00
- Ad Campaign Tracker cash 3 · Maya Pereira Brightfield · Brightfield · 2974.00
- Ad Campaign Tracker cash 4 · Owen Silva Brightfield · Brightfield · 2998.00

### Crew · Santiago

Table `b0656_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Ad Campaign Tracker crew 1 · Mateo Pereira Brightfield · Brightfield · 2937.00
- Ad Campaign Tracker crew 2 · Sofia Silva Brightfield · Brightfield · 2961.00
- Ad Campaign Tracker crew 3 · Camila Pereira Brightfield · Brightfield · 2985.00
- Ad Campaign Tracker crew 4 · Andre Silva Brightfield · Brightfield · 3009.00

### Suppliers · Ad Campaign Tracker

Table `b0656_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Ad Campaign Tracker supply 1 · Lucia Pereira Brightfield · Brightfield · 2948.00
- Ad Campaign Tracker supply 2 · Diego Silva Brightfield · Brightfield · 2972.00
- Ad Campaign Tracker supply 3 · Valentina Pereira Brightfield · Brightfield · 2996.00
- Ad Campaign Tracker supply 4 · Noah Silva Brightfield · Brightfield · 3020.00

### Diary · Brightfield

Table `b0656_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Ad Campaign Tracker diary 1 · Isabella Pereira Brightfield · Brightfield · 2959.00
- Ad Campaign Tracker diary 2 · Leo Silva Brightfield · Brightfield · 2983.00
- Ad Campaign Tracker diary 3 · Maya Pereira Brightfield · Brightfield · 3007.00
- Ad Campaign Tracker diary 4 · Owen Silva Brightfield · Brightfield · 3031.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightfield Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Pereira Brightfield | manager@ad-campaign-tracker.test | password | Money, crew, and suppliers |
| Sofia Silva Brightfield | staff@ad-campaign-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Ad Campaign Tracker**. The first sample already there is “Ad Campaign Tracker record 1 · Mateo Pereira Brightfield · Brightfield”.
3. The lead checks **Money · Brightfield** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Ad Campaign Tracker**.
5. The day closes with a line on **Diary · Brightfield**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightfield uses it for the desk assistant: draft a reply, summarize **Diary · Brightfield**, or turn a professional services note into a customer message in the language of Chile.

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

Brightfield uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `BRIG-0656`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Ad Campaign Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Ad Campaign Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightfield in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

