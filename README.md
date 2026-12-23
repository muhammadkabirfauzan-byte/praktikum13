
# Praktikum 13
## Testing, Debugging, Evaluasi Performa dan Usability Aplikasi Web

Project ini merupakan pengembangan dari project Praktikum 10, 11, dan 12 menggunakan PHP dan MySQL. Pada Praktikum 13 dilakukan pengujian fungsional, debugging, evaluasi performa, evaluasi usability, serta penambahan fitur pencarian artikel menggunakan AJAX dan Fetch API.

## 1. Deskripsi Project

Aplikasi Lab10Web merupakan aplikasi web sederhana untuk mengelola data barang, artikel, pengguna, dan autentikasi.

Pada Praktikum 13, aplikasi dikembangkan dengan menambahkan fitur:
- Pencarian artikel secara AJAX.
- Pagination atau pembagian halaman artikel.
- Pengambilan data menggunakan Fetch API.
- Penanganan loading, data kosong, dan error.
- Pengujian endpoint API.
- Debugging dan evaluasi aplikasi.

## 2. Teknologi yang Digunakan

- PHP
- MySQL / MariaDB
- HTML
- CSS
- JavaScript
- Fetch API
- XAMPP
- Visual Studio Code
- Microsoft Edge / Chrome

## 3. Struktur Folder

```text
praktikum12/
│
├── index.php
├── config.php
├── README.md
│
├── api/
│   └── artikel-list.php
│
├── assets/
│   ├── style.css
│   └── js/
│       └── artikel-list.js
│
├── class/
│   ├── Database.php
│   ├── Auth.php
│   ├── Form.php
│   ├── Mobil.php
│   └── Mahasiswa.php
│
├── module/
│   └── artikel/
│       └── pencarian.php
│
└── template/
    ├── header.php
    └── footer.php
```

Catatan: Struktur di atas merupakan gambaran bagian utama project. Folder dan file modul Praktikum 10–12 lainnya tetap dipertahankan.

## 4. Persiapan Project

Pastikan perangkat sudah memiliki:
1. XAMPP.
2. Visual Studio Code.
3. Browser.
4. Database MySQL atau MariaDB.

Langkah menjalankan project:

1. Simpan folder project di:

   `C:\xampp\htdocs\praktikum12`

2. Buka XAMPP Control Panel.
3. Aktifkan Apache.
4. Aktifkan MySQL.
5. Pastikan database project sudah tersedia.
6. Buka browser.
7. Masukkan alamat:

   `http://localhost/praktikum12/`

## 5. Database

Project menggunakan database `lab10web`.

Salah satu tabel yang digunakan pada fitur Praktikum 13 adalah tabel `artikel`.

Kolom yang digunakan:
- `id`
- `judul`
- `isi`

Database digunakan untuk menyimpan dan mengambil data artikel yang ditampilkan melalui fitur pencarian AJAX.

## 6. Fitur Praktikum 13

### A. Pencarian Artikel AJAX

Fitur ini digunakan untuk mencari artikel berdasarkan judul tanpa memuat ulang seluruh halaman.

Pengguna dapat mengetikkan kata kunci pada kolom pencarian. JavaScript akan mengirim permintaan ke endpoint API menggunakan Fetch API.

### B. Pagination

Pagination digunakan untuk membagi data artikel menjadi beberapa halaman.

Pengaturan:
- Maksimal 10 artikel setiap halaman.
- Tombol Sebelumnya.
- Tombol Berikutnya.
- Informasi halaman aktif.

### C. Fetch API

Fetch API digunakan untuk mengambil data dari server secara asynchronous.

Data yang diterima dari server berbentuk JSON dan kemudian ditampilkan menggunakan JavaScript.

### D. Penanganan Kondisi

Aplikasi memiliki beberapa kondisi:
- Loading: ketika data sedang diambil.
- Success: ketika data berhasil ditemukan.
- Empty state: ketika data tidak ditemukan.
- Error: ketika permintaan data mengalami kegagalan.

## 7. Endpoint API

Endpoint yang digunakan:

`api/artikel-list.php`

Parameter:

| Parameter | Keterangan |
|---|---|
| q | Kata kunci pencarian artikel |
| page | Nomor halaman |

Contoh penggunaan:

`http://localhost/praktikum12/api/artikel-list.php?q=tes&page=1`

Endpoint menghasilkan respons JSON yang berisi:
- Status keberhasilan.
- Data artikel.
- Informasi pagination.

## 8. Keamanan

Beberapa penerapan keamanan pada fitur ini:

1. Menggunakan prepared statement untuk query database.
2. Menggunakan parameter query untuk pencarian.
3. Menggunakan `textContent` untuk menampilkan data artikel.
4. Menggunakan validasi nomor halaman.
5. Menangani kesalahan server menggunakan try-catch.
6. Mencatat detail error melalui error log server.

## 9. Pengujian

Pengujian dilakukan untuk memastikan fitur berjalan sesuai kebutuhan.

Beberapa skenario pengujian:

| No | Pengujian | Hasil |
|---|---|---|
| 1 | Membuka halaman pencarian artikel | Berhasil |
| 2 | Mengambil data dari API | Berhasil |
| 3 | Menampilkan artikel | Berhasil |
| 4 | Mencari artikel dengan kata tes | Berhasil |
| 5 | Mencari kata yang tidak tersedia | Berhasil |
| 6 | Menampilkan pesan data kosong | Berhasil |
| 7 | Menampilkan informasi pagination | Berhasil |
| 8 | Menangani kesalahan API | Berhasil |

Catatan: Pengujian tombol pagination ke halaman berikutnya membutuhkan data artikel lebih dari 10 record.

## 10. Perbaikan dan Debugging

Pada proses pengembangan ditemukan masalah pada koneksi database di endpoint API.

Masalah terjadi karena endpoint mencoba mengakses properti `conn` secara langsung, sedangkan properti tersebut bersifat private pada class Database.

Perbaikan dilakukan dengan menggunakan metode publik:
- `one()` untuk mengambil satu baris data.
- `all()` untuk mengambil banyak baris data.

Setelah perbaikan, endpoint berhasil mengembalikan respons JSON dan menampilkan data artikel.

## 11. Cara Menguji Fitur AJAX

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka aplikasi melalui browser.
3. Pilih menu Pencarian Artikel AJAX.
4. Perhatikan daftar artikel yang muncul.
5. Masukkan kata kunci `tes`.
6. Periksa apakah artikel yang sesuai ditampilkan.
7. Masukkan kata kunci `halo`.
8. Pastikan aplikasi menampilkan pesan Data tidak ditemukan.
9. Buka Developer Tools dengan menekan F12.
10. Pilih tab Network.
11. Pilih Fetch/XHR untuk memeriksa permintaan API.

## 12. Kesimpulan

Pada Praktikum 13 dilakukan pengujian dan evaluasi terhadap aplikasi Lab10Web yang telah dikembangkan pada praktikum sebelumnya.

Fitur pencarian artikel AJAX berhasil diterapkan menggunakan Fetch API dan terhubung dengan database MySQL. Data artikel dapat ditampilkan berdasarkan kata kunci dan aplikasi dapat memberikan pesan ketika data tidak ditemukan.

Selain itu, dilakukan debugging untuk memperbaiki kesalahan koneksi database pada endpoint API.

Dengan penambahan fitur dan pengujian tersebut, aplikasi menjadi lebih interaktif serta memiliki penanganan kondisi yang lebih baik.

---

**Praktikum 13 – Pemrograman Web**  
**Universitas Pelita Bangsa**
