<?php
mysqli_report(MYSQLI_REPORT_OFF);
$host = "localhost";
$user = "root";
$password = "";
$bd= "space";
$req= mysqli_connect($host, $user, $password, $bd);
if (!$req) {
    die("Connection failed: " . mysqli_connect_error());
}
?>