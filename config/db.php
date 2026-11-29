<?php
// Shared database connection. Everyone includes this file.
// Change user/password if your MySQL is different.
define('BASE_URL', '/sari-sari-store');   // folder name inside htdocs

$pdo = new PDO(
    'mysql:host=localhost;dbname=sari_sari_store;charset=utf8mb4',
    'root',   // username (XAMPP default)
    '',       // password (XAMPP default is empty)
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

// Short helper: safely print text in HTML
function h($text) { return htmlspecialchars((string)$text); }
