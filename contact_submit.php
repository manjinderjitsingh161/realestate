<?php
require 'db.php';

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_messages (full_name, email, message)
VALUES ('$full_name', '$email', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Message Sent Successfully!'); window.location.href='index.html';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
