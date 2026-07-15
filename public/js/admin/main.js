// main.js - Khusus Admin Panel Device.In
document.addEventListener("DOMContentLoaded", function () {
    console.log("Admin Panel Ready!");

    document.addEventListener("DOMContentLoaded", function () {
        const notifBtn = document.getElementById("notifBtn");
        const notifDropdown = document.getElementById("notifDropdown");

        if (notifBtn && notifDropdown) {
            // Mencegah klik tombol menutup dropdown seketika
            notifBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                notifDropdown.classList.toggle("show");
            });

            // Menutup dropdown jika klik di area mana saja di layar
            document.addEventListener("click", function (e) {
                if (!notifDropdown.contains(e.target)) {
                    notifDropdown.classList.remove("show");
                }
            });
        }
    });
});
