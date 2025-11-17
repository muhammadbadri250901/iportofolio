<?php

// Ganti dengan email kamu
$receiving_email_address = "badrihd17@gmail.com";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = htmlspecialchars($_POST["name"]);
    $email   = htmlspecialchars($_POST["email"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    $email_content  = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Subject: $subject\n";
    $email_content .= "Message:\n$message\n";

    $headers  = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Kirim Email
    if (mail($receiving_email_address, $subject, $email_content, $headers)) {
        echo "OK"; // penting! untuk validate.js
    } else {
        echo "Failed to send email.";
    }

} else {
    echo "Invalid Request";
}

?>
