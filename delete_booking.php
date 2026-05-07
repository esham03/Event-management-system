<?php
session_start();
if (!isset($_SESSION['admin'])) {
  exit("unauthorized");
}
require 'db.php';

if(isset($_POST['id'])){
  $id = intval($_POST['id']);

  $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
  $stmt->bind_param("i", $id);

  if($stmt->execute()){
    echo "success";
  } else {
    echo "error";
  }
}
?>