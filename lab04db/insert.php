<?php
include 'db.php';

$name = $_POST['name'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$gender = $_POST['gender'];

if ($password !== $confirm_password) {
    die("Passwords do not match.");
}

$sql = "INSERT INTO users (name, username, email, password, gender)
        VALUES ('$name', '$username', '$email', '$password', '$gender')";

if ($conn->query($sql) === TRUE) {
    echo "Registration successful.";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
