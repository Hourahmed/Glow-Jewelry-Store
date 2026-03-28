<?php
$conn = new mysqli("localhost", "root", "", "jewelry-store");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>