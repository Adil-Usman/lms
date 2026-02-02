<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'student') die("Access Denied");

$student_id = $_SESSION['user_id'];

$sql = "
SELECT c.*
FROM courses c
JOIN enrollments e ON c.id = e.course_id
WHERE e.student_id = $student_id
";
$result = $conn->query($sql);
?>

<h2>My Courses</h2>

<ul>
<?php while ($row = $result->fetch_assoc()) { ?>
    <li>
        <?= $row['title'] ?>
        - <a href="course_view.php?course_id=<?= $row['id'] ?>">View</a>
    </li>
<?php } ?>
</ul>

<a href="dashboard.php">Back</a>
