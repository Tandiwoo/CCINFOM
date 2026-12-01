<?php

define('BASE_URL', '/CCINFOM-main'); 

$pdo = new PDO(
    'mysql:host=localhost;dbname=sari_sari_store;charset=utf8mb4',
    'root',   
    '',       
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

function h($text) { return htmlspecialchars((string)$text); }
