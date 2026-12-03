# Goldenloft

Goldenloft keeps Review Manager Salon on one screen so a salon and wellness team in Johannesburg can see jobs, stock, and cash together.

![Dashboard of Goldenloft](docs/screenshots/dashboard.svg)

Review Manager Salon is the salon and wellness desk Goldenloft runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Goldenloft
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GOLD-0723`
- Three roles: owner, lead, and floor
- Sample rows that name Goldenloft and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 823 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Goldenloft uses Review Manager Salon to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GOLD-0723`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Goldenloft only.

## Books

### Review Manager Salon

Table `b0723_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Review Manager Salon record 1 · Amara Diallo Goldenloft · Goldenloft · 4177.00
- Review Manager Salon record 2 · Chika Bello Goldenloft · Goldenloft · 4201.00
- Review Manager Salon record 3 · Kwame Diallo Goldenloft · Goldenloft · 4225.00
- Review Manager Salon record 4 · Amina Bello Goldenloft · Goldenloft · 4249.00

### Accounts · Review Manager Salon

Table `b0723_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Review Manager Salon party 1 · Jelani Diallo Goldenloft · Goldenloft · 4188.00
- Review Manager Salon party 2 · Zuri Bello Goldenloft · Goldenloft · 4212.00
- Review Manager Salon party 3 · Kofi Diallo Goldenloft · Goldenloft · 4236.00
- Review Manager Salon party 4 · Ayo Bello Goldenloft · Goldenloft · 4260.00

### Money · Goldenloft

Table `b0723_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Review Manager Salon cash 1 · Imani Diallo Goldenloft · Goldenloft · 4199.00
- Review Manager Salon cash 2 · Thabo Bello Goldenloft · Goldenloft · 4223.00
- Review Manager Salon cash 3 · Nia Diallo Goldenloft · Goldenloft · 4247.00
- Review Manager Salon cash 4 · Sefu Bello Goldenloft · Goldenloft · 4271.00

### Crew · Johannesburg

Table `b0723_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Review Manager Salon crew 1 · Amara Diallo Goldenloft · Goldenloft · 4210.00
- Review Manager Salon crew 2 · Chika Bello Goldenloft · Goldenloft · 4234.00
- Review Manager Salon crew 3 · Kwame Diallo Goldenloft · Goldenloft · 4258.00
- Review Manager Salon crew 4 · Amina Bello Goldenloft · Goldenloft · 4282.00

### Suppliers · Review Manager Salon

Table `b0723_supply`.

- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Review Manager Salon supply 1 · Jelani Diallo Goldenloft · Goldenloft · 4221.00
- Review Manager Salon supply 2 · Zuri Bello Goldenloft · Goldenloft · 4245.00
- Review Manager Salon supply 3 · Kofi Diallo Goldenloft · Goldenloft · 4269.00
- Review Manager Salon supply 4 · Ayo Bello Goldenloft · Goldenloft · 4293.00

### Diary · Goldenloft

Table `b0723_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Review Manager Salon diary 1 · Imani Diallo Goldenloft · Goldenloft · 4232.00
- Review Manager Salon diary 2 · Thabo Bello Goldenloft · Goldenloft · 4256.00
- Review Manager Salon diary 3 · Nia Diallo Goldenloft · Goldenloft · 4280.00
- Review Manager Salon diary 4 · Sefu Bello Goldenloft · Goldenloft · 4304.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Goldenloft Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Goldenloft | manager@review-manager-salon.test | password | Money, crew, and suppliers |
| Chika Bello Goldenloft | staff@review-manager-salon.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Review Manager Salon**. The first sample already there is “Review Manager Salon record 1 · Amara Diallo Goldenloft · Goldenloft”.
3. The lead checks **Money · Goldenloft** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Review Manager Salon**.
5. The day closes with a line on **Diary · Goldenloft**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Goldenloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Goldenloft uses it for the desk assistant: draft a reply, summarize **Diary · Goldenloft**, or turn a salon and wellness note into a customer message in the language of South Africa.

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

Goldenloft uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `GOLD-0723`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Review Manager Salon stay readable in the local script. A post, a knowledge article, or a record title from **Review Manager Salon** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Goldenloft in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

