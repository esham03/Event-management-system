<?php
require 'db.php';

// ================= GET DATA =================
$name  = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$event = $_POST['event'] ?? '';
$qty   = $_POST['qty'] ?? 0;
$total = $_POST['total'] ?? 0;

if(!$name || !$email || !$phone){
    die("Invalid Input");
}

// ================= BOOKING ID =================
$booking_id = "EVT" . time();

// ================= INSERT INTO DB =================
$sql = "INSERT INTO bookings (booking_id, name, email, phone, event, qty, total)
        VALUES ('$booking_id','$name','$email','$phone','$event','$qty','$total')";

if(!mysqli_query($conn, $sql)){
    die("DB Error");
}

// ================= EMAIL FUNCTION =================
require_once 'send_mail.php';

// ================= EMAILS =================

// User mail
$userMsg = "
<div style='border:2px dashed #000; padding:20px; text-align:center;'>
    <h2>🎟 Event Ticket - EventHub</h2>
    <hr>
    <p><b>Booking ID:</b> $booking_id</p>
    <p><b>Name:</b> $name</p>
    <p><b>Event:</b> $event</p>
    <p><b>Tickets:</b> $qty</p>
    <p><b>Total:</b> ₹$total</p>
    <br>
    <p><i>Please show this email at the entry.</i></p>
</div>
";

sendMail($email, "Your Ticket - EventHub", $userMsg);

// Admin mail
$adminMsg = "
<h2>New Booking</h2>
<p>$name booked $event</p>
<p>Booking ID: $booking_id</p>
";

sendMail("eshamchari030503@gmail.com", "New Booking", $adminMsg);


// ================= SUCCESS PAGE =================
echo "
<h2>Booking Successful 🎉</h2>
<p>Your Booking ID: <b>$booking_id</b></p>

<a href='download.php?booking_id=$booking_id' class='btn-download'>
    Download Ticket 🎟
</a>
";
?>