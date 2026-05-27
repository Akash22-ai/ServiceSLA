<?php
include 'db/connection.php';

$provider_id = 0;
if (isset($_POST['provider_id']) && !empty($_POST['provider_id'])) {
    $provider_id = (int)$_POST['provider_id'];
} elseif (isset($_GET['provider_id']) && !empty($_GET['provider_id'])) {
    $provider_id = (int)$_GET['provider_id'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Save to database
    mysqli_query($conn, "INSERT INTO messages 
        (name, email, subject, message) 
        VALUES ('$name','$email','$subject','$message')");
}

$redirect = "contact.php?sent=1";
if ($provider_id) {
    $redirect .= "&provider_id=$provider_id";
}
header("Location: $redirect");
exit();
?>