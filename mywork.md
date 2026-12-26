# Work Log: Apna Developer Website

By Sachin Maurya. Newest work is at the top. The full plan is in [ROADMAP.md](ROADMAP.md).

**Status:** Phase 1 of 9 is finished and pushed to `smaurya4941/apna-website`. The live site has not changed yet.
**Now working on:** Phase 2, the database.

## 26 December 2026

### Phase 1: Clean base (done, pushed)

**Branding**
- Changed the name from Trixoiq to **Apna Developer** (temporary) on the website and in the admin panel
- The name now comes from one setting (`APP_NAME`), and contact details from `config/company.php`
- Added a temporary logo and browser icon
- Changed the contact email to `smaurya4941@gmail.com`; the old one did not work

**Design**
- Removed dark mode completely; the site and admin panel are always light
- Removed the "Agency Leader" section from the homepage (a Team page for all four of us comes in Phase 3)
- Made the "Why Choose Us" section light
- Set one font, Figtree, across the whole site
- Cleaned up the login page and moved the Profile page inside the admin panel

**Content**
- Changed "I / me / my" to "we / our"
- Removed "Years Learning" and "100% Commitment" from the homepage

**SEO**
- Every main page now has its own title and description
- Homepage numbers no longer load as "0", so search engines can read them
- Improved the company details we give to Google
- Login and admin pages are marked to stay out of search results

**Code quality**
- Fixed the admin panel loading the same script (Alpine) twice
- Added automatic tests for branding, contact details and page descriptions; all 63 tests pass

### Planning (done)
- Reviewed the whole website and wrote a 9-phase roadmap

### Setup and security (done, pushed to the new repo)
- Turned off public registration and removed passwords from the code
- Pushed the project to a new repo: `smaurya4941/apna-website`
- Moved my local setup to MySQL (`apna_web_db`)

## What I need from the team

- **Everyone:** photo, short bio, designation and social media links
- **Projects:** real screenshots, the problem, what we built and the results, for all six projects
- **Together:** the final company name and which email should receive leads

## After you pull the Phase 1 changes

1. Set `APP_NAME="Apna Developer"` in your `.env`
2. Run `composer install`, then `php artisan config:clear` and `php artisan view:clear`
3. If you change any design, run `npm install` and `npm run build`
4. In new pages, use `config('company.name')` and the other company settings. Do not type the name, phone or email directly.
