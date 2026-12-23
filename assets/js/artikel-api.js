
const API_URL = '/Praktikum11/api/artikel.php';

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');

    container.textContent = 'Memuat data artikel...';

    try {
        const response = await fetch(API_URL);
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const kategori = document.createElement('p');
            const status = document.createElement('p');
            const tag = document.createElement('p');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            kategori.textContent = 'Kategori: ' + artikel.kategori;
            status.textContent = 'Status: ' + artikel.status;
            tag.textContent = 'Tag: ' + artikel.tag;
            isi.textContent = artikel.isi;

            item.append(judul, kategori, status, tag, isi);
            container.appendChild(item);
        });

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
    }
}

// Mengirim artikel menggunakan POST
document.getElementById('form-artikel').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = e.target;
    const pesan = document.getElementById('pesan-artikel');
    const data = Object.fromEntries(new FormData(form).entries());

    pesan.textContent = 'Menyimpan artikel...';

    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin',
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal menyimpan artikel');
        }

        pesan.textContent = result.message;
        form.reset();

        await loadArtikel();

    } catch (error) {
        pesan.textContent = error.message;
    }
});

document.addEventListener('DOMContentLoaded', loadArtikel);
