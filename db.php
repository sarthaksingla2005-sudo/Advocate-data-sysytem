<?php
declare(strict_types=1);
function db_connection(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $host = '127.0.0.1';
    $dbname = 'advocate_office_manager';
    $username = 'root';
    $password = ''; // Add your MySQL password here if you have one.
    $pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function load_office_data(): ?array {
    try {
        $stmt = db_connection()->query("SELECT data_json FROM office_data WHERE id = 1");
        $row = $stmt->fetch();
        if (!$row) return null;
        $data = json_decode($row['data_json'], true);
        return is_array($data) ? $data : null;
    } catch (Throwable $e) {
        http_response_code(500);
        return null;
    }
}
