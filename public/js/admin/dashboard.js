document.addEventListener("DOMContentLoaded", function () {
    // ================= 1. GRAFIK PENJUALAN (LINE CHART) =================
    const canvasSales = document.getElementById("salesChart");

    if (canvasSales) {
        const ctxSales = canvasSales.getContext("2d");

        // Ambil data dari atribut HTML dan ubah dari string JSON menjadi Array JS
        const salesLabels = JSON.parse(canvasSales.getAttribute("data-labels"));
        const salesValues = JSON.parse(canvasSales.getAttribute("data-values"));

        new Chart(ctxSales, {
            type: "line",
            data: {
                labels: salesLabels,
                datasets: [
                    {
                        label: "Pendapatan (Rp)",
                        data: salesValues,
                        borderColor: "#111",
                        backgroundColor: "rgba(17, 17, 17, 0.05)",
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } },
                },
            },
        });
    }

    // ================= 2. GRAFIK DISTRIBUSI KATEGORI (DOUGHNUT) =================
    const canvasCategory = document.getElementById("categoryChart");

    if (canvasCategory) {
        const ctxCategory = canvasCategory.getContext("2d");

        // Ambil data dari atribut HTML
        const categoryLabels = JSON.parse(
            canvasCategory.getAttribute("data-labels"),
        );
        const categoryValues = JSON.parse(
            canvasCategory.getAttribute("data-values"),
        );

        new Chart(ctxCategory, {
            type: "doughnut",
            data: {
                labels: categoryLabels,
                datasets: [
                    {
                        data: categoryValues,
                        backgroundColor: [
                            "#e60000",
                            "#111111",
                            "#cccccc",
                            "#ff4d4d",
                            "#4d4d4d",
                        ],
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: "75%",
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: { usePointStyle: true, padding: 20 },
                    },
                },
            },
        });
    }
});
