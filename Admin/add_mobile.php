<?php
include "../include/conn.php";
include "../include/adminheader.php";

/* AUTO UPDATE TESTING */
$conn->query("
    UPDATE mobile_transactions
    SET status='completed'
    WHERE testing_until IS NOT NULL
      AND testing_until != ''
      AND STR_TO_DATE(testing_until, '%Y-%m-%d') < CURDATE()
      AND status='testing'
");

/* DELETE MOBILE */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $conn->query("DELETE FROM mobile_transactions WHERE mobile_id=$id");
    $conn->query("DELETE FROM mobile_sales WHERE id=$id");
}

/* CANCEL SALE / RETURN TO AVAILABLE */
if (isset($_GET['cancel_sale'])) {
    $id = intval($_GET['cancel_sale']);

    $conn->query("DELETE FROM mobile_transactions WHERE mobile_id=$id");
    $conn->query("UPDATE mobile_sales SET status='available' WHERE id=$id");
}

/* SELL MOBILE */
if (isset($_POST['sell'])) {
    $buyer_gender  = $_POST['buyer_gender'] ?? '';
    $buyer_address = $_POST['buyer_address'] ?? '';
    $sold_by       = $_POST['sold_by'] ?? '';

    $mobile_id = intval($_POST['mobile_id']);

    $conn->query("
        INSERT INTO mobile_transactions
        (mobile_id, buyer_name, buyer_gender, buyer_phone, buyer_address,
         amount_paid, payment_method, date_sold, testing_until, status, sold_by)
        VALUES
        ('$mobile_id',
         '{$_POST['buyer_name']}',
         '$buyer_gender',
         '{$_POST['buyer_phone']}',
         '$buyer_address',
         '{$_POST['amount_paid']}',
         '{$_POST['payment_method']}',
         '{$_POST['date_sold']}',
         '{$_POST['testing_until']}',
         'testing',
         '$sold_by')
    ");

    $conn->query("UPDATE mobile_sales SET status='sold' WHERE id='$mobile_id'");
}

/* UPDATE SALE */
if (isset($_POST['update_sale'])) {
    $mobile_id = intval($_POST['mobile_id']);
    $buyer_gender  = $_POST['buyer_gender'] ?? '';
    $buyer_address  = $_POST['buyer_address'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'Cash';
    $sold_by        = $_POST['sold_by'] ?? '';

    $conn->query("
        UPDATE mobile_transactions SET
            buyer_name='{$_POST['buyer_name']}',
            buyer_gender='$buyer_gender',
            buyer_phone='{$_POST['buyer_phone']}',
            buyer_address='$buyer_address',
            amount_paid='{$_POST['amount_paid']}',
            payment_method='$payment_method',
            date_sold='{$_POST['date_sold']}',
            testing_until='{$_POST['testing_until']}',
            sold_by='$sold_by',
            status='testing'
        WHERE mobile_id='$mobile_id'
    ");
}

/* UPDATE MOBILE */
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);

    $conn->query("
        UPDATE mobile_sales SET
            fullname='{$_POST['fullname']}',
            gender='{$_POST['gender']}',
            phone='{$_POST['phone']}',
            owner_address='{$_POST['owner_address']}',
            buy_price='{$_POST['buy_price']}',
            mobile_name='{$_POST['mobile_name']}',
            date_received='{$_POST['date_received']}',
            description='{$_POST['description']}',
            registered_by='{$_POST['registered_by']}'
        WHERE id=$id
    ");
}

/* INSERT MOBILE */
if (isset($_POST['save'])) {
    $uploadDir = "uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $owner_photo_name = time() . "_owner_" . basename($_FILES['owner_photo']['name']);
    $front_name       = time() . "_front_" . basename($_FILES['front_image']['name']);
    $back_name        = time() . "_back_" . basename($_FILES['back_image']['name']);

    move_uploaded_file($_FILES['owner_photo']['tmp_name'], $uploadDir . $owner_photo_name);
    move_uploaded_file($_FILES['front_image']['tmp_name'], $uploadDir . $front_name);
    move_uploaded_file($_FILES['back_image']['tmp_name'], $uploadDir . $back_name);

    $conn->query("
        INSERT INTO mobile_sales
        (owner_photo, front_image, back_image, fullname, gender, phone, owner_address, buy_price,
         mobile_name, date_received, description, registered_by, status)
        VALUES
        ('$uploadDir$owner_photo_name',
         '$uploadDir$front_name',
         '$uploadDir$back_name',
         '{$_POST['fullname']}',
         '{$_POST['gender']}',
         '{$_POST['phone']}',
         '{$_POST['owner_address']}',
         '{$_POST['buy_price']}',
         '{$_POST['mobile_name']}',
         '{$_POST['date_received']}',
         '{$_POST['description']}',
         '{$_POST['registered_by']}',
         'available')
    ");
}

/* FETCH */
$result = $conn->query("
    SELECT m.*,
           t.buyer_name,
           t.buyer_gender,
           t.buyer_phone,
           t.buyer_address,
           t.amount_paid,
           t.payment_method,
           t.date_sold,
           t.testing_until,
           CASE
               WHEN t.testing_until IS NOT NULL
                    AND t.testing_until != ''
                    AND STR_TO_DATE(t.testing_until, '%Y-%m-%d') < CURDATE()
               THEN 'completed'
               ELSE t.status
           END AS sale_status,
           t.sold_by
    FROM mobile_sales m
    LEFT JOIN mobile_transactions t ON m.id = t.mobile_id
    ORDER BY m.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mobile System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        body { background:#0b0f19; color:white; }
        .card-view { background:#111827; padding:20px; border-radius:10px; }
        .card-view img { width:140px; margin:5px; border-radius:10px; }
        .label { color:#aaa; font-size:13px; }
        .thumb { width:120px; height:120px; object-fit:cover; border-radius:10px; margin:4px; }
    </style>
</head>

<body class="p-4">

<div class="container">

    <h2 class="mb-3">📱 Mobile Sales System</h2>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
        ➕ Add Mobile
    </button>

    <table id="myTable" class="table table-dark table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Owner</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Date Received</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['mobile_name']) ?></td>

                <td>
                    <?php
                    $today = date('Y-m-d');

                    if ($row['status'] == 'available') {
                        echo "<span class='badge bg-secondary'>Available</span>";
                    } elseif (!empty($row['testing_until']) && $row['testing_until'] < $today) {
                        echo "<span class='badge bg-info text-dark'>Completed</span>";
                    } elseif ($row['sale_status'] == 'testing') {
                        echo "<span class='badge bg-warning text-dark'>Testing</span>";
                    } elseif ($row['sale_status'] == 'completed') {
                        echo "<span class='badge bg-info text-dark'>Completed</span>";
                    } else {
                        echo "<span class='badge bg-success'>Sold</span>";
                    }
                    ?>
                </td>

                <td><?= htmlspecialchars($row['date_received']) ?></td>

                <td>
                    <button class="btn btn-info btn-sm" onclick='viewData(<?= json_encode($row) ?>)'>View</button>
                    <button class="btn btn-warning btn-sm" onclick='editData(<?= json_encode($row) ?>)'>Update</button>

                    <?php if ($row['status'] == 'available') { ?>
                        <button class="btn btn-success btn-sm" onclick='sellData(<?= json_encode($row) ?>)'>Sell</button>
                    <?php } else { ?>
                        <button class="btn btn-primary btn-sm" onclick='editSale(<?= json_encode($row) ?>)'>Edit Sale</button>
                        <a href="?cancel_sale=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Cancel this sale and return mobile to available?')">
                            Cancel
                        </a>
                    <?php } ?>

                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm"
                       onclick="return confirm('Delete this mobile record completely?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add Mobile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <h6 class="mb-2">Owner Information</h6>

                    <label class="label">Owner Photo</label>
                    <input type="file" name="owner_photo" class="form-control my-2" required>

                    <label class="label">Owner Full Name</label>
                    <input type="text" name="fullname" class="form-control my-2" placeholder="Owner Full Name" required>

                    <label class="label">Gender</label>
                    <select name="gender" class="form-control my-2" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>

                    <label class="label">Owner Phone</label>
                    <input type="text" name="phone" class="form-control my-2" placeholder="Owner Phone" required>

                    <label class="label">Owner Address / Location</label>
                    <textarea name="owner_address" class="form-control my-2" placeholder="Owner Address / Location"></textarea>

                    <label class="label">Price Given to Owner (Buy Price)</label>
                    <input type="number" name="buy_price" class="form-control my-2" placeholder="Price Given to Owner (Buy Price)" required>

                    <label class="label">Date Received From Owner</label>
                    <input type="date" name="date_received" class="form-control my-2">

                    <hr>

                    <h6 class="mb-2">Mobile Information</h6>

                    <label class="label">Front Side Photo</label>
                    <input type="file" name="front_image" class="form-control my-2" required>

                    <label class="label">Back Side Photo</label>
                    <input type="file" name="back_image" class="form-control my-2" required>

                    <label class="label">Mobile Name / Model</label>
                    <input type="text" name="mobile_name" class="form-control my-2" placeholder="Mobile Name / Model" required>

                    <label class="label">Description / Condition</label>
                    <textarea name="description" class="form-control my-2" placeholder="Description / Condition"></textarea>

                    <label class="label">Registered By</label>
                    <select name="registered_by" class="form-control my-2" required>
                        <option value="">Select User</option>
                        <?php
                        $users = $conn->query("SELECT username FROM users");
                        while ($u = $users->fetch_assoc()) {
                            echo "<option>" . htmlspecialchars($u['username']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" name="save">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- UPDATE MOBILE MODAL -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Update Mobile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="eid">

                    <h6 class="mb-2">Owner Information</h6>

                    <label class="label">Owner Full Name</label>
                    <input type="text" name="fullname" id="efullname" class="form-control my-2" placeholder="Owner Full Name" required>

                    <label class="label">Gender</label>
                    <select name="gender" id="egender" class="form-control my-2" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>

                    <label class="label">Owner Phone</label>
                    <input type="text" name="phone" id="ephone" class="form-control my-2" placeholder="Owner Phone" required>

                    <label class="label">Owner Address / Location</label>
                    <textarea name="owner_address" id="eowner_address" class="form-control my-2" placeholder="Owner Address / Location"></textarea>

                    <label class="label">Price Given to Owner (Buy Price)</label>
                    <input type="number" name="buy_price" id="ebuy_price" class="form-control my-2" placeholder="Price Given to Owner (Buy Price)" required>

                    <label class="label">Date Received From Owner</label>
                    <input type="date" name="date_received" id="edate_received" class="form-control my-2">

                    <hr>

                    <h6 class="mb-2">Mobile Information</h6>

                    <label class="label">Mobile Name / Model</label>
                    <input type="text" name="mobile_name" id="emobile_name" class="form-control my-2" placeholder="Mobile Name / Model" required>

                    <label class="label">Description / Condition</label>
                    <textarea name="description" id="edescription" class="form-control my-2" placeholder="Description / Condition"></textarea>

                    <label class="label">Registered By</label>
                    <select name="registered_by" id="eregistered_by" class="form-control my-2" required>
                        <?php
                        $users = $conn->query("SELECT username FROM users");
                        while ($u = $users->fetch_assoc()) {
                            echo "<option>" . htmlspecialchars($u['username']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning" name="update">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SELL MODAL -->
<div class="modal fade" id="sellModal">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Sell Mobile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="mobile_id" id="smobile_id">

                    <label class="label">Buyer Name</label>
                    <input type="text" name="buyer_name" class="form-control my-2" placeholder="Buyer Name" required>

                    <label class="label">Buyer Gender</label>
                    <select name="buyer_gender" class="form-control my-2">
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>

                    <label class="label">Buyer Phone</label>
                    <input type="text" name="buyer_phone" class="form-control my-2" placeholder="Buyer Phone">

                    <label class="label">Buyer Address / Location</label>
                    <textarea name="buyer_address" class="form-control my-2" placeholder="Buyer Address / Location"></textarea>

                    <label class="label">Amount Paid</label>
                    <input type="number" name="amount_paid" class="form-control my-2" placeholder="Amount Paid" required>

                    <label class="label">Payment Method</label>
                    <select name="payment_method" class="form-control my-2">
                        <option>Cash</option>
                        <option>Zaad</option>
                        <option>Edahab</option>
                    </select>

                    <label class="label">Date Sold</label>
                    <input type="date" name="date_sold" class="form-control my-2" required>

                    <label class="label">Testing Until</label>
                    <input type="date" name="testing_until" class="form-control my-2">

                    <label class="label">Sold By</label>
                    <select name="sold_by" class="form-control my-2">
                        <option value="">Select User</option>
                        <?php
                        $users = $conn->query("SELECT username FROM users");
                        while ($u = $users->fetch_assoc()) {
                            echo "<option>" . htmlspecialchars($u['username']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" name="sell">Confirm Sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT SALE MODAL -->
<div class="modal fade" id="editSaleModal">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Sale</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="mobile_id" id="es_mobile_id">

                    <label class="label">Buyer Name</label>
                    <input type="text" name="buyer_name" id="es_name" class="form-control my-2" required>

                    <label class="label">Buyer Gender</label>
                    <select name="buyer_gender" id="es_gender" class="form-control my-2">
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>

                    <label class="label">Buyer Phone</label>
                    <input type="text" name="buyer_phone" id="es_phone" class="form-control my-2">

                    <label class="label">Buyer Address / Location</label>
                    <textarea name="buyer_address" id="es_address" class="form-control my-2"></textarea>

                    <label class="label">Amount Paid</label>
                    <input type="number" name="amount_paid" id="es_amount" class="form-control my-2" required>

                    <label class="label">Payment Method</label>
                    <select name="payment_method" id="es_payment_method" class="form-control my-2">
                        <option>Cash</option>
                        <option>Zaad</option>
                        <option>EVC</option>
                        <option>Edahab</option>
                    </select>

                    <label class="label">Date Sold</label>
                    <input type="date" name="date_sold" id="es_date_sold" class="form-control my-2" required>

                    <label class="label">Testing Until</label>
                    <input type="date" name="testing_until" id="es_testing_until" class="form-control my-2">

                    <label class="label">Sold By</label>
                    <select name="sold_by" id="es_sold_by" class="form-control my-2">
                        <option value="">Select User</option>
                        <?php
                        $users = $conn->query("SELECT username FROM users");
                        while ($u = $users->fetch_assoc()) {
                            echo "<option>" . htmlspecialchars($u['username']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" name="update_sale">Update Sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content card-view">
            <div id="viewData"></div>
            <button class="btn btn-light mt-3" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    $('#myTable').DataTable();
});

function sellData(data) {
    document.getElementById("smobile_id").value = data.id;
    new bootstrap.Modal(document.getElementById('sellModal')).show();
}

function editData(data) {
    document.getElementById("eid").value = data.id;
    document.getElementById("efullname").value = data.fullname || '';
    document.getElementById("egender").value = data.gender || '';
    document.getElementById("ephone").value = data.phone || '';
    document.getElementById("eowner_address").value = data.owner_address || '';
    document.getElementById("ebuy_price").value = data.buy_price || '';
    document.getElementById("edate_received").value = data.date_received || '';
    document.getElementById("emobile_name").value = data.mobile_name || '';
    document.getElementById("edescription").value = data.description || '';
    document.getElementById("eregistered_by").value = data.registered_by || '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function editSale(data) {
    document.getElementById("es_mobile_id").value = data.id;
    document.getElementById("es_name").value = data.buyer_name || '';
    document.getElementById("es_gender").value = data.buyer_gender || '';
    document.getElementById("es_phone").value = data.buyer_phone || '';
    document.getElementById("es_address").value = data.buyer_address || '';
    document.getElementById("es_amount").value = data.amount_paid || '';
    document.getElementById("es_payment_method").value = data.payment_method || 'Cash';
    document.getElementById("es_date_sold").value = data.date_sold || '';
    document.getElementById("es_testing_until").value = data.testing_until || '';
    document.getElementById("es_sold_by").value = data.sold_by || '';
    new bootstrap.Modal(document.getElementById('editSaleModal')).show();
}

function viewData(data) {
    let today = new Date().toISOString().split('T')[0];
    let saleStatus = data.sale_status || '';

    if (data.testing_until && data.testing_until < today) {
        saleStatus = 'completed';
    }

    let statusBadge = '';
    if (data.status === 'available') {
        statusBadge = `<span class="badge bg-secondary">Available</span>`;
    } else if (saleStatus === 'testing') {
        statusBadge = `<span class="badge bg-warning text-dark">Testing</span>`;
    } else if (saleStatus === 'completed') {
        statusBadge = `<span class="badge bg-info text-dark">Completed</span>`;
    } else {
        statusBadge = `<span class="badge bg-success">Sold</span>`;
    }

    let saleSection = '';

    if (data.buyer_name) {
        saleSection = `
            <hr>
            <h5>🧾 SALE INFORMATION</h5>

            <span class="label">Buyer Name</span><br>
            <b>${data.buyer_name}</b><br>

            <span class="label">Buyer Gender</span><br>
            ${data.buyer_gender || 'N/A'}<br>

            <span class="label">Buyer Phone</span><br>
            ${data.buyer_phone || 'N/A'}<br>

            <span class="label">Buyer Address / Location</span><br>
            ${data.buyer_address || 'N/A'}<br>

            <span class="label">Amount Paid</span><br>
            ${data.amount_paid || '0'}<br>

            <span class="label">Payment Method</span><br>
            ${data.payment_method || 'N/A'}<br>

            <span class="label">Date Sold</span><br>
            ${data.date_sold || 'N/A'}<br>

            <span class="label">Testing Until</span><br>
            ${data.testing_until || 'N/A'}<br>

            <span class="label">Sold By</span><br>
            ${data.sold_by || 'N/A'}<br>

            <span class="label">Sale Status</span><br>
            ${statusBadge}<br>
        `;
    }

    document.getElementById("viewData").innerHTML = `
        <h4>👤 OWNER INFORMATION</h4>
        <img src="${data.owner_photo || ''}" alt="Owner Photo" class="thumb"><br>

        <span class="label">Full Name</span><br>
        <b>${data.fullname || ''}</b><br>

        <span class="label">Gender</span><br>
        ${data.gender || 'N/A'}<br>

        <span class="label">Phone</span><br>
        ${data.phone || 'N/A'}<br>

        <span class="label">Address / Location</span><br>
        ${data.owner_address || 'N/A'}<br>

        <span class="label">Buy Price (Given to Owner)</span><br>
        ${data.buy_price || '0'}<br>

        <span class="label">Date Received From Owner</span><br>
        ${data.date_received || 'N/A'}<br>

        <hr>

        <h4>📱 MOBILE INFORMATION</h4>
        <div>
            <img src="${data.front_image || ''}" alt="Front Image" class="thumb">
            <img src="${data.back_image || ''}" alt="Back Image" class="thumb">
        </div>

        <span class="label">Mobile Name / Model</span><br>
        <b>${data.mobile_name || ''}</b><br>

        <span class="label">Description</span><br>
        ${data.description || 'N/A'}<br>

        <span class="label">Registered By</span><br>
        ${data.registered_by || 'N/A'}<br>

        <span class="label">Current Status</span><br>
        ${data.status || 'N/A'}<br>

        ${saleSection}
    `;

    new bootstrap.Modal(document.getElementById('viewModal')).show();
}
</script>

</body>
</html>