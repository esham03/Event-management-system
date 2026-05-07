<?php
session_start();
require 'db.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    echo "Enter login details";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $admin = $result->fetch_assoc();

    if ($password === $admin['password']) {

        $_SESSION['admin'] = $username;

        echo "success"; // ✅ AJAX response

    } else {
        echo "Wrong password";
    }

} else {
    echo "Admin not found";
}
?>
