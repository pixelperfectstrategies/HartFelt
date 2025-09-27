<?php
include '../initialize.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs to avoid XSS or injection
    $fullName = $_POST['fullName'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $position = $_POST['position'] ?? '';
    $availability = $_POST['availability'] ?? '';
    $coverLetter = $_POST['coverLetter'] ?? '';
    $resume = $_FILES['resume'] ?? null;

    // Validate required fields
    if (empty($fullName) || empty($email) || empty($phone) || empty($position) || empty($availability) || !$resume) {
        echo "error: Missing required fields.";
        http_response_code(400);
        exit;
    }

    // Validate the uploaded file
    if ($resume['error'] !== UPLOAD_ERR_OK) {
        echo "error: Failed to upload resume.";
        http_response_code(400);
        exit;
    }

    // Validate file type and size
    $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!in_array($resume['type'], $allowedTypes)) {
        echo "error: Invalid file type. Only PDF and Word documents are allowed.";
        http_response_code(400);
        exit;
    }

    // Prepare email content
    $mailContent = "
        <h2>New Job Application</h2>
        <p><strong>Full Name:</strong> {$fullName}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> {$phone}</p>
        <p><strong>Position Applying For:</strong> {$position}</p>
        <p><strong>Availability:</strong> {$availability}</p>
        <p><strong>Cover Letter:</strong><br>{$coverLetter}</p>
    ";

    // Load Composer's autoloader for PHPMailer
    require 'PHPMAILER/Exception.php';
    require 'PHPMAILER/PHPMailer.php';
    require 'PHPMAILER/SMTP.php';

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = MAIL_PORT;

        // Recipients
        $mail->setFrom(MAIL_USERNAME, 'Career Application');
        $mail->addAddress(MAIL_USERNAME, APP_NAME);

        // Attach Resume
        $mail->addAttachment($resume['tmp_name'], $resume['name']);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Job Application from {$fullName}";
        $mail->Body = $mailContent;

        // Send the email
        if ($mail->send()) {
            echo "success";
        } else {
            echo "error: Unable to send email.";
        }
    } catch (Exception $e) {
        echo "error: {$mail->ErrorInfo}";
        http_response_code(500);
    }
}
?>
