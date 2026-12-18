<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

require_admin_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$csrf = $_POST['csrf_token'] ?? null;
if (!verify_csrf_token(is_string($csrf) ? $csrf : null)) {
    $_SESSION['admin_flash'] = ['type' => 'danger', 'msg' => 'সিকিউরিটি টোকেন অবৈধ। আবার চেষ্টা করুন।'];
    header('Location: dashboard.php');
    exit;
}

$action    = trim((string) ($_POST['action'] ?? ''));
$pdo       = get_db();
$adminId   = (int) $_SESSION['admin_id'];
$adminName = (string) ($_SESSION['admin_name'] ?? 'Admin');
$redirect  = 'dashboard.php';

function detect_bkash_csv_columns(array $headerCols): array
{
    $map = ['trx' => -1, 'ref' => -1, 'amount' => -1, 'credit' => -1, 'status' => -1, 'type' => -1];
    foreach ($headerCols as $idx => $col) {
        $norm = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', ' ', (string) $col)));
        if ($map['trx'] === -1 && (cu_str_contains($norm, 'trx') || cu_str_contains($norm, 'transaction id') || $norm === 'trxid')) {
            $map['trx'] = $idx;
        } elseif ($map['ref'] === -1 && (cu_str_contains($norm, 'reference') || $norm === 'ref' || cu_str_contains($norm, 'ref no') || cu_str_contains($norm, 'invoice'))) {
            $map['ref'] = $idx;
        } elseif ($map['credit'] === -1 && (cu_str_contains($norm, 'credit') || cu_str_contains($norm, 'paid in'))) {
            $map['credit'] = $idx;
        } elseif ($map['amount'] === -1 && (cu_str_contains($norm, 'amount') || cu_str_contains($norm, 'taka') || cu_str_contains($norm, 'bdt'))) {
            $map['amount'] = $idx;
        } elseif ($map['status'] === -1 && (cu_str_contains($norm, 'status') || cu_str_contains($norm, 'state'))) {
            $map['status'] = $idx;
        } elseif ($map['type'] === -1 && (cu_str_contains($norm, 'type') || cu_str_contains($norm, 'direction') || cu_str_contains($norm, 'particular'))) {
            $map['type'] = $idx;
        }
    }
    return $map;
}

function parse_bdt_amount(string $raw): int
{
    $clean = preg_replace('/[^\d.\-]/', '', str_replace(',', '', $raw));
    if (!is_string($clean) || $clean === '' || !is_numeric($clean)) {
        return 0;
    }
    $val = (float) $clean;
    return $val > 0 ? (int) round($val) : 0;
}

try {
    if (in_array($action, ['approve', 'manual_tick', 'reject', 'pending'], true)) {
        $id   = (int) ($_POST['id'] ?? 0);
        $note = trim((string) ($_POST['admin_note'] ?? ''));

        $recStmt = $pdo->prepare('SELECT id, reg_id, full_name, phone, total_amount, trx_id, status FROM registrations WHERE id = ?');
        $recStmt->execute([$id]);
        $rec = $recStmt->fetch();
        if (!$rec) {
            throw new RuntimeException('নিবন্ধন রেকর্ড পাওয়া যায়নি।');
        }

        $oldStatus = (string) $rec['status'];
        if ($action === 'approve' || $action === 'manual_tick') {
            $newStatus  = 'approved';
            $verMode    = 'manual_trx';
            $auditLabel = 'MANUAL_APPROVE';
            if ($note === '') {
                $note = 'Manual Tick-Mark Verified via TrxID (' . $rec['trx_id'] . ')';
            }
        } elseif ($action === 'reject') {
            $newStatus  = 'rejected';
            $verMode    = 'pending';
            $auditLabel = 'REJECTED';
        } else {
            $newStatus  = 'pending';
            $verMode    = 'pending';
            $auditLabel = 'RESET_PENDING';
        }

        $stmt = $pdo->prepare('
            UPDATE registrations
            SET status = :status,
                verification_mode = :vmode,
                admin_note = :note,
                reviewed_by = :admin_id,
                reviewed_at = NOW()
            WHERE id = :id
        ');
        $stmt->execute([
            ':status'   => $newStatus,
            ':vmode'    => $verMode,
            ':note'     => $note !== '' ? $note : null,
            ':admin_id' => $adminId,
            ':id'       => $id,
        ]);

        write_payment_audit(
            $pdo,
            (int) $rec['id'],
            (string) $rec['reg_id'],
            $auditLabel,
            $oldStatus,
            $newStatus,
            (int) $rec['total_amount'],
            (string) $rec['trx_id'],
            $adminName,
            $adminId,
            $note !== '' ? $note : "Status changed {$oldStatus} -> {$newStatus}"
        );

        $msgMap = [
            'approved' => "পেমেন্ট অনুমোদিত (Approved) হয়েছে — {$rec['reg_id']}। এখন অংশগ্রহণকারী নিজের অ্যাডমিট কার্ড ডাউনলোড করতে পারবেন (চাইলে WhatsApp বাটনে ক্লিক করে জানিয়ে দিন)।",
            'rejected' => "নিবন্ধনটি বাতিল (Rejected) করা হয়েছে — {$rec['reg_id']}।",
            'pending'  => "নিবন্ধনটি পুনরায় Pending অবস্থায় নেওয়া হয়েছে — {$rec['reg_id']}।",
        ];
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => $msgMap[$newStatus]];

    } elseif ($action === 'bkash_csv_match') {
        if (empty($_FILES['statement_csv']) || ($_FILES['statement_csv']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('অনুগ্রহ করে bKash Merchant Statement CSV ফাইল আপলোড করুন।');
        }

        $matchDigits = (int) ($_POST['match_digits'] ?? 9);
        if (!in_array($matchDigits, [8, 9, 10], true)) {
            $matchDigits = 9;
        }
        $strictAmount = (($_POST['strict_amount'] ?? '1') === '1');

        $fh = fopen((string) $_FILES['statement_csv']['tmp_name'], 'r');
        if (!$fh) {
            throw new RuntimeException('CSV ফাইলটি পড়া যায়নি।');
        }

        $rawRows = [];
        while (($cols = fgetcsv($fh)) !== false) {
            if (!$rawRows && isset($cols[0])) {
                $cols[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $cols[0]);
            }
            if (count(array_filter($cols, static function ($v) { return trim((string) $v) !== ''; })) > 0) {
                $rawRows[] = $cols;
            }
        }
        fclose($fh);

        if (count($rawRows) < 2) {
            throw new RuntimeException('CSV ফাইলে হেডার ও ট্রানজেকশন ডেটা পাওয়া যায়নি।');
        }

        $headerIdx = 0;
        $colMap = ['trx' => -1, 'ref' => -1, 'amount' => -1, 'credit' => -1, 'status' => -1, 'type' => -1];
        for ($i = 0; $i < min(6, count($rawRows)); $i++) {
            $candidate = detect_bkash_csv_columns($rawRows[$i]);
            if ($candidate['trx'] !== -1 || $candidate['ref'] !== -1 || $candidate['amount'] !== -1 || $candidate['credit'] !== -1) {
                $colMap = $candidate;
                $headerIdx = $i;
                break;
            }
        }

        $amountCol = $colMap['credit'] !== -1 ? $colMap['credit'] : $colMap['amount'];
        if ($colMap['trx'] === -1 && $colMap['ref'] === -1) {
            throw new RuntimeException('CSV ফাইলে TrxID বা Reference কলাম চেনা যায়নি। অফিশিয়াল bKash Merchant Statement CSV আপলোড করুন।');
        }

        $transactions = [];
        $skippedNonCompleted = 0;
        for ($r = $headerIdx + 1; $r < count($rawRows); $r++) {
            $cols = $rawRows[$r];

            if ($colMap['status'] !== -1 && isset($cols[$colMap['status']])) {
                $st = strtolower(trim((string) $cols[$colMap['status']]));
                if ($st !== '' && !cu_str_contains($st, 'complet') && !cu_str_contains($st, 'success') && $st !== 'paid') {
                    $skippedNonCompleted++;
                    continue;
                }
            }

            if ($colMap['type'] !== -1 && isset($cols[$colMap['type']])) {
                $tp = strtolower(trim((string) $cols[$colMap['type']]));
                if (cu_str_contains($tp, 'debit') || cu_str_contains($tp, 'revers') || cu_str_contains($tp, 'fee') || cu_str_contains($tp, 'charge') || cu_str_contains($tp, 'withdraw') || cu_str_contains($tp, 'settlement')) {
                    $skippedNonCompleted++;
                    continue;
                }
            }

            $trxCell = ($colMap['trx'] !== -1 && isset($cols[$colMap['trx']])) ? strtoupper(trim((string) $cols[$colMap['trx']])) : '';
            $refCell = ($colMap['ref'] !== -1 && isset($cols[$colMap['ref']])) ? trim((string) $cols[$colMap['ref']]) : '';
            $refDigits = preg_replace('/\D+/', '', $refCell);
            $refDigits = is_string($refDigits) ? $refDigits : '';
            $amtVal = ($amountCol !== -1 && isset($cols[$amountCol])) ? parse_bdt_amount((string) $cols[$amountCol]) : 0;

            if ($amountCol !== -1 && $amtVal <= 0) {
                $skippedNonCompleted++;
                continue;
            }

            $transactions[] = [
                'row_num'    => $r + 1,
                'trx'        => $trxCell,
                'ref_digits' => $refDigits,
                'amount'     => $amtVal,
                'used'       => false,
            ];
        }

        if (!$transactions) {
            throw new RuntimeException('CSV ফাইলে কোনো বৈধ Completed/Credit পেমেন্ট রো পাওয়া যায়নি।');
        }

        $pending = $pdo->query("
            SELECT id, reg_id, full_name, phone, trx_id, total_amount
            FROM registrations
            WHERE payment_method = 'bKash' AND status = 'pending'
            ORDER BY id ASC
        ")->fetchAll();

        $matchedByRef = 0;
        $matchedByTrx = 0;

        foreach ($pending as $p) {
            $lastDigits = phone_last_n_digits((string) $p['phone'], $matchDigits);
            $userTrx    = strtoupper(trim((string) $p['trx_id']));
            $expectedTk = (int) $p['total_amount'];

            $foundIdx    = -1;
            $foundReason = '';
            $matchedVal  = null;

            // Pass 1: Exact TrxID match (+ Amount check)
            foreach ($transactions as $idx => $tx) {
                if ($tx['used']) continue;
                if ($strictAmount && $amountCol !== -1 && $tx['amount'] !== $expectedTk) continue;
                if ($userTrx !== '' && $tx['trx'] !== '' && $tx['trx'] === $userTrx) {
                    $foundIdx    = $idx;
                    $foundReason = "Auto-CSV Row #{$tx['row_num']} (Exact TrxID: {$tx['trx']}, ৳{$tx['amount']})";
                    $matchedVal  = $tx['trx'];
                    $matchedByTrx++;
                    break;
                }
            }

            // Pass 2: Reference column Last-N-Digit match (+ Amount check; never Sender column)
            if ($foundIdx === -1 && $colMap['ref'] !== -1 && $lastDigits !== '' && strlen($lastDigits) === $matchDigits) {
                foreach ($transactions as $idx => $tx) {
                    if ($tx['used']) continue;
                    if ($strictAmount && $amountCol !== -1 && $tx['amount'] !== $expectedTk) continue;
                    if ($tx['ref_digits'] !== '' && cu_str_contains($tx['ref_digits'], $lastDigits)) {
                        $foundIdx    = $idx;
                        $foundReason = "Auto-CSV Row #{$tx['row_num']} (Ref Last {$matchDigits}: ...{$lastDigits}, ৳{$tx['amount']})";
                        $matchedVal  = $lastDigits;
                        $matchedByRef++;
                        break;
                    }
                }
            }

            if ($foundIdx !== -1) {
                $transactions[$foundIdx]['used'] = true;

                $upd = $pdo->prepare("
                    UPDATE registrations
                    SET status = 'approved',
                        verification_mode = 'auto_csv',
                        matched_ref_digits = :mref,
                        admin_note = :note,
                        reviewed_by = :aid,
                        reviewed_at = NOW()
                    WHERE id = :id
                ");
                $upd->execute([
                    ':mref' => $matchedVal,
                    ':note' => $foundReason,
                    ':aid'  => $adminId,
                    ':id'   => (int) $p['id'],
                ]);

                write_payment_audit(
                    $pdo,
                    (int) $p['id'],
                    (string) $p['reg_id'],
                    'AUTO_CSV_APPROVE',
                    'pending',
                    'approved',
                    $expectedTk,
                    $userTrx,
                    $adminName,
                    $adminId,
                    $foundReason
                );
            }
        }

        $totalMatched = $matchedByRef + $matchedByTrx;
        $_SESSION['admin_flash'] = [
            'type' => $totalMatched > 0 ? 'success' : 'warning',
            'msg'  => $totalMatched > 0
                ? "অটো-ম্যাচ সম্পন্ন! মোট {$totalMatched}টি পেমেন্ট Approved হয়েছে (Exact TrxID: {$matchedByTrx}টি, Reference শেষ {$matchDigits} ডিজিট: {$matchedByRef}টি; স্কিপড নন-ক্রেডিট: {$skippedNonCompleted}টি)।"
                : "CSV-এর বৈধ Credit রো-গুলোতে পেন্ডিং কোনো Exact TrxID বা Reference (শেষ {$matchDigits} ডিজিট) মিল পাওয়া যায়নি।",
        ];
        $redirect = 'dashboard.php?tab=reconcile';

    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $row = $pdo->prepare('SELECT id, reg_id, status, total_amount, trx_id, photo_path, receipt_path FROM registrations WHERE id = ?');
        $row->execute([$id]);
        $rec = $row->fetch();
        if (!$rec) {
            throw new RuntimeException('রেকর্ড পাওয়া যায়নি।');
        }
        // Financial Safety Lock: Approved (Verified Paid) records CANNOT be deleted directly!
        if ((string) $rec['status'] === 'approved') {
            throw new RuntimeException('নিরাপত্তা লক: অনুমোদিত (Approved) পেমেন্ট রেকর্ড সরাসরি ডিলিট করা যাবে না। প্রয়োজনে আগে Reject/Pending করুন।');
        }

        $pdo->prepare('DELETE FROM registrations WHERE id = ?')->execute([$id]);
        cleanup_uploaded_files([$rec['photo_path'] ?? '', $rec['receipt_path'] ?? '']);

        write_payment_audit(
            $pdo,
            null,
            (string) $rec['reg_id'],
            'DELETED',
            (string) $rec['status'],
            'deleted',
            (int) $rec['total_amount'],
            (string) $rec['trx_id'],
            $adminName,
            $adminId,
            'Pending/Rejected record deleted by admin'
        );

        $_SESSION['admin_flash'] = ['type' => 'warning', 'msg' => "রেকর্ড ({$rec['reg_id']}) মুছে ফেলা হয়েছে এবং অডিট লগে সংরক্ষিত হয়েছে।"];

    } elseif ($action === 'change_password') {
        $currentPass = (string) ($_POST['current_password'] ?? '');
        $newPass     = (string) ($_POST['new_password'] ?? '');
        $confirmPass = (string) ($_POST['confirm_password'] ?? '');
        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $stmt->execute([$adminId]);
        if (!password_verify($currentPass, (string) $stmt->fetchColumn())) {
            throw new RuntimeException('বর্তমান পাসওয়ার্ড সঠিক নয়।');
        }
        if (strlen($newPass) < 8 || $newPass !== $confirmPass) {
            throw new RuntimeException('নতুন পাসওয়ার্ড ন্যূনতম ৮ অক্ষর হতে হবে এবং কনফার্ম পাসওয়ার্ড মিলতে হবে।');
        }
        $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($newPass, PASSWORD_BCRYPT), $adminId]);
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => 'আপনার অ্যাডমিন পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে!'];
        $redirect = 'dashboard.php?tab=security';

    } elseif ($action === 'add_admin') {
        if (($_SESSION['admin_role'] ?? '') !== 'super_admin') {
            throw new RuntimeException('শুধুমাত্র Super Admin নতুন অ্যাডমিন যুক্ত করতে পারবেন।');
        }
        $name  = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = normalize_bd_phone((string) ($_POST['phone'] ?? ''));
        $pass  = (string) ($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !is_valid_bd_phone($phone) || strlen($pass) < 8) {
            throw new RuntimeException('সঠিক নাম, ইমেইল, ১১ ডিজিট ফোন ও ন্যূনতম ৮ অক্ষরের পাসওয়ার্ড দিন।');
        }
        $pdo->prepare('INSERT INTO admins (full_name, email, phone, password_hash, role, is_active) VALUES (?, ?, ?, ?, "admin", 1)')
            ->execute([$name, $email, $phone, password_hash($pass, PASSWORD_BCRYPT)]);
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => "নতুন অ্যাডমিন ({$email}) সফলভাবে যুক্ত হয়েছে।"];
        $redirect = 'dashboard.php?tab=security';
    }
} catch (RuntimeException $re) {
    $_SESSION['admin_flash'] = ['type' => 'danger', 'msg' => $re->getMessage()];
} catch (Throwable $e) {
    $_SESSION['admin_flash'] = ['type' => 'danger', 'msg' => 'অপারেশন সম্পন্ন করা যায়নি।'];
}

header('Location: ' . $redirect);
exit;
