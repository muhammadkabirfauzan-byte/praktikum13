
<?php
session_start();

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', $scriptDir === '/' ? '' : rtrim($scriptDir, '/'));

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Mobil.php';
require_once __DIR__ . '/class/Mahasiswa.php';
require_once __DIR__ . '/class/Auth.php';

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$base = trim(BASE_URL, '/');

if ($base !== '' && str_starts_with($path, $base)) {
    $path = trim(substr($path, strlen($base)), '/');
}

$route = $path !== '' ? $path : 'home';

$routes = [
    'home' => 'home',
    'oop' => 'oop',
    'form-demo' => 'form_demo',
    'form-result' => 'form_result',
    'database-demo' => 'database_demo',

    // CRUD Barang
    'barang' => 'barang',
    'barang/tambah' => 'barang_form',
    'barang/ubah' => 'barang_form',
    'barang/hapus' => 'barang_delete',

    // CRUD Artikel
    'artikel' => 'artikel',
    'artikel/tambah' => 'artikel_form',
    'artikel/ubah' => 'artikel_form',
    'artikel/hapus' => 'artikel_delete',
    'artikel/api-demo' => 'artikel/api-demo',

    // Pencarian Artikel AJAX Praktikum 13
    'artikel/pencarian' => 'artikel/pencarian',

    // Autentikasi
    'auth/register' => 'auth/register',
    'auth/login' => 'auth/login',
    'auth/logout' => 'auth/logout',

    // Dashboard dan Admin
    'dashboard/index' => 'dashboard/index',
    'admin/kelola' => 'admin/kelola'
];

// Route yang memerlukan login.
$protectedRoutes = [
    'dashboard/index',
    'barang/tambah',
    'barang/ubah',
    'barang/hapus',
    'artikel/tambah',
    'artikel/ubah',
    'artikel/hapus',
    'admin/kelola'
];

// Memeriksa autentikasi.
if (in_array($route, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Memeriksa hak akses admin.
if ($route === 'admin/kelola') {
    Auth::requireRole('admin');
}

// Proses khusus tanpa template.
if (in_array($route, [
    'barang/hapus',
    'artikel/hapus',
    'auth/logout'
], true)) {

    if (isset($routes[$route])) {
        require __DIR__ . '/module/' . $routes[$route] . '.php';
    }

    exit;
}

// Menampilkan header.
include __DIR__ . '/template/header.php';

// Menampilkan halaman sesuai route.
if (isset($routes[$route])) {

    require __DIR__ . '/module/' . $routes[$route] . '.php';

} else {

    http_response_code(404);

    echo '<h2>404 — Halaman tidak ditemukan</h2>';
    echo '<p>Route tidak terdaftar.</p>';
    echo '<a href="' . BASE_URL . '/">Kembali ke beranda</a>';

}

// Menampilkan footer.
include __DIR__ . '/template/footer.php';
