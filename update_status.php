<?php
session_start();
if (!isset($_SESSION['admin'])) {
  exit("unauthorized");
}

require 'db.php';

if(isset($_POST['id']) && isset($_POST['status'])){

    $id = intval($_POST['id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");

    if(!$stmt){
        echo "prepare_error";
        exit();
    }

    $stmt->bind_param("si", $status, $id);

    if($stmt->execute()){
        if ($status === 'Approved') {
            $res = $conn->query("SELECT * FROM bookings WHERE id=$id");
            if ($res && $res->num_rows > 0) {
                $b = $res->fetch_assoc();
                
                $booking_id = $b['booking_id'];
                if(empty($booking_id)) {
                    $booking_id = "EVT" . time() . $id;
                    $conn->query("UPDATE bookings SET booking_id='$booking_id' WHERE id=$id");
                }
                
                require_once 'send_mail.php';
                $userMsg = "
                <div style='border:2px dashed #000; padding:20px; text-align:center;'>
                    <h2>🎟 Event Ticket - EventHub</h2>
                    <hr>
                    <p><b>Booking ID:</b> $booking_id</p>
                    <p><b>Name:</b> {$b['name']}</p>
                    <p><b>Event:</b> {$b['event']}</p>
                    <p><b>Tickets:</b> {$b['qty']}</p>
                    <p><b>Total:</b> ₹{$b['total']}</p>
                    <br>
                    <p><i>Please show this email at the entry.</i></p>
                </div>
                ";
                
                sendMail($b['email'], "Your Ticket - EventHub", $userMsg);
            }
        }
        
        echo "success";
    } else {
        echo "execute_error";
    }

    $stmt->close();

} else {
    echo "invalid_data";
}
?>
