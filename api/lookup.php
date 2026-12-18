<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method Not Allowed'], 405);
}

$phone = normalize_bd_phone((string) ($_POST['phone'] ?? ''));
$ref   = strtoupper(trim((string) ($_POST['reference'] ?? '')));

if (!is_valid_bd_phone($phone) || $ref === '') {
    json_response(['success' => false, 'message' => 'সঠিক মোবাইল নম্বর এবং TrxID অথবা Registration ID দিন।'], 422);
}

try {
    $pdo = get_db();
    $ip  = get_client_ip();

    if (check_and_log_rate_limit($pdo, $ip, 'lookup', 12, 15)) {
        json_response(['success' => false, 'message' => 'অনেকবার চেষ্টা করা হয়েছে। অনুগ্রহ করে ১৫ মিনিট পর আবার চেষ্টা করুন।'], 429);
    }

    $stmt = $pdo->prepare("
        SELECT * FROM registrations
        WHERE phone = :phone AND (UPPER(trx_id) = :ref1 OR UPPER(reg_id) = :ref2)
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->execute([':phone' => $phone, ':ref1' => $ref, ':ref2' => $ref]);
    $row = $stmt->fetch();

    if (!$row) {
        json_response(['success' => false, 'message' => 'এই মোবাইল নম্বর ও TrxID/Reg ID দিয়ে কোনো নিবন্ধন পাওয়া যায়নি।'], 404);
    }

    $cat = (string) $row['category'];
    $feeCfg = FEE_CONFIG;
    $childrenNames = json_decode((string) ($row['children_names'] ?? '[]'), true);
    if (!is_array($childrenNames)) $childrenNames = [];

    json_response([
        'success'      => true,
        'registration' => [
            'reg_id'            => $row['reg_id'],
            'full_name'         => $row['full_name'],
            'phone'             => $row['phone'],
            'email'             => $row['email'] ?? '',
            'category'          => $cat,
            'category_label'    => $feeCfg[$cat]['label_bn'] ?? $cat,
            'department'        => FIXED_DEPARTMENT_BN,
            'session_year'      => $row['session_year'] ?? '',
            'batch'             => $row['batch'] ?? '',
            'roll_number'       => $row['roll_number'] ?? '',
            'hall'              => $row['hall'] ?? '',
            'blood_group'       => $row['blood_group'],
            'tshirt_size'       => $row['tshirt_size'],
            'occupation'        => $row['occupation'] ?? '',
            'has_spouse'        => (bool) $row['has_spouse'],
            'spouse_name'       => $row['spouse_name'] ?? '',
            'children_count'    => (int) $row['children_count'],
            'children_names'    => $childrenNames,
            'base_fee'          => (int) $row['base_fee'],
            'spouse_fee'        => (int) $row['spouse_fee'],
            'children_fee'      => (int) $row['children_fee'],
            'total_amount'      => (int) $row['total_amount'],
            'payment_method'    => $row['payment_method'],
            'sender_number'     => $row['sender_number'],
            'trx_id'            => $row['trx_id'],
            'photo_path'        => $row['photo_path'],
            'status'            => $row['status'],
            'verification_mode' => $row['verification_mode'] ?? 'pending',
            'admin_note'        => $row['admin_note'] ?? '',
            'created_at'        => date('d M Y, h:i:s A', strtotime((string) $row['created_at'])),
        ],
    ]);
} catch (Throwable $e) {
    json_response(['success' => false, 'message' => 'ডাটাবেস থেকে তথ্য পাওয়া যায়নি।'], 500);
}
