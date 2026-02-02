<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$faculty_id = $_SESSION['user_id'];
$lesson_id = (int)$_GET['lesson_id'];

// Get lesson + course + check ownership
$sql = "
SELECT l.*, c.faculty_id
FROM lessons l
JOIN courses c ON l.course_id = c.id
WHERE l.id=$lesson_id
";
$lesson = $conn->query($sql)->fetch_assoc();

if (!$lesson || $lesson['faculty_id'] != $faculty_id) die("Unauthorized");

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $video_url = $_POST['video_url'];

    $stmt = $conn->prepare("UPDATE lessons SET title=?, content=?, video_url=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $content, $video_url, $lesson_id);
    $stmt->execute();

    echo "Lesson updated";
    $lesson['title'] = $title;
    $lesson['content'] = $content;
    $lesson['video_url'] = $video_url;
}
?>

<h2>Edit Lesson</h2>

<form method="POST">
    <input name="title" value="<?= htmlspecialchars($lesson['title']) ?>" required><br><br>
    <textarea name="content"><?= htmlspecialchars($lesson['content']) ?></textarea><br><br>
    <input name="video_url" value="<?= htmlspecialchars($lesson['video_url']) ?>"><br><br>
    <button name="update">Update Lesson</button>
</form>

<br>
<a href="my_courses.php">Back</a>
