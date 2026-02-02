<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'admin') die("Access Denied");

// Get all courses
$courses = $conn->query("SELECT id, title FROM courses ORDER BY title ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Progress Analytics</title>
</head>
<body>
<h1>Student Progress Per Course</h1>

<?php while ($course = $courses->fetch_assoc()) { 
    $course_id = $course['id'];

    // Total lessons in this course
    $total_lessons = $conn->query("
        SELECT COUNT(*) AS total FROM lessons WHERE course_id=$course_id
    ")->fetch_assoc()['total'];

    // Skip courses with no lessons
    if ($total_lessons == 0) continue;

    echo "<h3>Course: " . htmlspecialchars($course['title']) . " (Total Lessons: $total_lessons)</h3>";

    // Get enrolled students
    $students = $conn->query("
        SELECT u.id AS student_id, u.name AS student_name
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        WHERE e.course_id = $course_id
    ");

    if ($students->num_rows == 0) {
        echo "<p>No students enrolled.</p>";
        continue;
    }
?>

<table border="1" cellpadding="8">
<tr>
    <th>Student</th>
    <th>Lessons Completed</th>
    <th>Completion %</th>
</tr>

<?php while ($student = $students->fetch_assoc()) { 
    $student_id = $student['student_id'];

    // Count completed lessons for this student in this course
    $completed = $conn->query("
        SELECT COUNT(p.id) AS completed
        FROM progress p
        JOIN lessons l ON p.lesson_id = l.id
        WHERE p.student_id = $student_id AND l.course_id = $course_id
    ")->fetch_assoc()['completed'];

    $percent = round(($completed / $total_lessons) * 100);
?>
<tr>
    <td><?= htmlspecialchars($student['student_name']) ?></td>
    <td><?= $completed ?> / <?= $total_lessons ?></td>
    <td><?= $percent ?>%</td>
</tr>
<?php } ?>
</table>
<br>
<?php } ?>

<a href="dashboard.php">Back to Admin Dashboard</a>
</body>
</html>
