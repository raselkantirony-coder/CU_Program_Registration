<?php
declare(strict_types=1);

/**
 * ============================================================================
 * Central Configuration — Department of History, University of Chittagong
 * 60th Diamond Jubilee & Reunion (1966 - 2026) — Final Lean & Secure Build v8
 * PHP 7.4+ & 8.x Compatible | Zero SMS API Complexity | Full Audit Security
 * ============================================================================
 */

date_default_timezone_set('Asia/Dhaka');

if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

// ---------- 1. MySQL Database Defaults ----------
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_PORT')) define('DB_PORT', '3306');
if (!defined('DB_NAME')) define('DB_NAME', 'cu_history_jubilee');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

// ---------- 2. Event & Auto-Close Schedule (Asia/Dhaka) ----------
if (!defined('EVENT_TIMEZONE'))   define('EVENT_TIMEZONE', 'Asia/Dhaka');
if (!defined('EVENT_DATE_STR'))   define('EVENT_DATE_STR', '2027-01-29 09:00:00');
if (!defined('REG_DEADLINE_STR')) define('REG_DEADLINE_STR', '2027-01-22 23:59:59');
if (!defined('EVENT_DATE_BN'))    define('EVENT_DATE_BN', '২৯ জানুয়ারি ২০২৭');
if (!defined('REG_DEADLINE_BN'))  define('REG_DEADLINE_BN', '২২ জানুয়ারি ২০২৭ রাত ১১:৫৯');

// ---------- 3. Initial Super Admin Bootstrap (Seeded ONLY if `admins` table is empty) ----------
if (!defined('DEFAULT_ADMIN_NAME'))     define('DEFAULT_ADMIN_NAME', 'History 60 Super Admin');
if (!defined('DEFAULT_ADMIN_EMAIL'))    define('DEFAULT_ADMIN_EMAIL', 'admin@history60.cu.ac.bd');
if (!defined('DEFAULT_ADMIN_PHONE'))    define('DEFAULT_ADMIN_PHONE', '01711000060');
if (!defined('DEFAULT_ADMIN_PASSWORD')) define('DEFAULT_ADMIN_PASSWORD', 'Admin@2027');

// ---------- 4. Official Payment Accounts (Manual Merchant & UCB Bank — Zero API Risk) ----------
if (!defined('BKASH_MERCHANT_NUMBER')) define('BKASH_MERCHANT_NUMBER', '01711-000060');
if (!defined('BANK_ACCOUNT_NAME'))     define('BANK_ACCOUNT_NAME', 'CU HISTORY ALUMNI ASSOCIATION');
if (!defined('BANK_ACCOUNT_NUMBER'))   define('BANK_ACCOUNT_NUMBER', '0582112000047257');
if (!defined('BANK_NAME'))             define('BANK_NAME', 'United Commercial Bank PLC');
if (!defined('BANK_BRANCH_NAME'))      define('BANK_BRANCH_NAME', 'OR Nizam Road Branch, Chattogram');
if (!defined('BANK_ROUTING_NUMBER'))   define('BANK_ROUTING_NUMBER', '245155802');
if (!defined('BANK_SWIFT_CODE'))       define('BANK_SWIFT_CODE', 'UCBLBDDH');

function get_manual_payment_accounts(): array
{
    return [
        'bKash' => [
            'title'  => 'বিকাশ মার্চেন্ট পেমেন্ট (bKash Make Payment)',
            'number' => BKASH_MERCHANT_NUMBER,
            'type'   => 'অফিশিয়াল bKash Merchant — অ্যাপের Make Payment অপশন ব্যবহার করুন',
            'note'   => 'বিকাশ Make Payment করার সময় Reference ঘরে আপনার রেজিস্ট্রেশন মোবাইল নাম্বারটি লিখুন। পরিবারের একাধিক সদস্য একই বিকাশ (Sender) নাম্বার থেকে আলাদা পেমেন্ট করতে পারবেন, তবে প্রত্যেকের রেজিস্ট্রেশন মোবাইল ও TrxID আলাদা হতে হবে।',
        ],
        'Bank' => [
            'title'  => BANK_NAME . ' — ' . BANK_BRANCH_NAME,
            'number' => BANK_ACCOUNT_NUMBER,
            'type'   => 'Account Name: ' . BANK_ACCOUNT_NAME . ' | Routing: ' . BANK_ROUTING_NUMBER . ' | SWIFT: ' . BANK_SWIFT_CODE,
            'note'   => 'যেকোনো শাখা বা ব্যাংক অ্যাপ (BEFTN / NPSB / RTGS) থেকে উপরের অ্যাকাউন্টে ফি জমা দিয়ে ডিপোজিট স্লিপ বা অনলাইন রিসিটের ছবি/PDF এবং রেফারেন্স নম্বর দিন।',
        ],
    ];
}

// ---------- 5. Authoritative Server-Side Registration Fees (BDT) ----------
define('FEE_CONFIG', [
    'alumni'       => ['label_bn' => 'প্রাক্তন শিক্ষার্থী (Alumni)', 'amount' => 1000],
    'student'      => ['label_bn' => 'বর্তমান শিক্ষার্থী (Current Students)', 'amount' => 500],
    'faculty'      => ['label_bn' => 'শিক্ষক ও কর্মকর্তা (Faculty)', 'amount' => 1000],
    'spouse_fee'   => 1000,
    'child_fee'    => 500,
    'max_children' => 5,
]);

define('FIXED_DEPARTMENT_BN', 'ইতিহাস বিভাগ, চট্টগ্রাম বিশ্ববিদ্যালয়');
define('TOTAL_BATCHES', 63);
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024); // 5 MB

define('DEVELOPER_NAME', 'Rasel Kanti Rony');
define('DEVELOPER_URL', 'https://raselkantirony-coder.github.io/my-portfolio/');
