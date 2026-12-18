<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

start_secure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method Not Allowed'], 405);
}

$timing = get_event_timing();
if (!$timing['is_open']) {
    json_response([
        'success' => false,
        'closed'  => true,
        'message' => 'Registration Closed — নিবন্ধনের সময়সীমা (' . REG_DEADLINE_BN . ') শেষ হয়ে গেছে।',
    ], 403);
}

$csrf = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
if (!verify_csrf_token(is_string($csrf) ? $csrf : null)) {
    json_response(['success' => false, 'message' => 'সিকিউরিটি টোকেন মেয়াদোত্তীর্ণ। পেজটি রিলোড করে আবার চেষ্টা করুন।'], 419);
}

$fullName      = trim((string) ($_POST['full_name'] ?? ''));
$phone         = normalize_bd_phone((string) ($_POST['phone'] ?? ''));
$email         = trim((string) ($_POST['email'] ?? ''));
$category      = trim((string) ($_POST['category'] ?? 'alumni'));
$sessionYear   = trim((string) ($_POST['session_year'] ?? ''));
$batch         = trim((string) ($_POST['batch'] ?? ''));
$rollNumber    = trim((string) ($_POST['roll_number'] ?? ''));
$hall          = trim((string) ($_POST['hall'] ?? ''));
$bloodGroup    = trim((string) ($_POST['blood_group'] ?? 'O+'));
$tshirtSize    = trim((string) ($_POST['tshirt_size'] ?? 'L'));
$occupation    = trim((string) ($_POST['occupation'] ?? ''));
$hasSpouse     = ((string) ($_POST['has_spouse'] ?? '0')) === '1';
$spouseName    = trim((string) ($_POST['spouse_name'] ?? ''));
$childrenCnt   = (int) ($_POST['children_count'] ?? 0);
$childrenRaw   = $_POST['children_names'] ?? [];

$paymentMethod = trim((string) ($_POST['payment_method'] ?? ''));
$senderNumber  = trim((string) ($_POST['sender_number'] ?? ''));
$trxId         = strtoupper(trim((string) ($_POST['trx_id'] ?? '')));

$isFaculty = ($category === 'faculty');

$errors = [];
if ($fullName === '' || mb_strlen($fullName) < 2) $errors[] = 'আপনার পূর্ণ নাম অবশ্যই লিখতে হবে।';
if (!is_valid_bd_phone($phone)) $errors[] = '০ বাদ দিয়ে সঠিক ১০ ডিজিট মোবাইল নাম্বার দিন (যেমন: 1712345678)।';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'সঠিক ইমেইল ঠিকানা দিন (অথবা খালি রাখুন)।';
if (!in_array($category, ['alumni', 'student', 'faculty'], true)) $errors[] = 'সঠিক ক্যাটাগরি নির্বাচন করুন।';
if (!$isFaculty && $sessionYear === '') $errors[] = 'আপনার শিক্ষাবর্ষ / সেশন নির্বাচন করুন।';
if (!$isFaculty && $batch === '') $errors[] = 'ব্যাচ নির্বাচন করুন।';
if (!$isFaculty && $hall === '') $errors[] = 'আবাসিক হল নির্বাচন করুন।';
if ($hasSpouse && $spouseName === '') $errors[] = 'স্পাউসের পূর্ণ নাম লিখুন।';
if (!in_array($paymentMethod, ['bKash', 'Bank'], true)) $errors[] = 'পেমেন্ট মেথড (bKash অথবা Bank) নির্বাচন করুন।';
if ($senderNumber === '' || strlen($senderNumber) < 5) $errors[] = 'সঠিক Sender Number / অ্যাকাউন্ট নম্বর লিখুন।';
if ($trxId === '' || strlen($trxId) < 4) $errors[] = 'সঠিক TrxID / ব্যাংক রেফারেন্স নম্বর লিখুন।';
if (empty($_FILES['photo']) || ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) $errors[] = 'পাসপোর্ট ছবি আপলোড করা বাধ্যতামূলক।';
if (empty($_FILES['receipt']) || ($_FILES['receipt']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) $errors[] = 'পেমেন্ট রিসিট আপলোড করা বাধ্যতামূলক।';

if ($errors) {
    json_response(['success' => false, 'message' => implode(' ', $errors)], 422);
}

$childrenNames = [];
$feeCfg = FEE_CONFIG;
if ($childrenCnt > 0 && is_array($childrenRaw)) {
    foreach (array_slice($childrenRaw, 0, (int) $feeCfg['max_children']) as $cn) {
        $cleanCn = trim((string) $cn);
        if ($cleanCn !== '') $childrenNames[] = $cleanCn;
    }
}

$fees = calculate_server_fees($category, $hasSpouse, $childrenCnt);
$uploadedFiles = [];

try {
    $pdo = get_db();

    // 1. Strict UNIQUE Registration Phone Check (1 mobile = 1 form)
    $dupPhone = $pdo->prepare('SELECT reg_id FROM registrations WHERE phone = ? LIMIT 1');
    $dupPhone->execute([$phone]);
    $existingPhone = $dupPhone->fetch();
    if ($existingPhone) {
        json_response([
            'success' => false,
            'message' => "এই মোবাইল নাম্বার (+88{$phone}) দিয়ে ইতিমধ্যে নিবন্ধন ({$existingPhone['reg_id']}) সম্পন্ন হয়েছে! একটি মোবাইল নাম্বার দিয়ে দুইটি ফর্ম পূরণ করা যাবে না।",
        ], 409);
    }

    // 2. Strict UNIQUE TrxID Check (prevents double-claiming any transaction)
    $dupTrx = $pdo->prepare('SELECT reg_id, created_at FROM registrations WHERE trx_id = ? LIMIT 1');
    $dupTrx->execute([$trxId]);
    $existingTrx = $dupTrx->fetch();
    if ($existingTrx) {
        json_response([
            'success' => false,
            'message' => "এই TrxID ({$trxId}) ইতিমধ্যে অন্য একটি নিবন্ধনে ({$existingTrx['reg_id']}, সময়: {$existingTrx['created_at']}) ব্যবহৃত হয়েছে! সঠিক TrxID দিন।",
        ], 409);
    }

    // 3. Store Files & Track for Automatic Orphan Cleanup on Error
    $photoPath = handle_secure_upload($_FILES['photo'], 'photos', 'photo', [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp',
    ], MAX_UPLOAD_BYTES);
    $uploadedFiles[] = $photoPath;

    $receiptPath = handle_secure_upload($_FILES['receipt'], 'receipts', 'rcpt', [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf',
    ], MAX_UPLOAD_BYTES);
    $uploadedFiles[] = $receiptPath;

    $regId = generate_unique_reg_id($pdo);

    $stmt = $pdo->prepare("
        INSERT INTO registrations (
            reg_id, full_name, phone, email,
            category, session_year, batch, roll_number, hall, blood_group, tshirt_size,
            occupation, has_spouse, spouse_name, children_count, children_names,
            base_fee, spouse_fee, children_fee, total_amount,
            payment_method, sender_number, trx_id, receipt_path, photo_path,
            status, verification_mode, ip_address
        ) VALUES (
            :reg_id, :full_name, :phone, :email,
            :category, :session_year, :batch, :roll_number, :hall, :blood_group, :tshirt_size,
            :occupation, :has_spouse, :spouse_name, :children_count, :children_names,
            :base_fee, :spouse_fee, :children_fee, :total_amount,
            :payment_method, :sender_number, :trx_id, :receipt_path, :photo_path,
            'pending', 'pending', :ip_address
        )
    ");

    $stmt->execute([
        ':reg_id'         => $regId,
        ':full_name'      => $fullName,
        ':phone'          => $phone,
        ':email'          => $email !== '' ? $email : null,
        ':category'       => $fees['category'],
        ':session_year'   => $sessionYear !== '' ? $sessionYear : null,
        ':batch'          => $batch !== '' ? $batch : ($isFaculty ? 'শিক্ষক / কর্মকর্তা' : null),
        ':roll_number'    => $rollNumber !== '' ? $rollNumber : null,
        ':hall'           => $hall !== '' ? $hall : ($isFaculty ? 'প্রযোজ্য নয়' : null),
        ':blood_group'    => $bloodGroup,
        ':tshirt_size'    => $tshirtSize,
        ':occupation'     => $occupation !== '' ? $occupation : null,
        ':has_spouse'     => $hasSpouse ? 1 : 0,
        ':spouse_name'    => $hasSpouse ? $spouseName : null,
        ':children_count' => $fees['children_count'],
        ':children_names' => $childrenNames ? json_encode($childrenNames, JSON_UNESCAPED_UNICODE) : null,
        ':base_fee'       => $fees['base_fee'],
        ':spouse_fee'     => $fees['spouse_fee'],
        ':children_fee'   => $fees['children_fee'],
        ':total_amount'   => $fees['total_amount'],
        ':payment_method' => $paymentMethod,
        ':sender_number'  => $senderNumber,
        ':trx_id'         => $trxId,
        ':receipt_path'   => $receiptPath,
        ':photo_path'     => $photoPath,
        ':ip_address'     => get_client_ip(),
    ]);

    $newId = (int) $pdo->lastInsertId();

    // Immutable Financial Audit Entry
    write_payment_audit(
        $pdo,
        $newId,
        $regId,
        'SUBMITTED',
        null,
        'pending',
        (int) $fees['total_amount'],
        $trxId,
        $fullName,
        null,
        "Method: {$paymentMethod}, Sender: {$senderNumber}, Phone: {$phone}"
    );

    $stats = get_registration_stats($pdo);

    json_response([
        'success'             => true,
        'message'             => "আপনার নিবন্ধন সফলভাবে জমা হয়েছে! রেজিস্ট্রেশন আইডি: {$regId}। অ্যাডমিন পেমেন্ট যাচাই করার পর এই মোবাইল নাম্বার ও TrxID দিয়ে লগইন করে অফিশিয়াল অ্যাডমিট কার্ড ডাউনলোড করতে পারবেন।",
        'total_registrations' => $stats['total'],
        'registration'        => [
            'reg_id'            => $regId,
            'full_name'         => $fullName,
            'phone'             => $phone,
            'email'             => $email,
            'category'          => $fees['category'],
            'category_label'    => $fees['category_label'],
            'department'        => FIXED_DEPARTMENT_BN,
            'session_year'      => $sessionYear,
            'batch'             => $batch !== '' ? $batch : ($isFaculty ? 'শিক্ষক / কর্মকর্তা' : ''),
            'roll_number'       => $rollNumber,
            'hall'              => $hall !== '' ? $hall : ($isFaculty ? 'প্রযোজ্য নয়' : ''),
            'blood_group'       => $bloodGroup,
            'tshirt_size'       => $tshirtSize,
            'occupation'        => $occupation,
            'has_spouse'        => $hasSpouse,
            'spouse_name'       => $spouseName,
            'children_count'    => $fees['children_count'],
            'children_names'    => $childrenNames,
            'base_fee'          => $fees['base_fee'],
            'spouse_fee'        => $fees['spouse_fee'],
            'children_fee'      => $fees['children_fee'],
            'total_amount'      => $fees['total_amount'],
            'payment_method'    => $paymentMethod,
            'sender_number'     => $senderNumber,
            'trx_id'            => $trxId,
            'photo_path'        => $photoPath,
            'status'            => 'pending',
            'verification_mode' => 'pending',
            'created_at'        => date('d M Y, h:i:s A'),
        ],
    ], 201);
} catch (RuntimeException $re) {
    cleanup_uploaded_files($uploadedFiles);
    json_response(['success' => false, 'message' => $re->getMessage()], 422);
} catch (PDOException $pe) {
    cleanup_uploaded_files($uploadedFiles);
    if ((string) $pe->getCode() === '23000') {
        json_response(['success' => false, 'message' => 'এই মোবাইল নাম্বার অথবা TrxID ইতিমধ্যে ব্যবহৃত হয়েছে!'], 409);
    }
    json_response(['success' => false, 'message' => 'ডাটাবেস সংরক্ষণে সমস্যা হয়েছে। database.sql ইম্পোর্ট করা আছে কিনা দেখুন।'], 500);
} catch (Throwable $e) {
    cleanup_uploaded_files($uploadedFiles);
    json_response(['success' => false, 'message' => 'সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে কিছুক্ষণ পর চেষ্টা করুন।'], 500);
}
