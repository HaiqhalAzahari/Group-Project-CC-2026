<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$name = $_POST['name'];
$birthday = $_POST['birthday'];

$host = "birthday-db.cwjw4wqqwm9z.us-east-1.rds.amazonaws.com";
$user = "admin";
$pass = "GroupCC2026";
$db = "birthday_app";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO birthdays (name, birthday) VALUES ('$name', '$birthday')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Birthday saved for $name on $birthday!</h2>";
    echo "<img src='https://groupcc-birthday-2026.s3.us-east-1.amazonaws.com/birthday+cake.jpg' width='300'><br>";
    echo "<a href='index.html'>Add another birthday</a>";
} else {
    echo "SQL Error: " . $conn->error;
}

$conn->close();
?>