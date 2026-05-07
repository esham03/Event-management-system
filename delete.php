<?php
require 'db.php';

$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
  echo "success";
} else {
  echo "error";
}
?>