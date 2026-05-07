<?php
require 'db.php';

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT status FROM bookings WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$res = $stmt->get_result();
$row = $res->fetch_assoc();

echo $row['status'];
?>
