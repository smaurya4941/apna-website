# Apna Developer: Company Website

Our public website, plus an admin panel for leads and website content. "Apna Developer" is a temporary name; it can be changed in the admin panel under **Company settings**.

**Built with:** PHP 8.2+, Laravel 12, MySQL, Blade, Alpine.js, Tailwind CSS 3 and Vite.

## Documents

| File | What it is for |
|---|---|
| [ROADMAP.md](ROADMAP.md) | The plan in 9 phases, with what is done and what is open |
| [mywork.md](mywork.md) | Work log: what changed, and what we need from the team |
| [DESIGN.md](DESIGN.md) | Colours, fonts, logo and the layout of each page |
| [SEO.md](SEO.md) | Search terms per page and the steps at launch |
| [deploy/README.md](deploy/README.md) | Installing and updating the website on Hostinger, email and cron job |

## Run it on your computer

You need PHP 8.2 or newer, Composer and MySQL.

1. `composer install`
2. Copy `.env.example` to `.env`, then run `php artisan key:generate`
3. In `.env`, set `APP_ENV=local`, `APP_DEBUG=true`, your database (`DB_CONNECTION=mysql` and the other `DB_` lines), `ADMIN_EMAIL` and `ADMIN_PASSWORD`
4. `php artisan migrate --seed`
5. `php artisan storage:link`
6. `php artisan serve`, then open http://localhost:8000. The admin panel is at `/login`

On your computer, emails are written to `storage/logs` instead of being sent.

After pulling new code, run `composer install` and `php artisan migrate`. If the admin panel or a form fails on your computer, check `php artisan migrate:status` first.

## Before you push

- `php artisan test` must pass. It uses its own temporary database. Never set `DB_` variables in the same terminal, because the tests would then empty that database
- `vendor/bin/pint` fixes the code style
- After a design or JavaScript change, run `npm install` and `npm run build`, and commit `public/build`. The server has no Node.js

## Rules for the code

- Never commit `.env`, passwords or customer data. This repository is public
- Do not type the company name, phone or email in a page. Use `config('company.name')` and the other company settings
- Build pages from the shared components in `resources/views/components`, and follow [DESIGN.md](DESIGN.md)
- `onclick`, `onsubmit` and inline `<script>` do not run, for security. Use Alpine.js, or `data-confirm="Question?"` on a form that deletes something
- Read leads with `Lead::query()->genuine()`, so that spam stays out
- Files from customers belong on the private disk (`LeadFile::DISK`), never in `public`
