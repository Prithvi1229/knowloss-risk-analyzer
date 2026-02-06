 <?php
// ================= SAFETY CHECK =================
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: home.php");
    exit;
}

// ================= FETCH FORM DATA =================
$name       = $_POST['name'] ?? 'N/A';
$role       = $_POST['role'] ?? 'N/A';
$experience = (int)($_POST['experience'] ?? 0);
$department = $_POST['department'] ?? 'N/A';
$sharing    = $_POST['sharing'] ?? 'N/A';
$dependency = $_POST['dependency'] ?? 'N/A';

// ================= FILE UPLOAD =================
$fileName = "No file uploaded";

if (isset($_FILES['knowledge_file']) && $_FILES['knowledge_file']['error'] === 0) {
    $uploadDir = __DIR__ . "/uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Safe filename
    $fileName = time() . "_" . basename($_FILES['knowledge_file']['name']);
    move_uploaded_file($_FILES['knowledge_file']['tmp_name'], $uploadDir . $fileName);
}

// ================= RISK SCORE LOGIC =================
$riskScore = 0;

// Dependency
if ($dependency === "High") $riskScore += 40;
elseif ($dependency === "Medium") $riskScore += 25;
else $riskScore += 10;

// Knowledge sharing
if ($sharing === "Low") $riskScore += 30;
elseif ($sharing === "Partial") $riskScore += 15;
else $riskScore += 5;

// Experience
if ($experience >= 8) $riskScore += 20;
elseif ($experience >= 4) $riskScore += 10;
else $riskScore += 5;

// Risk level
if ($riskScore >= 70) $riskLevel = "HIGH";
elseif ($riskScore >= 40) $riskLevel = "MEDIUM";
else $riskLevel = "LOW";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Risk Result</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { margin:0; background:#f2f5f9; font-family:Segoe UI, Arial; }
.header {
    background:linear-gradient(90deg,#0f4c81,#1f6fb2);
    color:#fff; padding:18px 30px;
    display:flex; justify-content:space-between;
}
.container { padding:25px; }
.grid { display:grid; grid-template-columns:32% 66%; gap:20px; }

.card {
    background:#fff; border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    padding:16px;
}
.card-title {
    background:#1f6fb2; color:#fff;
    padding:10px 15px; border-radius:6px;
    margin:-20px -20px 20px;
    font-weight:600;
}
.detail-row { margin-bottom:10px; font-size:14px; }
.detail-row span { font-weight:600; }

.btn {
    margin-top:20px; width:100%;
    padding:10px; border:none;
    background:#1f6fb2; color:#fff;
    border-radius:6px; cursor:pointer;
}
.btn:hover { background:#155a91; }

.risk-score { font-size:36px; font-weight:700; }
.badge {
    padding:6px 14px; border-radius:20px;
    background:#d93025; color:#fff;
    font-size:13px; font-weight:600;
}

@media(max-width:900px){
.grid{grid-template-columns:1fr;}
}

.bar-small {
    max-height: 220px;
}

/* Chart size control */
#pieChart {
    max-width: 420px;
    max-height: 420px;
    margin: 20px auto;
    display: block;
}

#barChart {
    max-width: 100%;
    max-height: 230px;
}

/* Chart size control */
#pieChart {
    max-width: 420px;
    max-height: 420px;
    margin: 20px auto;
    display: block;
}

#barChart {
    max-width: 100%;
    max-height: 230px;
}


</style>
</head>

<body>

<div class="header">
    <h2>Knowledge Loss Risk Analyzer</h2>
</div>

<div class="container">
<div class="grid">

<!-- LEFT -->
<div class="card">
<div class="card-title">Employee Details</div>

<div class="detail-row"><span>Name:</span> <?= htmlspecialchars($name) ?></div>
<div class="detail-row"><span>Role:</span> <?= htmlspecialchars($role) ?></div>
<div class="detail-row"><span>Experience:</span> <?= $experience ?> Years</div>
<div class="detail-row"><span>Department:</span> <?= htmlspecialchars($department) ?></div>
<div class="detail-row"><span>Knowledge Sharing:</span> <?= $sharing ?></div>
<div class="detail-row"><span>Dependency:</span> <?= $dependency ?></div>
<div class="detail-row"><span>Uploaded File:</span> <?= $fileName ?></div>

<a href="home.php"><button class="btn">Back</button></a>
</div>

<!-- RIGHT -->
<div class="card">
<div class="card-title">Risk Analysis</div>

<div class="risk-score"><?= $riskScore ?></div>
<div class="badge"><?= $riskLevel ?></div>

<br><strong>Knowledge Distribution</strong>
<canvas id="pieChart"></canvas>

<br><strong>Risk Contribution</strong>
<canvas id="barChart" class="bar-small"></canvas>

</div>


</div>
</div>

<script>
// PIE
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Documented','Partial','Undocumented'],
        datasets: [{
            data: [40,30,30],
            backgroundColor:['#1f6fb2','#f9ab00','#d93025']
        }]
    },
    options: {
        responsive: false,
        plugins: {
            legend: {
                position: 'top'
            }
        }
    }
});


// BAR
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels:['Dependency','Sharing','Experience'],
        datasets:[{
            data:[
                <?= $dependency==="High"?40:($dependency==="Medium"?25:10) ?>,
                <?= $sharing==="Low"?30:($sharing==="Partial"?15:5) ?>,
                <?= $experience>=8?20:($experience>=4?10:5) ?>
            ],
            backgroundColor:'#1f6fb2'
        }]
    },
    options:{ scales:{ y:{ beginAtZero:true } } }
});
</script>

</body>
</html>
