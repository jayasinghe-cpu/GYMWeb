<?php
$host = "localhost";
$user = "root";      // your mysql username
$pass = "";          // your mysql password
$dbname = "user_info";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
