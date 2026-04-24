# W2PDF Converter

Word-to-PDF converter built with Laravel + Livewire.

This repo is intentionally a **learning project for shared hosting deployment** (especially cPanel/xneelo-style setups), while still implementing a real upload/convert/download app flow.

## What The App Does

- Accepts Word `.docx` uploads (drag-and-drop or file picker)
- Converts documents to PDF on the server
- Shows upload/conversion loading states
- Returns a signed download URL
- Clears UI state after download and removes generated file from storage

## System Flow Diagram

```mermaid
sequenceDiagram
participant User
participant UI as Livewire UI
participant LV as Laravel/Livewire
participant CV as WordToPdfConverter
participant FS as Storage
participant DL as /downloads/pdf route

User->>UI: Drag/drop .docx
UI->>LV: Upload request
LV->>FS: Save temp/source file
User->>UI: Click "Convert to PDF"
UI->>LV: convert()
LV->>CV: convertDocxToPdf(source, output)
CV->>FS: Write PDF to conversions/output
LV->>UI: Return signed download URL
User->>DL: Click Download PDF
DL->>DL: Validate signature + decrypt path
DL->>FS: Read PDF + stream download
DL->>FS: deleteFileAfterSend(true)
UI->>LV: markDownloadStarted()
LV->>UI: Clear selected file + reset state
```

## Why This Project Exists

Most tutorials focus on cloud/VPS deployments. This project focuses on:

- Deploying a modern Laravel app to shared hosting
- Working with `public_html` and document root constraints
- Handling environments where server-side Composer may not be available
- Keeping architecture compatible with request-response PHP hosting

## Tech Stack

- Laravel 13
- PHP (8.4+ recommended for this lockfile)
- Livewire 4 + Blade
- Tailwind CSS 4
- `phpoffice/phpword` + `dompdf/dompdf` for conversion
- MySQL/MariaDB in production

## Local Development

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve --host=127.0.0.1 --port=8087
```

## Shared Hosting Deployment Learning Path

1. Build locally first:
```bash
npm run build
composer install --no-dev --optimize-autoloader
```

2. Keep full Laravel app in a private server folder (example):
- `/usr/home/<user>/W2PDF_test`

3. Serve domain from public folder content:
- Preferred: point domain document root to Laravel `public/`
- Common fallback: copy Laravel `public/*` into `/public_html/<domain>/`

4. If using fallback, edit `/public_html/<domain>/index.php` paths to point back to private app root (`vendor/autoload.php` and `bootstrap/app.php`).

5. Set production `.env` values:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://your-domain`
- `DB_*` credentials

6. Run Laravel commands using server PHP wrapper when needed:
```bash
/usr/bin/php-wrapper /usr/home/<user>/W2PDF_test/artisan optimize:clear
/usr/bin/php-wrapper /usr/home/<user>/W2PDF_test/artisan migrate --force
/usr/bin/php-wrapper /usr/home/<user>/W2PDF_test/artisan config:cache
/usr/bin/php-wrapper /usr/home/<user>/W2PDF_test/artisan view:cache
/usr/bin/php-wrapper /usr/home/<user>/W2PDF_test/artisan route:clear
```

Note: this project currently uses a Closure download route, so `route:cache` is intentionally skipped.

## Before Making This Public On GitHub

- Ensure `.env` is **not** committed
- Rotate any real DB credentials already used during deployment
- Keep server-specific paths/usernames out of committed config
- Do not commit production secrets or private keys
- Confirm `.gitignore` excludes local/system files

## Project Structure

- `app/Livewire/Pages/HomePage.php` - Upload, conversion, and UI state logic
- `app/Services/WordToPdfConverter.php` - Conversion service
- `resources/views/livewire/pages/home-page.blade.php` - Converter page UI
- `routes/web.php` - Home route + signed download route
- `SKILL.md` - Repository stack/deployment guardrails

## Learning Outcome

By following this repo, you learn both:

- how to build a practical Laravel + Livewire document workflow
- and how to deploy/debug it on shared hosting end-to-end
