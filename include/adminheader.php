<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "conn.php";

/* ================= SECURITY BLOCK ================= */
if (!isset($_SESSION['user']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit();
}

/* OPTIONAL: allow only admin access */
if (strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

  <div class="container">

    <a class="navbar-brand text-info fw-bold" href="#">
      📱 Mobile Market
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="../Admin/adminDashboard.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="../Admin/add_mobile.php">Mobile Sales</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="../Admin/reports.php">Reports</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="../Admin/Users.php">Users</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="../Admin/Setting.php">Setting</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-danger" href="../logout.php">Logout</a>
        </li>

      </ul>

      <span class="text-white ms-3">
        👤 <?php echo htmlspecialchars($_SESSION['user']); ?>
      </span>

    </div>

  </div>

</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>