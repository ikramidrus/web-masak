<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "masaku";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database error!");
}

?>