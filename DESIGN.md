# Website Design

The look of the public website, since 28 December 2026. The admin panel has its own simpler style.

**Reference website:** https://nayonacademy.com/html/fexo/index-2.html (Fexo, "IT Solution" homepage). We follow its layout and motion, with our own colours, text and photos. Its pictures and made-up statistics are not used.

**In the new layout:** Home, Services, the page of each service, About, Team, Work, project pages, Contact, client reviews, cost estimator, Blog list, blog categories, single articles, privacy policy, terms and the 404 page. All public pages follow it now.

## Colours

About 60% white and light grey, 30% navy, 10% emerald. The values are set once, at the top of `resources/css/app.css`.

| Colour | Hex | Tailwind name | Use |
|---|---|---|---|
| Navy | `#0B1F3A` | `dark` | Headings, header, footer, dark sections |
| Emerald | `#10B981` | `accent` | Buttons, icons, lines, green text on navy |
| Deep emerald | `#047857` | `primary` | Links, hover states, green text on white |
| White | `#FFFFFF` | `white` | Page background |
| Light grey | `#F1F5F9` | `soft` | Cards and quiet sections |
| Charcoal | `#1F2937` | `ink` | Body text |
| Emerald tint | `#ECFDF5` | `primary-soft` | Behind icons and initials (our addition) |

Do not put white text on emerald `#10B981`: it is too faint to read. Buttons use navy text, and white text on deep emerald when hovered.

## Logo

The "AD" logo, since 28 December 2026. It is in use for now and may still change.

| File in `public` | Use |
|---|---|
| `images/logo.svg` | White and light backgrounds: login page, error page |
| `images/logo-inverse.svg` | Navy backgrounds: header, footer, admin menu. "A" and "Apna" are white here, because navy on navy cannot be seen |
| `images/logo-mark.svg`, `images/logo-mark-inverse.svg` | The symbol alone |
| `images/logo-email.png` | Emails |
| `favicon.svg`, `favicon.ico`, `apple-touch-icon.png` | Browser tab and phone home screen |
| `logo.png` | Google |
| `images/share-default.png` | Link preview picture |

- The SVG files were redrawn from the two PNG files we received, so they stay sharp at every size
- The name is part of the drawing. If the company name in Company settings is changed, the website shows the symbol with the new name as text. After a rename, replace the files and set `logo_name` in `config/company.php`
- In Blade use `<x-application-logo />`, with `inverse` on navy

## Fonts and shapes

- Ubuntu for headings, DM Sans for text
- Round pill buttons, 30 px corners on panels and pictures
- Section headings have a green capital label with a short line (`x-section-title`)

## Homepage order

Hero, about, technologies, services, industries, projects, team, call to action, how we work (four phases), reviews, FAQ, enquiry form, blog.

## Services page

Reference: https://nayonacademy.com/html/fexo/services.html

Photo header with the path, all services as cards (4 columns), technologies, projects slider.

- The reference has an "Our Features" section. We show our technologies there instead
- The middle card lists technologies from the published projects. The other cards come from `Technology::AREAS`
- The menu and footer link to the first card of each service group
- `x-page-hero` is the photo header. Use it for other inner pages when they are redesigned

## Service pages

Reference: https://nayonacademy.com/html/fexo/service-details.html

Photo header, large photo, headline, text, benefits, quote buttons, three photos, numbers, what we do, photo with a round badge, how we work, related work, questions, related services. All services share this layout (`pages/services/show`), and the text comes from the admin panel.

- The large photo is `public/images/services/<address of the service>.webp`, else `default.webp`. If the address of a service changes, rename its file too
- The three photos depend on the service category: `Service::GALLERIES`
- The numbers are the same as on the About page, counted from the database
- The reference has a video button. We use the round "See our work" badge (`x-work-badge`, also on the About page). It goes to the related projects of the service, or to the Work page
- Added, because the reference has no such parts: quote buttons, how we work, related work and related services
- Project names are always visible here (`titled` on `x-card.project-slide`)

## About page

Reference: https://nayonacademy.com/html/fexo/about.html

Photo header, our story, numbers, working process, photo with a round badge, what you can expect, call to action, team, free consultation with map and form.

- The reference has a video button. We have no company video, so a round badge links to our work. Replace it when there is a video
- The reference shows "25+ years experience". We show how many people lead the project, from the Team list
- The map is a saved OpenStreetMap picture of Sector 62, Noida. A live Google map would be blocked by our security rules and would follow visitors, which our privacy policy would have to mention. The map hides itself when the address in Company settings is no longer in Sector 62. Keep the "© OpenStreetMap contributors" line
- Photos are in `public/images/about`
- Inner pages wrap their content in `eyebrow-left`: the line stands before the green label and ends in a dot

## Work page

Reference: https://nayonacademy.com/html/fexo/projects.html

Photo header, project cards almost as wide as the screen (4 columns, a white panel over each photo), round page numbers, footer. The old industry buttons and the closing banner are gone, as in the reference.

- The industry on a card opens the list of its projects (`/portfolio?industry=healthcare`). These lists stay out of Google
- 8 projects on a page. Page numbers show from the ninth project. A short last row stands in the middle
- The card is `x-card.project-panel`. The header photo is `public/images/page-work.webp` (Unsplash), also used on project pages

## Project pages

Reference: https://nayonacademy.com/html/fexo/project-details.html

Photo header, large cover, title and text with two screenshots beside "Project Information", what we built, results, "Need something similar?" with a photo, previous and next project.

- The header says "Project Details" as in the reference, but the main heading (H1) is the title of the project, for Google
- Everything comes from the admin panel, under Projects. Empty parts are left out. The first two screenshots stand beside the information box, the others under "More screenshots"
- The reference shows location and budget. We show services, technologies and the live website, because we do not store the other two
- On phones the reference shows the information box above the title. We show the title first
- The reference ends with filler text. "Need something similar?" uses the text, features and photo of the first related service, and its button opens the contact form with that service chosen
- Previous and next follow the order in the admin panel and replace the old related projects. The last project leads to the first

## Team page

Reference: https://nayonacademy.com/html/fexo/team.html

Photo header, centred heading, team cards (4 columns, 2 on tablets, 1 on phones), then the footer. The old "Have a project in mind?" banner is gone, as in the reference.

- `x-card.team` is the card for the homepage, About and this page. Here it has `profile`: a wider photo, the bio when there is one, and the place that links from the other pages jump to
- In the reference a name opens a page for that person. We have no such pages, so names are not links here
- Without a photo, the card shows the initials on navy. Designation and bio show when they are saved in the admin panel, under Team
- The header photo is `public/images/page-team.webp` (Unsplash)

## Client reviews page

Reference: the reviews section of https://nayonacademy.com/html/fexo/index.html (Fexo has no page for reviews)

Photo header, heading with the average rating on the right, navy box, review cards (3 columns, 12 on a page), call to action.

- The reference shows invented numbers (4.9, 150 reviews, 98%). Our rating and number of reviews are counted from real, visible reviews. Without a real review, that part is hidden. Sample reviews never count (`Testimonial::real()`)
- The navy box shows the number of projects and the team. The reference shows a retention rate and Trustpilot, which we do not have. On wide screens the box stays in view while the reviews scroll
- The reference has a moving slider. This page shows all reviews as a grid, so they can be read in peace
- `x-card.testimonial` is also the card on the homepage. `x-stars` draws the stars
- The header photo is `public/images/page-reviews.webp` (Unsplash)

## Cost estimator page

Fexo has no page like this, so it is our own design from the same parts: photo header, the questions in an outlined card like the form on the Contact page, and a navy box beside it.

- One question at a time, with a progress bar. The questions and the calculation are in `resources/js/estimator.js`. The starting price and weeks of a service come from the admin panel, under Services
- A service without a starting price opens the contact form with that service chosen
- The navy box says what happens after the estimate and shows our contact details (`partials/contact-details`, only used here)
- The header photo is `public/images/page-estimator.webp` (Unsplash)

## Contact page

Reference: https://nayonacademy.com/html/fexo/contact.html

Photo header, contact information with four icon boxes and social icons, form in an outlined card, map across the full width above the footer.

- The reference form has name, email, company and message. Ours also has phone and service. Budget, timeline and file are behind "Add a budget, timeline or file", so the card stays short
- On this page the names of the fields are inside the fields, as in the reference (`bare` on the `x-form` components). Screen readers still get a normal label
- The reference shows opening hours. We show our response time, because we have no fixed hours
- `x-area-map` is the saved map for the About page and, with `wide`, for this page. It hides itself when the address is no longer in Sector 62
- The header photo is `public/images/page-contact.webp` (Unsplash)

## Blog page

Reference: https://nayonacademy.com/html/fexo/blog-grid.html

Photo header, articles as cards (3 columns, 6 on a page), round page numbers. Category pages use the same layout and add the category description.

- The reference shows the number of comments. We have no comments, so the card shows the reading time, counted from the text
- The category on a card opens the category page. The old row of category buttons is gone, as in the reference
- The picture of a card comes from the admin panel. Without one, the card uses `public/images/blog/<address of the post>.webp`, else one of two general photos. If the address of a post changes, rename its file too
- Page numbers are in `partials/pagination`, also used by the client reviews page
- The header photo is `public/images/page-blog.webp`. All photos are from Unsplash

## Article page

Reference: https://nayonacademy.com/html/fexo/blog-details.html

Photo header, then two columns. Left: picture, author line, title, text, tags and share links, related articles, question form. Right: search, categories, recent posts, popular tags. On a phone the right column comes last.

- The header says "Blog Details" as in the reference, but the main heading (H1) is the title of the article, for Google
- The reference has comments. We have none in the database, so related articles of the same category use that place and look
- "Leave a Reply" became "Ask Us a Question". It is not published: it arrives under Leads and by email, with the title of the article
- Tags are not typed in. `BlogPost::TOPICS` is a list of words, and an article gets a tag when it uses the word at least twice. A tag opens a search for the word. Add new words to that list
- Search looks at the title, category, summary and text. Result pages stay out of Google
- Share links are plain links, without code from the social networks
- In the text of an article, two pictures in one paragraph stand side by side, and `<cite>Name</cite>` at the end of a quote shows the name with a green line

## Privacy policy and terms

Fexo has no page like these. Photo header, a light grey box with the summary and the date, then the text in a narrow column. Both use `x-legal-page`, and the text is in `pages/privacy` and `pages/terms`. The header photo is `public/images/page-legal.webp` (Unsplash).

## 404 page

Reference: https://nayonacademy.com/html/fexo/404.html

Photo header, a large "404", a short text and a button to the homepage.

- The picture of the reference belongs to the template. We drew our own "404" with a magnifying glass as the zero
- Added: a button to the contact page and four popular pages, so visitors find their way back
- The header photo is `public/images/page-404.webp` (Unsplash)
- The other error pages (such as 500 and 503) stay plain on purpose (`errors/layout`). They must open when the database or the built CSS is not available

## Notes

- Numbers are counted from the database. The "+" after projects and services is part of the design
- Sliders, counting numbers and scroll effects are in `resources/js/home.js`. They stop for visitors who ask for less motion
- The footer always shows Facebook, X, LinkedIn and YouTube. An icon becomes a link when its address is saved in the admin panel, under Company settings
- Team cards (homepage, About, Team page) follow the same rule. A member's addresses are saved in the admin panel, under Team
- Photos are free Unsplash pictures in `public/images`: `home`, `about`, `blog` and one `page-….webp` for each page header. A service card uses `service-<slug>.webp`
