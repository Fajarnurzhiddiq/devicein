document.addEventListener("DOMContentLoaded", function () {
    const inputFoto = document.getElementById("input-foto");
    const previewFoto = document.getElementById("preview-foto");
    const btnSimpan = document.getElementById("btn-simpan-foto");

    if (inputFoto && previewFoto && btnSimpan) {
        inputFoto.addEventListener("change", function (e) {
            const file = e.target.files[0];

            if (file) {
                // Validasi ekstensi dasar di sisi client
                if (!file.type.match("image.*")) {
                    alert(
                        "Format tidak didukung. Silakan pilih file gambar (JPG, PNG).",
                    );
                    inputFoto.value = ""; // Reset input
                    return;
                }

                // Membaca file untuk preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    // Mengubah gambar profil menjadi gambar yang baru dipilih
                    previewFoto.src = e.target.result;

                    // Memunculkan tombol simpan
                    btnSimpan.classList.remove("hidden");
                };

                reader.readAsDataURL(file);
            }
        });
    }

    // Fungsi global untuk membuka modal berdasarkan ID
    // Jadikan fungsi menempel pada 'window' agar 100% menjadi fungsi global
    window.openModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove("hidden");
        }
    };

    window.closeModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add("hidden");
        }
    };

    // Fungsi untuk menampilkan Custom Alert
    window.showCustomAlert = function (pesan) {
        // Tangkap elemen paragraf tempat pesan akan ditampilkan
        const textElement = document.getElementById("customAlertText");

        if (textElement) {
            // Ganti teksnya dengan pesan yang dikirim dari tombol
            textElement.innerText = pesan;
            // Buka modalnya
            openModal("modalCustomAlert");
        }
    };

    // --- LOGIKA UNTUK MODAL UBAH ALAMAT ---
    const btnEditAlamat = document.querySelectorAll(".btn-edit-alamat");
    btnEditAlamat.forEach((btn) => {
        btn.addEventListener("click", function () {
            // Ambil data dari atribut tombol
            const id = this.getAttribute("data-id");

            // Isi form dengan data yang diambil
            document.getElementById("edit_label").value =
                this.getAttribute("data-label");
            document.getElementById("edit_penerima").value =
                this.getAttribute("data-penerima");
            document.getElementById("edit_telepon").value =
                this.getAttribute("data-telepon");
            document.getElementById("edit_kota").value =
                this.getAttribute("data-kota");
            document.getElementById("edit_kodepos").value =
                this.getAttribute("data-kodepos");
            document.getElementById("edit_lengkap").value =
                this.getAttribute("data-lengkap");

            // Ubah action form agar mengarah ke ID yang benar
            document.getElementById("formEditAlamat").action =
                `/profil/ubah-alamat/${id}`;

            // Tampilkan modal
            openModal("modalEditAlamat");
        });
    });

    // --- LOGIKA UNTUK MODAL HAPUS ALAMAT ---
    const btnHapusAlamat = document.querySelectorAll(".btn-hapus-alamat");
    btnHapusAlamat.forEach((btn) => {
        btn.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            // Ubah action form agar mengarah ke ID yang benar
            document.getElementById("formHapusAlamat").action =
                `/profil/hapus-alamat/${id}`;

            openModal("modalHapusAlamat");
        });
    });
});
