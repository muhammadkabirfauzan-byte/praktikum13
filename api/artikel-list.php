
<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {

    // Membuat objek database.
    $db = new Database();

    // Mengambil keyword pencarian.
    $keyword = trim($_GET['q'] ?? '');

    // Mengambil nomor halaman.
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

    if (!$page || $page < 1) {
        $page = 1;
    }

    // Pengaturan pagination.
    $perPage = 10;
    $like = '%' . $keyword . '%';

    // Menghitung jumlah artikel.
    $count = $db->one(
        "SELECT COUNT(*) AS total
         FROM artikel
         WHERE judul LIKE ?",
        "s",
        [$like]
    );

    $total = (int) ($count['total'] ?? 0);

    // Menghitung jumlah halaman.
    $totalPages = (int) ceil($total / $perPage);

    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;

    // Mengambil data artikel.
    $items = $db->all(
        "SELECT id, judul, isi
         FROM artikel
         WHERE judul LIKE ?
         ORDER BY id DESC
         LIMIT ? OFFSET ?",
        "sii",
        [$like, $perPage, $offset]
    );

    // Mengirim respons JSON.
    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);

}
