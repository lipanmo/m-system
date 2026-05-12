<?php
include "../include/conn.php";
include "../include/adminheader.php";

/* =========================
   DATE RANGES
========================= */
$today = date('Y-m-d');
$weekStart = date('Y-m-d', strtotime('-7 days'));
$monthStart = date('Y-m-d', strtotime('-30 days'));
$yearStart = date('Y-m-d', strtotime('-365 days'));

/* =========================
   PROFIT CALCULATION
   (buy_price vs amount_paid)
========================= */
function getProfit($conn, $startDate = null) {

    $dateFilter = "";
    if ($startDate) {
        $dateFilter = " AND t.date_sold >= '$startDate'";
    }

    $sql = "
        SELECT 
            SUM(t.amount_paid - m.buy_price) AS profit
        FROM mobile_sales m
        JOIN mobile_transactions t ON m.id = t.mobile_id
        WHERE 1=1 $dateFilter
    ";

    $res = $conn->query($sql);
    $row = $res->fetch_assoc();
    return $row['profit'] ?? 0;
}

/* =========================
   STATS
========================= */
$profitToday = getProfit($conn, $today);
$profitWeek  = getProfit($conn, $weekStart);
$profitMonth = getProfit($conn, $monthStart);
$profitYear  = getProfit($conn, $yearStart);

$totalMobiles = $conn->query("SELECT COUNT(*) as c FROM mobile_sales")->fetch_assoc()['c'];

$sold = $conn->query("SELECT COUNT(*) as c FROM mobile_sales WHERE status='sold'")->fetch_assoc()['c'];

$available = $conn->query("SELECT COUNT(*) as c FROM mobile_sales WHERE status='available'")->fetch_assoc()['c'];

$testing = $conn->query("SELECT COUNT(*) as c FROM mobile_transactions WHERE status='testing'")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    background:#0b0f19;
    color:white;
}

.card-box{
    background:#111827;
    border-radius:12px;
    padding:20px;
    box-shadow:0 0 10px rgba(0,0,0,0.4);
}

.stat{
    font-size:22px;
    font-weight:bold;
}

.label{
    color:#9ca3af;
    font-size:13px;
}

.chart-box{
    background:#111827;
    padding:20px;
    border-radius:12px;
}
</style>
</head>

<body>

<div class="container py-4">

<h2 class="mb-4">📊 Business Dashboard</h2>

<!-- ================= CARDS ================= -->
<div class="row g-3">

<div class="col-md-3">
<div class="card-box">
<div class="label">Profit Today</div>
<div class="stat text-success">$<?= number_format($profitToday,2) ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<div class="label">Profit Week</div>
<div class="stat text-info">$<?= number_format($profitWeek,2) ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<div class="label">Profit Month</div>
<div class="stat text-warning">$<?= number_format($profitMonth,2) ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<div class="label">Profit Year</div>
<div class="stat text-primary">$<?= number_format($profitYear,2) ?></div>
</div>
</div>

</div>

<br>

<!-- ================= SECOND ROW ================= -->
<div class="row g-3">

<div class="col-md-3">
<div class="card-box">
<div class="label">Total Mobiles</div>
<div class="stat"><?= $totalMobiles ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<div class="label">Sold</div>
<div class="stat text-success"><?= $sold ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<div class="label">Available</div>
<div class="stat text-secondary"><?= $available ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<div class="label">Testing</div>
<div class="stat text-warning"><?= $testing ?></div>
</div>
</div>

</div>

<br>

<!-- ================= CHART ================= -->
<div class="chart-box">

<h5>📈 Sales Profit Overview</h5>

<canvas id="profitChart"></canvas>

</div>

</div>

<script>
const ctx = document.getElementById('profitChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Today','Week','Month','Year'],
        datasets: [{
            label: 'Profit ($)',
            data: [
                <?= $profitToday ?>,
                <?= $profitWeek ?>,
                <?= $profitMonth ?>,
                <?= $profitYear ?>
            ],
            backgroundColor: [
                '#22c55e',
                '#3b82f6',
                '#f59e0b',
                '#8b5cf6'
            ]
        }]
    },
    options: {
        responsive:true,
        plugins:{
            legend:{display:false}
        },
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});
</script>

</body>
</html>