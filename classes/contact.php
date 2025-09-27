<?php

include '../initialize.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs to avoid XSS or injection
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);

    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        echo "error";
        exit;
    }

    // Load Composer's autoloader
    require 'PHPMAILER/Exception.php';
    require 'PHPMAILER/PHPMailer.php';
    require 'PHPMAILER/SMTP.php';

    $mailContent = "
        <h2>New Job Application</h2>
        <p><strong>Full Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> {$phone}</p>
        <p><strong>Massage:</strong> {$message}</p>
    ";

    // Create an instance of PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;  // SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;  // SMTP username
        $mail->Password = MAIL_PASSWORD;  // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = MAIL_PORT;

        // Recipients
        $mail->setFrom(MAIL_USERNAME, 'Contact Form');
        $mail->addAddress(MAIL_USERNAME, APP_NAME);  // Add a recipient
        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = 'Contact Us Form Pixel Perfect Strategies';
        $mail->Body = $mailContent;

        // Send email
        if ($mail->send()) {
            echo "success";  // Response to the AJAX call on success
        } else {
            echo "error";  // Response to the AJAX call on failure
        }
    } catch (Exception $e) {
        // If PHPMailer fails
        echo "error";  // Response to the AJAX call on PHPMailer failure
    }
}
?>
