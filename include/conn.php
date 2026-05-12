<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "bittech";

// CREATE CONNECTION
$conn = new mysqli($host, $user, $password, $database);

// CHECK CONNECTION
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// optional (for testing only)
// echo "✅ Connected successfully";

?>