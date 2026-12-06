# The Cafe Corner

A coffee-themed PHP and MySQL demo website with a menu, café information, responsive navigation, and a validated order form.

## Features

- Home, About, coffee menu, and order pages
- Responsive layout and navigation
- Validated orders submitted with prepared MySQL statements
- One-time order-form token and post/redirect/get submission flow
- Login checks password hashes using `password_verify()`
- Local database configuration is separate from application code

## Requirements

- PHP 8.0+ with the `mysqli` extension
- MySQL 5.7+ or compatible MariaDB
- Apache 2.4+ or another PHP-capable web server

## Local setup

1. Copy this release folder into your web server's document root.
2. Create the database and import the table definitions for a new installation:

   ```sql
   CREATE DATABASE coffeorder_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

   Then import the schema from the release folder:

   ```sh
   mysql -u root -p coffeorder_db < database/schema.sql
   ```

   These schema statements create tables only. For an existing database, back it up and review the definitions first; `IF NOT EXISTS` will not alter existing tables.

3. Create a dedicated application database account. Replace the example password with a strong local secret:

   ```sql
   CREATE USER 'cafe_app'@'localhost' IDENTIFIED BY 'replace-with-a-strong-local-password';
   GRANT SELECT ON coffeorder_db.account TO 'cafe_app'@'localhost';
   GRANT SELECT, INSERT ON coffeorder_db.order_form TO 'cafe_app'@'localhost';
   ```

4. Create your private local configuration files in the release root:

   ```powershell
   Copy-Item config.example.php config.php
   Copy-Item config.local.example.php config.local.php
   ```

   `config.php` contains the credential-free database connector. Edit `config.local.php` with the database host, username, password, and database name. Both local files are excluded by `.gitignore`; never publish them.

5. Open the site through your web server, for example `http://localhost/The-Cafe-Corner-release/index.php`.

The included `.htaccess` denies direct HTTP requests to local config files on Apache 2.4. Set equivalent access rules if using another web server.

## Database and login notes

`database/schema.sql` contains table structures only; it has no customer orders, account rows, or default credentials. The account password column supports hashes produced by PHP's `password_hash()`.

No default login is included. To enable login, create an account through a trusted private process and store a `password_hash()` result, never a raw password. Existing installations with plaintext passwords or a shorter password column require a private migration and password reset. This project does not modify existing database records.

## Images and licensing

This release includes only the project-created SVG illustrations in `images/`. Original raster photos are not copied because their licenses and any model permissions are unverified. The release pages use the included SVGs so their image references resolve without distributing those photos.

## Privacy and deployment

The order form collects contact and address details. Use test information for portfolio demonstrations; production use requires an appropriate privacy notice, retention policy, access controls, HTTPS, and secure hosting. The pages load some dependencies from external CDNs, which may receive visitor connection metadata.

The login feature has no password-reset or login-throttling workflow and is not a production-ready authentication system.
