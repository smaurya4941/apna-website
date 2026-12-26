<?php

// First text for each service page, by the service's original address. Later changes belong in the database.
// Also read by the 2026_12_26_110100 migration, which fills websites that were installed earlier.
// "process" may be left out: the page then shows Service::STANDARD_PROCESS.
return [
    'business-website-development' => [
        'headline' => 'Business websites that turn visitors into enquiries',
        'intro' => 'Your website is often the first place a customer checks. We design and build fast, clear websites that explain what you do and make it easy to contact you.',
        'features' => [
            ['title' => 'Design around your customers', 'text' => 'We plan each page around the questions your customers ask, with a clear next step on every screen.'],
            ['title' => 'Works on every device', 'text' => 'Layouts are designed for phones first and checked on tablets and desktops.'],
            ['title' => 'Fast loading', 'text' => 'We compress images, keep code light and use caching, so pages open quickly on mobile data too.'],
            ['title' => 'Ready for Google', 'text' => 'Clean headings, page titles, descriptions and structured data help search engines understand your content.'],
            ['title' => 'Easy to update', 'text' => 'An admin panel lets your team change text, photos and blog posts without a developer.'],
            ['title' => 'Enquiries you can track', 'text' => 'Contact forms, call buttons and WhatsApp links bring leads to you, with a record of where they came from.'],
        ],
        'faqs' => [
            'What do you need from us to start?' => 'Your logo, a short description of your services, contact details and any photos you have. If the text is not ready, we can help you plan and write it.',
            'Can you use our existing domain and hosting?' => 'Yes. We check that your hosting suits the new website and tell you before starting if something needs to change.',
        ],
    ],

    'laravel-development' => [
        'headline' => 'Custom Laravel and PHP web applications',
        'intro' => 'We build secure, maintainable web applications with Laravel: customer portals, internal tools, booking systems and APIs that fit the way you work.',
        'features' => [
            ['title' => 'Custom web applications', 'text' => 'Portals, dashboards and business systems built around your workflow, with a role for each type of user.'],
            ['title' => 'APIs and integrations', 'text' => 'We connect payment gateways, SMS, email, accounting tools and mobile apps through documented APIs.'],
            ['title' => 'Security built in', 'text' => 'Laravel protects against SQL injection, cross-site scripting and request forgery. We add access rules and input checks on top.'],
            ['title' => 'Performance', 'text' => 'Efficient database queries, caching and background jobs keep the application quick as your data grows.'],
            ['title' => 'Upgrades and rescue work', 'text' => 'We review older PHP or Laravel projects, fix urgent problems and move them to a supported version.'],
            ['title' => 'Automated tests', 'text' => 'Tests cover the important parts, so new features do not quietly break existing ones.'],
        ],
        'faqs' => [
            'Can you take over a Laravel project built by someone else?' => 'Yes. We first review the code, database and hosting, then share what we found and what we suggest fixing first.',
            'Can a Laravel application also power our mobile app?' => 'Yes. The same application can provide an API, so your website and mobile app share one set of data.',
        ],
    ],

    'mern-stack-development' => [
        'headline' => 'MERN stack development for interactive web apps',
        'intro' => 'MongoDB, Express, React and Node.js let one team build the whole product in JavaScript. We use them for dashboards, real-time tools and products that need to feel instant.',
        'features' => [
            ['title' => 'React interfaces', 'text' => 'Reusable components and responsive screens that update without reloading the page.'],
            ['title' => 'Node.js and Express APIs', 'text' => 'Well-structured APIs with validation, sign-in and access rules for each role.'],
            ['title' => 'MongoDB data design', 'text' => 'Collections and indexes planned around how your app reads and writes data.'],
            ['title' => 'Real-time features', 'text' => 'Live chat, notifications and dashboards that update as things happen.'],
            ['title' => 'Integrations', 'text' => 'Payments, maps, email and third-party services connected through their APIs.'],
            ['title' => 'Deployment', 'text' => 'Setup on your cloud or server, with separate test and live versions.'],
        ],
        'faqs' => [
            'Should we choose MERN or Laravel?' => 'MERN suits highly interactive and real-time products. Laravel is often quicker for business systems with forms, reports and relational data. We recommend one after hearing your requirements.',
            'Will search engines be able to read a React website?' => 'Yes, when it is planned for. Public pages can be rendered on the server so search engines receive complete content.',
            'Can you add React to our existing website?' => 'Usually, yes. We can build one interactive section in React and keep the rest of the website as it is.',
        ],
    ],

    'wordpress-development' => [
        'headline' => 'WordPress websites your team can manage',
        'intro' => 'WordPress is a practical choice when you publish often and want to edit pages yourself. We set it up properly: a clean design, only the plugins you need and sensible security.',
        'features' => [
            ['title' => 'Theme design and setup', 'text' => 'A design that matches your brand, built on a light theme that is easy to maintain.'],
            ['title' => 'Simple editing', 'text' => 'Page sections your team can edit and reuse without breaking the layout.'],
            ['title' => 'WooCommerce shops', 'text' => 'Product pages, cart, payments and shipping for small and medium catalogues.'],
            ['title' => 'Speed and clean-up', 'text' => 'We remove unused plugins, optimise images and add caching to slow websites.'],
            ['title' => 'Security and backups', 'text' => 'Updates, login protection and regular backups that can be restored.'],
            ['title' => 'Moves and redesigns', 'text' => 'We move your website to new hosting or a new design and redirect old links to the right pages.'],
        ],
        'faqs' => [
            'Is WordPress secure?' => 'It can be, when it is kept updated. Most problems come from old plugins, weak passwords and unused themes, so we deal with those first.',
            'Can you fix our current WordPress website instead of rebuilding it?' => 'Often, yes. We check the theme, plugins and hosting, then tell you whether a repair or a rebuild makes more sense.',
            'Will we be able to edit the website ourselves?' => 'Yes. We show your team how to edit pages, add posts and change images before handing over.',
        ],
    ],

    'ecommerce-development' => [
        'headline' => 'E-commerce websites built to sell',
        'intro' => 'We build online shops that are quick to browse and simple to check out from, with an admin panel that keeps products, orders and stock under control.',
        'features' => [
            ['title' => 'Product catalogue', 'text' => 'Categories, search, filters and product options that help shoppers find the right item.'],
            ['title' => 'Simple checkout', 'text' => 'A short checkout designed for phones, with clear delivery charges before payment.'],
            ['title' => 'Online payments', 'text' => 'UPI, cards, net banking and cash on delivery through the payment gateway you choose.'],
            ['title' => 'Orders and stock', 'text' => 'One place to see orders, update their status and know what is running low.'],
            ['title' => 'Shipping and messages', 'text' => 'Connections to courier services, with order updates by email, SMS or WhatsApp.'],
            ['title' => 'Offers and reports', 'text' => 'Discount codes, sales reports and tracking that shows which campaigns bring orders.'],
        ],
        'faqs' => [
            'Which platform do you use for online shops?' => 'It depends on your catalogue and budget. WooCommerce suits many smaller shops. A custom build makes sense when you have special pricing, stock or delivery rules.',
            'Which payment methods can we offer?' => 'UPI, cards, net banking and wallets through a gateway that supports your business, plus cash on delivery. The gateway charges its own fees.',
            'Can you import our existing products?' => 'Yes. If your products are in a spreadsheet or another shop, we can import them after checking the data.',
        ],
    ],

    'app-development' => [
        'headline' => 'Mobile app development for Android and iOS',
        'intro' => 'What should customers be able to do from their phones? Tell us how they book, order or track something today. We map the steps, build a prototype and test it with you before development starts.',
        'features' => [
            ['title' => 'Android and iOS apps', 'text' => 'We build for the devices your customers use and test on different screen sizes.'],
            ['title' => 'Mobile experience', 'text' => 'Short forms, controls within easy reach and clear messages when the connection drops.'],
            ['title' => 'Connected to your systems', 'text' => 'The app works with your existing website, CRM or database through secure APIs.'],
            ['title' => 'Notifications', 'text' => 'Timely reminders and order or booking updates, sent only where they help.'],
            ['title' => 'Security and access', 'text' => 'Secure sign-in, with permissions set for each type of user.'],
            ['title' => 'Store submission', 'text' => 'We prepare the listing, screenshots and privacy details for Google Play and the App Store.'],
        ],
        'faqs' => [
            'Do we need separate apps for Android and iOS?' => 'Not always. One shared codebase can serve both and costs less to maintain. Separate native apps make sense when you depend heavily on device features.',
            'Who owns the store accounts?' => 'You do. We help you open Google Play and Apple developer accounts in your company name and publish the app there.',
            'Does the app need a backend?' => 'If it stores accounts, orders or shared data, yes. We can build it or connect the app to a system you already have.',
        ],
    ],

    'desktop-application-development' => [
        'headline' => 'Desktop applications for everyday business work',
        'intro' => 'Some work belongs on a desktop: billing counters, stock rooms, offices with unreliable internet and machines that need a direct connection. We build desktop software for those situations.',
        'features' => [
            ['title' => 'Built for your process', 'text' => 'Screens and shortcuts arranged around the tasks your staff repeat all day.'],
            ['title' => 'Works offline', 'text' => 'Staff can keep working without internet, and data syncs when the connection returns.'],
            ['title' => 'Printers and devices', 'text' => 'Support for receipt printers, barcode scanners and other equipment you use.'],
            ['title' => 'Billing, stock and records', 'text' => 'Invoices, inventory and customer records in one application, with search and reports.'],
            ['title' => 'Users and backups', 'text' => 'A login for each person, access by role and scheduled backups of your data.'],
            ['title' => 'Replacing old software', 'text' => 'We move data from spreadsheets or an ageing system into the new application.'],
        ],
        'faqs' => [
            'Should we choose desktop or web-based software?' => 'Choose desktop for offline work, device connections or a fixed counter. Choose web-based when people work from different places. Some businesses use both with shared data.',
            'Which operating systems do you support?' => 'Most business requests are for Windows. If you also need macOS or Linux, tell us early so we can choose suitable technology.',
            'Can several computers share the same data?' => 'Yes. The application can use one database on your office network or online, with a separate login for each person.',
        ],
    ],

    'crm-development' => [
        'headline' => 'Custom CRM software built around your sales process',
        'intro' => 'Off-the-shelf CRMs expect you to work their way. We build a CRM that follows your own steps, from first enquiry to repeat order, so your team actually uses it.',
        'features' => [
            ['title' => 'Lead management', 'text' => 'Every enquiry from your website, calls and campaigns in one list, with an owner and a next step.'],
            ['title' => 'Sales pipeline', 'text' => 'Stages that match how you sell, so you can see what is moving and what is stuck.'],
            ['title' => 'Follow-ups', 'text' => 'Reminders and message templates that stop good leads from being forgotten.'],
            ['title' => 'Customer history', 'text' => 'Calls, notes, files and orders on one page for each customer.'],
            ['title' => 'Integrations', 'text' => 'Connections to your website, accounting software, email, SMS and WhatsApp.'],
            ['title' => 'No fee per user', 'text' => 'You own the software, so adding people does not add licence costs.'],
        ],
        'faqs' => [
            'Can you move our data from spreadsheets or another CRM?' => 'Yes. We clean and map the data with you, run a test import and move everything once you have checked it.',
            'Is a custom CRM better than a ready-made one?' => 'Not for everyone. If a ready-made CRM already fits, it is quicker to start. Custom makes sense when your process is unusual or per-user fees keep growing.',
        ],
    ],

    'school-management-software' => [
        'headline' => 'School management software for the whole campus',
        'intro' => 'Bring administrators, teachers, students and parents together in one secure system that replaces registers, spreadsheets and scattered messages.',
        'features' => [
            ['title' => 'Attendance', 'text' => 'Daily attendance by class, with reports and absence messages for parents.'],
            ['title' => 'Fees and receipts', 'text' => 'Fee plans, online payments, receipts and a clear list of dues.'],
            ['title' => 'Exams and report cards', 'text' => 'Marks, grading rules and report cards that match your board and format.'],
            ['title' => 'Parent and student access', 'text' => 'A simple login for attendance, results, fees and notices.'],
            ['title' => 'Library and transport', 'text' => 'Book records, routes and vehicle details, added only if you need them.'],
            ['title' => 'Roles and privacy', 'text' => 'Teachers, accountants and administrators each see only what their work needs.'],
        ],
        'faqs' => [
            'Is there a charge for each student?' => 'No. You own the software, so adding students, teachers or parents does not add licence costs.',
            'Can we start with a few modules?' => 'Yes. Many schools begin with admissions, attendance and fees, then add exams or transport later.',
            'Can you import our student records?' => 'Yes, from spreadsheets or most older systems. You check a test import before the final one.',
        ],
    ],

    'seo-services' => [
        'headline' => 'SEO services for businesses that rely on search',
        'intro' => 'We study how customers search for your services, find the pages they struggle to reach and work first on the changes that can bring relevant visits and enquiries.',
        'features' => [
            ['title' => 'Keyword and competitor research', 'text' => 'We compare the searches that bring visitors to competing sites with your pages, and match customer questions to the right content.'],
            ['title' => 'On-page SEO', 'text' => 'We refine titles, headings, search snippets and internal links so visitors find the right page.'],
            ['title' => 'Technical SEO', 'text' => 'We check crawling, indexing, redirects, duplicate pages and mobile speed, and fix what affects important pages first.'],
            ['title' => 'Local SEO', 'text' => 'We align your Google Business Profile, business listings and location pages with the areas you serve.'],
            ['title' => 'Content improvement', 'text' => 'We update old information, answer questions customers ask before buying and link articles to your services.'],
            ['title' => 'Off-page SEO', 'text' => 'We review backlinks and find relevant directories, publications and partners that could feature you.'],
        ],
        'process' => [
            ['title' => 'Audit', 'text' => 'We review your website, search data and competitors, and record where you stand today.'],
            ['title' => 'Plan', 'text' => 'You receive a list of changes in order of likely value and effort.'],
            ['title' => 'Improve', 'text' => 'We fix technical problems, improve key pages and add the content that is missing.'],
            ['title' => 'Report', 'text' => 'Regular reports show impressions, clicks and enquiries, what changed and what comes next.'],
        ],
        'faqs' => [
            'How long does SEO take?' => 'It usually takes a few months to see a clear change. The time depends on your competition, the history of your website and how quickly changes go live.',
            'Can you guarantee the first position on Google?' => 'No, and nobody honestly can. We agree on goals such as relevant visits and enquiries, and report progress against your starting point.',
        ],
    ],

    'website-optimization' => [
        'headline' => 'Website optimization for speed and conversions',
        'intro' => 'Slow pages lose visitors before they read a word. We find what is holding your website back, fix it and show you the difference with before and after measurements.',
        'features' => [
            ['title' => 'Faster loading', 'text' => 'Smaller images, lighter code, caching and quicker database queries.'],
            ['title' => 'Core Web Vitals', 'text' => 'We work on loading, response time and layout shifts, the page experience signals Google measures.'],
            ['title' => 'Mobile usability', 'text' => 'Readable text, comfortable buttons and forms that are easy to complete on a phone.'],
            ['title' => 'Clearer conversions', 'text' => 'Better placed calls to action and shorter forms, so more visitors become leads.'],
            ['title' => 'Technical SEO fixes', 'text' => 'Broken links, missing descriptions, duplicate pages and indexing problems.'],
            ['title' => 'Hosting review', 'text' => 'We check whether your server and settings are part of the problem.'],
        ],
        'process' => [
            ['title' => 'Measure', 'text' => 'We test your main pages on mobile and desktop and record the results.'],
            ['title' => 'Prioritise', 'text' => 'You see which problems matter most and what each fix involves.'],
            ['title' => 'Fix', 'text' => 'We make the changes on a safe copy, check them, then put them live.'],
            ['title' => 'Compare', 'text' => 'We test again and share the before and after results.'],
        ],
        'faqs' => [
            'Do we need a new website to make it faster?' => 'Usually not. Many slow websites improve a lot with better images, caching and less code. We tell you if a rebuild would cost less in the long run.',
            'Will the design change?' => 'Not unless you want it to. Most speed work happens behind the scenes.',
        ],
    ],

    'google-meta-ads' => [
        'headline' => 'Google and Meta ads that bring the right enquiries',
        'intro' => 'Ads can bring customers quickly, or spend money quickly. We plan, run and improve campaigns on Google, Facebook and Instagram with clear tracking, so you know what each enquiry costs.',
        'features' => [
            ['title' => 'Google Search ads', 'text' => 'Reach people who are already searching for what you sell, in the areas you serve.'],
            ['title' => 'Facebook and Instagram ads', 'text' => 'Introduce your business to a defined audience and bring back people who visited your website.'],
            ['title' => 'Landing pages', 'text' => 'Focused pages that match the ad and make it easy to call, message or fill in a form.'],
            ['title' => 'Conversion tracking', 'text' => 'Forms, calls and orders are tracked, so decisions are based on enquiries and not only clicks.'],
            ['title' => 'Ad text and creatives', 'text' => 'Several versions of text and images, tested against each other.'],
            ['title' => 'Budget control', 'text' => 'Daily limits, excluded searches and regular checks that reduce wasted spend.'],
        ],
        'process' => [
            ['title' => 'Set the goal', 'text' => 'We agree on what counts as a good enquiry, the target area and the budget.'],
            ['title' => 'Prepare', 'text' => 'We set up accounts, tracking, landing pages and the first ads.'],
            ['title' => 'Launch and test', 'text' => 'Campaigns start small. We compare audiences, searches and ad versions.'],
            ['title' => 'Improve', 'text' => 'We move budget to what works and report cost, enquiries and next steps.'],
        ],
        'faqs' => [
            'How much should we spend on ads?' => 'It depends on your area, competition and the value of a customer. We suggest a test budget first and increase it only when the results support it.',
            'Is the ad budget part of your fee?' => 'No. You pay Google or Meta directly for the ads, and our management fee is separate, so you always see what was spent.',
            'Who owns the ad accounts?' => 'You do. We work inside accounts in your business name, so you keep the history and data.',
        ],
    ],

    'social-media-marketing' => [
        'headline' => 'Social media marketing with a plan behind it',
        'intro' => 'Posting regularly is hard when you are running a business. We plan the content, design the posts and keep your pages active and consistent with your brand.',
        'features' => [
            ['title' => 'Content calendar', 'text' => 'A monthly plan of topics, offers and dates that you approve before anything goes live.'],
            ['title' => 'Post and reel design', 'text' => 'Graphics, short videos and captions in one recognisable style.'],
            ['title' => 'Profile setup', 'text' => 'Complete, consistent profiles with the right links, contact buttons and descriptions.'],
            ['title' => 'Messages and comments', 'text' => 'Agreed replies to common questions, with real enquiries passed to your team.'],
            ['title' => 'Paid promotion', 'text' => 'Your best posts shown to a wider local audience when it makes sense.'],
            ['title' => 'Monthly report', 'text' => 'Reach, engagement and enquiries, with what we will change next month.'],
        ],
        'process' => [
            ['title' => 'Understand', 'text' => 'We learn about your customers, competitors and the tone that suits your brand.'],
            ['title' => 'Plan', 'text' => 'You receive a content calendar with topics, formats and dates.'],
            ['title' => 'Create and publish', 'text' => 'We design the posts, get your approval and publish on schedule.'],
            ['title' => 'Review', 'text' => 'We look at what people responded to and adjust the next plan.'],
        ],
        'faqs' => [
            'Which platforms should we use?' => 'The ones your customers use. Instagram and Facebook suit many local and consumer businesses, while LinkedIn suits companies that sell to other companies.',
            'Do we need to provide photos?' => 'Real photos of your work, team and products perform better than stock images. We tell you what to capture and take care of the design.',
            'Do you buy followers?' => 'No. Bought followers do not become customers and can harm your account.',
        ],
    ],
];
