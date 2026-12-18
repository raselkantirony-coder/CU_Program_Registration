<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

require_admin_auth();
$pdo = get_db();

$where = [];
$params = [];
$status = trim((string) ($_GET['status'] ?? ''));
$method = trim((string) ($_GET['method'] ?? ''));
$q      = trim((string) ($_GET['q'] ?? ''));

if (in_array($status, ['pending', 'approved', 'rejected'], true)) { $where[] = 'status = :status'; $params[':status'] = $status; }
if (in_array($method, ['bKash', 'Bank'], true)) { $where[] = 'payment_method = :method'; $params[':method'] = $method; }
if ($q !== '') {
    $where[] = '(full_name LIKE :q1 OR phone LIKE :q2 OR trx_id LIKE :q3 OR reg_id LIKE :q4 OR roll_number LIKE :q5)';
    $like = '%' . $q . '%';
    for ($i = 1; $i <= 5; $i++) $params[":q{$i}"] = $like;
}

$sql = 'SELECT * FROM registrations' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="CU_History60_Registrations_' . date('Ymd_His') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'Reg ID', 'Full Name', 'Registration Phone (Unique)', 'Last 9 Digits (Ref)',
    'Email', 'Category', 'Session', 'Batch', 'Roll Number (Optional)', 'Hall', 'Blood Group', 'T-Shirt',
    'Occupation / Workplace', 'Spouse', 'Children Count', 'Children Names',
    'Total Amount (BDT)', 'Payment Method', 'Sender Number', 'TrxID (Unique)',
    'Status', 'Verification Mode', 'Matched Ref', 'Admin Note', 'Submitted At (Asia/Dhaka)'
]);

foreach ($rows as $r) {
    $children = json_decode((string) ($r['children_names'] ?? '[]'), true);
    $rawRow = [
        $r['reg_id'], $r['full_name'], $r['phone'], phone_last_n_digits((string) $r['phone'], 9),
        $r['email'] ?? '', $r['category'], $r['session_year'] ?? '', $r['batch'] ?? '', $r['roll_number'] ?? '', $r['hall'] ?? '',
        $r['blood_group'], $r['tshirt_size'], $r['occupation'] ?? '',
        $r['has_spouse'] ? ($r['spouse_name'] ?: 'Yes') : 'No',
        $r['children_count'], is_array($children) ? implode(', ', $children) : '',
        $r['total_amount'], $r['payment_method'], $r['sender_number'], $r['trx_id'],
        strtoupper((string) $r['status']), $r['verification_mode'] ?? 'pending',
        $r['matched_ref_digits'] ?? '', $r['admin_note'] ?? '', $r['created_at']
    ];
    fputcsv($out, array_map('csv_safe_cell', $rawRow));
}
fclose($out);
exit;
