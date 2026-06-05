<?php
$host = "birthday-db.cwjw4wqqwm9z.us-east-1.rds.amazonaws.com";
$user = "admin";
$pass = "GroupCC2026";
$db = "birthday_app";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM birthdays ORDER BY birthday DESC");

echo "<h1>🎂 Saved Birthdays - Group CC</h1>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Name</th><th>Birthday</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['birthday'] . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "<br><a href='index.html'>Add another birthday</a>";

$conn->close();
?>