<?php
include "../include/conn.php";
include "../include/adminheader.php";

/* DELETE */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM mobiles WHERE id=$id");
}

/* INSERT */
if (isset($_POST['save'])) {

    $uploadDir = "uploads/";
    if (!file_exists($uploadDir)) mkdir($uploadDir,0777,true);

    $image = time()."_".$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$image);

    $conn->query("INSERT INTO mobiles
    (image,mobile_name,brand,price,status,description)
    VALUES
    ('$uploadDir$image','{$_POST['mobile_name']}','{$_POST['brand']}',
    '{$_POST['price']}','{$_POST['status']}','{$_POST['description']}')
    ");
}

/* DATA */
$result = $conn->query("SELECT * FROM mobiles ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Mobile Page</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">

<style>
body{background:#0b0f19;color:white}
.card-box{background:#111827;padding:20px;border-radius:10px}
img{border-radius:8px}
</style>
</head>

<body class="p-4">

<div class="container">

<h2>📱 Mobile Management</h2>

<!-- ADD BUTTON -->
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
➕ Add Mobile
</button>

<table id="myTable" class="table table-dark table-striped">

<thead>
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Brand</th>
<th>Price</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>
<td><?= $row['id'] ?></td>

<td><img src="<?= $row['image'] ?>" width="50"></td>
<td><?= $row['mobile_name'] ?></td>
<td><?= $row['brand'] ?></td>
<td>$<?= $row['price'] ?></td>
<td><?= $row['status'] ?></td>

<td>

<button class="btn btn-info btn-sm"
onclick='viewData(<?= json_encode($row) ?>)'>View</button>

<button class="btn btn-warning btn-sm"
onclick='editData(<?= json_encode($row) ?>)'>Update</button>

<a href="?delete=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this mobile?')">
Delete</a>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">

<form method="POST" enctype="multipart/form-data">

<div class="modal-header">
<h5>Add Mobile</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="file" name="image" class="form-control my-2" required>

<input type="text" name="mobile_name" class="form-control my-2" placeholder="Mobile Name">

<input type="text" name="brand" class="form-control my-2" placeholder="Brand">

<input type="number" name="price" class="form-control my-2" placeholder="Price">

<select name="status" class="form-control my-2">
<option>Available</option>
<option>Sold</option>
</select>

<textarea name="description" class="form-control my-2" placeholder="Description"></textarea>

</div>

<div class="modal-footer">
<button class="btn btn-success" name="save">Save</button>
</div>

</form>

</div>
</div>
</div>

<!-- ================= VIEW MODAL ================= -->
<div class="modal fade" id="viewModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white p-3">

<div id="viewData"></div>

</div>
</div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
$('#myTable').DataTable();
});

/* VIEW */
function viewData(data){

document.getElementById("viewData").innerHTML =
"<img src='"+data.image+"' width='100%'><br><br>"+
"<b>Name:</b> "+data.mobile_name+"<br>"+
"<b>Brand:</b> "+data.brand+"<br>"+
"<b>Price:</b> $"+data.price+"<br>"+
"<b>Status:</b> "+data.status+"<br>"+
"<b>Description:</b> "+data.description;

new bootstrap.Modal(document.getElementById('viewModal')).show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>