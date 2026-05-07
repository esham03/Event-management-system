<?php
require 'db.php';
require 'send_mail.php';

// GET DATA
$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$phone   = $_POST['phone'] ?? '';
$event   = $_POST['event'] ?? '';
$message = $_POST['message'] ?? '';
$isAjax  = isset($_POST['ajax']);

// VALIDATION
if (!$name || !$email || !$phone || !$event) {
    if ($isAjax) {
        http_response_code(400);
        echo 'Invalid input';
        exit;
    } else {
        echo "<script>alert('Invalid input'); window.history.back();</script>";
        exit;
    }
}

// INSERT INTO DATABASE
$stmt = $conn->prepare("INSERT INTO enquiries (name,email,phone,event,message) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $name, $email, $phone, $event, $message);

if ($stmt->execute()) {

    // EMAIL TO USER
    $userMsg = "
    <h2>Thank You for Contacting EventHub</h2>
    <p>Hi $name,</p>
    <p>We have received your enquiry for <b>$event</b>.</p>
    <p>Our team will contact you shortly.</p>
    <br>
    <p>– EventHub Team</p>
    ";

    sendMail($email, "Enquiry Received - EventHub", $userMsg);

    // EMAIL TO ADMIN
    $adminMsg = "
    <h2>New Enquiry Received</h2>
    <p><b>Name:</b> $name</p>
    <p><b>Email:</b> $email</p>
    <p><b>Phone:</b> $phone</p>
    <p><b>Event:</b> $event</p>
    <p><b>Message:</b> $message</p>
    ";

    sendMail("eshamchari030503@gmail.com", "New Enquiry - EventHub", $adminMsg);

    // SUCCESS REDIRECT / RESPONSE
    if ($isAjax) {
        echo 'ok';
        exit;
    } else {
        echo "<script>alert('Enquiry sent successfully!'); window.location.href='contact.html';</script>";
    }

} else {
    if ($isAjax) {
        http_response_code(500);
        echo 'Error saving enquiry';
        exit;
    } else {
        echo "<script>alert('Error saving enquiry'); window.history.back();</script>";
    }
}
?>
