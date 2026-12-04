<?php
// LinkShort - delete a link by id.
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($pdo) {
    try {
        $stmt = $pdo->prepare('DELETE FROM links WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Keep the dashboard working even if the delete fails.
    }
}

header('Location: index.php?deleted=1');
exit;
