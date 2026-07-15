document.addEventListener("DOMContentLoaded", function () {
    const chartElement = document.getElementById("salesChart");
    const dataContainer = document.getElementById("chartDataContainer"); // Ambil elemen jembatan

    if (chartElement && dataContainer) {
        const ctx = chartElement.getContext("2d");

        // Tarik data dari atribut HTML, lalu parse menjadi format Array JavaScript
        const chartLabels = JSON.parse(
            dataContainer.getAttribute("data-labels"),
        );
        const chartData = JSON.parse(
            dataContainer.getAttribute("data-pendapatan"),
        );

        new Chart(ctx, {
            type: "line",
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: "Pendapatan (Rp)",
                        data: chartData,
                        borderColor: "#111",
                        backgroundColor: "rgba(17, 17, 17, 0.05)",
                        borderWidth: 3,
                        pointBackgroundColor: "#fff",
                        pointBorderColor: "#111",
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        fill: true,
                        tension: 0.4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: "#eee" },
                        ticks: {
                            callback: function (value) {
                                return "Rp " + value / 1000000 + "Jt";
                            },
                        },
                    },
                    x: {
                        grid: { display: false },
                    },
                },
            },
        });
    }
});
