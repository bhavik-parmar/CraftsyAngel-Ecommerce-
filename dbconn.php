<?php
$mysqli = new mysqli("localhost", "bhavikkitret_craftsy_angel", "Angel1234@#$", "bhavikkitret_craftsy_angel");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
