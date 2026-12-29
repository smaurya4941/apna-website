# Work Log: Apna Developer Website

By Sachin Maurya. Newest work is at the top. The full plan is in [ROADMAP.md](ROADMAP.md).

**Status, 29 December 2026:** Phases 1 to 7 of 9 are live on the test website. The new design, new logo and the privacy and terms pages are live there too. We still need our profiles, logins and project details. The old website on Render has not changed.
**Test website:** https://apna.kareonsherbal.com (hidden from Google). **Next:** the rest of Phase 8 (launch).

## 29 December 2026

### Check of the test website after the update

- We opened every public page, image and style file: no errors and no broken links. The new pages are live, and the estimator gives the same result as on my computer
- The admin panel asks for a login, and the test website is still hidden from Google
- Hostinger sometimes shows "Checking your browser" for a few seconds. It showed this to our automatic test browser. Before launch, check in the Hostinger panel that this does not stop visitors or Google
- Not checked yet: sending an enquiry, its emails, and the pages inside the admin panel

### New 404, privacy and terms pages (live on the test website)

- With these three, every public page has the new design
- 404 page: photo header, our own "404" drawing, buttons to the homepage and contact page, and links to four popular pages
- Privacy policy and terms: photo header, and a box with the summary and the date. The text has not changed
- Tested: all 188 automatic tests pass; checked in a browser from phone (320 px) to large screen (1920 px)

### New cost estimator page (live on the test website)

- New layout: photo header, one question at a time in a large card with a progress bar, and a navy box with the next steps and our contact details
- The questions and the price calculation have not changed
- **For the team:** please check the starting prices and weeks in the admin panel, under Services. The estimate is built on them
- Tested: all 188 automatic tests pass; checked in a browser from phone (320 px) to large screen (1920 px), from the first question to the sent enquiry

### New client reviews page (live on the test website)

- New layout: photo header, review cards, a box with our projects and team, and a call to action. The homepage uses the same new cards
- The average rating and the number of reviews appear by themselves after the first real review. Sample reviews are never counted
- **For the team:** the five reviews on the website are still samples with invented people. Please collect real reviews, add them in the admin panel under Testimonials, and hide or delete the samples before launch
- Tested: all 187 automatic tests pass; checked in a browser from phone (320 px) to large screen (1920 px)

## 28 December 2026

### Fix for "Error 500" on the test website (live on the test website)

- We checked every public page of the test website. All pages open, but several visits at the same moment sometimes gave "Error 500"
- Cause: every page load opened a new database connection, and the server refuses them when too many open at once
- Fix: connections are now reused, and a refused connection is tried again for up to 2 seconds
- Tested: all 186 automatic tests pass. On my computer, 12 page loads opened 12 new connections before and none now. After the update we opened all 46 pages of the test website one by one, then three times with 4 at once: no errors. All links and images work

### New Work page and project pages (live on the test website)

- Work page: photo header and large project cards. A click on the industry shows only its projects. Page numbers appear from the ninth project
- Project pages: large cover, project information box, what we built, results, a link to the matching service, and previous and next project
- Everything comes from the admin panel, under Projects
- **For the team:** the pages look unfinished without real screenshots, client names and completion dates. Please also confirm the results we show, such as "Saved 500+ lives" and "10,000+ active monthly users", or remove them
- Tested: all 182 automatic tests pass; checked in a browser from phone (320 px) to large screen (1920 px)

### New Team page (live on the test website)

- New layout: photo header, heading and a large card for each member, with photo, name, designation, bio and social icons
- Everything on the cards comes from the admin panel, under Team
- **For the team:** add your photo, designation, short bio and profile addresses there. Without a photo, the card shows your initials
- Tested: all 180 automatic tests pass; checked in a browser from phone (320 px) to large screen (1920 px)

### New service pages (live on the test website)

- All 13 service pages have the new layout: photo header, large photo, benefits, photos, numbers, what we do, how we work, related projects, questions and related services
- Each service has its own large photo. The text still comes from the admin panel
- The numbers are counted from the database
- Tested: all 179 automatic tests pass; two service pages were checked in a browser from phone (320 px) to large screen (1920 px)

### New article page and blog search (live on the test website)

- New layout: photo, author, category, date and reading time, the article, tags, share links and related articles
- New column on the right: search, categories, recent posts and popular tags
- Visitors can search the blog
- Readers can ask a question under an article. It arrives under Leads, with the title of the article. Nothing is published
- We have no comments on the blog, so the page shows related articles in that place
- Tested: all 178 automatic tests pass; checked in a browser from phone (320 px) to large screen (1920 px), with search, tags, links and the question form


### New Blog page (live on the test website)

- New layout: photo header, article cards with picture, category, date and reading time, and round page numbers
- Six articles on a page, newest first. Category pages have the same look
- Each of our ten articles has a fitting photo. A picture added in the admin panel replaces it
- The homepage shows the same photos for its latest articles

**Tested:** all 175 automated tests pass. The page was checked in Chrome from 320 to 1920 px wide, including the links and page numbers.

### New logo (live on the test website)

- The new "AD" logo is in the header, footer, admin panel, login page, error page and emails
- New browser icon, phone icon, link preview picture and logo for Google
- On navy backgrounds, "A" and "Apna" are white so they can be seen
- If the company name is changed in the admin panel, the symbol stays and the new name shows as text

**Tested:** all 174 automated tests pass. The logo was checked in Chrome at phone and computer width.

### New Contact page (live on the test website)

- New layout: photo header, address, phone, email and response time with icons, social icons, enquiry form in a card, and a wide map above the footer
- The form still sends everything to the admin panel under Leads. Budget, timeline and file open with one click
- The page and the map follow the address, phone and email in Company settings
- **For the team:** if we have fixed opening hours, tell us and we will show them

**Tested:** all 173 automated tests pass. The page was checked in Chrome from 320 to 1920 px wide, and the form was filled in and sent there.

### Social icons for team members (live on the test website)

- Each team card on the homepage, About and Team pages shows Facebook, X, LinkedIn and YouTube icons
- YouTube is a new field in the admin panel, under Team. GitHub, Instagram and Website icons show when their address is saved
- **For the team:** add your profile addresses under Team. An icon opens nothing until its address is saved

### New About page (live on the test website)

- New layout: photo header, our story, numbers, 4 working steps, what you can expect, team, and a contact section with a map and an enquiry form
- The numbers are counted from the database
- The technology lists moved from this page to the Services page
- **For the team:** if we make a company video, it can go in the large photo section, where the round "See our work" badge is

### New Services page (live on the test website)

- New layout: photo header, all 13 services as cards, a technologies section and the projects slider
- Technologies used in our projects are listed with the number of projects, counted from the database
- **For the team:** check the technology lists on this page and tell us what to remove

### New homepage design and brand colours (live on the test website)

- The homepage has a new layout: rounded navy header, photo hero, about us, technologies, services slider, industries, projects slider, team, how we work, reviews, FAQ, enquiry form and latest blog posts
- New brand colours on every public page: navy, emerald green, white and light grey. They are set in one place, at the top of `resources/css/app.css`
- New fonts on the public website: Ubuntu for headings, DM Sans for text. The admin panel keeps its look
- The header has a Services dropdown and our phone number. The header and footer are the same on all pages
- Numbers on the homepage (projects, services, industries, technologies) are counted from the database
- The logo, browser icon, link preview picture and emails use the new colours
- The photos are free Unsplash pictures, stored in `public/images/home`
- How we work now shows four numbered phases, each with its result
- Social media icons in the footer: Facebook, X, LinkedIn and YouTube
- Colours, fonts, reference website and design rules are written down in [DESIGN.md](DESIGN.md)
- **For the team:** send the addresses of our Facebook, X, LinkedIn and YouTube pages. The icons open nothing until they are saved under Company settings
- **For the team:** our own photos would look better in the team section. Three of us still show initials

**Tested:** all 171 automated tests pass. The homepage was checked in Chrome from 320 to 1920 px wide.

### Phase 8: Privacy policy and terms (done, not yet on the test website)

- New pages `/privacy-policy` and `/terms`, linked at the bottom of every page and listed in the sitemap
- Every enquiry form has a short note with a link to the privacy policy
- The name, email and phone come from Company settings
- **For the team:** the privacy policy describes what the website does today. Update it before adding analytics, a new form field or a new cookie. The terms must agree with our FAQs, for example that the client owns the code after the final invoice
- **To do:** we read both pages, and the CA or a lawyer checks them before launch

**Tested:** all 168 automated tests pass. Both pages and the contact form were checked in Chrome at computer and phone width.

## 26 December 2026

### Documents (done)

- [README.md](README.md) now describes our project: setup, tests and rules for the code. It was Laravel's standard text before
- The roadmap, this log and the Hostinger guide match what is live

### Phase 7: Leads and security (done, live on the test website)

**Enquiries**
- We get an email for every enquiry, and "Reply" goes straight to the customer. The customer gets a confirmation
- If the mail server is down, the enquiry is still saved and the emails are tried again for about a day
- Advertising and automatic messages go to a separate Spam list and send no emails. We can move a real customer back. Spam is deleted after 30 days
- One connection can send 10 enquiries in 10 minutes. The same form sent twice is saved once

**In the admin panel**
- New lead pages: status, priority and assigned person in one form, with a history of who changed what. The assigned person gets an email. Only admins can be chosen, because editors cannot open leads
- Lead list filters: my leads, not assigned, or one person. A lead can be deleted with its files
- Company settings: who gets the alerts, whether email and the automatic tasks work, and a test email button
- Scheduled blog posts appear at their time

**Security**
- Files from customers are private. The update moves existing ones out of the public folder
- Browsers only run scripts from our own files. **For the team:** `onclick`, `onsubmit` and inline `<script>` no longer work. Use Alpine, or `data-confirm="Question?"` for a delete button
- Password guessing is limited per account and per connection. "Forgot password" no longer shows who has an account

**Fixed on the way:** the lead page offered a status that does not exist, filters were lost on page 2, and the file search ignored the chosen category.

**Setup for the team:** after pulling, run `php artisan migrate`. On the server, follow "Email and automatic tasks" in [deploy/README.md](deploy/README.md) once.

**Tested:** all 161 automated tests pass. On a local copy in Chrome, an enquiry with a file reached a test mail receiver, and the lead was assigned and deleted. The database changes were also checked on MySQL. On the test website, a real enquiry reached our Gmail inbox and the customer within a minute, and the automatic tasks run every minute. A file upload there is still to be tried.

### Phase 6: SEO (live on the test website)

**On the website**
- Every page tells Google its one correct address, and shows a title, text and picture when shared on WhatsApp, LinkedIn or Facebook
- Data for Google about the company, services, blog articles, team and page paths. No review data while our reviews are samples
- The sitemap is built from the database, and `robots.txt` has its full address. The sample reviews page and empty blog categories stay out of search results
- New "page not found" page with useful links, and simple pages for other errors
- The ten blog posts are rewritten: no invented statistics, prices in rupees, links to our services
- Better search titles and descriptions for seven services. The plan is in [SEO.md](SEO.md)
- Faster pages: visitors download half the JavaScript, the font comes from our own server, and phones get smaller pictures

**In the admin panel**
- Services, projects and blog posts show a live Google preview, a length check and a picture for link previews
- Company settings has a standard picture for link previews
- New blog post form. Dates are in Indian time, and a changed blog address redirects to the new one

**Setup for the team:** after pulling, run `php artisan migrate`. It replaces the old blog and search texts only where nobody has edited them.

**Tested:** all 141 automated tests pass. Lighthouse on a local copy: SEO 100 on 12 page types, mobile speed 95 to 100 on the 4 measured. Google's Rich Results Test is still to do, because it needs a website that Google can open.

### Phase 5: Redesign (live on the test website)

**On the website**
- One light design on every public page: one blue, one font, the same buttons, cards and forms
- New header, footer and full-screen phone menu
- New homepage: promise, technologies, services, featured projects, how we work, team, testimonials, questions and an enquiry form
- New layout for Services, Work, Team, About, Blog, Contact, reviews and the cost estimator
- The hero photo with the AI watermark is gone; an original drawing replaces it. The stock photo on the About page is gone too
- The fixed "6+ projects" and "10+ technologies" numbers, "Why Choose Us" and "Without Us / With Us" are gone from the homepage

**Fixed on the way**
- Blog articles had no heading or list styles
- The estimator now confirms that an enquiry was sent, and opens with the right service from a service page
- Forms show which field is wrong and keep the answers

**For the team:** the design rules are at the top of the public section in `resources/css/app.css`. Build pages from the shared components (`x-section`, `x-page-header`, `x-button`, `x-card.*`, `x-form.*`) instead of copying styles. There are no database changes.

**Tested:** all 125 automated tests pass. 15 pages checked in Chrome at four widths, from small phone to desktop, for layout, contrast and heading order. Enquiries were sent from the homepage and the estimator on a local copy. All 48 addresses checked on the test website open.

### Phase 4: Services and content (live on the test website)

**On the website**
- Six new service pages: MERN stack, WordPress, e-commerce, desktop applications, Google and Meta ads, and social media marketing. We now have 13
- All service pages share one design: what we do, benefits, how we work, related work, FAQs and contact
- The Services page is grouped into our five service groups
- New menu: Home, Services, Work, Team, About, Blog, Contact and a "Get a Quote" button. The estimator opens from that button; reviews are linked in the footer
- Service pages show related projects, and project pages link back to their services

**In the admin panel**
- All text on a service page can be edited under Services: heading, introduction, what we do and steps. Questions are under FAQs

**Still needed:** real details for the projects. The Projects list in the admin panel shows what is missing for each one

**Setup for the team:** after pulling, run `php artisan migrate`. It adds the new pages and does not overwrite changes made in the admin panel.

**Tested:** all 117 automated tests pass, plus browser checks on phone, tablet and desktop sizes. All 13 service pages also open on the test website.

### Phase 3: Team page and admin panel (live on the test website)

**On the website**
- New Team page at `/team`, linked in the menu, footer and sitemap. Initials show where there is no photo, and an empty designation stays hidden
- Service pages show their own FAQs; project pages can show the client, completion date and live link

**In the admin panel**
- New screens for team, services, projects, FAQs, company settings and users
- Drag or use the arrows to change the order; one click hides or shows an item
- Photos are made smaller automatically and turned the right way up; replaced photos are deleted
- When a service or project address changes, the old link redirects to the new one
- The search box, bell and Projects link now work. Lead times are in Indian time

**Access**
- Admins manage everything. Editors manage website content and cannot see leads, files, settings or users
- Switching a user off, or giving them a new password, ends their open sessions
- The last active admin cannot be removed by mistake
- Blog content is cleaned, so unsafe code in a post cannot run

**Setup for the team:** after pulling, run `composer install`. There are no database changes.

### Test website on Hostinger (done)

- The test copy is live at https://apna.kareonsherbal.com, hidden from Google. All public pages load, and the admin login works
- Added one script that installs and updates the site; steps are in [deploy/README.md](deploy/README.md)
- Removed Docker and Render files: this is now a plain PHP Laravel project. **Do not push this version to the old `vexoriq` repo**, because the current live site on Render needs those files
- Fixed uploaded photos (blog, testimonials) not showing on a server

### Phase 2: Database (done, pushed)

**Content now lives in the database**
- Services, projects, FAQs, team members and company details have their own tables
- All seven service pages, the portfolio, the homepage, the footer, the estimator and the contact form read from them
- Page addresses have not changed

**Fixed on the way**
- Project pages no longer all show the School Management text; each shows only its own details
- Portfolio filters now match the projects' industries
- "Read Full Case Study" on the homepage opens that project
- Lead filters in the admin panel now show real project types and budgets
- Laravel Development is now listed with the other services
- Project pages are now in the sitemap for Google

**Leads and users**
- Each lead records the service, the first page visited and the ad campaign
- Lead notes show who wrote them
- Users have a role (admin or editor) and can be switched off. Roles do not limit access yet
- Deleting a user no longer deletes blog posts, and a blog category with posts cannot be deleted

**Setup for the team:** after pulling, run `php artisan migrate`, then `php artisan db:seed`. Take a database backup first.

**Tested:** 79 automated tests pass, and the upgrade kept all existing data on MySQL.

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

- **Everyone:** photo, short bio, designation and social media links. These can now be added in the admin panel under Team
- **Projects:** real screenshots, the problem, what we built and the results, for all six projects. Smart Attendance, Blood Donation Matcher and Dynamic Pricing have no problem or solution text yet
- **Project results:** confirm the numbers shown on the website, or remove them
- **Services:** read the new service pages and correct anything that does not match how we work. Send starting prices if we want them in the estimator
- **Blog:** read the ten rewritten posts, above all the prices
- **Social media:** the addresses of our company pages on Facebook, X, LinkedIn and YouTube. They are added under Company settings
- **Contact page:** our opening hours, if we have fixed ones
- **Logo:** tell us if the new "AD" logo is final. We use it for now
- **Together:** the final company name, and who should get the alerts about new enquiries. They go to Sachin's Gmail for now and can be changed under Company settings

## Setup and rules for the code

They are in [README.md](README.md).
