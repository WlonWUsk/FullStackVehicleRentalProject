<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "vehicle_renting_system_UP";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
