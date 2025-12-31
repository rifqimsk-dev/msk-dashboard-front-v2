<script>
    // Line Chart
    new ApexCharts(document.querySelector("#lineChart"), {
        chart: {
            type: "line",
            height: 300,
            toolbar: { show: false },
            zoom: { enabled: false },
        },

        series: [
            {
                name: "Unit Entry",
                data: [
                    50, 62, 54, 65, 67, 66, 64, 90, 82, 100, 80, 70, 58, 68, 62,
                    85, 70, 58, 64, 72, 80, 75, 88, 72, 74, 76, 62, 38, 41, 52,
                    55,
                ],
            },
        ],

        stroke: {
            curve: "straight",
            width: 2,
        },

        markers: {
            size: 4,
            colors: ["#033f63"],
            strokeColors: "#033f63",
            strokeWidth: 2,
            hover: {
                size: 7,
            },
        },

        colors: ["#033f63"],

        xaxis: {
            categories: [
                1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18,
                19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31,
            ],
            labels: {
                style: {
                    colors: "#64748b",
                    fontSize: "12px",
                },
            },
        },

        yaxis: {
            labels: {
                style: {
                    colors: "#64748b",
                    fontSize: "12px",
                },
            },
        },

        grid: {
            borderColor: "#e5e7eb",
            strokeDashArray: 4,
        },

        tooltip: {
            theme: "light",
            y: {
                formatter: (val) => `${val} unit`,
            },
        },
    }).render();

    // Bar Chart
    new ApexCharts(document.querySelector("#barChart"), {
        chart: { type: "bar", height: 300, toolbar: { show: false } },
        series: [
            {
                name: "Unit",
                data: [52, 60, 40, 45, 32, 68, 48, 72, 50, 40],
            },
        ],
        dataLabels: {
            enabled: false,
        },
        xaxis: {
            categories: [
                "Mon",
                "Tue",
                "Wed",
                "Thu",
                "Fri",
                "Sat",
                "Sun",
                "Mon",
                "Tue",
                "Wed",
            ],
        },
        colors: ["#0a79ab"],
        plotOptions: {
            bar: {
                columnWidth: "45%",
                borderRadius: 0,
            },
        },
    }).render();

    // Pie Chart
    new ApexCharts(document.querySelector("#pieChart"), {
        chart: { type: "pie", height: 250 },
        series: [65, 22, 11, 2],
        labels: ["Matic", "Sport", "Cub", "Big Bike"],
        colors: ["#0ea5e9", "#38bdf8", "#0284c7", "#075985"],
    }).render();

    // Heatmap
    const heatmapData = [
        {
            name: "",
            data: [
                { x: "1", y: 10 },
                { x: "2", y: 30 },
                { x: "3", y: 45 },
                { x: "4", y: 60 },
                { x: "5", y: 80 },
                { x: "6", y: 90 },
            ],
        },
        {
            name: "",
            data: [
                { x: "1", y: 20 },
                { x: "2", y: 40 },
                { x: "3", y: 55 },
                { x: "4", y: 70 },
                { x: "5", y: 90 },
                { x: "6", y: 85 },
            ],
        },
        {
            name: "",
            data: [
                { x: "1", y: 15 },
                { x: "2", y: 35 },
                { x: "3", y: 50 },
                { x: "4", y: 65 },
                { x: "5", y: 85 },
                { x: "6", y: 90 },
            ],
        },
    ];

    new ApexCharts(document.querySelector("#heatmapChart"), {
        chart: {
            type: "heatmap",
            height: 260,
            toolbar: { show: false },
        },

        series: heatmapData,

        plotOptions: {
            heatmap: {
                radius: 2, // sudut kotak
                enableShades: false, // warna flat
                colorScale: {
                    ranges: [
                        { from: 0, to: 30, color: "#dcfce7" }, // green-100 (sangat muda)
                        { from: 31, to: 60, color: "#86efac" }, // green-300
                        { from: 61, to: 80, color: "#22c55e" }, // green-500 (cerah)
                        { from: 81, to: 100, color: "#15803d" }, // green-700 (tegas)
                    ],
                },
            },
        },

        stroke: {
            width: 2,
            colors: ["#ffffff"], // garis putih antar kotak
        },

        dataLabels: {
            enabled: false,
        },

        xaxis: {
            labels: {
                style: { colors: "#64748b" },
            },
        },

        yaxis: {
            labels: {
                style: { colors: "#64748b" },
            },
        },
    }).render();
</script>
