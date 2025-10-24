<?php
$host = "sql301.infinityfree.com";
$user = "if0_40243381"; 
$password = "mayur2025"; 
$database = "if0_40243381_nursery";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
