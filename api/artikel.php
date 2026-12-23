
<?php
session_start();

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();

    // METHOD GET: Mengambil data artikel
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $data = $db->all(
            "SELECT id, judul, kategori, status, tag, isi, created_at
             FROM artikel
             ORDER BY id DESC"
        );

        echo json_encode([
            'success' => true,
            'message' => 'Data artikel berhasil diambil',
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // METHOD POST: Menambahkan artikel
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Memeriksa status login
        if (!Auth::check()) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);

            exit;
        }

        // Mengambil data JSON
        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid.'
            ]);

            exit;
        }

        $judul = trim($input['judul'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $status = $input['status'] ?? 'Draft';
        $tag = trim($input['tag'] ?? '');
        $isi = trim($input['isi'] ?? '');

        // Validasi data
        if ($judul === '' || $kategori === '' || $isi === '') {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Judul, kategori, dan isi wajib diisi.'
            ]);

            exit;
        }

        if (strlen($judul) > 180 || strlen($kategori) > 80 || strlen($tag) > 180) {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Panjang data melebihi batas.'
            ]);

            exit;
        }

        if (!in_array($status, ['Draft', 'Terbit'], true)) {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Status artikel tidak valid.'
            ]);

            exit;
        }

        // Menyimpan artikel ke database
        $db->execute(
            "INSERT INTO artikel (judul, kategori, status, tag, isi)
             VALUES (?, ?, ?, ?, ?)",
            "sssss",
            [$judul, $kategori, $status, $tag, $isi]
        );

        http_response_code(201);

        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan.',
            'id' => $db->insertId()
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Method selain GET dan POST
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan.'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.'
    ]);
}
