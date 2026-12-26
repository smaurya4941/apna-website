#!/bin/bash
#
# Installs or updates this website on Hostinger web hosting (over SSH).
#
#   First time:  cd ~ && git clone https://github.com/smaurya4941/apna-website.git apna-website-app
#                bash ~/apna-website-app/deploy/hostinger.sh
#   Update:      bash ~/apna-website-app/deploy/hostinger.sh
#   Email setup: bash ~/apna-website-app/deploy/hostinger.sh mail
#
# The app stays outside public_html; only its "public" folder is linked there,
# so files such as .env can never be opened in a browser.

set -euo pipefail

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
BACKUP_DIR="$HOME/apna-website-backups"
INSTALLED="$APP_DIR/storage/app/.installed"
STAMP="$(date +%Y%m%d-%H%M%S)"

say() { printf '\n==> %s\n' "$1"; }
fail() { printf '\nSTOPPED: %s\n' "$1" >&2; exit 1; }

# ask VARIABLE "Question" [default]
ask() {
    local answer
    read -r -p "$2${3:+ [$3]}: " answer
    answer="${answer:-${3:-}}"
    [ -n "$answer" ] || fail "This value is needed."
    printf -v "$1" '%s' "$answer"
}

ask_secret() {
    local answer
    read -r -s -p "$2 (hidden while typing): " answer
    echo
    [ -n "$answer" ] || fail "This value is needed."
    printf -v "$1" '%s' "$answer"
}

# set_env KEY VALUE: replace or add one line in .env, safely quoted.
set_env() {
    ENV_FILE="$APP_DIR/.env" ENV_KEY="$1" ENV_VALUE="$2" "$PHP" -r '
        [$file, $key, $value] = [getenv("ENV_FILE"), getenv("ENV_KEY"), getenv("ENV_VALUE")];
        $line = $key."=\"".addcslashes($value, "\\\"\$")."\"";
        $lines = array_filter(
            file($file, FILE_IGNORE_NEW_LINES),
            fn ($old) => ! preg_match("/^#?\s*".preg_quote($key, "/")."=/", $old),
        );
        file_put_contents($file, implode("\n", [...$lines, $line])."\n");
    '
}

# --- PHP and Composer ---------------------------------------------------------
PHP=""
for candidate in "${PHP_BIN:-}" "$(command -v php || true)" /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php /opt/alt/php82/usr/bin/php; do
    if [ -n "$candidate" ] && [ -x "$candidate" ] && "$candidate" -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);'; then
        PHP="$candidate"
        break
    fi
done
[ -n "$PHP" ] || fail "PHP 8.2 or newer was not found. Set it in hPanel: Advanced > PHP Configuration."

# --- Email (hostinger.sh mail) ------------------------------------------------
if [ "${1:-}" = "mail" ]; then
    cd "$APP_DIR"
    [ -f "$INSTALLED" ] || fail "Install the website first: run this script without \"mail\"."

    echo "The website sends its emails from this address: a Gmail account or a mailbox from hPanel."
    ask MAILBOX "Email address"
    case "$MAILBOX" in
        *@gmail.com)
            echo "Gmail needs an app password, not your normal one: https://myaccount.google.com/apppasswords"
            ask_secret MAILBOX_PASS "App password, 16 letters"
            MAILBOX_PASS="${MAILBOX_PASS// /}"
            [ "${#MAILBOX_PASS}" -eq 16 ] || fail "An app password has 16 letters. Nothing was changed."
            MAIL_SERVER="smtp.gmail.com"
            ;;
        *)
            ask_secret MAILBOX_PASS "Password of the mailbox"
            ask MAIL_SERVER "Mail server" "smtp.hostinger.com"
            ;;
    esac

    set_env MAIL_MAILER smtp
    set_env MAIL_SCHEME smtps
    set_env MAIL_HOST "$MAIL_SERVER"
    set_env MAIL_PORT 465
    set_env MAIL_USERNAME "$MAILBOX"
    set_env MAIL_PASSWORD "$MAILBOX_PASS"
    set_env MAIL_FROM_ADDRESS "$MAILBOX"
    unset MAILBOX_PASS
    "$PHP" artisan config:cache

    say "Saved. Now open Company settings in the admin panel and press \"Send a test email\"."
    exit 0
fi

COMPOSER_BIN="$(command -v composer2 || command -v composer || true)"
[ -n "$COMPOSER_BIN" ] || fail "Composer was not found."

run_composer() {
    if "$PHP" "$COMPOSER_BIN" --version 2>/dev/null | grep -q 'Composer version 2'; then
        "$PHP" "$COMPOSER_BIN" "$@"
    else
        "$COMPOSER_BIN" "$@"
    fi
}

cd "$APP_DIR"
artisan() { "$PHP" artisan "$@"; }

say "Using PHP $("$PHP" -r 'echo PHP_VERSION;')"

# --- Settings (first time only) -----------------------------------------------
if [ ! -f "$INSTALLED" ]; then
    ask DOMAIN "Website address, without https://" "apna.kareonsherbal.com"

    # A subdomain is either its own website or a folder inside the main website.
    WEB_DIR="$HOME/domains/$DOMAIN/public_html"
    if [ ! -d "$HOME/domains/$DOMAIN" ]; then
        WEB_DIR="$HOME/domains/${DOMAIN#*.}/public_html/${DOMAIN%%.*}"
        [ -e "$WEB_DIR" ] || fail "No folder found for $DOMAIN. Add it in hPanel first as a PHP/HTML website."
    fi

    echo
    echo "Now the MySQL database you created in hPanel (Databases > Management)."
    ask DB_NAME "Database name"
    ask DB_USER "Database user" "$DB_NAME"
    ask_secret DB_PASS "Database password"

    echo
    echo "Now the admin login for this website. Use a new password: this site is on the internet."
    ask ADMIN_MAIL "Admin email"
    ask_secret ADMIN_PASS "Admin password, at least 12 characters"
    [ "${#ADMIN_PASS}" -ge 12 ] || fail "The admin password must have at least 12 characters."

    export DB_PASS DB_PORT="${DB_PORT:-3306}"
    if ! "$PHP" -r '
        try { new PDO("mysql:host=localhost;port=".getenv("DB_PORT").";dbname=".$argv[2], $argv[1], getenv("DB_PASS")); }
        catch (Throwable $e) { fwrite(STDERR, $e->getMessage()."\n"); exit(1); }
    ' "$DB_USER" "$DB_NAME"; then
        fail "Could not open the database. Check its name, user and password, then run this again."
    fi
else
    say "Updating the code"
    git pull --ff-only
fi

say "Installing PHP packages"
run_composer install --no-dev --optimize-autoloader --no-interaction --no-progress

if [ ! -f "$INSTALLED" ]; then
    say "Writing the settings file"
    [ -f .env ] || cp .env.example .env
    chmod 600 .env
    set_env APP_ENV production
    set_env APP_DEBUG false
    set_env APP_URL "https://$DOMAIN"
    set_env SITE_NOINDEX true
    set_env LOG_LEVEL warning
    set_env DB_CONNECTION mysql
    set_env DB_HOST localhost
    set_env DB_PORT "$DB_PORT"
    set_env DB_DATABASE "$DB_NAME"
    set_env DB_USERNAME "$DB_USER"
    set_env DB_PASSWORD "$DB_PASS"
    set_env SESSION_SECURE_COOKIE true
    set_env ADMIN_EMAIL "$ADMIN_MAIL"
    unset DB_PASS DB_PORT
    artisan config:clear
    grep -Eq '^APP_KEY="?base64:' .env || artisan key:generate --force
fi

# --- Database and files -------------------------------------------------------
say "Updating the database"
artisan migrate --force

if [ ! -f "$INSTALLED" ]; then
    # The password is only used here; it is not kept in .env.
    ADMIN_PASSWORD="$ADMIN_PASS" artisan db:seed --force
    unset ADMIN_PASS
fi

[ -L public/storage ] || ln -s "$APP_DIR/storage/app/public" public/storage

if [ ! -f "$INSTALLED" ]; then
    say "Connecting $DOMAIN"
    if [ "$(readlink "$WEB_DIR" 2>/dev/null || true)" != "$APP_DIR/public" ]; then
        if [ -e "$WEB_DIR" ] || [ -L "$WEB_DIR" ]; then
            echo "This folder will be replaced: $WEB_DIR"
            echo "It contains:"
            ls -A "$WEB_DIR" | head -20
            read -r -p "Move it to $BACKUP_DIR and continue? Type yes: " reply
            [ "$reply" = "yes" ] || fail "Nothing was replaced. Run this again when ready."
            mkdir -p "$BACKUP_DIR"
            mv "$WEB_DIR" "$BACKUP_DIR/$DOMAIN-$STAMP"
        fi
        ln -s "$APP_DIR/public" "$WEB_DIR"
    fi
    touch "$INSTALLED"
fi

say "Preparing the website for speed"
artisan config:cache
artisan route:cache
artisan view:cache

cat <<CRON

If you have not done it yet, add this cron job in hPanel (Advanced > Cron Jobs, type PHP, every minute):

${APP_DIR#"$HOME"/}/artisan schedule:run

It sends failed emails again and publishes scheduled posts.
Company settings in the admin panel shows whether it is running.
CRON

say "Done: $(grep '^APP_URL=' .env | cut -d= -f2- | tr -d '"')"
