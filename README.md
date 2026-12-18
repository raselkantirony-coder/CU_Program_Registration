# ইতিহাস বিভাগ, চট্টগ্রাম বিশ্ববিদ্যালয় — ৬০তম হীরক জয়ন্তী ও পুনর্মিলনী (Final Lean & Secure v8)

**Developed by [Rasel Kanti Rony](https://raselkantirony-coder.github.io/my-portfolio/)**

কোনো পেইড SMS API বা পেমেন্ট গেটওয়ে API-এর ঝামেলা ছাড়াই সর্বোচ্চ আর্থিক নিরাপত্তা ও সহজ ইউজার এক্সপেরিয়েন্সে তৈরি।

## ১. আর্থিক ও সিকিউরিটি সুরক্ষা (শূন্য ক্লেইম গ্যারান্টি)
1. **১ মোবাইল = ১ ফর্ম ও ইউনিক TrxID:** MySQL-এ `phone` ও `trx_id` দুটোই `UNIQUE`। স্বামী-স্ত্রী বা পরিবারের সবাই একই বিকাশ (Sender) নাম্বার থেকে আলাদা পেমেন্ট পাঠাতে পারবেন।
2. **অ্যাডমিট কার্ড লক:** অ্যাডমিন পেমেন্ট `Approve` না করা পর্যন্ত কেউ অফিশিয়াল A4 অ্যাডমিট কার্ড ডাউনলোড বা প্রিন্ট করতে পারবে না।
3. **অপরিবর্তনীয় পেমেন্ট অডিট লগ (`payment_audit_logs`):** প্রতিটি নিবন্ধন, Auto-CSV অনুমোদন, ম্যানুয়াল টিক-মার্ক, বাতিল ও ডিলিটের সময়, অ্যাডমিনের নাম ও IP অ্যাডমিন প্যানেলের `পেমেন্ট অডিট লগ` ট্যাবে স্থায়ীভাবে সংরক্ষিত থাকে।
4. **Approved রেকর্ড ডিলিট লক:** ভেরিফায়েড/Approved রেকর্ড সরাসরি ডিলিট করা যাবে না।
5. **কলাম-ভিত্তিক bKash CSV অটো-ম্যাচ:** শুধু `Completed/Credit` রো থেকে `Exact TrxID` ও `Reference` কলামের শেষ ৮/৯/১০ ডিজিট + `Amount` মিলিয়ে Auto-Approve করে এবং প্রতিটি CSV রো লক করে।
6. **ফ্রি WhatsApp নোটিফিকেশন:** অ্যাডমিন টেবিলে Approved রেকর্ডের পাশে ১ ক্লিকে ফ্রি WhatsApp কনফার্মেশন পাঠানোর বাটন আছে।
7. **সুরক্ষিত রিসিট ও GitHub নিরাপত্তা:** `uploads/receipts` সরাসরি URL-এ বন্ধ (`admin/file.php`-এ শুধু অ্যাডমিন দেখবেন) এবং `.gitignore` + `includes/config.local.php` থাকায় পাসওয়ার্ড কখনো GitHub-এ ফাঁস হবে না।

## ২. দ্রুত লাইভ সেটআপ (cPanel / XAMPP)
1. phpMyAdmin-এ `database.sql` Import করুন।
2. লাইভ সার্ভারে `includes/config.local.example.php` কপি করে `includes/config.local.php` বানিয়ে MySQL ক্রেডেনশিয়াল, লাইভ `BKASH_MERCHANT_NUMBER` ও UCB `BANK_ACCOUNT_NUMBER` বসান।
3. অ্যাডমিন লগইন (`admin/login.php`): `admin@history60.cu.ac.bd` বা `01711000060`, পাসওয়ার্ড: `Admin@2027` (প্রথম লগইনের পর অবশ্যই পাসওয়ার্ড পরিবর্তন করুন)।
