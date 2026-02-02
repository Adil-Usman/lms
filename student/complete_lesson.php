<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'student') die("Access Denied");

$student_id = $_SESSION['user_id'];
$lesson_id = (int)$_GET['lesson_id'];
$course_id = (int)$_GET['course_id'];

// Insert progress
$stmt = $conn->prepare("
    INSERT IGNORE INTO progress (student_id, lesson_id)
    VALUES (?,?)
");
$stmt->bind_param("ii", $student_id, $lesson_id);
$stmt->execute();

header("Location: course_view.php?course_id=$course_id");
