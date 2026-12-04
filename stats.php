<?php
// LinkShort - dashboard stats as JSON.
require_once 'config.php';

header('Content-Type: application/json');

$stats = get_stats($pdo);

echo json_encode([
    'total_links' => $stats['total_links'],
    'total_clicks' => $stats['total_clicks'],
    'clicks_today' => $stats['clicks_today'],
    'custom_aliases' => $stats['custom_aliases'],
    'top_link' => [
        'code' => $stats['top_link']['code'],
        'title' => $stats['top_link']['title'],
        'clicks' => (int) $stats['top_link']['clicks'],
    ],
]);
