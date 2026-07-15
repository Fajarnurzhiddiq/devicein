document.addEventListener("DOMContentLoaded", function () {
    // Interaksi sederhana untuk tombol cari

    // Logika untuk tombol opsi titik tiga di produk Hot Sale
    const optionButtons = document.querySelectorAll(".btn-options");

    optionButtons.forEach((btn) => {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();

            // Tutup popup lain yang terbuka
            document.querySelectorAll(".options-popup").forEach((popup) => {
                if (popup !== btn.nextElementSibling) {
                    popup.classList.add("hidden");
                }
            });

            // Toggle popup yang diklik
            const popup = btn.nextElementSibling;
            if (popup && popup.classList.contains("options-popup")) {
                popup.classList.toggle("hidden");
            }
        });
    });

    // Menutup popup jika mengklik area kosong
    document.addEventListener("click", function () {
        document.querySelectorAll(".options-popup").forEach((popup) => {
            popup.classList.add("hidden");
        });
    });

    // ================= FITUR WISHLIST (AJAX) =================
    window.toggleWishlist = function (element) {
        // Ambil ID dari atribut data-id tombol yang diklik
        const productId = element.getAttribute("data-id");

        const csrfToken = document.querySelector('meta[name="csrf-token"]');

        if (!csrfToken) {
            console.error("CSRF token tidak ditemukan!");
            return;
        }

        fetch("/wishlist/toggle", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken.getAttribute("content"),
                Accept: "application/json", // Meminta respons berformat JSON
            },
            body: JSON.stringify({ id_produk: productId }),
        })
            .then((response) => {
                // Jika statusnya 401 (Unauthorized), berarti user belum login
                if (response.status === 401) {
                    window.location.href = "/login";
                    throw new Error("Harap login terlebih dahulu");
                }
                if (!response.ok) {
                    throw new Error("Terjadi kesalahan pada server");
                }
                return response.json();
            })
            .then((data) => {
                if (data) {
                    // Tampilkan notifikasi (Gunakan Custom Alert yang sudah kita buat sebelumnya)
                    if (typeof showCustomAlert === "function") {
                        showCustomAlert(data.message);
                    } else {
                        alert(data.message);
                    }

                    // Opsional: Berikan feedback visual sederhana pada tombol
                    const textSpan = element.querySelector(".wishlist-text");
                    if (data.status === "added") {
                        if (textSpan) textSpan.style.color = "#ff0000"; // Berubah merah jika ditambah
                        element.style.backgroundColor = "#fff0f0";
                    } else {
                        if (textSpan) textSpan.style.color = "inherit"; // Kembali normal jika dihapus
                        element.style.backgroundColor = "transparent";
                    }
                }
            })
            .catch((error) => {
                if (error.message !== "Harap login terlebih dahulu") {
                    console.error("Error Wishlist:", error);
                }
            });
    };

    // Buat variabel global sebagai "gembok"
    let sedangMembagikan = false;

    // ================= FITUR SHARE (WEB SHARE API) =================
    window.bagikanProduk = function (element) {
        // Jika gembok masih terkunci (proses share sebelumnya belum selesai), hentikan eksekusi
        if (sedangMembagikan) {
            console.warn(
                "Harap tunggu, proses share sebelumnya belum selesai.",
            );
            return;
        }

        const namaProduk = element.getAttribute("data-nama");
        const urlProduk = element.getAttribute("data-url");

        if (navigator.share) {
            sedangMembagikan = true; // Kunci gembok

            navigator
                .share({
                    title: "Cek produk keren ini di Device.In!",
                    text:
                        "Saya menemukan " +
                        namaProduk +
                        " di Device.In. Yuk lihat detailnya!",
                    url: urlProduk,
                })
                .then(() => {
                    console.log("Berhasil dibagikan");
                    sedangMembagikan = false; // Buka gembok jika berhasil
                })
                .catch((error) => {
                    console.log(
                        "Gagal membagikan atau dibatalkan:",
                        error.message,
                    );

                    // Tampilkan toast alert jika share dibatalkan
                    if (typeof showCustomAlert === "function") {
                        showCustomAlert("Berbagi dibatalkan.");
                    }

                    sedangMembagikan = false; // Buka gembok meski dibatalkan/error
                });
        } else {
            // Fallback: Otomatis salin link ke clipboard jika browser tidak mendukung
            const tempInput = document.createElement("input");
            document.body.appendChild(tempInput);
            tempInput.value = urlProduk;
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);

            if (typeof showCustomAlert === "function") {
                showCustomAlert("Link produk berhasil disalin!");
            } else {
                alert("Link produk berhasil disalin!");
            }
        }
    };
});
