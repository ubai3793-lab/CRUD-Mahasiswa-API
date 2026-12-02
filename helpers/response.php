<?php

/**
 * Mengirim respons JSON dengan HTTP status code tertentu lalu menghentikan eksekusi.
 */
function sendJsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Membaca dan mem-parsing request body berformat JSON menjadi array asosiatif.
 */
function getJsonRequestBody(): array
{
    $rawInput = file_get_contents('php://input');
    if ($rawInput === false || trim($rawInput) === '') {
        sendJsonResponse(400, [
            'status'  => 'error',
            'message' => 'Request body JSON tidak boleh kosong.',
        ]);
    }

    $data = json_decode($rawInput, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        sendJsonResponse(400, [
            'status'  => 'error',
            'message' => 'Format JSON tidak valid.',
        ]);
    }

    return $data;
}

/**
 * Mengambil dan memvalidasi parameter ID dari query string (?id=...).
 */
function getRequiredIdParam(): int
{
    if (!isset($_GET['id'])) {
        sendJsonResponse(400, [
            'status'  => 'error',
            'message' => 'Parameter id wajib disertakan pada URL (contoh: ?id=1).',
        ]);
    }

    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($id === false) {
        sendJsonResponse(400, [
            'status'  => 'error',
            'message' => 'ID mahasiswa tidak valid. ID harus berupa angka positif.',
        ]);
    }

    return $id;
}

/**
 * Menghitung panjang string dengan aman (mendukung UTF-8 jika mbstring aktif).
 */
function getStringLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}
