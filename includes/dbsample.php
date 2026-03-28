<?php
$host = "localhost";
$user = "YOUR_DB_USERNAME";
$pass = "YOUR_DB_PASSWORD";
$dbname   = "YOUR_DB_NAME";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
