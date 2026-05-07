<?php
session_start();
require 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['user'] = $user['name'];
        header("Location: index.html");
        exit();

    } else {
        echo "<script>alert('Invalid Password'); window.location='login.html';</script>";
    }

} else {
    echo "<script>alert('User Not Found'); window.location='login.html';</script>";
}
?>
