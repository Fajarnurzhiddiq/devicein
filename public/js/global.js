document.addEventListener("DOMContentLoaded", function () {
    // Menangkap elemen yang dibutuhkan
    const logoutForm = document.getElementById("logoutForm");
    const logoutModal = document.getElementById("customLogoutModal");
    const btnBatal = document.getElementById("btnBatalLogout");
    const btnYa = document.getElementById("btnYaLogout");

    // Jika form dan modal ditemukan di halaman
    if (logoutForm && logoutModal) {
        // 1. Saat tombol logout (ikon back.png) diklik
        logoutForm.addEventListener("submit", function (e) {
            e.preventDefault(); // Tahan dulu, jangan biarkan form memproses logout
            logoutModal.classList.remove("hidden"); // Hilangkan class 'hidden' untuk memunculkan modal
        });

        // 2. Jika tombol "Batal" diklik
        btnBatal.addEventListener("click", function () {
            logoutModal.classList.add("hidden"); // Sembunyikan kembali modalnya
        });

        // 3. Jika tombol "Ya, Logout" diklik
        btnYa.addEventListener("click", function () {
            // Karena user sudah yakin, paksa form untuk dikirimkan ke Laravel
            logoutForm.submit();
        });

        // (Opsional) Jika user mengklik area gelap di luar kotak putih, modal tertutup
        logoutModal.addEventListener("click", function (e) {
            if (e.target === logoutModal) {
                logoutModal.classList.add("hidden");
            }
        });
    }

    // ================= FUNGSI CUSTOM ALERT (TOAST) =================
    window.showCustomAlert = function (message) {
        const container = document.getElementById("custom-alert-container");
        if (!container) return; // Jaga-jaga jika containernya tidak ditemukan

        // Buat elemen div baru untuk popup
        const toast = document.createElement("div");
        toast.className = "custom-alert-toast";

        // Isi kontennya (Kita tambahkan emoji checklist agar lebih manis)
        toast.innerHTML = `<span style="font-size: 18px;">✅</span> <span>${message}</span>`;

        // Masukkan ke dalam container
        container.appendChild(toast);

        // Memicu animasi muncul (butuh delay sangat kecil agar transisi CSS terbaca)
        setTimeout(() => {
            toast.classList.add("show");
        }, 10);

        // Hapus popup otomatis setelah 3 detik
        setTimeout(() => {
            toast.classList.remove("show"); // Animasi menghilang

            // Hapus elemen dari HTML setelah animasi selesai (0.4 detik)
            setTimeout(() => {
                toast.remove();
            }, 400);
        }, 3000);
    };
});
