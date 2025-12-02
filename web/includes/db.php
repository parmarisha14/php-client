<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "water-supply";
$port = 3306;

$conn = new mysqli($host, $user, $password, $dbname, $port);


if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}
?>
