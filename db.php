<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tech_port_24RP02342";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
