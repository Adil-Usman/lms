<?php
session_start();
include "../config/db.php";

// Only students can access
if ($_SESSION['role'] !== 'student') die("Access Denied");

$student_id = $_SESSION['user_id'];

// Get course ID from URL
if (!isset($_GET['course_id'])) {
    die("Course ID missing");
}
$course_id = intval($_GET['course_id']);

// Fetch course info
$course = $conn->query("SELECT * FROM courses WHERE id=$course_id")->fetch_assoc();
if (!$course) die("Course not found");

// Fetch lessons for this course
$lessons = $conn->query("
    SELECT l.id, l.title, l.description,
        (SELECT COUNT(*) 
         FROM progress p 
         WHERE p.lesson_id = l.id AND p.student_id = $student_id) AS completed
    FROM lessons l
    WHERE l.course_id = $course_id
    ORDER BY l.id ASC
");

// Calculate course progress
$totalLessons = $lessons->num_rows;
$completedLessons = 0;
$lessonsData = [];
if ($totalLessons > 0) {
    $lessons->data_seek(0); // Reset pointer
    while ($lesson = $lessons->fetch_assoc()) {
        $lessonsData[] = $lesson;
        if ($lesson['completed']) $completedLessons++;
    }
    $progressPercentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($course['title']) ?> - Lessons</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #2d3748;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .course-info {
            flex: 1;
        }

        .course-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .course-title i {
            color: #4f46e5;
            font-size: 2rem;
        }

        .course-description {
            color: #64748b;
            font-size: 1.1rem;
            line-height: 1.6;
            max-width: 800px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .progress-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .progress-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .progress-title i {
            color: #4f46e5;
        }

        .progress-stats {
            display: flex;
            gap: 30px;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: #4f46e5;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.95rem;
            margin-top: 5px;
        }

        .progress-bar-container {
            margin-top: 20px;
        }

        .progress-bar {
            height: 12px;
            background: #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 6px;
            transition: width 1s ease;
        }

        .progress-text {
            display: flex;
            justify-content: space-between;
            color: #64748b;
            font-size: 0.95rem;
        }

        .lessons-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #4f46e5;
        }

        .lessons-grid {
            display: grid;
            gap: 25px;
        }

        .lesson-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .lesson-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: #4f46e5;
        }

        .lesson-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .lesson-number {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .lesson-status {
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-completed {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }

        .status-pending {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .lesson-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 12px;
        }

        .lesson-description {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .lesson-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .open-lesson-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .open-lesson-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .lesson-duration {
            color: #64748b;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 40px;
        }

        .empty-state i {
            font-size: 4.5rem;
            color: #cbd5e0;
            margin-bottom: 25px;
        }

        .empty-state h3 {
            color: #4a5568;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #718096;
            max-width: 500px;
            margin: 0 auto 30px;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 25px;
                padding: 25px;
            }
            
            .course-title {
                font-size: 1.8rem;
            }
            
            .progress-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .progress-stats {
                width: 100%;
                justify-content: space-between;
            }
            
            .lesson-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .lesson-actions {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .open-lesson-btn {
                text-align: center;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .course-title {
                font-size: 1.6rem;
            }
            
            .progress-section,
            .lessons-section {
                padding: 20px;
            }
            
            .lesson-card {
                padding: 20px;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Course Header -->
        <div class="header">
            <div class="course-info">
                <h1 class="course-title">
                    <i class="fas fa-book-open"></i>
                    <?= htmlspecialchars($course['title']) ?>
                </h1>
                <p class="course-description"><?= htmlspecialchars($course['description']) ?></p>
            </div>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <!-- Progress Section -->
        <div class="progress-section">
            <div class="progress-header">
                <h2 class="progress-title">
                    <i class="fas fa-chart-line"></i>
                    Course Progress
                </h2>
                <div class="progress-stats">
                    <div class="stat">
                        <div class="stat-number"><?= $completedLessons ?></div>
                        <div class="stat-label">Completed</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number"><?= $totalLessons ?></div>
                        <div class="stat-label">Total Lessons</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number"><?= $progressPercentage ?>%</div>
                        <div class="stat-label">Progress</div>
                    </div>
                </div>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $progressPercentage ?>%"></div>
                </div>
                <div class="progress-text">
                    <span>Start</span>
                    <span>Complete</span>
                </div>
            </div>
        </div>

        <!-- Lessons Section -->
        <div class="lessons-section">
            <h2 class="section-title">
                <i class="fas fa-list-ol"></i>
                Course Lessons
            </h2>
            
            <?php if ($totalLessons == 0): ?>
                <div class="empty-state">
                    <i class="fas fa-book"></i>
                    <h3>No Lessons Available</h3>
                    <p>Lessons for this course haven't been added yet. Please check back later or contact your instructor.</p>
                </div>
            <?php else: ?>
                <div class="lessons-grid">
                    <?php foreach ($lessonsData as $index => $lesson): 
                        $lessonNumber = $index + 1;
                        $statusClass = $lesson['completed'] ? "status-completed" : "status-pending";
                        $statusText = $lesson['completed'] ? "Completed" : "Pending";
                        $statusIcon = $lesson['completed'] ? "fas fa-check-circle" : "fas fa-clock";
                    ?>
                    <div class="lesson-card">
                        <div class="lesson-header">
                            <div class="lesson-number"><?= $lessonNumber ?></div>
                            <div class="lesson-status <?= $statusClass ?>">
                                <i class="<?= $statusIcon ?>"></i>
                                <?= $statusText ?>
                            </div>
                        </div>
                        
                        <h3 class="lesson-title"><?= htmlspecialchars($lesson['title']) ?></h3>
                        <p class="lesson-description"><?= htmlspecialchars($lesson['description']) ?></p>
                        
                        <div class="lesson-actions">
                            <span class="lesson-duration">
                                <i class="far fa-clock"></i>
                                Estimated: 20-30 mins
                            </span>
                            <a href="view_lesson.php?lesson_id=<?= $lesson['id'] ?>" class="open-lesson-btn">
                                <i class="fas fa-play-circle"></i>
                                <?= $lesson['completed'] ? "Review Lesson" : "Start Lesson" ?>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Animate progress bar on page load
        document.addEventListener('DOMContentLoaded', function() {
            const progressFill = document.querySelector('.progress-fill');
            const currentWidth = progressFill.style.width;
            progressFill.style.width = '0';
            
            setTimeout(() => {
                progressFill.style.width = currentWidth;
            }, 300);
        });
    </script>
</body>
</html>