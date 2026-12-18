<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

start_secure_session();

$timing = get_event_timing();
$token  = csrf_token();
$stats  = ['total' => 0, 'approved' => 0, 'pending' => 0, 'rejected' => 0, 'verified_amount' => 0];
$dbConnected = false;

try {
    $pdo = get_db();
    $dbConnected = true;
    $stats = get_registration_stats($pdo);
} catch (Throwable $e) {
    $dbConnected = false;
}

json_response([
    'success'             => true,
    'live_backend'        => true,
    'db_connected'        => $dbConnected,
    'csrf_token'          => $token,
    'total_registrations' => $stats['total'],
    'approved_count'      => $stats['approved'],
    'pending_count'       => $stats['pending'],
    'is_open'             => $timing['is_open'],
    'timezone'            => $timing['timezone'],
    'server_time_dhaka'   => $timing['server_time_dhaka'],
    'server_now_ms'       => $timing['server_now_ms'],
    'deadline_ms'         => $timing['deadline_ms'],
    'event_ms'            => $timing['event_ms'],
    'deadline_bn'         => $timing['deadline_bn'],
    'event_date_bn'       => $timing['event_date_bn'],
    'payment_accounts'    => get_manual_payment_accounts(),
]);
