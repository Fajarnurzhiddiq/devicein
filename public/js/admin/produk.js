// Fungsi Membuka Modal Edit
function bukaModalEdit(elemen) {
    // Ambil data dasar
    const id = elemen.getAttribute("data-id");
    const nama = elemen.getAttribute("data-nama");
    const harga = elemen.getAttribute("data-harga");
    const stok = elemen.getAttribute("data-stok");
    const kategori = elemen.getAttribute("data-kategori");
    const deskripsi = elemen.getAttribute("data-deskripsi");
    const spesifikasi = elemen.getAttribute("data-spesifikasi");

    // Tangkap URL gambar utuh dari atribut data-gambar
    const urlGambar = elemen.getAttribute("data-gambar");

    // Isi form input dasar
    document.getElementById("edit_nama").value = nama;
    document.getElementById("edit_harga").value = harga;
    document.getElementById("edit_stok").value = stok;
    document.getElementById("edit_kategori").value =
        kategori === "null" || kategori === "" ? "" : kategori;
    document.getElementById("edit_deskripsi").value =
        deskripsi === "null" || deskripsi === "" ? "" : deskripsi;
    document.getElementById("edit_spesifikasi").value =
        spesifikasi === "null" || spesifikasi === "" ? "" : spesifikasi;

    // Langsung tembak atribut src dengan URL gambar
    document.getElementById("edit_preview_gambar").src = urlGambar;

    // Simpan URL gambar asli ke dalam elemen agar bisa dikembalikan jika batal pilih file
    document
        .getElementById("edit_preview_gambar")
        .setAttribute("data-original", urlGambar);

    // Reset input file gambar
    document.getElementById("edit_gambar").value = "";

    // Ubah URL action form sesuai ID produk
    const formEdit = document.getElementById("formEditProduk");
    formEdit.action = `/admin/produk/${id}`;

    // Tampilkan modal
    document.getElementById("modalEdit").classList.add("show");
}

// Fungsi Membuka Modal Hapus
function bukaModalHapus(elemen) {
    const id = elemen.getAttribute("data-id");
    const nama = elemen.getAttribute("data-nama");

    // Tampilkan nama produk di teks konfirmasi
    document.getElementById("hapus_nama_produk").innerText = nama;

    // Ubah URL action form
    const formHapus = document.getElementById("formHapusProduk");
    formHapus.action = `/admin/produk/${id}`;

    // Tampilkan modal
    document.getElementById("modalHapus").classList.add("show");
}

// Fungsi Membuka Modal Tambah Produk
function bukaModalTambah() {
    // Reset form agar selalu kosong saat modal baru dibuka
    document.getElementById("formTambahProduk").reset();

    // Kembalikan gambar preview ke default
    document.getElementById("tambah_preview_gambar").src =
        "/images/product/default_product.jpg";

    // Tampilkan modal
    document.getElementById("modalTambah").classList.add("show");
}

// Fungsi Live Preview Gambar (Opsional tapi keren untuk UX)
function previewGambarTambah(input) {
    const preview = document.getElementById("tambah_preview_gambar");
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = "/images/product/default_product.jpg";
    }
}

// Fungsi Live Preview Gambar untuk Modal Edit
// Fungsi Live Preview Gambar untuk Modal Edit
function previewGambarEdit(input) {
    const preview = document.getElementById("edit_preview_gambar");

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result; // Tampilkan gambar baru
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        // Jika batal milih file, panggil kembali gambar aslinya
        preview.src = preview.getAttribute("data-original");
    }
}

// Fungsi Menutup Modal
function tutupModal(idModal) {
    document.getElementById(idModal).classList.remove("show");
}
