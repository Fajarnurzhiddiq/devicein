document.addEventListener("DOMContentLoaded", function () {
    const selectAll = document.getElementById("selectAll");
    const itemCheckboxes = document.querySelectorAll(".item-checkbox");
    const displayTotalHarga = document.getElementById("displayTotalHarga");
    const btnCheckout = document.getElementById("btnCheckout");
    const cartCards = document.querySelectorAll(".cart-card");
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    // ================= FUNGSI HITUNG TOTAL HARGA =================
    function hitungTotal() {
        let total = 0;
        let adaYangDicentang = false;

        itemCheckboxes.forEach((cb) => {
            if (cb.checked) {
                adaYangDicentang = true;
                const harga = parseFloat(cb.getAttribute("data-harga"));

                // Cari input qty di dalam kartu produk yang sama dengan checkbox ini
                const card = cb.closest(".cart-card");
                const qtyInput = card.querySelector(".qty-input");
                const jumlah = parseInt(qtyInput.value);

                total += harga * jumlah;
            }
        });

        // Format angka ke format Rupiah (tanpa desimal ,00)
        const formatRupiah =
            "IDR " +
            new Intl.NumberFormat("id-ID", {
                maximumFractionDigits: 0,
            }).format(total);

        // Update teks di layar
        displayTotalHarga.innerText = formatRupiah;

        // Logika Tombol Checkout (Aktif jika ada minimal 1 produk dicentang)
        if (adaYangDicentang) {
            btnCheckout.removeAttribute("disabled");
        } else {
            btnCheckout.setAttribute("disabled", "true");
        }
    }

    // ================= LOGIKA TOMBOL CHECKOUT =================
    if (btnCheckout) {
        btnCheckout.addEventListener("click", function () {
            const formCheckout = document.getElementById("formCheckout");
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");

            // Bersihkan isi form (sisakan hanya CSRF token)
            formCheckout.innerHTML =
                '<input type="hidden" name="_token" value="' + csrfToken + '">';

            let hasItems = false;

            // Cari semua checkbox yang dicentang
            itemCheckboxes.forEach((cb) => {
                if (cb.checked) {
                    // Buat elemen input hidden baru untuk setiap item
                    const input = document.createElement("input");
                    input.type = "hidden";
                    input.name = "items[]"; // Gunakan array untuk PHP
                    input.value = cb.getAttribute("data-id"); // Ambil ID keranjang

                    formCheckout.appendChild(input);
                    hasItems = true;
                }
            });

            // Jika ada item yang dipilih, jalankan submit
            if (hasItems) {
                formCheckout.submit();
            }
        });
    }

    // ================= SINKRONISASI KUANTITAS KE DATABASE =================
    function syncKuantitasKeDatabase(idKeranjang, jumlahBaru) {
        fetch(`/keranjang/update-kuantitas/${idKeranjang}`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ jumlah: jumlahBaru }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (!data.success) {
                    alert(
                        data.message || "Gagal memperbarui kuantitas di server",
                    );
                }
            })
            .catch((error) => {
                console.error("Error:", error);
            });
    }

    // ================= LOGIKA CHECKBOX (PILIH SEMUA) =================
    if (selectAll) {
        selectAll.addEventListener("change", function () {
            itemCheckboxes.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            hitungTotal();
        });
    }

    // ================= LOGIKA CHECKBOX INDIVIDUAL =================
    itemCheckboxes.forEach((cb) => {
        cb.addEventListener("change", function () {
            // Jika ada salah satu yang tidak dicentang, matikan centang "Pilih semua"
            if (!this.checked && selectAll) {
                selectAll.checked = false;
            }

            // Jika semua item dicentang manual, otomatis centang "Pilih semua"
            const semuaDicentang = Array.from(itemCheckboxes).every(
                (c) => c.checked,
            );
            if (semuaDicentang && selectAll) {
                selectAll.checked = true;
            }

            hitungTotal();
        });
    });

    // ================= LOGIKA TOMBOL PLUS & MINUS =================
    cartCards.forEach((card) => {
        const btnMin = card.querySelector(".btn-min");
        const btnPlus = card.querySelector(".btn-plus");
        const qtyInput = card.querySelector(".qty-input");
        const checkbox = card.querySelector(".item-checkbox");

        const idKeranjang = checkbox.getAttribute("data-id");
        const maxStok = parseInt(qtyInput.getAttribute("max"));

        // Tombol Plus (+)
        btnPlus.addEventListener("click", function () {
            let currentValue = parseInt(qtyInput.value);
            if (currentValue < maxStok) {
                qtyInput.value = currentValue + 1;

                // Hitung ulang total harga di layar
                hitungTotal();
                // Kirim perubahan ke database via AJAX
                syncKuantitasKeDatabase(idKeranjang, qtyInput.value);
            } else {
                alert("Kuantitas mencapai batas maksimal stok produk!");
            }
        });

        // Tombol Minus (-)
        btnMin.addEventListener("click", function () {
            let currentValue = parseInt(qtyInput.value);
            if (currentValue > 1) {
                qtyInput.value = currentValue - 1;

                // Hitung ulang total harga di layar
                hitungTotal();
                // Kirim perubahan ke database via AJAX
                syncKuantitasKeDatabase(idKeranjang, qtyInput.value);
            }
        });
    });

    // Jalankan kalkulasi pertama kali saat halaman dimuat (Awalnya IDR 0)
    hitungTotal();

    // Variabel global untuk menyimpan ID form yang akan dihapus
    // Variabel global untuk menyimpan ID form yang akan dihapus
    let formToSubmitId = null;

    // Membuka modal dan menyimpan ID form
    window.showConfirmDelete = function (formId) {
        formToSubmitId = formId;
        const modal = document.getElementById("modalConfirmDelete");
        if (modal) {
            modal.classList.remove("hidden");
        }
    };

    // Menutup modal
    window.closeModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add("hidden");
        }
    };

    // Fungsi anti-gagal untuk mengeksekusi form penghapusan
    window.executeDelete = function () {
        if (formToSubmitId) {
            // Cari form berdasarkan ID yang disimpan, lalu submit paksa
            document.getElementById(formToSubmitId).submit();
        } else {
            console.error("ID Form tidak ditemukan!");
        }
    };
});
