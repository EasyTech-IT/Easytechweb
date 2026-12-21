# EasyTech Digital Table Signage Platform (Tichaufsteller)

A robust, production-ready SaaS platform for managing digital table displays and advertising players on IONOS Webhosting (PHP 8.x + MySQL).

## Features
- **Strict 2-Layer Architecture**: Complete separation between admin/customer dashboards and the ultra-lean ES5 display player.
- **Display Player (`/display/player.php`)**: Optimized for Android 4.4.2+ tablets with hardware-accelerated fade transitions, 60-second heartbeat loop, battery reporting, and offline fallback caching.
- **Admin Dashboard (`/admin/index.php`)**: Full oversight of companies, devices, global advertisement campaigns, system alerts, and customer reviews.
- **Customer Portal (`/portal/index.php`)**: Self-service platform for pairing tablets, uploading media (images/videos), configuring schedules, and managing anti-theft PINs.
- **Security**: PDO prepared statements, password hashing (Blowfish), MIME-type file validation, secure `.htaccess` protection against sensitive file exposure.

---

## IONOS Deployment Instructions

1. **Upload Files**:
   Upload the complete contents of this repository to your IONOS webhosting root directory (or a subdirectory like `/tichaufsteller/`).

2. **Database Setup**:
   - Log in to your IONOS MySQL database management (phpMyAdmin).
   - Import the `database.sql` schema file to create all required tables (`users`, `devices`, `media`, `schedules`, `ads_campaigns`, `reviews`, `alerts`).

3. **Configure Database Connection**:
   Open `api/config.php` and update your database credentials:
   ```php
   $host = 'localhost';
   $dbname = 'db_your_database_name';
   $username = 'your_db_user';
   $password = 'your_db_password';
   ```

4. **Default Admin Account**:
   Create your initial admin user in the database or via the registration flow by setting the `role` column in the `users` table to `admin`.

5. **Directory Permissions**:
   Ensure the `uploads/` directory is writable by the webserver (`chmod 755` or `777` depending on IONOS environment).
