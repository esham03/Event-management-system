<?php
require 'db.php';

$name  = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event = $_POST['event'];
$qty   = $_POST['qty'];
$total = $_POST['total'];

$stmt = $conn->prepare("INSERT INTO bookings (name,email,phone,event,qty,total,status) VALUES (?,?,?,?,?,?, 'Pending')");
$stmt->bind_param("ssssii",$name,$email,$phone,$event,$qty,$total);

if($stmt->execute()){
    $id = $stmt->insert_id;
    
    // Send email confirming receipt of the booking request
    require_once 'send_mail.php';
    $userMsg = "
    <h2>Booking Request Received</h2>
    <p>Hi $name,</p>
    <p>We have received your booking request for <b>$event</b>.</p>
    <p>Your request is currently Pending. You will receive another email once your booking is approved and your ticket is generated.</p>
    <p>Thank you for choosing EventHub!</p>
    ";
    sendMail($email, "Booking Request Received - EventHub", $userMsg);
    
    echo $id; // ✅ RETURN ID
} else {
    echo "error";
}
?>
