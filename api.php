<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); echo json_encode(['ok'=>false,'error'=>'POST required']); exit;
    }
    $payload = json_decode(file_get_contents('php://input'), true);
    if (!is_array($payload) || ($payload['action'] ?? '') !== 'save' || !isset($payload['data']) || !is_array($payload['data'])) {
        http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Invalid request']); exit;
    }
    $json = json_encode($payload['data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Could not encode data']); exit; }
    $stmt = db_connection()->prepare("INSERT INTO office_data (id,data_json,updated_at) VALUES (1,:data_json,NOW()) ON DUPLICATE KEY UPDATE data_json=VALUES(data_json),updated_at=NOW()");
    $stmt->execute([':data_json'=>$json]);
    echo json_encode(['ok'=>true]);
} catch (Throwable $e) {
    http_response_code(500); echo json_encode(['ok'=>false,'error'=>'Database operation failed']);
}
