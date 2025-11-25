<?php

$conn = new mysqli("localhost", "root", "", "project_c");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$name = $_POST['nm'];
$email = $_POST['email'];
$message = $_POST['msg'];


$sql = "INSERT INTO contact_messages (name, email, msg) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    echo "Message Sent Successfully!";
    
    header("Location: thank_you.php"); 
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
