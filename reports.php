<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports | Knowledge Loss Risk Analyzer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            margin: 0;
            background-color: #f2f5f9;
        }

        /* ===== HEADER ===== */
        .header {
            background: linear-gradient(90deg, #0f4c81, #1f6fb2);
            color: #fff;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
        }

        .nav a:hover {
            text-decoration: underline;
        }

        /* ===== MAIN LAYOUT ===== */
        .container {
            padding: 25px;
        }

        .card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 20px;
            margin-bottom: 25px;
        }

        .card-title {
            background-color: #1f6fb2;
            color: #fff;
            padding: 10px 15px;
            border-radius: 6px;
            margin: -20px -20px 20px -20px;
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .risk-score {
            font-size: 36px;
            font-weight: 700;
        }

        .risk-badge {
            padding: 6px 14px;
            background-color: #d93025;
            color: #fff;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-left: 10px;
        }

        canvas {
            max-width: 100%;
        }

        ul {
            padding-left: 18px;
            margin: 0;
        }

        li {
            margin-bottom: 10px;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="header">
    <h1>Knowledge Loss Risk Analyzer</h1>
    <div class="nav">
        <a href="home.php">Home</a>
        <a href="reports.php">Reports</a>
        <a href="about.php">About</a>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="container">

    <!-- Risk Summary -->
    <div class="card">
        <div class="card-title">Risk Summary</div>
        <p>
            <span class="risk-score">78</span>
            <span class="risk-badge">HIGH</span>
        </p>
        <p>This report analyzes potential knowledge loss if a key employee exits the organization.</p>
    </div>

    <!-- Charts -->
    <div class="grid">
        <div class="card">
            <div class="card-title">Knowledge Distribution</div>
            <canvas id="pieChart"></canvas>
        </div>

        <div class="card">
            <div class="card-title">Risk Score Distribution</div>
            <canvas id="barChart"></canvas>
        </div>
    </div>

    <!-- Recommendations -->
    <div class="card">
        <div class="card-title">Recommendations</div>
        <ul>
            <li>Increase documentation of critical processes</li>
            <li>Conduct regular knowledge transfer sessions</li>
            <li>Identify backups for critical roles</li>
        </ul>
    </div>

</div>

<script>
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: ['Documented', 'Undocumented', 'Shared'],
            datasets: [{
                data: [35, 45, 20],
                backgroundColor: ['#1e73be', '#f39c12', '#27ae60']
            }]
        }
    });

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: ['0-20','20-40','40-60','60-80','80-100'],
            datasets: [{
                label: 'Employees',
                data: [5, 15, 30, 25, 10],
                backgroundColor: '#1e73be'
            }]
        }
    });
</script>

</body>
</html>