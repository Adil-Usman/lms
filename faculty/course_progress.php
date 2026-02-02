<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$faculty_id = $_SESSION['user_id'];
$course_id = (int)$_GET['course_id'];

// Security: ensure course belongs to this faculty
$courseCheck = $conn->query("
    SELECT id, title FROM courses
    WHERE id=$course_id AND faculty_id=$faculty_id
");
if ($courseCheck->num_rows == 0) {
    die("Unauthorized access");
}
$course = $courseCheck->fetch_assoc();

// Total lessons in course
$totalLessons = $conn->query("
    SELECT COUNT(*) AS total FROM lessons WHERE course_id=$course_id
")->fetch_assoc()['total'];

// Students + progress
$sql = "
SELECT 
    u.id AS student_id,
    u.name AS student_name,
    COUNT(p.id) AS completed_lessons
FROM enrollments e
JOIN users u ON e.student_id = u.id
LEFT JOIN lessons l ON l.course_id = e.course_id
LEFT JOIN progress p 
    ON p.lesson_id = l.id AND p.student_id = u.id
WHERE e.course_id = $course_id
GROUP BY u.id
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Progress - <?= htmlspecialchars($course['title']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f8fafc;
            padding: 30px;
            color: #334155;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            padding: 30px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 1.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header h1 i {
            font-size: 1.5rem;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .course-info {
            padding: 25px 40px;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
        }

        .course-info h2 {
            color: #475569;
            font-size: 1.2rem;
        }

        .stats-bar {
            display: flex;
            gap: 30px;
            padding: 25px 40px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .stat-box {
            text-align: center;
            flex: 1;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #4f46e5;
            line-height: 1;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 8px;
        }

        .progress-table {
            padding: 0;
        }

        .table-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            background: #f1f5f9;
            padding: 20px 40px;
            font-weight: 600;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
        }

        .student-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            padding: 25px 40px;
            border-bottom: 1px solid #f1f5f9;
            align-items: center;
            transition: background 0.3s;
        }

        .student-row:hover {
            background: #f8fafc;
        }

        .student-name {
            font-weight: 500;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .progress-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .progress-bar {
            flex: 1;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 4px;
        }

        .progress-text {
            font-weight: 600;
            color: #334155;
            min-width: 60px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 40px;
            color: #64748b;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: #475569;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 25px 20px;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .stats-bar {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }
            
            .table-header,
            .student-row {
                grid-template-columns: 1fr;
                gap: 15px;
                padding: 20px;
            }
            
            .student-name {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>
                <i class="fas fa-chart-line"></i>
                Student Progress
            </h1>
            <a href="my_courses.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Courses
            </a>
        </div>

        <!-- Course Info -->
        <div class="course-info">
            <h2><?= htmlspecialchars($course['title']) ?></h2>
        </div>

        <!-- Statistics -->
        <?php
        $studentCount = $result->num_rows;
        $result->data_seek(0); // Reset pointer
        $totalCompletion = 0;
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
            $completed = $row['completed_lessons'];
            $percent = $totalLessons > 0 ? round(($completed / $totalLessons) * 100) : 0;
            $totalCompletion += $percent;
        }
        $avgCompletion = $studentCount > 0 ? round($totalCompletion / $studentCount) : 0;
        ?>
        
        <div class="stats-bar">
            <div class="stat-box">
                <div class="stat-number"><?= $studentCount ?></div>
                <div class="stat-label">Students</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?= $totalLessons ?></div>
                <div class="stat-label">Lessons</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?= $avgCompletion ?>%</div>
                <div class="stat-label">Avg Progress</div>
            </div>
        </div>

        <!-- Progress Table -->
        <div class="progress-table">
            <?php if (count($students) > 0): ?>
                <div class="table-header">
                    <div>Student</div>
                    <div>Progress</div>
                    <div>Completed</div>
                </div>

                <?php foreach ($students as $student): 
                    $completed = $student['completed_lessons'];
                    $percent = $totalLessons > 0 ? round(($completed / $totalLessons) * 100) : 0;
                    
                    // Get initials for avatar
                    $initials = '';
                    $nameParts = explode(' ', $student['student_name']);
                    foreach ($nameParts as $part) {
                        $initials .= strtoupper(substr($part, 0, 1));
                    }
                    $initials = substr($initials, 0, 2);
                ?>
                <div class="student-row">
                    <div class="student-name">
                        <div class="student-avatar"><?= $initials ?></div>
                        <?= htmlspecialchars($student['student_name']) ?>
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?= $percent ?>%"></div>
                        </div>
                        <span class="progress-text"><?= $percent ?>%</span>
                    </div>
                    <div>
                        <?= $completed ?> / <?= $totalLessons ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-user-graduate"></i>
                    <h3>No Students Enrolled</h3>
                    <p>Students will appear here once they enroll in this course.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Animate progress bars
        document.addEventListener('DOMContentLoaded', function() {
            const bars = document.querySelectorAll('.progress-fill');
            bars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
        });
    </script>
</body>
</html>