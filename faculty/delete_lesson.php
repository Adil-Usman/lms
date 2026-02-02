<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$faculty_id = $_SESSION['user_id'];
$lesson_id = (int)$_GET['lesson_id'];

// Check lesson ownership via course
$sql = "
SELECT l.id FROM lessons l
JOIN courses c ON l.course_id = c.id
WHERE l.id=$lesson_id AND c.faculty_id=$faculty_id
";
$check = $conn->query($sql);

if ($check->num_rows == 0) die("Unauthorized");

$conn->query("DELETE FROM lessons WHERE id=$lesson_id");

header("Location: my_courses.php");
exit;
