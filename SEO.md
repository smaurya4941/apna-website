# SEO Plan

One main search term per service page, so our own pages do not compete with each other.

These terms come from what each page offers. We have **not** checked search volumes yet. Check them in Google Keyword Planner before launch, and in Search Console after it.

## Service pages

| Page | Main search term | Also covers |
|---|---|---|
| `/services/business-website-development` | business website development | company website, small business website |
| `/services/laravel-development` | Laravel development services | PHP web application, Laravel upgrade |
| `/services/mern-stack-development` | MERN stack development | React and Node.js development |
| `/services/wordpress-development` | WordPress website development | WooCommerce, WordPress redesign |
| `/services/ecommerce-development` | e-commerce website development | online shop, UPI payments |
| `/services/app-development` | mobile app development | Android app, iOS app |
| `/services/desktop-application-development` | desktop application development | billing software, offline software |
| `/services/crm-development` | custom CRM development | lead management software |
| `/services/school-management-software` | school management software | fee management, attendance software |
| `/services/seo-services` | SEO services | local SEO, technical SEO |
| `/services/website-optimization` | website speed optimization | Core Web Vitals, slow website |
| `/services/google-meta-ads` | Google Ads management | Facebook ads, Instagram ads |
| `/services/social-media-marketing` | social media marketing services | content calendar, page management |

## Blog posts

Posts answer questions and link to the matching service. They should not aim for the same term as a service page.

| Post | Question it answers | Supports |
|---|---|---|
| Laravel vs MERN | Laravel or MERN for a business? | Laravel, MERN |
| Cost of a school management system | school management system cost | School software |
| Why your business still needs a website | do I need a website? | Websites |
| CRM vs ERP | difference between CRM and ERP | CRM |
| Custom software cost | how much does custom software cost? | Estimator |
| Admin dashboards | what to show on a dashboard | Laravel, CRM |
| Common website mistakes | why does my website get no enquiries? | Optimization |
| Local SEO basics | how to appear on Google Maps | SEO |
| Hosting and SEO | does hosting affect SEO? | Optimization |
| Laravel APIs | how to build a scalable API | Laravel |

## Rules for new pages

- Put the main term near the start of the search title, in the main heading if it reads naturally, and in the first paragraph
- Search title: up to about 65 characters with the company name. Description: 70 to 160 characters. The admin form shows both
- One main heading per page. In blog posts, start with `h2`
- Link to at least one related service or article
- No invented numbers, clients or results. Name the source of every statistic
- Prices in articles must match the starting prices under Services in the admin panel

## At launch

1. Set `APP_URL` to the final domain and `SITE_NOINDEX=false`, then run `php artisan config:cache`
2. Open `/robots.txt` and check that it shows the final sitemap address
3. Make sure the hosting protection does not block Google
4. Test the homepage, a service, an article and the team page in Google's Rich Results Test
5. Add the website to Search Console and submit `/sitemap.xml`
6. Hide the sample reviews, or replace them. The reviews page enters search results by itself once there is a real one
