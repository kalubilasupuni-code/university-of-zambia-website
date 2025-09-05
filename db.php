<?php
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = "";     // default is empty
$dbname = "university_db"; // use the database name from Lab 2

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>