<?php
$host = "localhost";
$user = "root";
$password = "root"; // <-- Set your real MySQL password here
$dbname = "donatex";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
