<?php
// $db = mysqli_connect("localhost", "bhavikkitret_craftsy_angel", "Angel1234@#$", "bhavikkitret_craftsy_angel");
$db = mysqli_connect("localhost", "bhavikkitret_craftsy_angel", "Angel1234@#$", "bhavikkitret_craftsy_angel");

if (!$db) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit;
}


$pimgpath='../images/products/';
?>