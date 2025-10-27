<?php
$servername = "localhost:3308";  // include port number
$username = "root";              // default for WAMP
$password = "";                  // default empty
$dbname = "crime_db";            // must exist in phpMyAdmin

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
