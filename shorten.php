<?php
// LinkShort - create a short link from a posted long URL.
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$longUrl = trim($_POST['long_url'] ?? '');
$alias = trim($_POST['custom_alias'] ?? '');

if ($longUrl === '' || filter_var($longUrl, FILTER_VALIDATE_URL) === false) {
    header('Location: index.php?error=' . urlencode('Please enter a valid URL starting with http:// or https://.'));
    exit;
}

if ($alias !== '' && !preg_match('/^[A-Za-z0-9_-]{1,20}$/', $alias)) {
    header('Location: index.php?error=' . urlencode('Custom alias can only use letters, numbers, dashes and underscores, up to 20 characters.'));
    exit;
}

$code = $alias !== '' ? $alias : generate_code(6);

if ($pdo) {
    // Make sure the code or alias is not already taken.
    $check = $pdo->prepare('SELECT id FROM links WHERE code = ?');
    $check->execute([$code]);
    if ($check->fetch()) {
        if ($alias !== '') {
            header('Location: index.php?error=' . urlencode('That custom alias is already taken. Try another one.'));
            exit;
        }
        // Random code collision is very unlikely, try once more.
        $code = generate_code(6);
    }

    $title = parse_url($longUrl, PHP_URL_HOST);
    $stmt = $pdo->prepare('INSERT INTO links (code, long_url, alias, title, clicks) VALUES (?, ?, ?, ?, 0)');
    $stmt->execute([$code, $longUrl, $alias !== '' ? $alias : null, $title]);
} else {
    // Demo mode without MySQL: show the new short link without saving it.
    $code = $alias !== '' ? $alias : generate_code(6);
}

header('Location: index.php?shortened=' . urlencode($code));
exit;
