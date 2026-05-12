<?php
include "../include/conn.php";
include "../include/adminheader.php";

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

/* =========================
   FETCH SALES REPORT
========================= */
$sql = "
SELECT 
    m.id,
    m.fullname,
    m.mobile_name,
    m.buy_price,
    t.amount_paid,
    t.buyer_name,
    t.buyer_phone,
    t.date_sold,
    t.testing_until,
    t.status
FROM mobile_sales m
LEFT JOIN mobile_transactions t ON m.id = t.mobile_id
WHERE t.date_sold BETWEEN '$from' AND '$to'
ORDER BY t.date_sold DESC
";

$result = $conn->query($sql);

/* =========================
   TOTAL PROFIT
========================= */
$profitSql = "
SELECT SUM(t.amount_paid - m.buy_price) AS profit
FROM mobile_sales m
JOIN mobile_transactions t ON m.id = t.mobile_id
WHERE t.date_sold BETWEEN '$from' AND '$to'
";

$profit = $conn->query($profitSql)->fetch_assoc()['profit'] ?? 0;

/* =========================
   TOTAL SALES
========================= */
$totalSales = $result->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
body{background:#0b0f19;color:white}
.card-box{background:#111827;padding:20px;border-radius:12px}
.label{color:#9ca3af;font-size:13px}
</style>
</head>

<body>

<div class="container py-4">

<h2 class="mb-3">📊 Sales Reports</h2>

<!-- ================= FILTER ================= -->
<form method="GET" class="row g-2 mb-3">

<div class="col-md-4">
<label class="label">From</label>
<input type="date" name="from" value="<?= $from ?>" class="form-control">
</div>

<div class="col-md-4">
<label class="label">To</label>
<input type="date" name="to" value="<?= $to ?>" class="form-control">
</div>

<div class="col-md-4 d-flex align-items-end">
<button class="btn btn-primary w-100">Filter</button>
</div>

</form>

<!-- ================= SUMMARY ================= -->
<div class="row g-3 mb-3">

<div class="col-md-4">
<div class="card-box">
<div class="label">Total Sales</div>
<h3><?= $totalSales ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card-box">
<div class="label">Total Profit</div>
<h3 class="text-success">$<?= number_format($profit,2) ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card-box">
<div class="label">Period</div>
<h5><?= $from ?> → <?= $to ?></h5>
</div>
</div>

</div>

<!-- ================= TABLE ================= -->
<div class="card-box">

<table id="reportTable" class="table table-dark table-striped">

<thead>
<tr>
<th>ID</th>
<th>Mobile</th>
<th>Owner</th>
<th>Buyer</th>
<th>Buy Price</th>
<th>Sold Price</th>
<th>Profit</th>
<th>Date Sold</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['mobile_name'] ?></td>
<td><?= $row['fullname'] ?></td>
<td>
<?= $row['buyer_name'] ?><br>
<small><?= $row['buyer_phone'] ?></small>
</td>

<td>$<?= $row['buy_price'] ?></td>
<td>$<?= $row['amount_paid'] ?></td>

<td>
<?php
$profitRow = $row['amount_paid'] - $row['buy_price'];
echo "<span class='text-success'>$".number_format($profitRow,2)."</span>";
?>
</td>

<td><?= $row['date_sold'] ?></td>

<td>
<?php
if($row['status']=='testing'){
    echo "<span class='badge bg-warning text-dark'>Testing</span>";
}elseif($row['status']=='completed'){
    echo "<span class='badge bg-info'>Completed</span>";
}else{
    echo "<span class='badge bg-success'>Sold</span>";
}
?>
</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

</div>

<!-- ================= SCRIPTS ================= -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
    $('#reportTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['excel', 'print']
    });
});
</script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

</body>
</html>