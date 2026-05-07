<?php
require 'db.php';
require 'send_mail.php';

$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$phone   = $_POST['phone'] ?? '';
$event   = $_POST['event'] ?? '';
$message = $_POST['message'] ?? '';

if (!$name || !$email || !$phone || !$event) {
  echo "<script>alert('Invalid input'); window.history.back();</script>";
  exit;
}

$stmt = $conn->prepare("INSERT INTO enquiries (name,email,phone,event,message) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $name, $email, $phone, $event, $message);

if ($stmt->execute()) {

  $userMsg = "<h2>Thank You</h2><p>We received your enquiry.</p>";
  sendMail($email, "Enquiry Received", $userMsg);

  $adminMsg = "<h2>New Enquiry</h2><p>$name - $event</p>";
  sendMail("eventhub@gmail.com", "New Enquiry", $adminMsg);

  echo "<script>alert('Enquiry sent successfully!'); window.location.href='contact.html';</script>";

} else {
  echo "<script>alert('Error saving enquiry'); window.history.back();</script>";
}
?>
