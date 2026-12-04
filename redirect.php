<?php
// LinkShort - redirect a short code to its long URL and count the click.
require_once 'config.php';

$code = trim($_GET['code'] ?? '');

if ($code === '') {
    header('Location: index.php');
    exit;
}

$longUrl = null;

if ($pdo) {
    try {
        $stmt = $pdo->prepare('SELECT long_url FROM links WHERE code = ?');
        $stmt->execute([$code]);
        $row = $stmt->fetch();
        if ($row) {
            $longUrl = $row['long_url'];
            $pdo->prepare('UPDATE links SET clicks = clicks + 1 WHERE code = ?')->execute([$code]);
        }
    } catch (PDOException $e) {
        $longUrl = null;
    }
}

if ($longUrl === null) {
    // Demo mode: look the code up in the sample links.
    foreach (sample_links() as $link) {
        if ($link['code'] === $code) {
            $longUrl = $link['long_url'];
            break;
        }
    }
}

if ($longUrl === null) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><head><title>Link not found - LinkShort</title></head><body style="background:#0b1220;color:#e2e8f0;font-family:sans-serif;text-align:center;padding-top:80px;">';
    echo '<h1>Link not found</h1><p>No short link exists for code <strong>' . htmlspecialchars($code) . '</strong>.</p>';
    echo '<p><a href="index.php" style="color:#22d3ee;">Back to LinkShort</a></p></body></html>';
    exit;
}

header('Location: ' . $longUrl, true, 302);
exit;
