# Console & Chill

[Open the booking demo](https://yozienn.github.io/yozienn/console-and-chill/)

Console & Chill is a PHP and MySQL booking system built as an academic project. Customers can browse rooms and check availability, make reservations, and view their bookings. The project also includes administrative screens for room management, booking management, and reporting.

## Local setup

1. Use PHP 8.2, Composer, and MySQL or MariaDB. Enable the PHP PDO MySQL extension.
2. For an Apache/XAMPP setup, put the project in `htdocs/CAC`. Several existing routes use the `/CAC` path. Enable Apache rewrite support and allow the project’s `.htaccess` rules.
3. Run `composer install` from the project directory.
4. Create a local database named `consoleandchill`, then import `database/schema.sql`. The schema starts empty. Use sample rooms and branches to exercise the booking flow.
5. Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the PHP process environment as needed. Open `http://localhost/CAC/public/`.

Email delivery and social sign-in require separate configuration. SMTP settings are read from `SMTP_HOST`, `SMTP_USER`, `SMTP_PASS`, `SMTP_FROM`, and `SMTP_REPLY_TO`. Google uses `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GOOGLE_REDIRECT_URI`. Facebook uses `FACEBOOK_APP_ID`, `FACEBOOK_APP_SECRET`, and `FACEBOOK_REDIRECT_URI`.

This portfolio copy uses a schema-only export. The original image assets and user uploads are absent, so some screens may show missing images. Use this copy for local review.
