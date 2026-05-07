<?php
require 'db.php';

$id = $_GET['id'] ?? 0;

// ✅ FIX: force integer
$id = intval($id);

if($id <= 0){
    echo "invalid";
    exit;
}

$stmt = $conn->prepare("SELECT status FROM bookings WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$res = $stmt->get_result();
$row = $res->fetch_assoc();

echo $row['status'] ?? "not found";
?>
