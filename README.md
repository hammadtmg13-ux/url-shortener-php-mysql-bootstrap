# LinkShort - URL Shortener with Click Analytics

LinkShort is a simple URL shortener built with HTML, CSS, JavaScript, Bootstrap 5, MySQL and PHP. Paste a long URL, get a short link like linkshort.ly/aB3xK9, and track every click.

## Features

- Shorten any long URL into a clean short link
- Optional custom alias, for example linkshort.ly/portfolio
- Random 6 character codes when no alias is given
- Click tracking: every visit through a short link is counted
- Dashboard stats: total links, total clicks, custom aliases and clicks today
- Copy any short link to the clipboard in one click
- QR code for every short link, ready to share or print
- Delete links with a confirmation step
- Search friendly table of all links with clicks and creation date
- Dark modern theme with a cyan to blue gradient navbar

## Tech Stack

- HTML, CSS, JavaScript and Bootstrap 5 for the frontend
- PHP with PDO for safe database queries
- MySQL for storing links and click counts
- qrcodejs for QR code generation

## Setup

1. Import `database.sql` into MySQL to create the `linkshort_db` database and the `links` table with sample data.
2. Open `config.php` and set your MySQL host, database name, username and password.
3. Place the project folder in your web server directory, for example `htdocs` in XAMPP.
4. Open `http://localhost/url-shortener-php-mysql/` in your browser.

## How It Works

- `index.php` is the dashboard with the shorten form, stats cards and links table.
- `shorten.php` validates the URL, generates a code or uses the custom alias, and saves the link.
- `redirect.php` takes `?code=xxx`, adds one to the click count and redirects to the long URL.
- `delete_link.php` deletes a link by its id.
- `stats.php` returns the dashboard numbers as JSON.

## Sample Data

The project ships with 18 sample links, 1,284 total clicks, 6 custom aliases and 47 clicks today. The most clicked link is the portfolio at 342 clicks.

Built by Hammad Khan.
