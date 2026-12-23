
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Praktikum 11 - Autentikasi PHP</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>

<body>

<header>
    <h1>Praktikum 11 — Autentikasi dan Manajemen Sesi PHP</h1>
</header>

<nav>
    <a href="<?= BASE_URL ?>/">Beranda</a>
    <a href="<?= BASE_URL ?>/oop">OOP</a>
    <a href="<?= BASE_URL ?>/form-demo">Form Dinamis</a>
    <a href="<?= BASE_URL ?>/database-demo">Database & Users</a>
    <a href="<?= BASE_URL ?>/barang">CRUD Barang</a>
    <a href="<?= BASE_URL ?>/artikel">CRUD Artikel</a>

    <!-- Menu tambahan Praktikum 13 -->
    
    <a href="<?= BASE_URL ?>/artikel/pencarian">Pencarian Artikel AJAX</a>


    <?php if (Auth::check()): ?>

        <a href="<?= BASE_URL ?>/artikel/api-demo">API Demo</a>
        <a href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
        <a href="<?= BASE_URL ?>/auth/logout">Logout</a>

    <?php else: ?>

        <a href="<?= BASE_URL ?>/auth/login">Login</a>
        <a href="<?= BASE_URL ?>/auth/register">Registrasi</a>

    <?php endif; ?>
</nav>

<main>
