<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $to = "iklanhamza6@gmail.com"; // email dyalk
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    $body = "Nom: $name\nEmail: $email\nSujet: $subject\nMessage:\n$message\n";

    if(mail($to, $subject, $body, $headers)) {
        header("Location: index.html?success=1");
        exit;
    } else {
        header("Location: index.html?error=1");
        exit;
    }
}
?>
