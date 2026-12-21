<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "gcet_admission_db";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

echo "PHP Connected Successfully with MySQL!";

?>

