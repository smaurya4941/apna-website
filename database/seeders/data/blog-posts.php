<?php

// First blog articles, by address. Later changes belong in the database.
// Also read by the 2026_12_26_120000 migration, which replaces the short first versions on installed websites.
// Prices must match the starting prices in services.php. Do not add statistics without a source.
return [
    'laravel-vs-mern-for-business-applications' => [
        'title' => 'Laravel vs MERN for Business Applications',
        'category' => 'tech-stacks',
        'meta_title' => 'Laravel vs MERN: Which Suits Your Business?',
        'excerpt' => 'Laravel and the MERN stack can both run a serious business application. The better choice depends on your data, your screens and the people who will maintain it.',
        'meta_description' => 'Laravel or MERN for your business application? Compare data, real-time features, cost and maintenance, with clear advice on when to choose each.',
        'content' => <<<'HTML'
<p>Both options can run a serious business application. The question is which one makes your particular project simpler to build and cheaper to look after. This guide compares them from a business owner's point of view.</p>
<h2>What each one is</h2>
<p><strong>Laravel</strong> is a framework for PHP. It usually works with a relational database such as MySQL, and comes with ready-made parts for sign-in, permissions, forms, emails and background jobs.</p>
<p><strong>MERN</strong> stands for MongoDB, Express, React and Node.js. It is a set of separate tools that use JavaScript in both the browser and the server. You choose and connect more of the parts yourself.</p>
<h2>Where Laravel is usually the better fit</h2>
<ul>
<li>Your data is strongly connected: customers have orders, orders have items, items affect stock.</li>
<li>The system is mostly forms, lists, approvals and reports.</li>
<li>You need roles, invoices, emails and exports early on.</li>
<li>You want to run on ordinary, affordable hosting.</li>
</ul>
<p>CRMs, school systems, billing and inventory tools often fall into this group.</p>
<h2>Where MERN is usually the better fit</h2>
<ul>
<li>Screens must update live, such as chat, tracking or shared editing.</li>
<li>The product behaves more like an app than a set of pages.</li>
<li>Your own developers already work in JavaScript.</li>
<li>The shape of your data varies a lot from record to record.</li>
</ul>
<h2>What does not decide it</h2>
<p>Neither choice is secure or fast by itself. Both can be built well or badly. Access rules, input checks, sensible database design, updates and backups matter more than the name of the framework.</p>
<p>It is also not always one or the other. A common combination is a Laravel application with React for the few screens that need to be highly interactive.</p>
<h2>Four questions to ask before you choose</h2>
<ol>
<li>Which three screens will people use most, and do they need to update live?</li>
<li>How connected is our data, and which reports do we need from it?</li>
<li>Who will maintain the system in three years?</li>
<li>Where will it be hosted, and what will that cost each month?</li>
</ol>
<h2>Our short answer</h2>
<p>For an internal system built around records and reports, we would normally start with <a href="/services/laravel-development">Laravel</a>. For a real-time or highly interactive product, we would look at <a href="/services/mern-stack-development">the MERN stack</a> first. If you are unsure, <a href="/contact">describe your main screens to us</a> and we will explain which one we would pick and why.</p>
HTML,
    ],

    'cost-of-building-a-school-management-system' => [
        'title' => 'Cost of Building a School Management System',
        'category' => 'software-costs',
        'meta_title' => 'School Management System Cost in India',
        'excerpt' => 'What decides the price of a school management system, how a custom build compares with a subscription, and how to start small.',
        'meta_description' => 'What does a school management system cost? See the features that change the price, how custom compares with a subscription, and how to start small.',
        'content' => <<<'HTML'
<p>Two schools with the same number of students can receive very different quotes. The price depends less on the size of the school and more on which daily tasks the system has to handle.</p>
<h2>Where our prices start</h2>
<p>In our <a href="/project-estimator?service=school-management-software">cost estimator</a>, a school management system starts at ₹80,000, with a typical first version taking about six weeks. More modules, integrations and data to move raise that figure. Treat it as a starting point for a conversation, not a final quote.</p>
<h2>What changes the price</h2>
<ul>
<li><strong>Modules.</strong> Admissions, attendance and fees are a common start. Exams, library, transport and hostel each add work.</li>
<li><strong>Fee rules.</strong> Instalments, sibling discounts, late fees and refunds need more care than one fixed fee.</li>
<li><strong>Report cards.</strong> Matching your board, grading rules and exact print format takes time.</li>
<li><strong>Online payments and messages.</strong> Payment gateways, SMS and WhatsApp providers also charge their own fees.</li>
<li><strong>Devices.</strong> Biometric or RFID attendance depends on the machines you already have.</li>
<li><strong>Old data.</strong> Clean spreadsheets are quick to import. Paper registers are not.</li>
</ul>
<h2>Custom system or subscription?</h2>
<p>A subscription is quicker to start and spreads the cost. It suits schools whose process is close to the standard one. Check whether the price rises with every student, and how you would get your data out if you leave.</p>
<p>A custom system costs more at the beginning. It makes sense when your fee structure or reports do not fit ready-made products, or when per-student charges have become a large yearly bill.</p>
<p>To compare fairly, add up <strong>five years</strong> of each option, including hosting, support, messages and changes.</p>
<h2>Costs that are easy to forget</h2>
<ul>
<li>Hosting, domain and backups every year</li>
<li>Staff training, especially at the start of a session</li>
<li>Changes to report cards or fee rules</li>
<li>Support during admissions and results, when the system is busiest</li>
</ul>
<h2>How to keep the first version affordable</h2>
<p>Begin with the task that takes the most staff time today. For many schools that is fee collection. Run it for a term, fix what teachers and accountants find awkward, then add the next module.</p>
<p>See <a href="/services/school-management-software">what our school management system can include</a>, or <a href="/contact?service=school-management-software">send us your list of modules</a> for a quote.</p>
HTML,
    ],

    'why-every-business-needs-a-website-in-2026' => [
        'title' => 'Why Your Business Still Needs Its Own Website',
        'category' => 'business-growth',
        'meta_title' => 'Why Your Business Still Needs a Website',
        'excerpt' => 'Social media pages and marketplace listings are useful, but you do not control them. Here is what your own website adds, and when a simple one is enough.',
        'meta_description' => 'You have Instagram and a Google listing. Do you still need a website? See what your own site adds, what it should contain and when a simple one is enough.',
        'content' => <<<'HTML'
<p>Many businesses get their first customers through Instagram, WhatsApp or a marketplace. That works, and there is no reason to stop. A website does a different job: it is the one place online that you control.</p>
<h2>What your own website adds</h2>
<h3>Answers before the first call</h3>
<p>Customers want to know what you offer, where you work, roughly what it costs and whether you have done it before. A clear page answers this at any hour, and the people who then call are better informed.</p>
<h3>A chance to be found in search</h3>
<p>Someone searching for a service in your area may never open a social media app. A page about each service gives Google something to show them.</p>
<h3>Independence</h3>
<p>Accounts get locked, rules change and reach goes up and down. Your domain, your content and your customer enquiries stay with you.</p>
<h3>Trust</h3>
<p>A website on your own domain with a real address, a phone number and examples of your work makes it easier for a new customer to believe you are who you say you are.</p>
<h2>What a small business website should contain</h2>
<ol>
<li>One sentence that says what you do and for whom</li>
<li>A page for each main service</li>
<li>Photos of your real work, team or shop</li>
<li>A phone number, WhatsApp link and short enquiry form</li>
<li>Your address, service area and opening hours</li>
</ol>
<p>That is often enough. You do not need twenty pages, animations or a chatbot to begin.</p>
<h2>When you can wait</h2>
<p>If you are still testing an idea, a Google Business Profile and one active social media page may be enough for a few months. Buy your domain name early, though, so nobody else takes it.</p>
<h2>What to plan for</h2>
<p>Besides the build, budget for a yearly domain and hosting fee, and an hour now and then to keep prices, photos and contact details correct. An outdated website can do more harm than a small one.</p>
<p>Our business websites start at ₹30,000 in the <a href="/project-estimator?service=business-website-development">cost estimator</a>. Read more about <a href="/services/business-website-development">how we build business websites</a>, or see <a href="/blog/common-website-mistakes-businesses-make">the mistakes we would avoid</a>.</p>
HTML,
    ],

    'crm-vs-erp-explained' => [
        'title' => 'CRM vs ERP Explained',
        'category' => 'tech-stacks',
        'meta_title' => 'CRM vs ERP: The Difference in Plain Words',
        'excerpt' => 'A CRM looks after customers and sales. An ERP looks after money, stock and people. Here is how to tell which one you need first.',
        'meta_description' => 'CRM vs ERP in plain words: what each one does, how they overlap, and simple signs that tell you which one your business needs first.',
        'content' => <<<'HTML'
<p>Both are business software, both hold a lot of data, and sellers often use the names loosely. The difference is simple: a CRM helps you <strong>win and keep customers</strong>, while an ERP helps you <strong>run the work behind the sale</strong>.</p>
<h2>What a CRM does</h2>
<p>CRM stands for Customer Relationship Management. It keeps every enquiry, call, quote and follow-up in one place, so your sales team knows who to contact next. Typical parts are:</p>
<ul>
<li>Lead lists from your website, calls and campaigns</li>
<li>A sales pipeline with stages</li>
<li>Reminders and follow-ups</li>
<li>The full history of each customer</li>
</ul>
<h2>What an ERP does</h2>
<p>ERP stands for Enterprise Resource Planning. It connects the departments that deliver and account for the work:</p>
<ul>
<li>Accounts and invoicing</li>
<li>Purchasing and stock</li>
<li>Production or project planning</li>
<li>Staff, attendance and payroll</li>
</ul>
<h2>An example</h2>
<p>A furniture maker receives an enquiry for ten desks. The CRM records the enquiry, the quote and three follow-up calls. When the customer says yes, the ERP reserves the wood, plans the work, creates the invoice and records the payment.</p>
<h2>Which one do you need first?</h2>
<p><strong>Start with a CRM if</strong> enquiries get forgotten, two people call the same customer, or nobody can say how many open quotes you have.</p>
<p><strong>Start with an ERP, or one part of it, if</strong> sales are steady but stock never matches, invoices go out late, or the month-end takes a week of copying between spreadsheets.</p>
<p>Many small businesses do not need a full ERP. An accounting package plus one custom tool for stock or orders can be enough for years.</p>
<h2>Do they need to be connected?</h2>
<p>Eventually it helps. When a won deal creates the order by itself, nobody types it twice. You can begin with one system, as long as it offers a way to exchange data later. Ask about an API or at least a clean export before you buy.</p>
<h2>A sensible first step</h2>
<p>Write down the three problems that cost you the most time each week, and note whether they happen before or after the sale. That list will usually point to the right system better than any product demo.</p>
<p>If the problems are on the sales side, see <a href="/services/crm-development">how we build custom CRMs</a>. If you are not sure, <a href="/contact">send us the list</a>.</p>
HTML,
    ],

    'how-much-does-custom-software-cost' => [
        'title' => 'How Much Does Custom Software Cost?',
        'category' => 'software-costs',
        'meta_title' => 'How Much Does Custom Software Cost in India?',
        'excerpt' => 'What you are really paying for in a software project, why quotes differ so much, and how to get a figure you can rely on.',
        'meta_description' => 'What drives the cost of custom software, why quotes differ so much, our own starting prices in rupees, and how to get a figure you can rely on.',
        'content' => <<<'HTML'
<p>"It depends" is true, but not very helpful. This article explains what it depends on, so you can judge a quote instead of only comparing totals.</p>
<h2>Our own starting prices</h2>
<p>These are the base figures in our <a href="/project-estimator">cost estimator</a>:</p>
<table>
<thead><tr><th>Project</th><th>Starts at</th><th>Typical time</th></tr></thead>
<tbody>
<tr><td>Business website</td><td>₹30,000</td><td>About 2 weeks</td></tr>
<tr><td>Custom CRM</td><td>₹75,000</td><td>About 5 weeks</td></tr>
<tr><td>School management system</td><td>₹80,000</td><td>About 6 weeks</td></tr>
</tbody>
</table>
<p>Mobile apps, online shops and desktop software vary too much for one starting figure, so we quote those after a conversation.</p>
<h2>What you are paying for</h2>
<ul>
<li><strong>Understanding the work.</strong> Finding out how your process really runs, including the exceptions.</li>
<li><strong>Screens and rules.</strong> Each type of user, approval step and report adds to the total.</li>
<li><strong>Integrations.</strong> Payment, SMS, accounting and older systems all behave differently.</li>
<li><strong>Moving data.</strong> Old records usually need cleaning first.</li>
<li><strong>Testing and launch.</strong> Skipping this makes the quote lower and the first month harder.</li>
</ul>
<h2>Why two quotes can be far apart</h2>
<p>Often they describe different things. One may include design, data import, training and three months of support, while the other covers only the code. Before comparing prices, ask each supplier for a written list of what is included and what is not.</p>
<h2>Costs after launch</h2>
<p>Plan for hosting, backups, security updates and small changes. Ask what support costs per month, how quickly problems are answered and who owns the source code.</p>
<h2>How to spend less without regretting it</h2>
<ol>
<li><strong>Start with one process.</strong> Pick the one that wastes the most time and leave the rest for later.</li>
<li><strong>Use ready-made parts.</strong> There is no reason to build your own payment system or email service.</li>
<li><strong>Decide quickly.</strong> One person who can approve things saves weeks.</li>
<li><strong>Check that you need custom software at all.</strong> If an existing product covers most of your needs, begin there.</li>
</ol>
<h2>How to get a reliable figure</h2>
<p>Send a one-page description: who will use the system, the five most important tasks, the tools it must connect to and your target date. That is enough for a useful first estimate. You can <a href="/contact">send it to us here</a>, or try the <a href="/project-estimator">estimator</a> for a rough range first.</p>
HTML,
    ],

    'benefits-of-admin-dashboards' => [
        'title' => 'Benefits of Admin Dashboards',
        'category' => 'business-growth',
        'meta_title' => 'Admin Dashboards: Benefits and What to Show',
        'excerpt' => 'A good dashboard answers the questions you ask every morning. Here is what it can do for you, what to put on it and what to leave out.',
        'meta_description' => 'What an admin dashboard can do for your business, which numbers to put on it, what to leave out, and when a spreadsheet is still good enough.',
        'content' => <<<'HTML'
<p>Most managers start the day with the same questions. What came in yesterday? What is late? Who needs an answer? If finding out means opening four spreadsheets and calling two people, a dashboard can help.</p>
<h2>What an admin dashboard is</h2>
<p>It is the first screen of your business system. It gathers the most important numbers and tasks in one place and links to the details behind them. The best ones are not only for reading. You can approve, assign or reply from the same screen.</p>
<h2>The benefits</h2>
<ul>
<li><strong>One version of the truth.</strong> Everyone sees the same figures, taken directly from the system.</li>
<li><strong>Problems show up sooner.</strong> An unpaid invoice or low stock level is visible today, not at the end of the month.</li>
<li><strong>Less reporting by hand.</strong> Nobody has to prepare the same summary every Monday.</li>
<li><strong>Clear responsibility.</strong> Each open item has an owner and a date.</li>
<li><strong>Controlled access.</strong> Sales staff see their leads, accountants see payments, and owners see both.</li>
</ul>
<h2>What to put on it</h2>
<p>Begin with questions, not charts. For each item, ask what you would do differently after seeing it. If the answer is "nothing", leave it out. Useful examples:</p>
<ul>
<li>New enquiries that nobody has answered yet</li>
<li>Orders that are past their promised date</li>
<li>Payments due this week</li>
<li>Items below their minimum stock</li>
<li>Sales this month compared with last month</li>
</ul>
<h2>Common mistakes</h2>
<ul>
<li>Twenty charts on one screen, with nothing standing out</li>
<li>Numbers without a comparison, so nobody knows if they are good</li>
<li>Figures that cannot be opened to see the records behind them</li>
<li>One layout for every role</li>
</ul>
<h2>When a spreadsheet is enough</h2>
<p>If one person updates it and a handful of people read it, a shared spreadsheet is fine. It is time for something better when several people edit the same data, when mistakes are hard to trace, or when the file holds information that not everyone should see.</p>
<p>We build dashboards as part of <a href="/services/laravel-development">custom web applications</a> and <a href="/services/crm-development">CRMs</a>. If you have a spreadsheet that has grown too big, <a href="/contact">tell us what it does</a> and we will suggest a first version.</p>
HTML,
    ],

    'common-website-mistakes-businesses-make' => [
        'title' => 'Common Website Mistakes Businesses Make',
        'category' => 'web-development',
        'meta_title' => '8 Common Website Mistakes and How to Fix Them',
        'excerpt' => 'Eight problems we would check first on any business website, each with a fix you can often make without a redesign.',
        'meta_description' => 'Eight common business website mistakes, from unclear headlines to slow photos and forms nobody checks, with a practical fix for each one.',
        'content' => <<<'HTML'
<p>A website can look good and still bring no enquiries. These are the eight problems we would check first. Most can be fixed without starting again.</p>
<h2>1. Visitors cannot tell what you do</h2>
<p>"Welcome to our website" or "Excellence in everything" says nothing. Use the first heading to name what you offer and who it is for. Ask someone outside your business to look for five seconds and tell you what you sell.</p>
<h2>2. There is no clear next step</h2>
<p>Every page needs one obvious action, such as calling, messaging or asking for a quote. Repeat it at the end of long pages.</p>
<h2>3. Photos are far too large</h2>
<p>Pictures straight from a phone or camera can be several megabytes each. Resize them to the size they are shown at and save them in a modern format such as WebP. This is often the quickest way to a faster website.</p>
<h2>4. It was only checked on a desktop</h2>
<p>Open your website on your own phone, using mobile data. Can you read it without zooming? Can you tap the right button with your thumb? Can you fill in the form?</p>
<h2>5. One page tries to cover every service</h2>
<p>A single "Our services" list gives search engines and customers very little to work with. Give each main service its own page with details, examples and common questions.</p>
<h2>6. The form asks for too much</h2>
<p>Name, a way to reply and a short message are enough for a first contact. Ask for the rest when you speak to the person. Send yourself a test enquiry every month, because broken forms fail silently.</p>
<h2>7. The information is old</h2>
<p>Last year's offer, a wrong phone number or a former employee's name makes visitors doubt everything else. Put a reminder in your calendar to read the whole website twice a year.</p>
<h2>8. Nobody looks after it</h2>
<p>Outdated plugins and missing backups are how many small websites get hacked. Decide who installs updates, where backups are kept and who has the passwords to the domain and hosting.</p>
<h2>Where to start</h2>
<p>Fix the mistakes that stop people from contacting you first: 1, 2 and 6. Then work on photos and the phone layout. Leave the new design until last, because it may turn out that you do not need one.</p>
<p>We can check your website and list what to fix first. See <a href="/services/website-optimization">website optimization</a>, or <a href="/contact">send us your address</a>.</p>
HTML,
    ],

    'seo-basics-for-local-businesses' => [
        'title' => 'SEO Basics for Local Businesses',
        'category' => 'seo',
        'meta_title' => 'Local SEO Basics: A Checklist for Small Business',
        'excerpt' => 'A practical checklist for appearing in Google Search and Maps when people nearby look for what you offer.',
        'meta_description' => 'A practical local SEO checklist: set up your Google Business Profile, ask for reviews the right way, and build service pages people nearby can find.',
        'content' => <<<'HTML'
<p>When someone searches for "dentist near me" or "AC repair in Noida", Google shows a map with a few businesses and a list of websites. Local SEO is the work that helps you appear in both. Much of it costs time rather than money.</p>
<h2>How Google chooses local results</h2>
<p>Google describes three main factors: <strong>relevance</strong> (how well you match the search), <strong>distance</strong> (how far you are from the person or place) and <strong>prominence</strong> (how well known you are, including reviews and links). You cannot change the distance, so work on the other two.</p>
<h2>Step 1: Complete your Google Business Profile</h2>
<ul>
<li>Claim and verify the profile. It is free.</li>
<li>Use your real business name, without added keywords.</li>
<li>Choose the main category that fits best, then add others only if they are true.</li>
<li>Fill in the address or service area, phone number, website and opening hours.</li>
<li>Add recent photos of your shop, team and work.</li>
</ul>
<h2>Step 2: Keep your details the same everywhere</h2>
<p>Your name, address and phone number should match on your website, Google, social media and business directories. Old listings with a previous number confuse customers as well as search engines.</p>
<h2>Step 3: Ask for reviews</h2>
<p>Ask every satisfied customer soon after the work is done, and send them the direct link. Reply to all reviews, including the critical ones, politely and briefly. Never buy reviews or offer rewards for them. It breaks Google's rules, and customers notice.</p>
<h2>Step 4: Build useful service pages</h2>
<p>Create one page for each main service. Explain what is included, how it works, which areas you cover and what people usually ask. Use the words your customers use on the phone.</p>
<p>Make a separate page for another city only when you have something real to say about it, such as projects, staff or prices there. Twenty copies of a page with a different city name do not help.</p>
<h2>Step 5: Measure</h2>
<p>Set up Google Search Console to see which searches show your website. In your Business Profile you can see calls, messages and direction requests. Note the numbers once a month and look for a trend, not daily changes.</p>
<h2>How long does it take?</h2>
<p>Profile changes can show quickly. Pages usually take longer, often a few months in a competitive area. Be careful with anyone who promises first position.</p>
<p>If you would rather have help, see <a href="/services/seo-services">our SEO services</a>. A slow website can also hold you back: <a href="/blog/why-fast-hosting-matters-for-seo">read how hosting affects SEO</a>.</p>
HTML,
    ],

    'why-fast-hosting-matters-for-seo' => [
        'title' => 'Why Fast Hosting Matters for SEO',
        'category' => 'seo',
        'meta_title' => 'Does Hosting Speed Affect SEO?',
        'excerpt' => 'Hosting is one part of website speed. Learn how to tell whether your server is the problem before you pay for a bigger plan.',
        'meta_description' => 'Does hosting affect SEO? Learn how server speed relates to Core Web Vitals, how to test your own server, and what to fix before you pay for a bigger plan.',
        'content' => <<<'HTML'
<p>Hosting does affect SEO, but less directly than many adverts suggest. A faster server will not lift a page that does not answer the search. A slow or unreliable one can hold back a page that does.</p>
<h2>What Google measures</h2>
<p>Google uses three measurements called Core Web Vitals. A page is considered good when most visits meet these limits:</p>
<table>
<thead><tr><th>Measurement</th><th>What it means</th><th>Good</th></tr></thead>
<tbody>
<tr><td>Largest Contentful Paint (LCP)</td><td>How soon the main content appears</td><td>2.5 seconds or less</td></tr>
<tr><td>Interaction to Next Paint (INP)</td><td>How quickly the page reacts to a tap</td><td>200 milliseconds or less</td></tr>
<tr><td>Cumulative Layout Shift (CLS)</td><td>How much the page jumps while loading</td><td>0.1 or less</td></tr>
</tbody>
</table>
<p>They are one of many signals. Useful, relevant content matters more. For visitors, though, the difference is easy to feel, and an impatient visitor does not send an enquiry.</p>
<h2>Which part is the hosting?</h2>
<p>Before anything can appear, the browser waits for the server to answer. This wait is called <strong>time to first byte</strong>. If it is long, your LCP will be late no matter how small your images are. Hosting has little influence on INP and CLS, which depend mostly on how the page is built.</p>
<h2>How to check your own website</h2>
<ol>
<li>Open <a href="https://pagespeed.web.dev/">PageSpeed Insights</a> and test your homepage and one service page.</li>
<li>Look for the time to first byte. Google suggests aiming for 0.8 seconds or less.</li>
<li>Repeat the test at a busy time of day.</li>
</ol>
<p>If the server answers quickly but the page is still slow, look at images, scripts and fonts first. A bigger hosting plan will not fix those.</p>
<h2>Improve what you have first</h2>
<ul>
<li>Turn on page caching, so the server does not build the same page again for each visitor.</li>
<li>Use a supported, recent version of PHP or Node.js.</li>
<li>Remove plugins you do not need.</li>
<li>Choose a server location near your customers, or use a content delivery network.</li>
</ul>
<h2>When to move</h2>
<p>Consider new hosting when the first byte stays slow after these steps, when the website goes down regularly, or when backups and security updates are not included. Plan the move for a quiet day, keep the same addresses and check every important page afterwards.</p>
<p>Not sure where the delay comes from? Our <a href="/services/website-optimization">website optimization service</a> measures it first and includes a hosting review.</p>
HTML,
    ],

    'building-scalable-apis-with-laravel' => [
        'title' => 'Building Scalable APIs with Laravel',
        'category' => 'web-development',
        'meta_title' => 'Building Scalable APIs with Laravel: A Checklist',
        'excerpt' => 'Seven habits that keep a Laravel API quick, safe and easy to change as more apps and customers start using it.',
        'meta_description' => 'Seven practical habits for a Laravel API that stays fast and safe: versioning, API resources, pagination, eager loading, queues, rate limits and tests.',
        'content' => <<<'HTML'
<p>An API usually starts with one mobile app and a few hundred records. Later a partner system connects, the data grows and changes become risky. These seven habits are cheap at the beginning and expensive to add afterwards.</p>
<h2>1. Put a version in the address</h2>
<p>People do not update mobile apps on your schedule. With <code>/api/v1/orders</code> you can release a changed <code>v2</code> while older apps keep working.</p>
<h2>2. Decide what leaves the server</h2>
<p>Returning a model directly exposes every visible column, including ones you add later. API resources list the fields on purpose:</p>
<pre><code>class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' =&gt; $this-&gt;id,
            'status' =&gt; $this-&gt;status,
            'customer' =&gt; new CustomerResource($this-&gt;whenLoaded('customer')),
        ];
    }
}</code></pre>
<h2>3. Never return an unlimited list</h2>
<p>Paginate from the first day. For long lists that change often, cursor pagination avoids slow offsets:</p>
<pre><code>Order::query()-&gt;with('customer')-&gt;orderBy('id')-&gt;cursorPaginate(50);</code></pre>
<h2>4. Watch the number of queries</h2>
<p>Fifty orders that each load their customer separately cause fifty extra queries. Load relations with <code>with()</code>, and add this in a service provider so that the mistake fails during development:</p>
<pre><code>Model::preventLazyLoading(! app()-&gt;isProduction());</code></pre>
<p>Add database indexes for the columns you filter and sort by.</p>
<h2>5. Move slow work to a queue</h2>
<p>Emails, PDF files and calls to other systems do not belong in the request. Put them in a queued job and answer the app straight away. Make sure a job can safely run twice, because sooner or later one will.</p>
<h2>6. Check access and limit requests</h2>
<ul>
<li>Validate all input with form requests.</li>
<li>Use policies, so one customer cannot open another customer's order by changing the number in the address.</li>
<li>Apply rate limits, with stricter ones for sign-in and password reset.</li>
</ul>
<h2>7. Test the contract</h2>
<p>A few feature tests that check status codes and the shape of each response will catch the change that would have broken the app. Keep the documentation next to the code, so both change together.</p>
<h2>And caching?</h2>
<p>Add it when measurements show a need, for data that is read often and changes rarely. Caching too early hides slow queries and creates a new problem: deciding when the stored copy is out of date.</p>
<p>We build and review APIs as part of our <a href="/services/laravel-development">Laravel development</a> work. If yours is slowing down, <a href="/contact?service=laravel-development">tell us what you see</a>.</p>
HTML,
    ],
];
