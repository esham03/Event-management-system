<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    require_once __DIR__ . '/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/PHPMailer/src/SMTP.php';
}

function sendMail($to, $subject, $body, $attachment = null){

  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'eshamchari030503@gmail.com';
    $mail->Password = 'rmazdolpbfclwegn';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('eshamchari030503@gmail.com', 'EventHub');
    $mail->addAddress($to);

    if($attachment && file_exists($attachment)){
        $mail->addAttachment($attachment);
    }

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;

    // $mail->SMTPDebug = 2; // REMOVE after testing

    $mail->send();
    return true;

  } catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
    return false;
  }
}
?>
