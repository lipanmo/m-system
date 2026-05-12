<?php
session_start();
include "./include/conn.php";

$error = "";

/* If already logged in redirect */
if (isset($_SESSION['user'])) {
    header("Location: Admin/adminDashboard.php");
    exit();
}

/* LOGIN LOGIC */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {

        $user = $result->fetch_assoc();

        /* PASSWORD VERIFY (HASHED) */
        if (password_verify($password, $user['password'])) {

            // SESSION SECURITY
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            /* REDIRECT ADMIN */
            if ($user['role'] === 'Admin') {
                header("Location: Admin/adminDashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();

        } else {
            $error = "❌ Incorrect password";
        }

    } else {
        $error = "❌ User not found";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BI TECH Login</title>

<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #0f172a, #1e293b);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.login-container {
  background: #111827;
  padding: 35px;
  border-radius: 14px;
  width: 340px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.4);
  color: white;
}

h2 {
  text-align: center;
  margin-bottom: 20px;
  font-weight: 600;
}

input {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border-radius: 8px;
  border: 1px solid #374151;
  background: #0b1220;
  color: white;
  outline: none;
}

input:focus {
  border-color: #3b82f6;
}

button {
  width: 100%;
  padding: 12px;
  background: #3b82f6;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
}

button:hover {
  background: #2563eb;
}

.error {
  color: #f87171;
  text-align: center;
  margin-top: 12px;
  font-size: 14px;
}
</style>
</head>

<body>

<div class="login-container">

  <h2>⚡ BI TECH LOGIN</h2>

  <form method="POST">
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit">Login</button>
  </form>

  <?php if (!empty($error)) { ?>
    <div class="error"><?php echo $error; ?></div>
  <?php } ?>

</div>

</body>
</html>