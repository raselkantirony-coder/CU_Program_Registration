<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

require_admin_auth();

$pdo    = get_db();
$timing = get_event_timing();
$stats  = get_registration_stats($pdo);
$token  = csrf_token();
$flash  = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

$activeTab    = trim((string) ($_GET['tab'] ?? 'registrations'));
$filterStatus = trim((string) ($_GET['status'] ?? ''));
$filterMethod = trim((string) ($_GET['method'] ?? ''));
$searchQ      = trim((string) ($_GET['q'] ?? ''));
$page         = max(1, (int) ($_GET['page'] ?? 1));
$perPage      = 50;

$where = [];
$params = [];
if (in_array($filterStatus, ['pending', 'approved', 'rejected'], true)) {
    $where[] = 'status = :status';
    $params[':status'] = $filterStatus;
}
if (in_array($filterMethod, ['bKash', 'Bank'], true)) {
    $where[] = 'payment_method = :method';
    $params[':method'] = $filterMethod;
}
if ($searchQ !== '') {
    $where[] = '(full_name LIKE :q1 OR phone LIKE :q2 OR trx_id LIKE :q3 OR sender_number LIKE :q4 OR reg_id LIKE :q5 OR roll_number LIKE :q6)';
    $like = '%' . $searchQ . '%';
    for ($i = 1; $i <= 6; $i++) $params[":q{$i}"] = $like;
}

$whereSql = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM registrations' . $whereSql);
$countStmt->execute($params);
$filteredTotal = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($filteredTotal / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare('SELECT * FROM registrations' . $whereSql . " ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$registrations = $stmt->fetchAll();

$auditLogs = [];
try {
    $auditLogs = $pdo->query('SELECT * FROM payment_audit_logs ORDER BY id DESC LIMIT 150')->fetchAll();
} catch (Throwable $e) {}

$admins = $pdo->query('SELECT id, full_name, email, phone, role, is_active, last_login_at, created_at FROM admins ORDER BY id ASC')->fetchAll();
$exportQuery = http_build_query(['status' => $filterStatus, 'method' => $filterMethod, 'q' => $searchQ]);

function build_page_url(int $p, string $status, string $method, string $q): string
{
    return 'dashboard.php?' . http_build_query([
        'tab' => 'registrations', 'status' => $status, 'method' => $method, 'q' => $q, 'page' => $p,
    ]);
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>অ্যাডমিন ড্যাশবোর্ড — ইতিহাস বিভাগ হীরক জয়ন্তী ৬০</title>
  <link rel="icon" type="image/png" href="../assets/images/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@400;500;600;700;800&family=Noto+Serif+Bengali:wght@600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .admin-topbar { background: linear-gradient(90deg, #001033 0%, #002766 60%, #6e141d 100%); color: #fff; border-bottom: 3px solid #c8962e; }
    .kpi-card { background: #fff; border-radius: 18px; padding: 1.2rem; border: 1px solid rgba(0,24,72,0.09); box-shadow: 0 8px 24px rgba(0,24,72,0.06); height: 100%; }
    .kpi-val { font-size: 1.85rem; font-weight: 800; color: #001848; line-height: 1.1; }
    .thumb-avatar { width: 44px; height: 54px; border-radius: 8px; object-fit: cover; border: 1.5px solid #c8962e; }
    .table > :not(caption) > * > * { vertical-align: middle; }
  </style>
</head>
<body>
  <header class="admin-topbar py-3 sticky-top shadow">
    <div class="container-fluid px-3 px-lg-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-3">
          <img src="../assets/images/history-jubilee-logo.png" alt="Logo" style="height:48px;width:auto;">
          <div>
            <h5 class="fw-bold mb-0">অ্যাডমিন ড্যাশবোর্ড — ইতিহাস বিভাগ হীরক জয়ন্তী ৬০</h5>
            <div class="small text-white-50">
              <i class="bi bi-clock text-warning me-1"></i>Asia/Dhaka: <strong class="text-white font-en"><?= e($timing['server_time_dhaka']) ?></strong>
              &nbsp;|&nbsp;
              <span class="badge <?= $timing['is_open'] ? 'bg-success' : 'bg-danger' ?>"><?= $timing['is_open'] ? 'Registration Open' : 'Registration Closed' ?></span>
            </div>
          </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="badge bg-white bg-opacity-10 border border-warning text-warning px-3 py-2 rounded-pill"><i class="bi bi-person-check-fill me-1"></i><?= e((string) $_SESSION['admin_name']) ?></span>
          <a href="../index.html" target="_blank" class="btn btn-sm btn-outline-warning rounded-3"><i class="bi bi-globe me-1"></i>সাইট</a>
          <a href="logout.php" class="btn btn-sm btn-danger rounded-3 fw-bold"><i class="bi bi-box-arrow-right me-1"></i>লগআউট</a>
        </div>
      </div>
    </div>
  </header>

  <main class="container-fluid px-3 px-lg-4 py-4">
    <?php if (is_array($flash)): ?>
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show rounded-4 shadow-sm">
        <strong><?= e($flash['msg']) ?></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-4 col-xl"><div class="kpi-card"><div class="small text-muted fw-bold mb-1"><i class="bi bi-people-fill text-primary me-1"></i>মোট রেজিস্ট্রেশন</div><div class="kpi-val font-en"><?= number_format($stats['total']) ?></div></div></div>
      <div class="col-6 col-md-4 col-xl"><div class="kpi-card"><div class="small text-muted fw-bold mb-1"><i class="bi bi-hourglass-split text-warning me-1"></i>পেন্ডিং যাচাই</div><div class="kpi-val font-en text-warning"><?= number_format($stats['pending']) ?></div></div></div>
      <div class="col-6 col-md-4 col-xl"><div class="kpi-card"><div class="small text-muted fw-bold mb-1"><i class="bi bi-patch-check-fill text-success me-1"></i>অনুমোদিত (Approved)</div><div class="kpi-val font-en text-success"><?= number_format($stats['approved']) ?></div></div></div>
      <div class="col-6 col-md-6 col-xl"><div class="kpi-card"><div class="small text-muted fw-bold mb-1"><i class="bi bi-x-octagon-fill text-danger me-1"></i>বাতিল (Rejected)</div><div class="kpi-val font-en text-danger"><?= number_format($stats['rejected']) ?></div></div></div>
      <div class="col-12 col-md-6 col-xl"><div class="kpi-card" style="background:linear-gradient(135deg,#001848,#003974); color:#fff;"><div class="small text-warning fw-bold mb-1"><i class="bi bi-cash-stack me-1"></i>মোট ভেরিফায়েড সংগ্রহ</div><div class="kpi-val font-en text-warning">৳ <?= number_format($stats['verified_amount']) ?></div></div></div>
    </div>

    <!-- Clean 4-Tab Navigation -->
    <ul class="nav nav-pills gap-2 mb-4 bg-white p-2 rounded-4 shadow-sm d-inline-flex flex-wrap">
      <li class="nav-item"><a class="nav-link fw-bold rounded-3 <?= $activeTab === 'registrations' ? 'active' : '' ?>" href="dashboard.php?tab=registrations"><i class="bi bi-table me-1"></i>নিবন্ধন ও ম্যানুয়াল টিক-মার্ক (<?= $stats['total'] ?>)</a></li>
      <li class="nav-item"><a class="nav-link fw-bold rounded-3 <?= $activeTab === 'reconcile' ? 'active' : '' ?>" href="dashboard.php?tab=reconcile"><i class="bi bi-file-earmark-spreadsheet-fill me-1"></i>bKash শেষ ৯ ডিজিট অটো-ম্যাচ</a></li>
      <li class="nav-item"><a class="nav-link fw-bold rounded-3 <?= $activeTab === 'audit' ? 'active' : '' ?>" href="dashboard.php?tab=audit"><i class="bi bi-shield-check me-1"></i>পেমেন্ট অডিট লগ (<?= count($auditLogs) ?>)</a></li>
      <li class="nav-item"><a class="nav-link fw-bold rounded-3 <?= $activeTab === 'security' ? 'active' : '' ?>" href="dashboard.php?tab=security"><i class="bi bi-shield-lock-fill me-1"></i>অ্যাডমিন নিরাপত্তা</a></li>
    </ul>

    <?php if ($activeTab === 'registrations'): ?>
      <div class="premium-card p-3 mb-4">
        <form method="GET" action="dashboard.php" class="row g-2 align-items-end">
          <input type="hidden" name="tab" value="registrations">
          <div class="col-md-4"><label class="form-label small mb-1">সার্চ (নাম, রেজিস্ট্রেশন ফোন, শেষ ৯ ডিজিট, TrxID, রোল, Reg ID)</label><input type="text" name="q" value="<?= e($searchQ) ?>" class="form-control form-control-sm" placeholder="নাম / শেষ ৯ ডিজিট / TrxID"></div>
          <div class="col-6 col-md-2">
            <label class="form-label small mb-1">পেমেন্ট মেথড</label>
            <select name="method" class="form-select form-select-sm">
              <option value="">সকল মেথড</option>
              <option value="bKash" <?= $filterMethod === 'bKash' ? 'selected' : '' ?>>bKash Merchant</option>
              <option value="Bank" <?= $filterMethod === 'Bank' ? 'selected' : '' ?>>UCB Bank</option>
            </select>
          </div>
          <div class="col-6 col-md-2">
            <label class="form-label small mb-1">স্ট্যাটাস</label>
            <select name="status" class="form-select form-select-sm">
              <option value="">সকল স্ট্যাটাস</option>
              <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="approved" <?= $filterStatus === 'approved' ? 'selected' : '' ?>>Approved</option>
              <option value="rejected" <?= $filterStatus === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
          </div>
          <div class="col-md-4 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-his-royal btn-sm px-3"><i class="bi bi-search me-1"></i>ফিল্টার</button>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm px-3">রিসেট</a>
            <a href="export_csv.php?<?= e($exportQuery) ?>" class="btn btn-success btn-sm fw-bold px-3 ms-auto"><i class="bi bi-file-earmark-excel-fill me-1"></i>Excel / CSV</a>
          </div>
        </form>
      </div>

      <div class="premium-card overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead style="background:#001848; color:#fff;">
              <tr>
                <th>ছবি, আইডি ও সময়</th>
                <th>অংশগ্রহণকারী, সেশন ও রোল</th>
                <th>রেজিস্ট্রেশন ফোন (Ref শেষ ৯ ডিজিট)</th>
                <th>মোট ফি</th>
                <th>পেমেন্ট, Sender ও TrxID</th>
                <th>রিসিট</th>
                <th>স্ট্যাটাস</th>
                <th class="text-end">অ্যাকশন</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$registrations): ?>
                <tr><td colspan="8" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>কোনো রেজিস্ট্রেশন পাওয়া যায়নি।</td></tr>
              <?php endif; ?>
              <?php foreach ($registrations as $r):
                $badgeCls = $r['status'] === 'approved' ? 'bg-success' : ($r['status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
                $methodCls = $r['payment_method'] === 'bKash' ? 'background:#e2136e;color:#fff;' : 'background:#003974;color:#fff;';
                $last9 = phone_last_n_digits((string) $r['phone'], 9);
                $vMode = (string) ($r['verification_mode'] ?? 'pending');
                $vBadge = $vMode === 'auto_csv'
                    ? '<span class="badge bg-info-subtle text-info-emphasis border mt-1">Auto-CSV</span>'
                    : ($vMode === 'manual_trx' ? '<span class="badge bg-primary-subtle text-primary border mt-1">Manual Tick</span>' : '');
                $waMsg = rawurlencode("অভিনন্দন {$r['full_name']}! ইতিহাস বিভাগ (চবি) ৬০তম হীরক জয়ন্তী ও পুনর্মিলনীতে আপনার নিবন্ধন ({$r['reg_id']}, ৳{$r['total_amount']}) অনুমোদিত (APPROVED) হয়েছে। এখন পোর্টালে আপনার মোবাইল নাম্বার (+88{$r['phone']}) ও TrxID ({$r['trx_id']}) দিয়ে লগইন করে অফিশিয়াল A4 অ্যাডমিট কার্ড ডাউনলোড করুন।");
                $waUrl = 'https://wa.me/88' . rawurlencode((string) $r['phone']) . '?text=' . $waMsg;
                $rowJson = htmlspecialchars(json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
              ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <img src="../<?= e($r['photo_path']) ?>" alt="Photo" class="thumb-avatar">
                      <div>
                        <div class="fw-bold font-en small text-danger"><?= e($r['reg_id']) ?></div>
                        <div class="text-muted font-en" style="font-size:0.74rem;"><?= e(date('d M Y, h:i:s A', strtotime((string) $r['created_at']))) ?></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="fw-bold"><?= e($r['full_name']) ?></div>
                    <div class="small text-muted"><?= !empty($r['session_year']) ? 'সেশন: <strong class="font-en text-dark">' . e($r['session_year']) . '</strong> • ' : '' ?><?= e($r['batch'] ?: $r['category']) ?></div>
                    <?php if (!empty($r['roll_number'])): ?><div class="small text-primary font-en">Roll: <?= e($r['roll_number']) ?></div><?php endif; ?>
                  </td>
                  <td class="font-en small">
                    <div class="fw-bold">+88<?= e($r['phone']) ?></div>
                    <div><span class="badge bg-warning-subtle text-dark border font-en">Ref Last 9: <?= e($last9) ?></span></div>
                  </td>
                  <td class="font-en fw-bold text-primary">৳ <?= number_format((int) $r['total_amount']) ?></td>
                  <td class="small">
                    <span class="badge rounded-pill px-2 py-1 mb-1" style="<?= $methodCls ?>"><?= e($r['payment_method']) ?></span>
                    <div class="font-en">Sender: <strong><?= e($r['sender_number']) ?></strong></div>
                    <div class="font-en text-danger">TrxID: <strong><?= e($r['trx_id']) ?></strong></div>
                  </td>
                  <td><button type="button" class="btn btn-sm btn-outline-primary rounded-3 view-detail-btn" data-record="<?= $rowJson ?>"><i class="bi bi-receipt me-1"></i>রিসিট</button></td>
                  <td>
                    <div><span class="badge <?= $badgeCls ?> rounded-pill px-3 py-2 text-uppercase"><?= e($r['status']) ?></span></div>
                    <?= $vBadge ?>
                  </td>
                  <td class="text-end text-nowrap">
                    <?php if ($r['status'] !== 'approved'): ?>
                      <form method="POST" action="action.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <input type="hidden" name="action" value="manual_tick">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success fw-bold rounded-3" title="TrxID দেখে ম্যানুয়াল টিক-মার্ক (Approve)"><i class="bi bi-check2-square me-1"></i>টিক-মার্ক</button>
                      </form>
                    <?php else: ?>
                      <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success fw-bold rounded-3" title="ফ্রি WhatsApp কনফার্মেশন পাঠান"><i class="bi bi-whatsapp"></i></a>
                    <?php endif; ?>
                    <?php if ($r['status'] !== 'rejected'): ?>
                      <form method="POST" action="action.php" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($token) ?>"><input type="hidden" name="action" value="reject"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Reject"><i class="bi bi-x-lg"></i></button></form>
                    <?php endif; ?>
                    <?php if ($r['status'] !== 'approved'): ?>
                      <form method="POST" action="action.php" class="d-inline" onsubmit="return confirm('এই রেজিস্ট্রেশনটি স্থায়ীভাবে মুছবেন?');"><input type="hidden" name="csrf_token" value="<?= e($token) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button type="submit" class="btn btn-sm btn-outline-secondary rounded-3" title="Delete"><i class="bi bi-trash3"></i></button></form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if ($totalPages > 1): ?>
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 border-top bg-light">
            <div class="small text-muted">মোট <strong><?= number_format($filteredTotal) ?></strong> টি রেকর্ডের মধ্যে পেজ <strong><?= $page ?> / <?= $totalPages ?></strong></div>
            <nav aria-label="Pagination">
              <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e(build_page_url(max(1, $page - 1), $filterStatus, $filterMethod, $searchQ)) ?>">&laquo; পূর্ববর্তী</a></li>
                <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                  <li class="page-item <?= $p === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e(build_page_url($p, $filterStatus, $filterMethod, $searchQ)) ?>"><?= $p ?></a></li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e(build_page_url(min($totalPages, $page + 1), $filterStatus, $filterMethod, $searchQ)) ?>">পরবর্তী &raquo;</a></li>
              </ul>
            </nav>
          </div>
        <?php endif; ?>
      </div>

    <?php elseif ($activeTab === 'reconcile'): ?>
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="premium-card p-4">
            <h4 class="fw-bold mb-2" style="color:#e2136e;"><i class="bi bi-magic me-2"></i>bKash মার্চেন্ট স্টেটমেন্ট — কলাম-ভিত্তিক অটো-ম্যাচ</h4>
            <p class="text-secondary small mb-3">
              বিকাশ মার্চেন্ট পোর্টাল থেকে ডাউনলোড করা <strong>Statement CSV</strong> আপলোড করুন। সিস্টেম শুধুমাত্র <strong>Completed/Credit</strong> রো থেকে Exact <code>TrxID</code> এবং <code>Reference</code> কলামের <strong>শেষ ৮/৯/১০ ডিজিট</strong> ও টাকার অঙ্ক মিলিয়ে Auto-Approve করবে। প্রতিটি ম্যাচ হওয়া CSV রো লক হয়ে যাবে এবং অডিট লগে সেভ থাকবে।
            </p>
            <form method="POST" action="action.php" enctype="multipart/form-data">
              <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
              <input type="hidden" name="action" value="bkash_csv_match">
              <div class="row g-3 mb-3">
                <div class="col-md-7"><label class="form-label">bKash Merchant Statement CSV ফাইল</label><input type="file" name="statement_csv" accept=".csv,.txt" class="form-control" required></div>
                <div class="col-md-5">
                  <label class="form-label">মোবাইল রেফারেন্স ম্যাচ ডিজিট</label>
                  <select name="match_digits" class="form-select">
                    <option value="9" selected>শেষ ৯ ডিজিট ম্যাচ (সর্বোত্তম)</option>
                    <option value="8">শেষ ৮ ডিজিট ম্যাচ</option>
                    <option value="10">শেষ ১০ ডিজিট ম্যাচ</option>
                  </select>
                </div>
              </div>
              <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="strict_amount" value="1" id="strictAmtChk" checked><label class="form-check-label small fw-bold" for="strictAmtChk">টাকার অঙ্ক (Amount কলাম) হুবহু মিললেই কেবল Auto-Approve হবে</label></div>
              <button type="submit" class="btn text-white fw-bold px-4 py-2 rounded-3" style="background:#e2136e;"><i class="bi bi-check2-all me-1"></i>স্টেটমেন্ট মিলিয়ে Auto-Approve করুন</button>
            </form>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="premium-card p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-check text-success me-1"></i>আর্থিক নিরাপত্তা ও পেমেন্ট অ্যাকাউন্টস</h6>
            <ul class="small text-secondary ps-3 mb-3 d-flex flex-column gap-1">
              <li>প্রতিটি রেজিস্ট্রেশন মোবাইল ও TrxID ডাটাবেসে <strong>UNIQUE</strong>।</li>
              <li><strong>Approved</strong> হওয়ার আগে কেউ অফিশিয়াল অ্যাডমিট কার্ড ডাউনলোড করতে পারবে না।</li>
              <li><strong>Approved</strong> রেকর্ড সরাসরি ডিলিট লক করা আছে।</li>
              <li>প্রতিটি কাজের <strong>অডিট লগ</strong> (কে, কখন, কোন আইপি থেকে Approve করেছে) সংরক্ষিত থাকে।</li>
            </ul>
            <div class="p-3 rounded-3 bg-light border mb-2 small"><div class="fw-bold" style="color:#e2136e;">bKash Merchant:</div><div class="font-en fw-bold fs-6"><?= e(BKASH_MERCHANT_NUMBER) ?></div></div>
            <div class="p-3 rounded-3 bg-light border small"><div class="fw-bold text-primary"><?= e(BANK_NAME) ?> (<?= e(BANK_BRANCH_NAME) ?>)</div><div>A/C Name: <strong><?= e(BANK_ACCOUNT_NAME) ?></strong></div><div class="font-en">A/C No: <strong><?= e(BANK_ACCOUNT_NUMBER) ?></strong> | Routing: <strong><?= e(BANK_ROUTING_NUMBER) ?></strong></div></div>
          </div>
        </div>
      </div>

    <?php elseif ($activeTab === 'audit'): ?>
      <!-- Immutable Financial Audit Log Tab -->
      <div class="premium-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-0"><i class="bi bi-shield-check text-success me-1"></i>অপরিবর্তনীয় পেমেন্ট ও স্ট্যাটাস অডিট লগ (সর্বশেষ ১৫০টি)</h5>
            <div class="small text-muted">প্রতিটি নিবন্ধন, Auto-CSV অনুমোদন, ম্যানুয়াল টিক-মার্ক, বাতিল ও ডিলিটের পূর্ণাঙ্গ প্রমাণ এখানে সংরক্ষিত থাকে।</div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-sm table-hover mb-0 small">
            <thead class="table-light">
              <tr><th>সময় (Asia/Dhaka)</th><th>Reg ID</th><th>অ্যাকশন</th><th>স্ট্যাটাস পরিবর্তন</th><th>টাকা ও TrxID</th><th>দায়িত্বপ্রাপ্ত ব্যক্তি</th><th>বিবরণ ও IP</th></tr>
            </thead>
            <tbody>
              <?php if (!$auditLogs): ?><tr><td colspan="7" class="text-center py-4 text-muted">এখনো কোনো অডিট লগ তৈরি হয়নি।</td></tr><?php endif; ?>
              <?php foreach ($auditLogs as $al):
                $actCls = cu_str_contains((string) $al['action_type'], 'APPROVE') ? 'bg-success' : ($al['action_type'] === 'DELETED' || $al['action_type'] === 'REJECTED' ? 'bg-danger' : 'bg-primary');
              ?>
                <tr>
                  <td class="font-en text-nowrap"><?= e(date('d M Y, h:i:s A', strtotime((string) $al['created_at']))) ?></td>
                  <td class="font-en fw-bold text-danger"><?= e($al['reg_id']) ?></td>
                  <td><span class="badge <?= $actCls ?>"><?= e($al['action_type']) ?></span></td>
                  <td class="font-en"><?= e(($al['old_status'] ?: 'new') . ' → ' . ($al['new_status'] ?: '-')) ?></td>
                  <td class="font-en">৳<?= number_format((int) $al['amount']) ?> • <strong><?= e($al['trx_id']) ?></strong></td>
                  <td class="fw-bold"><?= e($al['actor_name']) ?></td>
                  <td class="text-muted"><?= e($al['details']) ?> <span class="font-en">(<?= e($al['ip_address']) ?>)</span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    <?php else: ?>
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="premium-card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-key-fill text-warning me-2"></i>নিজের পাসওয়ার্ড পরিবর্তন</h5>
            <form method="POST" action="action.php">
              <input type="hidden" name="csrf_token" value="<?= e($token) ?>"><input type="hidden" name="action" value="change_password">
              <div class="mb-3"><label class="form-label">বর্তমান পাসওয়ার্ড</label><input type="password" name="current_password" class="form-control font-en" required></div>
              <div class="mb-3"><label class="form-label">নতুন পাসওয়ার্ড (ন্যূনতম ৮ অক্ষর)</label><input type="password" name="new_password" class="form-control font-en" minlength="8" required></div>
              <div class="mb-3"><label class="form-label">নতুন পাসওয়ার্ড নিশ্চিত করুন</label><input type="password" name="confirm_password" class="form-control font-en" minlength="8" required></div>
              <button type="submit" class="btn btn-his-royal w-100">পাসওয়ার্ড আপডেট করুন</button>
            </form>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="premium-card p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i>নতুন অ্যাডমিন যুক্ত করুন</h5>
            <?php if (($_SESSION['admin_role'] ?? '') === 'super_admin'): ?>
              <form method="POST" action="action.php" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>"><input type="hidden" name="action" value="add_admin">
                <div class="col-md-6"><label class="form-label">নাম</label><input type="text" name="full_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">ইমেইল</label><input type="email" name="email" class="form-control font-en" required></div>
                <div class="col-md-6"><label class="form-label">ফোন (১১ ডিজিট)</label><input type="tel" name="phone" class="form-control font-en" required></div>
                <div class="col-md-6"><label class="form-label">পাসওয়ার্ড (৮+ অক্ষর)</label><input type="password" name="password" class="form-control font-en" minlength="8" required></div>
                <div class="col-12"><button type="submit" class="btn btn-his-maroon px-4">অ্যাডমিন তৈরি করুন</button></div>
              </form>
            <?php else: ?>
              <div class="alert alert-light border small mb-0">শুধুমাত্র Super Admin নতুন অ্যাডমিন যুক্ত করতে পারবেন।</div>
            <?php endif; ?>
          </div>
          <div class="premium-card p-4">
            <h6 class="fw-bold mb-3">নিবন্ধিত অ্যাডমিন তালিকা</h6>
            <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>নাম</th><th>ইমেইল</th><th>ফোন</th><th>রোল</th></tr></thead><tbody>
              <?php foreach ($admins as $a): ?><tr><td class="fw-bold"><?= e($a['full_name']) ?></td><td class="font-en small"><?= e($a['email']) ?></td><td class="font-en small"><?= e($a['phone']) ?></td><td><span class="badge bg-primary"><?= e($a['role']) ?></span></td></tr><?php endforeach; ?>
            </tbody></table></div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
        <div class="modal-header text-white border-0" style="background:linear-gradient(135deg,#001848,#003974);">
          <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-check-fill text-warning me-2"></i>পেমেন্ট রিসিট, রেফারেন্স ও নিবন্ধন বিবরণ</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4" id="detailModalBody"></div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const CSRF_TOKEN = <?= json_encode($token) ?>;
    const esc = (s) => String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

    document.querySelectorAll('.view-detail-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const r = JSON.parse(btn.dataset.record);
        let children = [];
        try { children = JSON.parse(r.children_names || '[]') || []; } catch {}
        const last9 = String(r.phone || '').replace(/\D/g, '').slice(-9);
        const receiptUrl = `file.php?id=${encodeURIComponent(r.id)}`;
        const isPdf = String(r.receipt_path || '').toLowerCase().endsWith('.pdf');
        const receiptHtml = isPdf
          ? `<div class="p-4 text-center bg-light rounded-4 border"><i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size:3.5rem;"></i><div class="fw-bold mt-2">PDF রিসিট (সুরক্ষিত)</div><a href="${receiptUrl}" target="_blank" class="btn btn-his-maroon mt-3">PDF খুলুন</a></div>`
          : `<a href="${receiptUrl}" target="_blank"><img src="${receiptUrl}" alt="Receipt" class="img-fluid rounded-4 border shadow-sm w-100" style="max-height:460px;object-fit:contain;background:#f8fafc;"></a>`;

        document.getElementById('detailModalBody').innerHTML = `
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded-4 border">
                <img src="../${esc(r.photo_path)}" alt="Photo" style="width:76px;height:94px;object-fit:cover;border-radius:10px;border:2px solid #c8962e;">
                <div>
                  <span class="badge bg-danger font-en mb-1">${esc(r.reg_id)}</span>
                  <h5 class="fw-bold mb-0">${esc(r.full_name)}</h5>
                  <div class="small fw-bold text-primary">${r.session_year ? 'সেশন: ' + esc(r.session_year) + ' • ' : ''}${esc(r.batch || r.category)}${r.roll_number ? ' • Roll: ' + esc(r.roll_number) : ''}</div>
                </div>
              </div>
              <table class="table table-sm table-bordered small mb-3">
                <tr><th class="bg-light" style="width:38%">জমার সঠিক সময়</th><td class="font-en fw-bold text-dark">${esc(r.created_at)} (Asia/Dhaka)</td></tr>
                <tr><th class="bg-light">রেজিস্ট্রেশন ফোন (Unique)</th><td class="font-en fw-bold">+88${esc(r.phone)} <span class="badge bg-warning text-dark ms-1">Last 9: ${esc(last9)}</span></td></tr>
                <tr><th class="bg-light">ইমেইল ও হল</th><td>${esc(r.email || 'দেওয়া হয়নি')} | ${esc(r.hall || 'প্রযোজ্য নয়')}</td></tr>
                <tr><th class="bg-light">পেশা / কর্মস্থল</th><td>${esc(r.occupation || '-')}</td></tr>
                <tr><th class="bg-light">স্পাউস ও সন্তান</th><td>${r.has_spouse == 1 ? 'স্পাউস: ' + esc(r.spouse_name) : 'স্পাউস নেই'} | সন্তান: ${esc(r.children_count)} (${esc(children.join(', '))})</td></tr>
                <tr><th class="bg-light">মোট ফি</th><td class="font-en fw-bold text-success">৳ ${Number(r.total_amount).toLocaleString()}</td></tr>
                <tr><th class="bg-light">পেমেন্ট, Sender ও TrxID</th><td><strong>${esc(r.payment_method)}</strong> | Sender: <strong class="font-en">${esc(r.sender_number)}</strong> | TrxID: <strong class="font-en text-danger">${esc(r.trx_id)}</strong></td></tr>
              </table>
              <form method="POST" action="action.php" class="p-3 rounded-4 border bg-light">
                <input type="hidden" name="csrf_token" value="${CSRF_TOKEN}"><input type="hidden" name="id" value="${r.id}">
                <div class="mb-2"><label class="form-label small mb-1">অ্যাডমিন যাচাই নোট (অডিট লগে সংরক্ষিত হবে)</label><input type="text" name="admin_note" value="${esc(r.admin_note)}" class="form-control form-control-sm" placeholder="যেমন: বিকাশ অ্যাপে পেমেন্ট নিশ্চিত করা হয়েছে"></div>
                <div class="d-flex flex-wrap gap-2">
                  <button type="submit" name="action" value="manual_tick" class="btn btn-success btn-sm fw-bold px-3"><i class="bi bi-check2-square me-1"></i>ম্যানুয়াল টিক-মার্ক (Approve)</button>
                  <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm fw-bold px-3"><i class="bi bi-x-circle-fill me-1"></i>বাতিল</button>
                  <button type="submit" name="action" value="pending" class="btn btn-warning btn-sm fw-bold px-3">Pending</button>
                </div>
              </form>
            </div>
            <div class="col-lg-6"><h6 class="fw-bold mb-2">আপলোডকৃত পেমেন্ট রিসিট (সুরক্ষিত ভিউ)</h6>${receiptHtml}</div>
          </div>`;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal')).show();
      });
    });
  </script>
</body>
</html>
