<?php
include "../include/conn.php";
include "../include/adminheader.php";

/* DELETE */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
}

/* INSERT */
if (isset($_POST['save'])) {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $conn->query("INSERT INTO users (username,password,role)
    VALUES ('$username','$password','$role')");
}

/* UPDATE */
if (isset($_POST['update'])) {

    $id = $_POST['id'];

    $conn->query("UPDATE users SET
        username='{$_POST['username']}',
        role='{$_POST['role']}'
        WHERE id=$id
    ");
}

/* DATA */
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Users Page</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">

<style>
body{
    background:#0b0f19;
    color:white;
}

.card-box{
    background:#111827;
    padding:20px;
    border-radius:10px;
}
</style>

</head>

<body class="p-4">

<div class="container">

<h2>👤 Users Management</h2>

<!-- ADD BUTTON -->
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
➕ Add User
</button>

<table id="myTable" class="table table-dark table-striped">

<thead>
<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Created At</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['role'] ?></td>
<td><?= $row['created_at'] ?></td>

<td>

<button class="btn btn-warning btn-sm"
onclick='editData(<?= json_encode($row) ?>)'>Edit</button>

<a href="?delete=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this user?')">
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

<form method="POST">

<div class="modal-header">
<h5>Add User</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="text" name="username" class="form-control my-2" placeholder="Username" required>

<input type="password" name="password" class="form-control my-2" placeholder="Password" required>

<select name="role" class="form-control my-2">
<option>Admin</option>
<option>User</option>
</select>

</div>

<div class="modal-footer">
<button class="btn btn-success" name="save">Save</button>
</div>

</form>

</div>
</div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">

<form method="POST">

<div class="modal-header">
<h5>Edit User</h5>
</div>

<div class="modal-body">

<input type="hidden" name="id" id="eid">

<input type="text" name="username" id="eusername" class="form-control my-2">

<select name="role" id="erole" class="form-control my-2">
<option>Admin</option>
<option>User</option>
</select>

</div>

<div class="modal-footer">
<button class="btn btn-warning" name="update">Update</button>
</div>

</form>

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

/* EDIT */
function editData(data){

document.getElementById("eid").value = data.id;
document.getElementById("eusername").value = data.username;
document.getElementById("erole").value = data.role;

new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>