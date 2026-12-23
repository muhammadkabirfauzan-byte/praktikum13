
<h2>Daftar Artikel dari REST API</h2>

<p>
    Halaman ini mengambil dan menambahkan artikel menggunakan Fetch API.
</p>

<h3>Tambah Artikel</h3>

<form id="form-artikel">
    <p>
        <label>Judul Artikel</label><br>
        <input type="text" name="judul" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <input type="text" name="kategori" required>
    </p>

    <p>
        <label>Status</label><br>
        <select name="status">
            <option value="Draft">Draft</option>
            <option value="Terbit">Terbit</option>
        </select>
    </p>

    <p>
        <label>Tag</label><br>
        <input type="text" name="tag">
    </p>

    <p>
        <label>Isi Artikel</label><br>
        <textarea name="isi" required></textarea>
    </p>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-artikel" aria-live="polite"></p>

<hr>

<h3>Daftar Artikel</h3>

<div id="daftar-artikel" aria-live="polite">
    Memuat data artikel...
</div>

<script src="<?= BASE_URL ?>/assets/js/artikel-api.js" defer></script>
