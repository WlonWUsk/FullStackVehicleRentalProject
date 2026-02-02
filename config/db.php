<?php
$host = "localhost";
$user = "np03cs4s250049";
$pass = "ynLGesJfod";
$dbname = "np03cs4s250049";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
