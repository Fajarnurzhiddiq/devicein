document.addEventListener("DOMContentLoaded", function () {
    const btnMin = document.getElementById("btn-min");
    const btnPlus = document.getElementById("btn-plus");
    const inputQty = document.getElementById("qty-input");

    // Mengambil nilai stok maksimal dari teks HTML
    const stokMaksimal = parseInt(
        document.getElementById("stok-maksimal").innerText,
    );

    if (btnMin && btnPlus && inputQty) {
        // Logika tombol tambah (+)
        btnPlus.addEventListener("click", function () {
            let currentValue = parseInt(inputQty.value);
            if (currentValue < stokMaksimal) {
                inputQty.value = currentValue + 1;
            } else {
                alert("Kuantitas mencapai batas maksimal stok!");
            }
        });

        // Logika tombol kurang (-)
        btnMin.addEventListener("click", function () {
            let currentValue = parseInt(inputQty.value);
            if (currentValue > 1) {
                inputQty.value = currentValue - 1;
            }
        });
    }
});
