<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();

    $mail->Host = 'smtp.gmail.com';

    $mail->SMTPAuth = true;

    $mail->Username = 'rajkashyap2025@gmail.com';

    // Put your Gmail App Password here
    $mail->Password = 'yags dqgn ovtc afbu';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    $mail->Port = 587;


    // Sender
    $mail->setFrom(
        'rajkashyap2025@gmail.com',
        'Bajaj Holographics'
    );


    // Receiver
    $mail->addAddress(
        'anuraganand170@gmail.com'
    );


    // Email
    $mail->isHTML(true);

    $mail->Subject = 'Test Email - Bajaj Holographics';

    $mail->Body = '
        <div style="font-family:Arial,sans-serif;">
            <h2>Test Email Successful</h2>

            <p>
                This is a test email from the
                Bajaj Holographics PHP website.
            </p>

            <p>
                PHPMailer + Gmail SMTP is working correctly.
            </p>
        </div>
    ';


    // Send
    $mail->send();

    echo '<h2 style="color:green;">
            Email sent successfully!
          </h2>';

    echo '<p>
            Check: rajkashyap2025@gmail.com
          </p>';


} catch (Exception $e) {

    echo '<h2 style="color:red;">
            Email sending failed
          </h2>';

    echo '<pre>';
    echo htmlspecialchars($mail->ErrorInfo);
    echo '</pre>';

}
?>