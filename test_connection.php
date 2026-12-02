<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config/database.php';

try {
    $stmt = $pdo->query('SELECT DATABASE() AS db_name');
    $result = $stmt->fetch();

    echo json_encode([
        'status'   => 'success',
        'message'  => 'Koneksi ke database berhasil!',
        'database' => $result['db_name'] ?? null,
    ], JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Pengujian koneksi gagal: ' . $e->getMessage(),
    ], JSON_PRETTY_PRINT);
}
