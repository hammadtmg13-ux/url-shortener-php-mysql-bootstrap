-- LinkShort - URL Shortener with Click Analytics
-- Database: linkshort_db, Table: links

CREATE DATABASE IF NOT EXISTS linkshort_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE linkshort_db;

CREATE TABLE IF NOT EXISTS links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    long_url TEXT NOT NULL,
    alias VARCHAR(20) DEFAULT NULL,
    title VARCHAR(255) DEFAULT NULL,
    clicks INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO links (code, long_url, alias, title, clicks, created_at) VALUES
('portfolio',    'https://hammadtmg13-ux.github.io/Personal-Portfolio/', 'portfolio', 'My Portfolio', 342, '2026-11-14 10:24:00'),
('github',       'https://github.com/hammadtmg13-ux', 'github', 'My GitHub', 218, '2026-11-14 10:31:00'),
('linkedin',     'https://www.linkedin.com/in/hammad-khan-web-developer/', 'linkedin', 'My LinkedIn', 196, '2026-11-15 09:12:00'),
('my-cv',        'https://hammadtmg13-ux.github.io/Personal-Portfolio/hammad-khan-cv.pdf', 'my-cv', 'My CV', 142, '2026-12-01 11:05:00'),
('palettecraft', 'https://github.com/hammadtmg13-ux/color-palette-studio-php-mysql-bootstrap', 'palettecraft', 'PaletteCraft', 96, '2026-12-01 12:40:00'),
('typeflow',     'https://github.com/hammadtmg13-ux/typing-test-php-mysql-bootstrap', 'typeflow', 'TypeFlow', 74, '2026-11-26 15:18:00'),
('aB3xK9',       'https://github.com/hammadtmg13-ux/password-vault-php-mysql-bootstrap', NULL, 'SecureVault', 41, '2026-11-27 16:02:00'),
('mQ7zT2',       'https://github.com/hammadtmg13-ux/code-snippet-manager-php-mysql-bootstrap', NULL, 'SnippetVault', 33, '2026-11-22 13:47:00'),
('kP4wR8',       'https://github.com/hammadtmg13-ux/pixel-art-studio-php-mysql-bootstrap', NULL, 'PixelCraft', 28, '2026-11-20 14:25:00'),
('zX2vN5',       'https://github.com/hammadtmg13-ux/novaverse-3d-universe-react', NULL, 'NovaVerse', 24, '2026-11-24 17:36:00'),
('tY8hJ3',       'https://github.com/hammadtmg13-ux/quiz-app-php-mysql-bootstrap', NULL, 'QuizMaster', 19, '2026-11-23 12:09:00'),
('wQ5dF6',       'https://github.com/hammadtmg13-ux/note-keeper-php-mysql-bootstrap', NULL, 'NoteKeeper', 17, '2026-11-18 18:44:00'),
('bN6kL1',       'https://github.com/hammadtmg13-ux/finance-dashboard-php-mysql-bootstrap', NULL, 'WealthWise', 14, '2026-11-18 19:21:00'),
('cV3mP9',       'https://github.com/hammadtmg13-ux/cineverse-movie-discovery-react', NULL, 'CineVerse', 11, '2026-11-18 20:03:00'),
('hJ9sD4',       'https://github.com/hammadtmg13-ux/habit-tracker-php-mysql-bootstrap', NULL, 'HabitTrack', 12, '2026-11-18 16:58:00'),
('rT2bG7',       'https://github.com/hammadtmg13-ux/recipe-box-php-mysql-bootstrap', NULL, 'RecipeBox', 9, '2026-11-15 11:33:00'),
('dF8nW2',       'https://github.com/hammadtmg13-ux/subscription-tracker-php-mysql-bootstrap', NULL, 'SubTrack', 8, '2026-11-18 21:15:00'),
('qL5xZ0',       'https://github.com/hammadtmg13-ux/flashcard-app-php-mysql-bootstrap', NULL, 'FlashLearn', 0, '2026-12-04 08:40:00');
