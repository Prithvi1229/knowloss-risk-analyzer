<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About - Knowledge Loss Risk Analyzer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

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

        /* ===== CONTENT ===== */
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

        /* ===== EMPLOYEE LIST ===== */
        .employee-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-radius: 6px;
            background: #f4f6f8;
            margin-bottom: 15px;
        }

        .employee-info {
            font-size: 14px;
        }

        .employee-info strong {
            display: block;
            margin-bottom: 4px;
        }

        .btn {
            padding: 8px 14px;
            background-color: #1f6fb2;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background-color: #155a91;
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

    <div class="card">
        <div class="card-title">Employee Directory</div>

        <div class="employee-row">
            <div class="employee-info">
                <strong>Employee ID:</strong> EMP001<br>
                <strong>Name:</strong> Rahul Sharma<br>
                <strong>Role:</strong> Backend Developer
            </div>
            <button class="btn">View Profile</button>
        </div>

        <div class="employee-row">
            <div class="employee-info">
                <strong>Employee ID:</strong> EMP002<br>
                <strong>Name:</strong> Ananya Verma<br>
                <strong>Role:</strong> Data Analyst
            </div>
            <button class="btn">View Profile</button>
        </div>

        <div class="employee-row">
            <div class="employee-info">
                <strong>Employee ID:</strong> EMP003<br>
                <strong>Name:</strong> Karthik Reddy<br>
                <strong>Role:</strong> QA Engineer
            </div>
            <button class="btn">View Profile</button>
        </div>

    </div>

</div>

</body>
</html>
