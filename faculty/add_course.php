<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$success = "";

if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $faculty_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "INSERT INTO courses (faculty_id, title, description) VALUES (?,?,?)"
    );
    $stmt->bind_param("iss", $faculty_id, $title, $description);
    $stmt->execute();

    $success = "Course saved as draft successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .glass {
            width: 460px;
            padding: 30px;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(15px);
            border-radius: 18px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25);
            color: #fff;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .header p {
            margin-top: 6px;
            font-size: 13px;
            opacity: 0.9;
        }

        .alert {
            background: rgba(16,185,129,0.2);
            color: #d1fae5;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 13px;
        }

        label {
            font-size: 13px;
            margin-bottom: 6px;
            display: block;
            opacity: 0.9;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            outline: none;
            margin-bottom: 18px;
            font-size: 14px;
            background: rgba(255,255,255,0.9);
        }

        input:focus, textarea:focus {
            box-shadow: 0 0 0 3px rgba(99,102,241,0.5);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(34,197,94,0.45);
        }

        .back {
            text-align: center;
            margin-top: 18px;
        }

        .back a {
            color: #e0e7ff;
            font-size: 13px;
            text-decoration: none;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="glass">
    <div class="header">
        <h2>📘 Create New Course</h2>
        <p>Design and publish engaging learning content</p>
    </div>

    <?php if ($success): ?>
        <div class="alert"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Course Title</label>
        <input name="title" placeholder="Advanced Web Development" required>

        <label>Course Description</label>
        <textarea name="description" placeholder="What will students learn in this course?"></textarea>

        <button name="add">Save Course</button>
    </form>

    <div class="back">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
