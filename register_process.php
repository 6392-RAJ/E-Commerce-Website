<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit();
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    die("Passwords do not match. <a href='register.php'>Go Back</a>");
}

if (strlen($password) < 6) {
    die("Password must be at least 6 characters.");
}

// Check if email already exists
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    die("Email already registered. <a href='login.php'>Login</a>");
}

mysqli_stmt_close($stmt);


$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn,"INSERT INTO users (name, email, password) VALUES (?, ?, ?)");

mysqli_stmt_bind_param($stmt,"sss",$name,$email,$hashed_password);

if (mysqli_stmt_execute($stmt)) {
    header("Location: login.php?registered=1");
    exit();
} else {
    echo "Registration failed.";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>