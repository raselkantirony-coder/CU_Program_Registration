<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

require_admin_auth();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit('Invalid request.');
}

try {
    $pdo = get_db();
    $stmt = $pdo->prepare('SELECT receipt_path FROM registrations WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $relPath = (string) ($stmt->fetchColumn() ?: '');

    if ($relPath === '' || !cu_str_starts_with($relPath, 'uploads/receipts/') || cu_str_contains($relPath, '..')) {
        http_response_code(404);
        exit('Receipt not found.');
    }

    $root = realpath(dirname(__DIR__));
    $abs  = realpath(dirname(__DIR__) . '/' . $relPath);
    if (!$root || !$abs || !cu_str_starts_with($abs, $root) || !is_file($abs)) {
        http_response_code(404);
        exit('Receipt not found.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = (string) ($finfo->file($abs) ?: 'application/octet-stream');

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($abs));
    header('Content-Disposition: inline; filename="' . basename($abs) . '"');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=300');
    readfile($abs);
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    exit('Unable to load receipt.');
}
