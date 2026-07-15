// Menunggu sampai seluruh elemen HTML (DOM) selesai dimuat
document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");
    const submitBtn = document.querySelector(".btn-submit");

    // Mencegah form di-submit berulang kali (double click)
    if (loginForm) {
        loginForm.addEventListener("submit", function () {
            submitBtn.textContent = "Memproses..."; // Ubah teks tombol
            submitBtn.disabled = true; // Matikan tombol
            submitBtn.style.opacity = "0.7"; // Beri efek pudar sedikit
        });
    }
});
