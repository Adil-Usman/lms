<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$faculty_id = $_SESSION['user_id'];
$course_id = (int)$_GET['course_id'];

// Ensure ownership
$check = $conn->query("SELECT id FROM courses WHERE id=$course_id AND faculty_id=$faculty_id");
if ($check->num_rows == 0) die("Unauthorized");

// Delete course (lessons + progress auto-delete via foreign keys)
$conn->query("DELETE FROM courses WHERE id=$course_id AND faculty_id=$faculty_id");

header("Location: my_courses.php");
exit;
?>