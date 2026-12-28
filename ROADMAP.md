# Apna Developer: Website Roadmap

Goal: turn the current site into a production-ready company website for our software and digital services team.

Last updated: 28 December 2026

## How to use this file

- Work through the phases in order. Finish the "Done when" line before starting the next phase.
- Tick a box when the task is finished and checked in the browser.
- Items marked **(team)** need information or a decision from us, not code.
- Progress on 28 December 2026: the code for Phases 1 to 7 is finished and live on the test website. The new design (see Phase 5), the new logo and the privacy and terms pages are pushed, but not yet on the test website. Phases 1, 2 and 7 are complete. Phases 3 to 6 still have open **(team)** items, and Phase 6 also needs Google's Rich Results Test. Next: finish the new design, then Phase 8.

## Decisions made

| Topic | Decision |
|---|---|
| Company name | "Apna Developer" for now. The final name is still open, so it must be changeable in one place. |
| Team | Prabhat Mishra, Sachin Maurya, Nilesh Yadav, Shashank Pal. Designations to be decided. |
| Team page | A dedicated page, managed from the admin panel. |
| Homepage | Remove the "Agency Leader" section. |
| Projects | They are real. Keep all six. |
| Testimonials | Keep the sample ones for now. |
| Theme | Light mode only. No dark mode and no switch. |
| Design | Navy and emerald, after the Fexo template. Rules are in [DESIGN.md](DESIGN.md). |
| Logo | The "AD" logo, for now. |
| Database | MySQL (`apna_web_db` locally). |

## Phase 1: Clean base

Small changes that everything else builds on.

- [x] Put the company name, tagline, phone, email, address and social links in one place, and use them everywhere (header, footer, page titles, search data, emails)
- [x] Replace "Trixoiq" with "Apna Developer" across the site and admin panel
- [x] Remove dark mode: the switch, the scripts and the dark styles, on public and admin pages
- [x] Remove the "Agency Leader" section from the homepage
- [x] Rewrite "I / me / my" as "we / our"
- [x] Remove weak numbers such as "Years Learning" and "100% Commitment"
- [x] Load the correct font, and add a temporary text logo and favicon
- [x] Delete the unused default Laravel page and fix the failing homepage test

**Done when:** no page mentions Trixoiq, the site stays light on a device set to dark mode, and all tests pass.

## Phase 2: Database

Move content out of the code and into well-structured tables. All changes are made with migrations, and existing data is kept.

### New tables

| Table | Main columns | Purpose |
|---|---|---|
| `settings` | key (unique), value | Company name, contact details, social links |
| `team_members` | name, slug (unique), designation (optional), photo, bio, social_links (JSON), sort_order, is_published | Team page |
| `service_categories` | name, slug (unique), summary, sort_order, is_published | The five service groups |
| `services` | service_category_id, title, slug (unique), summary, body, icon, benefits (JSON), base_price, base_weeks, sort_order, is_published | Service pages and estimator |
| `industries` | name, slug (unique) | Education, Retail and so on |
| `projects` | industry_id, title, slug (unique), client_name, summary, problem, solution, features (JSON), results (JSON), cover_image, live_url, completed_on, is_featured, sort_order, is_published | Case studies |
| `project_images` | project_id, path, alt_text, sort_order | Project screenshots |
| `technologies` | name, slug (unique) | Laravel, React and so on |
| `project_technology` | project_id, technology_id (unique pair) | Technologies used in a project |
| `project_service` | project_id, service_id (unique pair) | Shows related work on service pages |
| `faqs` | service_id (optional), question, answer, sort_order, is_published | General and per-service questions |
| `redirects` | from_path (unique), to_path, status_code | Keeps old links working when an address changes |

`services`, `service_categories`, `projects`, `team_members` and `blog_posts` also get `meta_title`, `meta_description` and `og_image` where they are missing.

### Changes to existing tables

- [x] `users`: add `role` (admin, editor) and `is_active`
- [x] `leads`: add `service_id`, `assigned_to`, landing page and campaign (UTM) columns; correct the default status from `new` to `New`; remove the unused file columns after checking they are empty
- [x] `lead_notes` and `lead_timelines`: add `user_id`, so we know who did what
- [x] `testimonials`: add `project_id` (optional), `sort_order` and `is_sample`, so sample reviews are easy to find and replace
- [x] `blog_posts`: deleting a user or category must no longer delete its posts
- [x] Add indexes for common lookups: lead status and date, post status and publish date, published items and sort order

### Data

- [x] Move the current services, six projects and FAQs from code into these tables
- [x] Make the seeders safe to run more than once (testimonials currently duplicate)
- [x] Add tests for relationships and delete rules

**Done when:** a fresh install and an upgrade of the current database both work, and the pages read their content from the database.

## Phase 3: Team page and admin panel

- [x] Public `/team` page: photo, name, designation, short bio and social links
- [x] Hide the designation neatly while it is empty
- [x] Admin screens to add, edit, reorder, publish and hide team members, with photo upload
- [x] Admin screens for services, projects, FAQs and company settings
- [x] Roles: admins manage everything; editors manage content only
- [x] Users screen for separate logins
- [ ] **(team)** Create a login for each of the four of us on the website
- [x] Make uploaded images display correctly
- [ ] **(team)** Provide a photo, short bio, designation and social links for each person

**Done when:** we can update the team, services and projects without touching code.

## Phase 4: Services and content

**Menu:** Home, Services, Work, Team, About, Blog, Contact, plus a "Get a Quote" button

| Service group | Pages |
|---|---|
| Web Development | Laravel and PHP, MERN stack, WordPress, business websites, e-commerce |
| Mobile Apps | Android, iOS |
| Desktop and Custom Software | Desktop applications, CRM, school management |
| SEO | SEO services, website optimization |
| Digital Marketing | Google and Meta ads, social media marketing |

- [x] Build one shared layout for service pages: what we do, benefits, process, related work, FAQs, contact
- [x] Write the missing pages: MERN, WordPress, e-commerce, desktop applications, digital marketing (Google and Meta ads, social media marketing). Android and iOS share the App Development page
- [x] New menu, and a Services page grouped by the five service groups
- [x] Service pages and projects link to each other
- [x] Redirect any page address that changes (no address changed in this phase; changes made in the admin panel redirect automatically)
- [ ] Write the full case study for each project (Smart Attendance, Blood Donation Matcher and Dynamic Pricing still need their problem and solution text)
- [x] Fix the project filters (done in Phase 2)
- [ ] **(team)** For each project: real screenshots, the problem, what we built, technologies, results we can support, and client permission

**Done when:** every service we sell has its own page and every project has its own story.

## Phase 5: Redesign

**Direction:** light, clean and confident. White space, one accent colour, one font family and real project screenshots instead of stock photos.

- [x] Set the design rules first: colours, type sizes, spacing, buttons, cards and forms
- [x] New header, footer and mobile menu
- [x] New homepage, in this order:
  1. Clear promise with "Get a Quote" and "See Our Work"
  2. Technologies or client logos
  3. Five service groups
  4. Three featured projects
  5. How we work
  6. Team preview
  7. Testimonials
  8. FAQs
  9. Contact
- [x] Redesign the Services, Work, Team, About, Blog and Contact pages
- [x] Replace the hero image (it shows an AI watermark)
- [x] Light animation only, and respect the reduced-motion setting
- [x] Check at phone, tablet and desktop sizes, with keyboard use and readable contrast

- [x] Put it on the test website
- [ ] **(team)** Send real project screenshots and blog pictures. The project covers are still stock photos

**Update, 28 December 2026:** the homepage was redesigned again, with new brand colours (navy and emerald), fonts, header and footer on all public pages. This replaces the direction and homepage order above; see [DESIGN.md](DESIGN.md). Pages in the new layout:

- [x] Home, Services, About, Contact
- [x] Blog list and category pages
- [ ] Single article
- [ ] Work and project pages
- [ ] Team
- [ ] Service pages, cost estimator and client reviews
- [ ] Put the new design on the test website

**Done when:** all pages share one design and work well on a phone.

## Phase 6: SEO

Rules for every page we build, from Phase 1 onwards:

- One main heading (H1) and a clear heading order
- A unique title and description
- A short, readable address
- Alt text on images, and links to related pages

Site-wide tasks:

- [x] Canonical address on every page
- [x] Sharing previews (Open Graph and Twitter), with a default image
- [x] Structured data: Organization, Service, Article, Breadcrumb and Person. No review markup while testimonials are samples
- [x] Sitemap built from the database, including services, projects, team and blog posts
- [x] `robots.txt` with the full sitemap address
- [x] Keep the admin, login and test sites out of search results
- [x] Custom 404 and 500 pages
- [x] Compressed, correctly sized images with lazy loading
- [x] Speed targets on mobile: main content within 2.5 s, layout shift under 0.1, interaction response under 200 ms
- [x] Keyword plan: one main search term per service page
- [x] Review the ten existing blog posts and rewrite the thin ones
- [x] Put it on the test website
- [ ] Check the structured data with Google's Rich Results Test, once a copy is open to Google
- [ ] **(team)** Read the ten rewritten blog posts, above all the prices, and check the search terms in [SEO.md](SEO.md)

**Done when:** Lighthouse SEO is 95 or higher on every main page type, and the structured data passes Google's Rich Results Test.

## Phase 7: Leads and security

- [x] Email alert to the team for each new lead, and an automatic reply to the customer
- [x] Spam protection and a limit on repeated form submissions
- [x] Assign leads to a team member
- [x] Store files uploaded by customers privately, for logged-in staff only
- [x] Clean blog content before displaying it (done in Phase 3)
- [x] Publish scheduled posts automatically
- [x] Add security headers and review login protection
- [x] Tests for the contact form, estimator, admin access and roles
- [x] **(team)** On the server: connect Gmail and add the cron job (steps in `deploy/README.md`)
- [ ] On the test website: send an enquiry with a file, and check that visitors are counted by their own internet address

**Done when:** a test enquiry reaches our inbox within a minute, and every admin page is blocked for visitors.

## Phase 8: Launch

- [ ] **(team)** Confirm the final company name after checking the domain, company register and trademarks
- [ ] **(team)** Buy the domain and set up business email (`trixoiq.com` was never registered, so the old email address does not work)
- [ ] **(team)** Choose the business structure with a CA
- [ ] Update the name, logo and contact details in one place (steps for the logo are in [DESIGN.md](DESIGN.md))
- [ ] Hosting with a permanent MySQL database and file storage (the current hosting loses its data on redeploy)
- [ ] New strong admin passwords
- [ ] Daily backups, with one test restore
- [ ] HTTPS, error alerts and uptime monitoring
- [x] Privacy policy and terms pages
- [ ] **(team)** Read both pages, and have the CA or a lawyer check them before launch
- [ ] Replace sample testimonials with real ones, or hide the section until we have them
- [ ] Analytics and Google Search Console, with the sitemap submitted
- [ ] Final check of every page, form and link

**Done when:** the site runs on our own domain, leads arrive by email and a backup has been restored successfully.

## Phase 9: Growth

- [ ] Google Business Profile and a LinkedIn company page
- [ ] Two useful blog posts a month
- [ ] Ask every client for a review at handover
- [ ] Pages for our strongest industries and cities, each with its own useful content
- [ ] Monthly review of traffic, search terms and leads

## What we need from the team

| Needed | Needed for |
|---|---|
| Photo, bio, designation and social links for all four members | Phase 3 |
| Details and screenshots for the six projects, and proof for the results shown | Phase 4 |
| A check of the new service page text, and starting prices if we want them shown | Phase 4 |
| Email address that should receive leads (Sachin's Gmail for now) | Phase 7 |
| Addresses of our company pages on social media | Phase 8 |
| Final company name and domain, and whether the new logo is final | Phase 8 |
