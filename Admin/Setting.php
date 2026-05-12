<?php
session_start();

include "../include/conn.php";
include "../include/adminheader.php";

/* CHECK LOGIN */
// if (!isset($_SESSION['user_id'])) {
//     header("Location: ../Admin/Setting.php");
//     exit();
// }

// $user_id = $_SESSION['user_id'];

$message = ""; // ✅ muhiim

/* ================= CHANGE PASSWORD ================= */
if (isset($_POST['change_password'])) {

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // get user
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        $message = "❌ User not found!";
    }
    elseif (!password_verify($old, $user['password'])) {
        $message = "❌ Old password is incorrect!";
    }
    elseif ($new != $confirm) {
        $message = "❌ Passwords do not match!";
    }
    else {
        $hash = password_hash($new, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hash, $user_id);
        $stmt->execute();

        $message = "✅ Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0b0f19;
    color:white;
}
.container-box{
    max-width:450px;
    margin:80px auto;
    background:#111827;
    padding:25px;
    border-radius:12px;
}
.form-control{
    background:#1f2937;
    border:none;
    color:white;
}
</style>
</head>

<body>

<div class="container">
<div class="container-box">

<h3 class="text-center text-primary">🔐 Change Password</h3>

<?php if(!empty($message)) { ?>
<div class="alert alert-info text-center">
    <?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<input type="password" name="old_password" class="form-control my-2" placeholder="Old Password" required>

<input type="password" name="new_password" class="form-control my-2" placeholder="New Password" required>

<input type="password" name="confirm_password" class="form-control my-2" placeholder="Confirm Password" required>

<button class="btn btn-primary w-100 mt-3" name="change_password">
Change Password
</button>

</form>

</div>
</div>

</body>
</html>