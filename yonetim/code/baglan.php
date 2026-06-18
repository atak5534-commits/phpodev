<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "sahibinden";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    print('Connection error: ' . mysqli_connect_error());
}
