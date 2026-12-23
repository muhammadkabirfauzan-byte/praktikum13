
console.log("JavaScript Artikel AJAX berhasil dimuat!");

const keywordInput = document.getElementById("keyword");
const listContainer = document.getElementById("article-list");
const paginationContainer = document.getElementById("pagination");
const statusElement = document.getElementById("status");

let currentPage = 1;
let debounceTimer = null;

// Memeriksa elemen HTML.
if (
    !keywordInput ||
    !listContainer ||
    !paginationContainer ||
    !statusElement
) {
    console.error("Elemen HTML pencarian artikel tidak ditemukan!");
} else {

    // Mengambil data artikel dari API.
    async function loadArticles(page = 1) {

        currentPage = page;

        const keyword = keywordInput.value.trim();

        statusElement.textContent = "Memuat data...";

        const params = new URLSearchParams({
            q: keyword,
            page: String(currentPage)
        });

        try {

            const response = await fetch(
                `${BASE_URL}/api/artikel-list.php?${params}`
            );

            if (!response.ok) {
                throw new Error(`HTTP Error: ${response.status}`);
            }

            const result = await response.json();

            if (!result.success) {
                throw new Error(result.message);
            }

            renderArticles(result.data);
            renderPagination(result.pagination);

            statusElement.textContent =
                `${result.pagination.total} data ditemukan.`;

        } catch (error) {

            console.error("Gagal mengambil data artikel:", error);

            listContainer.textContent = "Data gagal dimuat.";

            paginationContainer.replaceChildren();

            statusElement.textContent =
                "Terjadi kesalahan saat mengambil data artikel.";
        }
    }

    // Menampilkan daftar artikel.
    function renderArticles(items) {

        listContainer.replaceChildren();

        if (items.length === 0) {

            listContainer.textContent = "Data tidak ditemukan.";

            return;
        }

        items.forEach((item) => {

            const article = document.createElement("article");

            const title = document.createElement("h3");

            const excerpt = document.createElement("p");

            title.textContent = item.judul;

            excerpt.textContent = item.isi;

            article.append(title, excerpt);

            listContainer.append(article);

        });
    }

    // Membuat tombol pagination.
    function renderPagination(info) {

        paginationContainer.replaceChildren();

        if (info.total_pages <= 1) {
            return;
        }

        // Tombol sebelumnya.
        const prevButton = document.createElement("button");

        prevButton.textContent = "Sebelumnya";

        prevButton.disabled = info.current_page <= 1;

        prevButton.addEventListener("click", () => {
            loadArticles(info.current_page - 1);
        });

        paginationContainer.append(prevButton);

        // Nomor halaman.
        const pageInfo = document.createElement("span");

        pageInfo.textContent =
            ` Halaman ${info.current_page} dari ${info.total_pages} `;

        paginationContainer.append(pageInfo);

        // Tombol berikutnya.
        const nextButton = document.createElement("button");

        nextButton.textContent = "Berikutnya";

        nextButton.disabled =
            info.current_page >= info.total_pages;

        nextButton.addEventListener("click", () => {
            loadArticles(info.current_page + 1);
        });

        paginationContainer.append(nextButton);
    }

    // Pencarian artikel menggunakan debounce.
    keywordInput.addEventListener("input", () => {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            loadArticles(1);
        }, 350);

    });

    // Memuat data pertama kali.
    loadArticles(1);

}
