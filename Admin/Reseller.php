<?php
include "../include/conn.php";
include "../include/adminheader.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $mobile_type = $_POST['mobile_type'];
    $date_received = $_POST['date_received'];
    $date_sold = $_POST['date_sold'];
    $date_returned = $_POST['date_returned'];

    $market_price = floatval($_POST['market_price']);
    $total_price = floatval($_POST['total_price']);
    $owner_price = floatval($_POST['owner_price']);
    $commission = floatval($_POST['commission']);

    // ✅ CALCULATION (PHP ONLY)
    $profit = $total_price - ($owner_price + $commission);

    // Image upload
    $image_name = $_FILES['mobile_img']['name'];
    $tmp_name = $_FILES['mobile_img']['tmp_name'];

    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir);
    }

    $upload_path = $upload_dir . basename($image_name);
    move_uploaded_file($tmp_name, $upload_path);

    // Insert query
    $sql = "INSERT INTO resellers 
    (fullname, phone, mobile_img, mobile_type, date_received, date_sold, date_returned, market_price, total_price, owner_price, commission, profit)
    VALUES 
    ('$fullname', '$phone', '$image_name', '$mobile_type', '$date_received', '$date_sold', '$date_returned', '$market_price', '$total_price', '$owner_price', '$commission', '$profit')";

    if ($conn->query($sql) === TRUE) {
        echo "Saved successfully. Profit = $" . $profit;
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!DOCTYPE html>
<html>
<head>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mobileModal">
  Mobile Reseller
</button>

<!-- Modal -->
<div class="modal fade" id="mobileModal" tabindex="-1" aria-labelledby="mobileModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Mobile Reseller Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <form method="POST" action="Reseller.php" enctype="multipart/form-data">

          <div class="mb-2">
            <label>Full Name</label>
            <input type="text" name="fullname" class="form-control" required>
          </div>

          <div class="mb-2">
            <label>Phone</label>
            <input type="number" name="phone" class="form-control" required>
          </div>

          <div class="mb-2">
            <label>Mobile Image</label>
            <input type="file" name="mobile_img" class="form-control" required>
          </div>

          <div class="mb-2">
            <label>Mobile Type</label>
            <input type="text" name="mobile_type" class="form-control">
          </div>

          <div class="mb-2">
            <label>Date Received</label>
            <input type="date" name="date_received" class="form-control">
          </div>

          <div class="mb-2">
            <label>Date Sold</label>
            <input type="date" name="date_sold" class="form-control">
          </div>

          <div class="mb-2">
            <label>Date Returned</label>
            <input type="date" name="date_returned" class="form-control">
          </div>

          <div class="mb-2">
            <label>Market Price ($)</label>
            <input type="number" name="market_price" id="market_price" class="form-control">
          </div>

          <div class="mb-2">
            <label>Total Price ($)</label>
            <input type="number" name="total_price" id="total_price" class="form-control">
          </div>

          <div class="mb-2">
            <label>Owner Price ($)</label>
            <input type="number" name="owner_price" id="owner_price" class="form-control">
          </div>

          <div class="mb-2">
            <label>Commission ($)</label>
            <input type="number" name="commission" id="commission" class="form-control">
          </div>

          <div class="mb-2">
            <label>Profit ($)</label>
            <input type="number" name="profit" id="profit" class="form-control" readonly>
          </div>

          <button type="submit" class="btn btn-success w-100">Save</button>

        </form>

      </div>

    </div>
  </div>
</div>


</body>
</html>