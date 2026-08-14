<?php
$conn = new mysqli("locohost", "root", "", "Students");

if($conn->connect_error) {
    die("connection failed: " . $conn->connect_error);
}
?>