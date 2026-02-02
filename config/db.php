<?php
$conn = new mysqli("localhost", "root", "", "lms_system");
if ($conn->connect_error) {
    die("DB Connection Failed");
}
?>
