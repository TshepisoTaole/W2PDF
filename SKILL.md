---
name: xneelo-laravel-stack
description: Use this skill when working in this repository to keep development aligned with the Laravel, Blade, Livewire, Tailwind, and MariaDB stack chosen for xneelo shared hosting.
---

# Xneelo Laravel Stack

Use this repository as a PHP-first dynamic web app that remains deployable on xneelo shared hosting.

## Default stack

- Backend: Laravel 13 on PHP 8.3+
- UI rendering: Blade
- Dynamic interactions: Livewire 4
- Micro-interactions: Alpine.js through Livewire
- Styling: Tailwind CSS 4
- Database: MariaDB in production, SQLite allowed for local setup
- Asset pipeline: Vite build completed locally or in CI before deployment

## Hosting constraints

- Production target is xneelo shared hosting.
- Keep the architecture request-response friendly.
- Do not introduce Node, Python, or other persistent app servers for production.
- Avoid Redis-only assumptions, websocket-first features, and long-running queue workers.
- Prefer `database` or `file` backed cache, queue, and session strategies.
- If a requested feature needs realtime sockets, aggressive scheduling, or daemon workers, pause and call out that the product may need VPS or cloud hosting instead.

## Repository structure

- Put full-page Livewire components in `app/Livewire/Pages`.
- Put shared layouts in `resources/views/layouts`.
- Put component views in `resources/views/livewire`.
- Keep route definitions thin in `routes/web.php`.
- Keep client-side JavaScript light in `resources/js/app.js`.
- Treat `README.md` as the source of truth for setup and deployment notes.

## Development defaults

- Prefer Blade plus Livewire over SPA patterns.
- Build compiled assets with `npm run build` after frontend changes.
- Run `php artisan test` after backend or Livewire changes.
- Keep `.env.example` aligned with shared-hosting defaults.
- Update this file whenever the chosen stack or hosting assumptions change.
