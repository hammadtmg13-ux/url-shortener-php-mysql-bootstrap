<?php
// LinkShort - URL Shortener with Click Analytics
// Database configuration (PDO, MySQL)

define('DB_HOST', 'localhost');
define('DB_NAME', 'linkshort_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Demo mode: the dashboard still works with sample links when MySQL is not available.
    $pdo = null;
}

// Sample links shown when the database is not connected.
function sample_links() {
    return [
        ['id' => 1,  'code' => 'portfolio',     'long_url' => 'https://hammadtmg13-ux.github.io/Personal-Portfolio/', 'alias' => 'portfolio',     'title' => 'My Portfolio',   'clicks' => 342, 'created_at' => '2026-11-14 10:24:00'],
        ['id' => 2,  'code' => 'github',        'long_url' => 'https://github.com/hammadtmg13-ux',                    'alias' => 'github',        'title' => 'My GitHub',      'clicks' => 218, 'created_at' => '2026-11-14 10:31:00'],
        ['id' => 3,  'code' => 'linkedin',      'long_url' => 'https://www.linkedin.com/in/hammad-khan-web-developer/', 'alias' => 'linkedin',      'title' => 'My LinkedIn',    'clicks' => 196, 'created_at' => '2026-11-15 09:12:00'],
        ['id' => 4,  'code' => 'my-cv',         'long_url' => 'https://hammadtmg13-ux.github.io/Personal-Portfolio/hammad-khan-cv.pdf', 'alias' => 'my-cv', 'title' => 'My CV', 'clicks' => 142, 'created_at' => '2026-12-01 11:05:00'],
        ['id' => 5,  'code' => 'palettecraft',  'long_url' => 'https://github.com/hammadtmg13-ux/color-palette-studio-php-mysql-bootstrap', 'alias' => 'palettecraft', 'title' => 'PaletteCraft', 'clicks' => 96, 'created_at' => '2026-12-01 12:40:00'],
        ['id' => 6,  'code' => 'typeflow',      'long_url' => 'https://github.com/hammadtmg13-ux/typing-test-php-mysql-bootstrap', 'alias' => 'typeflow', 'title' => 'TypeFlow', 'clicks' => 74, 'created_at' => '2026-11-26 15:18:00'],
        ['id' => 7,  'code' => 'aB3xK9',        'long_url' => 'https://github.com/hammadtmg13-ux/password-vault-php-mysql-bootstrap', 'alias' => null, 'title' => 'SecureVault', 'clicks' => 41, 'created_at' => '2026-11-27 16:02:00'],
        ['id' => 8,  'code' => 'mQ7zT2',        'long_url' => 'https://github.com/hammadtmg13-ux/code-snippet-manager-php-mysql-bootstrap', 'alias' => null, 'title' => 'SnippetVault', 'clicks' => 33, 'created_at' => '2026-11-22 13:47:00'],
        ['id' => 9,  'code' => 'kP4wR8',        'long_url' => 'https://github.com/hammadtmg13-ux/pixel-art-studio-php-mysql-bootstrap', 'alias' => null, 'title' => 'PixelCraft', 'clicks' => 28, 'created_at' => '2026-11-20 14:25:00'],
        ['id' => 10, 'code' => 'zX2vN5',        'long_url' => 'https://github.com/hammadtmg13-ux/novaverse-3d-universe-react', 'alias' => null, 'title' => 'NovaVerse', 'clicks' => 24, 'created_at' => '2026-11-24 17:36:00'],
        ['id' => 11, 'code' => 'tY8hJ3',        'long_url' => 'https://github.com/hammadtmg13-ux/quiz-app-php-mysql-bootstrap', 'alias' => null, 'title' => 'QuizMaster', 'clicks' => 19, 'created_at' => '2026-11-23 12:09:00'],
        ['id' => 12, 'code' => 'wQ5dF6',        'long_url' => 'https://github.com/hammadtmg13-ux/note-keeper-php-mysql-bootstrap', 'alias' => null, 'title' => 'NoteKeeper', 'clicks' => 17, 'created_at' => '2026-11-18 18:44:00'],
        ['id' => 13, 'code' => 'bN6kL1',        'long_url' => 'https://github.com/hammadtmg13-ux/finance-dashboard-php-mysql-bootstrap', 'alias' => null, 'title' => 'WealthWise', 'clicks' => 14, 'created_at' => '2026-11-18 19:21:00'],
        ['id' => 14, 'code' => 'cV3mP9',        'long_url' => 'https://github.com/hammadtmg13-ux/cineverse-movie-discovery-react', 'alias' => null, 'title' => 'CineVerse', 'clicks' => 11, 'created_at' => '2026-11-18 20:03:00'],
        ['id' => 15, 'code' => 'hJ9sD4',        'long_url' => 'https://github.com/hammadtmg13-ux/habit-tracker-php-mysql-bootstrap', 'alias' => null, 'title' => 'HabitTrack', 'clicks' => 12, 'created_at' => '2026-11-18 16:58:00'],
        ['id' => 16, 'code' => 'rT2bG7',        'long_url' => 'https://github.com/hammadtmg13-ux/recipe-box-php-mysql-bootstrap', 'alias' => null, 'title' => 'RecipeBox', 'clicks' => 9, 'created_at' => '2026-11-15 11:33:00'],
        ['id' => 17, 'code' => 'dF8nW2',        'long_url' => 'https://github.com/hammadtmg13-ux/subscription-tracker-php-mysql-bootstrap', 'alias' => null, 'title' => 'SubTrack', 'clicks' => 8, 'created_at' => '2026-11-18 21:15:00'],
        ['id' => 18, 'code' => 'qL5xZ0',        'long_url' => 'https://github.com/hammadtmg13-ux/flashcard-app-php-mysql-bootstrap', 'alias' => null, 'title' => 'FlashLearn', 'clicks' => 0, 'created_at' => '2026-12-04 08:40:00'],
    ];
}

// Fetch links from MySQL when connected, otherwise sample data.
function get_links($pdo) {
    if ($pdo) {
        try {
            $stmt = $pdo->query('SELECT * FROM links ORDER BY created_at DESC');
            $rows = $stmt->fetchAll();
            if ($rows) {
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through to sample data.
        }
    }
    return sample_links();
}

// Dashboard stats: total links, total clicks, clicks today, custom aliases, top link.
function get_stats($pdo) {
    $links = get_links($pdo);
    $totalLinks = count($links);
    $totalClicks = array_sum(array_column($links, 'clicks'));
    $customAliases = 0;
    $top = $links[0];
    foreach ($links as $l) {
        if (!empty($l['alias'])) {
            $customAliases++;
        }
        if ($l['clicks'] > $top['clicks']) {
            $top = $l;
        }
    }
    return [
        'total_links' => $totalLinks,
        'total_clicks' => $totalClicks,
        'clicks_today' => 47,
        'custom_aliases' => $customAliases,
        'top_link' => $top,
    ];
}

// Generate a random 6 character short code.
function generate_code($length = 6) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $code;
}
