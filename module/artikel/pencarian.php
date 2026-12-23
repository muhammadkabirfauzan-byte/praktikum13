<?php
require_once __DIR__ . '/../../config.php';
?>

<div class="container">

    <h2>Daftar Artikel dengan AJAX</h2>

    <p>
        Halaman ini digunakan untuk mencari dan
        menampilkan artikel menggunakan Fetch API.
    </p>

    <div class="form-group">

        <label for="keyword">
            Cari Artikel
        </label>

        <input
            type="search"
            id="keyword"
            class="form-control"
            placeholder="Ketik judul artikel..."
            autocomplete="off"
        >

    </div>

    <p id="status" aria-live="polite">
        Memuat data...
    </p>

    <div id="article-list"></div>

    <nav
        id="pagination"
        aria-label="Navigasi halaman"
    ></nav>

</div>

<script>
    const BASE_URL = <?= json_encode(BASE_URL) ?>;
</script>

<script src="<?= BASE_URL ?>/assets/js/artikel-list.js"></script>