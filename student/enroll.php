<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'student') die("Access Denied");

$student_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'];

$stmt = $conn->prepare(
    "INSERT IGNORE INTO enrollments (student_id, course_id) VALUES (?,?)"
);
$stmt->bind_param("ii", $student_id, $course_id);
$stmt->execute();

header("Location: courses.php");
