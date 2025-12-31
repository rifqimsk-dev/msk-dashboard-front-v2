<script>
    // dashboard.js

    // Base URL untuk semua API
    const BASE_URL = "http://localhost:8080/api";

    // =================== Utility ===================
    function formatSmartNumber(value) {
        const abs = Math.abs(value);

        if (abs >= 1_000_000_000_000) {
            return (
            (value / 1_000_000_000_000).toLocaleString("id-ID", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }) + " T"
            );
        }
        if (abs >= 1_000_000_000) {
            return (
            (value / 1_000_000_000).toLocaleString("id-ID", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }) + " M"
            );
        }
        if (abs >= 1_000_000) {
            return (
            (value / 1_000_000).toLocaleString("id-ID", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }) + " Jt"
            );
        }
        if (abs >= 1_000) {
            return (
            (value / 1_000).toLocaleString("id-ID", {
                minimumFractionDigits: 1,
                maximumFractionDigits: 1,
            }) + " Rb"
            );
        }
        return value.toLocaleString("id-ID");
    }

    // =================== Total Unit Entry ===================
    async function loadUnitEntry() {
        const skeleton = document.getElementById("unitEntrySkeleton");
        const content = document.getElementById("unitEntryContent");
        const valueEl = document.getElementById("unitEntryValue");
        const beforeValueEl = document.getElementById("unitEntryValueBefore");
        const unitEntryPercent = document.getElementById("unitEntryPercent");

        skeleton.classList.remove("hidden");
        content.classList.add("hidden");

        try {
            // NILAI SUDAH DECRYPT DARI LARAVEL
            const year = {{ $tahun }};
            const month = {{ $bulan }};

            const res = await fetch(`${BASE_URL}/total-entry`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    year: year,
                    month: month
                })
            });

            if (!res.ok) throw new Error("Bad request");

            const data = await res.json();

            // delay minimal biar shimmer kelihatan smooth
            await new Promise((r) => setTimeout(r, 400));

            valueEl.innerText = formatSmartNumber(data.total_entry ?? 0);
            beforeValueEl.innerText = formatSmartNumber(data.total_entry_sebelumnya ?? 0);
            const current = data.total_entry;
            const previous = data.total_entry_sebelumnya;

            let percent = 0;

            if (previous > 0) {
                percent = ((current - previous) / previous) * 100;
            }

            const trendEl = document.getElementById("unitEntryTrend");
            const trendIcon = document.getElementById("unitEntryIcon");

            
            // RESET class dulu (penting)
            trendEl.classList.remove("text-green-600", "text-red-600");
            trendIcon.classList.remove("fa-chart-line");
            
            // LOGIC WARNA
            if (percent < 0) {
                trendEl.classList.add("text-red-600");
                trendIcon.classList.add("fa-chart-line","fa-rotate-180");
            } else if (percent > 0) {
                trendEl.classList.add("text-green-600");
                trendIcon.classList.add("fa-chart-line");
            } else {
                trendEl.classList.add("text-gray-500");
                trendIcon.classList.add("fa-chart-line");
            }
            
            unitEntryPercent.innerText = formatSmartNumber(percent.toFixed(2)) + "%";


        } catch (err) {
            console.error(err);
            valueEl.innerText = "-";
            beforeValueEl.innerText = "-";
            unitEntryPercent.innerText = "-";
        } finally {
            skeleton.classList.add("hidden");
            content.classList.remove("hidden");
        }
    }


    // =================== Total Amount ===================
    async function loadTotalAmount() {
        const skeleton = document.getElementById("totalAmountSkeleton");
        const content = document.getElementById("totalAmountContent");
        const valueEl = document.getElementById("totalAmountValue");
        const beforeValueEl = document.getElementById("totalAmountBefore");
        const totalAmountPercent = document.getElementById("totalAmountPercent");

        // tampilkan skeleton
        skeleton.classList.remove("hidden");
        content.classList.add("hidden");

        try {
            // NILAI SUDAH DECRYPT DARI LARAVEL
            const year = {{ $tahun }};
            const month = {{ $bulan }};

            const res = await fetch(`${BASE_URL}/total-amount`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    year: year,
                    month: month
                })
            });

            if (!res.ok) throw new Error("Bad request");
            const data = await res.json();

            // delay minimal biar shimmer kelihatan smooth
            await new Promise((r) => setTimeout(r, 400));

            valueEl.innerText = formatSmartNumber(data.total_amount ?? 0);
            beforeValueEl.innerText = formatSmartNumber(data.total_amount_sebelumnya ?? 0);
            const current = data.total_amount;
            const previous = data.total_amount_sebelumnya;

            let percent = 0;

            if (previous > 0) {
                percent = ((current - previous) / previous) * 100;
            }

            const trendEl = document.getElementById("totalAmountTrend");
            const trendIcon = document.getElementById("totalAmountIcon");

            // RESET class dulu (penting)
            trendEl.classList.remove("text-green-600", "text-red-600");
            trendIcon.classList.remove("fa-chart-line");
            
            // LOGIC WARNA
            if (percent < 0) {
                trendEl.classList.add("text-red-600");
                trendIcon.classList.add("fa-chart-line","fa-rotate-180");
            } else if (percent > 0) {
                trendEl.classList.add("text-green-600");
                trendIcon.classList.add("fa-chart-line");
            } else {
                trendEl.classList.add("text-gray-500");
                trendIcon.classList.add("fa-chart-line");
            }
            
            totalAmountPercent.innerText = formatSmartNumber(percent.toFixed(2)) + "%";

        } catch (err) {
            console.error("Gagal load total amount:", err);
            valueEl.innerText = "-";
            beforeValueEl.innerText = "-";
            totalAmountPercent.innerText = "-";
        } finally {
            // sembunyikan skeleton, tampilkan value
            skeleton.classList.add("hidden");
            content.classList.remove("hidden");
        }
    }

    /* ====================== TOJ BAR ====================== */
    async function loadTojBarChart() {
        const skeleton = document.getElementById("tojBarSkeleton");
        const chartEl = document.getElementById("tojBar");

        if (!skeleton || !chartEl) return;

        skeleton.classList.remove("hidden");
        chartEl.classList.add("hidden");

        const baseColors = [
            "#2563EB", // blue
            "#16A34A", // green
            "#F59E0B", // amber
            "#DC2626", // red
            "#7C3AED", // violet
            "#0D9488", // teal
            "#DB2777", // pink
            "#4B5563", // gray
            "#0284C7", // sky
            "#65A30D", // lime
        ];

        function hexToRgba(hex, opacity = 0.45) {
            const num = parseInt(hex.replace("#", ""), 16);
            const r = (num >> 16) & 255;
            const g = (num >> 8) & 255;
            const b = num & 255;

            return `rgba(${r}, ${g}, ${b}, ${opacity})`;
        }


        try {
            const res = await fetch(`${BASE_URL}/toj`);
            const data = await res.json();

            await new Promise((r) => setTimeout(r, 700));

            const categories = data.map((item) => item.jenis_pekerjaan);
            const values = data.map((item) => item.total);

            skeleton.classList.add("hidden");
            chartEl.classList.remove("hidden");

            const seriesCurrent = values.map((val, i) => ({
                x: categories[i],
                y: val,
                fillColor: baseColors[i % baseColors.length],
            }));

            const seriesCompare = values.map((val, i) => ({
                x: categories[i],
                y: val, // nanti ganti data real
                fillColor: hexToRgba(baseColors[i % baseColors.length], 0.35),
            }));


            new ApexCharts(chartEl, {
                chart: {
                    type: "bar",
                    height: 350,
                    toolbar: { show: false },
                },
                series: [
                    {
                        name: "TOJ Bulan Ini",
                        data: seriesCurrent,
                    },
                    {
                        name: "TOJ Bulan Lalu",
                        data: seriesCompare,
                    },
                ],
                plotOptions: {
                    bar: {
                        columnWidth: "70%",
                        borderRadius: 1,
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                xaxis: {
                    categories,
                },
                legend: {
                    show: true,
                    position: "top",
                    fontSize: "12px",
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                },
            }).render();
        } catch (err) {
            console.error("Gagal load TOJ bar chart:", err);
            skeleton.classList.add("hidden");
        }
    }


    // =================== Gender Pie ===================
    async function loadGenderPie() {
        const skeleton = document.getElementById("genderPieSkeleton");
        const chartEl = document.getElementById("genderPie");

        if (!skeleton || !chartEl) return;

        // tampilkan skeleton
        skeleton.classList.remove("hidden");
        chartEl.classList.add("hidden");

        try {
            // NILAI SUDAH DECRYPT DARI LARAVEL
            const year = {{ $tahun }};
            const month = {{ $bulan }};

            const res = await fetch(`${BASE_URL}/gender`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    year: year,
                    month: month
                })
            });

            if (!res.ok) throw new Error("Bad request");
            
            const data = await res.json();

            // delay minimal biar shimmer terasa
            await new Promise((r) => setTimeout(r, 600));

            skeleton.classList.add("hidden");
            chartEl.classList.remove("hidden");

            new ApexCharts(chartEl, {
            chart: {
                type: "pie",
                height: 260,
                toolbar: {
                show: true,
                tools: { download: true },
                },
            },
            labels: ["Laki-Laki", "Perempuan"],
            series: [data.persen_lk, data.persen_pr],
            legend: { position: "bottom" },
            tooltip: {
                y: {
                formatter: (val) =>
                    val.toLocaleString("id-ID", {
                    maximumFractionDigits: 1,
                    }) + "%",
                },
            },
            dataLabels: {
                formatter: (val, opts) =>
                opts.w.config.series[opts.seriesIndex].toLocaleString("id-ID") + "%",
            },
            }).render();
        } catch (err) {
            console.error("Gagal load gender pie:", err);
            skeleton.classList.add("hidden");
        }
    }

    // =================== Motor Bar ===================
    async function loadMotorBar() {
        const skeleton = document.getElementById("motorBarSkeleton");
        const chartEl = document.getElementById("motorBar");

        if (!skeleton || !chartEl) return;

        skeleton.classList.remove("hidden");
        chartEl.classList.add("hidden");

        // Fungsi konversi hex ke rgba
        function hexToRgba(hex, opacity = 0.35) {
            const num = parseInt(hex.replace("#", ""), 16);
            const r = (num >> 16) & 255;
            const g = (num >> 8) & 255;
            const b = num & 255;
            return `rgba(${r}, ${g}, ${b}, ${opacity})`;
        }

        try {
            const year = {{ $tahun }};
            const month = {{ $bulan }};

            const res = await fetch(`${BASE_URL}/type-motor`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ year, month })
            });

            if (!res.ok) throw new Error("Bad request");
            const data = await res.json();

            await new Promise((r) => setTimeout(r, 600));

            const categories = data.map(item => item.type);
            const values = data.map(item => item.total);
            const prevValues = data.map(item => item.total_sebelumnya || 0); // pastikan ada nilai

            skeleton.classList.add("hidden");
            chartEl.classList.remove("hidden");

            // Warna utama per kategori
            const baseColors = [
                "#2563EB", "#16A34A", "#F59E0B", "#DC2626",
                "#7C3AED", "#0D9488", "#DB2777", "#4B5563",
                "#0284C7", "#65A30D",
            ];

            // Warna pudar untuk bar kedua
            const fadedColors = baseColors.map(c => hexToRgba(c, 0.35));

            new ApexCharts(chartEl, {
                chart: {
                    type: "bar",
                    height: 500,
                    toolbar: { show: true, tools: { download: true } },
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        barHeight: "60%",
                        distributed: false,
                    },
                },
                series: [
                    {
                        name: "Bulan Ini",
                        data: values.map((v, i) => ({
                            x: categories[i],
                            y: v,
                            fillColor: baseColors[i % baseColors.length],
                        })),
                    },
                    {
                        name: "Bulan Lalu",
                        data: prevValues.map((v, i) => ({
                            x: categories[i],
                            y: v,
                            fillColor: fadedColors[i % fadedColors.length],
                        })),
                    },
                ],
                fill: { type: 'solid', opacity: [1, 0.35] },
                colors: baseColors,
                dataLabels: { enabled: false },
                xaxis: {
                    categories,
                    labels: { formatter: val => val.toLocaleString("id-ID") },
                },
                legend: { position: "bottom" },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: { formatter: val => val.toLocaleString("id-ID") },
                },
            }).render();

        } catch (err) {
            console.error("Gagal load type motor:", err);
            skeleton.classList.add("hidden");
        }
    }



    // =================== Job Bar ===================
    async function loadJobBar() {
        const skeleton = document.getElementById("jobSkeleton");
        const chartEl = document.getElementById("jobBar");

        if (!skeleton || !chartEl) return;

        skeleton.classList.remove("hidden");
        chartEl.classList.add("hidden");

        try {
            // NILAI SUDAH DECRYPT DARI LARAVEL
            const year = {{ $tahun }};
            const month = {{ $bulan }};

            const res = await fetch(`${BASE_URL}/pekerjaan`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    year: year,
                    month: month
                })
            });

            if (!res.ok) throw new Error("Bad request");

            const data = await res.json();

            // delay kecil biar shimmer kelihatan
            await new Promise((r) => setTimeout(r, 600));

            const categories = data.map((item) => item.pekerjaan);
            const seriesData = data.map((item) => item.total);

            skeleton.classList.add("hidden");
            chartEl.classList.remove("hidden");

            const colors = [
                "#4F46E5", // Indigo
                "#06B6D4", // Cyan
                "#10B981", // Emerald
                "#F59E0B", // Amber
                "#EF4444", // Red
            ];

            
            new ApexCharts(document.querySelector("#jobBar"), {
                chart: {
                    type: "bar",
                    height: 260,
                    toolbar: { show: true, tools: { download: true } },
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        barHeight: "55%",
                        distributed: true, // ⬅️ PENTING: warna per bar
                    }
                },
                colors: colors, // ⬅️ palet 5 warna
                dataLabels: {
                    enabled: true,
                    formatter: (val) => val.toLocaleString("id-ID"),
                    style: {
                        colors: ["#fff"], // biar kontras di atas bar
                    }
                },
                legend: {
                    show: false
                },

                series: [{
                    name: "Jumlah",
                    data: seriesData
                }],
                xaxis: {
                    categories,
                },
                tooltip: {
                    y: {
                        formatter: (val) => val.toLocaleString("id-ID")
                    }
                },
            }).render();

        } catch (err) {
            console.error("Gagal load pekerjaan:", err);
            skeleton.classList.add("hidden");
        }
    }

    // =================== Init ===================
    function initDashboard() {
        loadUnitEntry();
        loadTotalAmount();
        loadTojBarChart();
        loadGenderPie();
        loadMotorBar();
        loadJobBar();
    }

    // Jalankan saat load
    document.addEventListener("DOMContentLoaded", initDashboard);

</script>