<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGet($pdo);
            break;
        case 'POST':
            handlePost($pdo);
            break;
        case 'PUT':
            handlePut($pdo);
            break;
        case 'DELETE':
            handleDelete($pdo);
            break;
        default:
            header('Allow: GET, POST, PUT, DELETE, OPTIONS');
            sendJsonResponse(405, [
                'status'  => 'error',
                'message' => 'Metode HTTP tidak diizinkan.',
            ]);
    }
} catch (PDOException $e) {
    // Fallback jika terjadi pelanggaran constraint unik (misalnya NIM duplikat)
    if ($e->getCode() === '23000') {
        sendJsonResponse(409, [
            'status'  => 'error',
            'message' => 'NIM sudah terdaftar. Gunakan NIM yang berbeda.',
        ]);
    }

    sendJsonResponse(500, [
        'status'  => 'error',
        'message' => 'Terjadi kesalahan pada server database.',
    ]);
}

/**
 * Mengambil seluruh data mahasiswa atau satu mahasiswa berdasarkan ?id=...
 */
function handleGet(PDO $pdo): void
{
    if (isset($_GET['id'])) {
        $id = getRequiredIdParam();
        $mahasiswa = findMahasiswaById($pdo, $id);

        if (!$mahasiswa) {
            sendJsonResponse(404, [
                'status'  => 'error',
                'message' => 'Data mahasiswa tidak ditemukan.',
            ]);
        }

        sendJsonResponse(200, [
            'status'  => 'success',
            'message' => 'Data mahasiswa ditemukan.',
            'data'    => $mahasiswa,
        ]);
    }

    $stmt = $pdo->query(
        'SELECT id, nim, nama, jurusan, email, created_at FROM mahasiswa ORDER BY id DESC'
    );
    $daftarMahasiswa = $stmt->fetchAll();

    sendJsonResponse(200, [
        'status'  => 'success',
        'message' => 'Data mahasiswa berhasil diambil.',
        'data'    => $daftarMahasiswa,
    ]);
}

/**
 * Menambahkan data mahasiswa baru dari body JSON.
 */
function handlePost(PDO $pdo): void
{
    $rawData = getJsonRequestBody();
    $data = validateMahasiswaData($rawData);

    if (isNimDuplicate($pdo, $data['nim'])) {
        sendJsonResponse(409, [
            'status'  => 'error',
            'message' => 'NIM sudah terdaftar. Gunakan NIM yang berbeda.',
        ]);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO mahasiswa (nim, nama, jurusan, email) VALUES (:nim, :nama, :jurusan, :email)'
    );
    $stmt->execute($data);

    $newId = (int) $pdo->lastInsertId();
    $createdMahasiswa = findMahasiswaById($pdo, $newId);

    sendJsonResponse(201, [
        'status'  => 'success',
        'message' => 'Data mahasiswa berhasil ditambahkan.',
        'data'    => $createdMahasiswa,
    ]);
}

/**
 * Mengubah data mahasiswa berdasarkan ?id=... dan body JSON.
 */
function handlePut(PDO $pdo): void
{
    $id = getRequiredIdParam();

    if (!findMahasiswaById($pdo, $id)) {
        sendJsonResponse(404, [
            'status'  => 'error',
            'message' => 'Data mahasiswa tidak ditemukan.',
        ]);
    }

    $rawData = getJsonRequestBody();
    $data = validateMahasiswaData($rawData);

    if (isNimDuplicate($pdo, $data['nim'], $id)) {
        sendJsonResponse(409, [
            'status'  => 'error',
            'message' => 'NIM sudah digunakan oleh mahasiswa lain.',
        ]);
    }

    $stmt = $pdo->prepare(
        'UPDATE mahasiswa SET nim = :nim, nama = :nama, jurusan = :jurusan, email = :email WHERE id = :id'
    );
    $stmt->execute([
        'nim'     => $data['nim'],
        'nama'    => $data['nama'],
        'jurusan' => $data['jurusan'],
        'email'   => $data['email'],
        'id'      => $id,
    ]);

    $updatedMahasiswa = findMahasiswaById($pdo, $id);

    sendJsonResponse(200, [
        'status'  => 'success',
        'message' => 'Data mahasiswa berhasil diperbarui.',
        'data'    => $updatedMahasiswa,
    ]);
}

/**
 * Menghapus data mahasiswa berdasarkan ?id=...
 */
function handleDelete(PDO $pdo): void
{
    $id = getRequiredIdParam();

    if (!findMahasiswaById($pdo, $id)) {
        sendJsonResponse(404, [
            'status'  => 'error',
            'message' => 'Data mahasiswa tidak ditemukan.',
        ]);
    }

    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id = :id');
    $stmt->execute(['id' => $id]);

    sendJsonResponse(200, [
        'status'  => 'success',
        'message' => 'Data mahasiswa berhasil dihapus.',
    ]);
}

/**
 * Mencari satu data mahasiswa berdasarkan ID.
 */
function findMahasiswaById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, nim, nama, jurusan, email, created_at FROM mahasiswa WHERE id = :id LIMIT 1'
    );
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    return $row ?: null;
}

/**
 * Memeriksa apakah NIM sudah digunakan (dapat mengecualikan ID tertentu saat update).
 */
function isNimDuplicate(PDO $pdo, string $nim, ?int $excludeId = null): bool
{
    if ($excludeId !== null) {
        $stmt = $pdo->prepare('SELECT id FROM mahasiswa WHERE nim = :nim AND id != :id LIMIT 1');
        $stmt->execute(['nim' => $nim, 'id' => $excludeId]);
    } else {
        $stmt = $pdo->prepare('SELECT id FROM mahasiswa WHERE nim = :nim LIMIT 1');
        $stmt->execute(['nim' => $nim]);
    }

    return (bool) $stmt->fetch();
}

/**
 * Memvalidasi dan membersihkan field input mahasiswa (nim, nama, jurusan, email).
 */
function validateMahasiswaData(array $input): array
{
    $rules = [
        'nim'     => ['label' => 'NIM', 'max' => 20],
        'nama'    => ['label' => 'Nama', 'max' => 100],
        'jurusan' => ['label' => 'Jurusan', 'max' => 100],
        'email'   => ['label' => 'Email', 'max' => 100],
    ];

    $cleanData = [];
    $errors = [];

    foreach ($rules as $field => $rule) {
        $value = $input[$field] ?? null;
        if (!is_string($value) && !is_numeric($value)) {
            $errors[$field] = "{$rule['label']} wajib diisi berupa teks.";
            continue;
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            $errors[$field] = "{$rule['label']} tidak boleh kosong.";
            continue;
        }

        if (getStringLength($trimmed) > $rule['max']) {
            $errors[$field] = "{$rule['label']} maksimal {$rule['max']} karakter.";
            continue;
        }

        $cleanData[$field] = $trimmed;
    }

    if (isset($cleanData['email']) && !filter_var($cleanData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if (!empty($errors)) {
        sendJsonResponse(422, [
            'status'  => 'error',
            'message' => 'Data yang dikirim tidak valid.',
            'errors'  => $errors,
        ]);
    }

    return $cleanData;
}
