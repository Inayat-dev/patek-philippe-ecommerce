<?php
$host = "localhost"; 
$username = "root";
$password = "";
$database = "patek_philippe";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$subject = $conn->real_escape_string($_POST['subject']);
$message = $conn->real_escape_string($_POST['message']);

$sql = "INSERT INTO contact (name, email, subject, message) 
        VALUES ('$name', '$email', '$subject', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<script> window.location.href='contact.php?res=1'</script>";
} else {
    echo "<script> window.location.href='contact.php?res=2'</script>";
}

$conn->close();
?>
