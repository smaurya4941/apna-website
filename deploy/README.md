# Deploying to Hostinger

For web or cloud hosting plans with SSH. The script keeps the app outside `public_html` and links only its `public` folder there.

## Before the first install (in hPanel)

1. Add the subdomain as a **PHP/HTML website**, not a Node.js app.
2. Advanced > PHP Configuration: choose **PHP 8.3** or newer.
3. Databases > Management: create an empty **MySQL database** and user. Keep the password ready.
4. Advanced > SSH Access: enable SSH.

## First install

```bash
cd ~ && git clone https://github.com/smaurya4941/apna-website.git apna-website-app
bash ~/apna-website-app/deploy/hostinger.sh
```

It asks for the database details and a new admin login. If it stops, fix the reason it shows and run it again.

## Update after a push to GitHub

The script does not back up the database. Before an update with database changes, export a copy from phpMyAdmin in hPanel.

```bash
bash ~/apna-website-app/deploy/hostinger.sh
```

## Email and automatic tasks (once)

1. hPanel > Emails: create a mailbox on our domain, for example `hello@…`. Emails sent under other addresses, such as Gmail, are refused or land in spam.
2. Run this and enter the mailbox and its password. Both stay in `.env` on the server:

   ```bash
   bash ~/apna-website-app/deploy/hostinger.sh mail
   ```

3. hPanel > Advanced > Cron Jobs: add the line the script prints at the end of an update, for every minute.
4. Admin panel > Company settings: enter who gets the alerts, save, and press **Send a test email**. "Email" and "Automatic tasks" must both be green.
5. Send a test enquiry from the contact page. The alert should arrive within a minute.

Until email works, enquiries are still saved and shown under Leads.

## Good to know

- `SITE_NOINDEX=true` in `.env` keeps this test copy out of Google. For the real website, set it to `false`.
- After changing `.env`, run the script again so the change takes effect.
- Errors are written to `~/apna-website-app/storage/logs/laravel.log`.
- `public/build` is part of the repository, so the server does not need Node.js. Run `npm run build` before pushing design changes.
