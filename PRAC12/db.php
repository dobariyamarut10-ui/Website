<?php

$host = "localhost";
$dbname = "studenthub_db";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    error_log($conn->connect_error);
    exit("Database connection failed.");
}

$conn->set_charset("utf8mb4");

?>
