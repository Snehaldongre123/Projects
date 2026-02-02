document.addEventListener("DOMContentLoaded", () => {
    // ===============================
    // LOGOUT FUNCTION
    // ===============================
    window.logout = function () {
        alert("You have been logged out successfully!");
        window.location.href = "login.html";
    };

    // ===============================
    // COUNTER ANIMATION
    // ===============================
    const counters = document.querySelectorAll("#todayUsage, #monthUsage, #avgUsage, #peakPower");
    counters.forEach((counter) => {
        const targetValue = parseFloat(counter.textContent);
        counter.textContent = "0";
        let duration = 1500;
        let startTime = null;

        function updateCounter(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const current = (progress * targetValue).toFixed(1);
            counter.textContent = current;
            if (progress < 1) requestAnimationFrame(updateCounter);
        }
        requestAnimationFrame(updateCounter);
    });

    // ===============================
    // CHART CONFIGURATION
    // ===============================
    const dailyCtx = document.getElementById("dailyChart").getContext("2d");
    const deviceCtx = document.getElementById("deviceChart").getContext("2d");

    const chartData = {
        today: [1.2, 1.4, 2.0, 2.8, 1.9, 3.2, 2.5],
        week: [9, 8, 10, 11, 12, 13, 9],
        month: [8, 10, 7, 12, 15, 13, 14, 9, 10, 11, 12, 13],
        year: [210, 190, 250, 230, 300, 310, 270, 280, 260, 300, 290, 310],
    };

    const deviceUsage = {
        Fan: 25,
        Light: 20,
        AC: 30,
        Fridge: 15,
        Heater: 10,
    };

    const dailyChart = new Chart(dailyCtx, {
        type: "line",
        data: {
            labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
            datasets: [{
                label: "Power Consumption (kWh)",
                data: chartData.week,
                borderColor: "#009688",
                backgroundColor: "rgba(0, 150, 136, 0.15)",
                fill: true,
                tension: 0.35,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: "#004d40",
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            resizeDelay: 0,
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: true,
                    backgroundColor: "#004d40",
                    titleColor: "#fff",
                    bodyColor: "#fff"
                }
            },
            scales: {
                x: { grid: { color: "rgba(0,0,0,0.05)" } },
                y: { beginAtZero: true, grid: { color: "rgba(0,0,0,0.05)" } },
            },
        }
    });

    const deviceChart = new Chart(deviceCtx, {
        type: "bar",
        data: {
            labels: Object.keys(deviceUsage),
            datasets: [{
                label: "Device Usage (kWh)",
                data: Object.values(deviceUsage),
                backgroundColor: [
                    "#00796b",
                    "#009688",
                    "#26a69a",
                    "#4db6ac",
                    "#80cbc4",
                ],
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            resizeDelay: 0,
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: true,
                    backgroundColor: "#004d40",
                    titleColor: "#fff",
                    bodyColor: "#fff"
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: "rgba(0,0,0,0.05)" } },
            },
        }
    });

    // Stop any unwanted auto-repainting
    dailyChart.stop();
    deviceChart.stop();

    // ===============================
    // TIME FILTER HANDLER
    // ===============================
    const timeFilter = document.getElementById("timeFilter");
    timeFilter.addEventListener("change", (e) => {
        const value = e.target.value;
        let labels = [];
        let data = [];

        switch (value) {
            case "today":
                labels = ["6AM", "9AM", "12PM", "3PM", "6PM", "9PM", "12AM"];
                data = chartData.today;
                break;
            case "week":
                labels = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
                data = chartData.week;
                break;
            case "month":
                labels = Array.from({ length: 12 }, (_, i) => `Day ${i + 1}`);
                data = chartData.month;
                break;
            case "year":
                labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                data = chartData.year;
                break;
        }

        dailyChart.data.labels = labels;
        dailyChart.data.datasets[0].data = data;
        dailyChart.update("none");
    });

    // ===============================
    // FADE-IN EFFECT
    // ===============================
    const fadeElements = document.querySelectorAll(".fadeUp");
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        },
        { threshold: 0.2 }
    );

    fadeElements.forEach((el) => {
        el.style.opacity = "0";
        el.style.transform = "translateY(20px)";
        observer.observe(el);
    });
});
