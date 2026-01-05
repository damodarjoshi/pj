<?php
$to = "someone@example.com";
$subject = "Test Email from Localhost";
$body = "This is a test email sent from a PHP script running on localhost.";
$body = wordwrap($body, 70);

$headers = "from:test@example.com\r\n";

if(mail($to, $subject, $body, $headers)){
    echo "Email successfully sent to $to...";
} else {
    echo "Email sending failed on the server.";
}
?>