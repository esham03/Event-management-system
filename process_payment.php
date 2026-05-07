<?php
require 'db.php';

$id = $_GET['id'] ?? 0;

if(!$id){
    echo "Invalid payment";
    exit;
}

// ✅ Mark booking as Paid
$stmt = $conn->prepare("UPDATE bookings SET status='Paid' WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

// Fetch booking info to send payment confirmation email
$res = $conn->query("SELECT name, email, booking_id FROM bookings WHERE id=$id");
if($res && $res->num_rows > 0) {
    $booking = $res->fetch_assoc();
    require_once 'send_mail.php';
    $name = $booking['name'];
    $email = $booking['email'];
    $b_id = $booking['booking_id'];
    
    $userMsg = "<h2>Payment Successful 🎉</h2>
                <p>Hi $name,</p>
                <p>We have successfully received your payment for Booking ID: <b>$b_id</b>.</p>
                <p>Thank you for choosing EventHub!</p>";
                
    sendMail($email, "Payment Successful - EventHub", $userMsg);
}

// Redirect success
echo "<script>alert('Payment Successful'); window.location='index.html';</script>";
?>
