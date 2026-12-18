<?php
declare(strict_types=1);

/**
 * COPY THIS FILE TO `includes/config.local.php` ON YOUR LIVE SERVER (cPanel / XAMPP).
 * `includes/config.local.php` is ignored by Git (`.gitignore`), keeping your live
 * database password and merchant details 100% private.
 */

// 1. Live MySQL Database Credentials
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'cu_history_jubilee');
define('DB_USER', 'your_cpanel_db_user');
define('DB_PASS', 'your_strong_db_password');

// 2. Initial Super Admin (Seeded ONLY if `admins` table is empty — change after 1st login)
define('DEFAULT_ADMIN_EMAIL', 'admin@history60.cu.ac.bd');
define('DEFAULT_ADMIN_PHONE', '01711000060');
define('DEFAULT_ADMIN_PASSWORD', 'ChangeMe@2027!');

// 3. Official Live Payment Accounts
define('BKASH_MERCHANT_NUMBER', '01711-000060');
define('BANK_ACCOUNT_NUMBER', '0582112000047257');
