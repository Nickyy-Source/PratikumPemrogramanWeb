<?php
function koneksi_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $host = getenv('BIRDTRAINER_DB_HOST') ?: '127.0.0.1';
    $name = getenv('BIRDTRAINER_DB_NAME') ?: 'db_birdtrainer';
    $user = getenv('BIRDTRAINER_DB_USER') ?: 'root';
    $pass = getenv('BIRDTRAINER_DB_PASS') ?: '';
    return $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
