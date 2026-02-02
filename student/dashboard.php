<?php
session_start();
include "../config/db.php";

// Only allow students
if ($_SESSION['role'] !== 'student') {
    die("Access Denied");
}

$student_id = $_SESSION['user_id'];

// Fetch enrolled courses with total lessons and progress
$courses = $conn->query("
    SELECT c.id, c.title, c.description, COUNT(l.id) AS total_lessons
    FROM courses c
    JOIN enrollments e ON c.id = e.course_id
    LEFT JOIN lessons l ON l.course_id = c.id
    WHERE e.student_id = $student_id
    GROUP BY c.id
    ORDER BY c.title ASC
");

// Fetch student badges
$badges_result = $conn->query("
    SELECT title, description, awarded_at 
    FROM badges 
    WHERE student_id = $student_id
    ORDER BY awarded_at DESC
");

// Fetch student name
$student = $conn->query("SELECT name FROM users WHERE id = $student_id")->fetch_assoc();
$student_name = $student['name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard | EduSystem</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.1);
        }

        .welcome-section h1 {
            font-size: 36px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .welcome-section h1 i {
            color: #667eea;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-section p {
            color: #718096;
            font-size: 18px;
        }

        .student-name {
            color: #667eea;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .header-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 25px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .header-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .header-btn.logout {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .header-btn.logout:hover {
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .stat-card {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            border: 2px solid white;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 30px;
        }

        .stat-number {
            font-size: 42px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #718096;
            font-size: 16px;
            font-weight: 600;
        }

        /* Courses Section */
        .courses-section {
            margin-bottom: 50px;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-title i {
            color: #667eea;
        }

        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 30px;
        }

        .course-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            border: 2px solid #f1f5f9;
            transition: all 0.3s ease;
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border-color: #667eea;
        }

        .course-header {
            padding: 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .course-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(30deg);
        }

        .course-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .course-title i {
            font-size: 24px;
        }

        .course-description {
            font-size: 15px;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .progress-section {
            padding: 25px 30px 30px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-weight: 600;
            color: #2d3748;
        }

        .progress-bar {
            height: 12px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 10px;
            transition: width 1s ease;
            position: relative;
            overflow: hidden;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shine 2s infinite;
        }

        @keyframes shine {
            100% { left: 100%; }
        }

        .course-actions {
            display: flex;
            gap: 15px;
        }

        .course-btn {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .course-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .course-btn.view {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .course-btn.view:hover {
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        .course-btn.all {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .course-btn.all:hover {
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        }

        /* Badges Section */
        .badges-section {
            margin-bottom: 40px;
        }

        .badges-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .badge-card {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
            padding: 20px;
            border-radius: 15px;
            min-width: 200px;
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.2);
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .badge-card:hover {
            transform: translateY(-5px) scale(1.05);
        }

        .badge-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
        }

        .badge-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 28px;
        }

        .badge-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .badge-desc {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .badge-date {
            font-size: 12px;
            opacity: 0.7;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 60px 40px;
            background: #f8fafc;
            border-radius: 20px;
            border: 2px dashed #cbd5e0;
        }

        .empty-state i {
            font-size: 64px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #94a3b8;
            max-width: 500px;
            margin: 0 auto 25px;
            line-height: 1.6;
        }

        /* Footer */
        .dashboard-footer {
            text-align: center;
            padding-top: 30px;
            border-top: 2px solid rgba(0, 0, 0, 0.05);
            color: #94a3b8;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .courses-grid {
                grid-template-columns: 1fr;
            }
            
            .course-actions {
                flex-direction: column;
            }
            
            .badges-grid {
                justify-content: center;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="welcome-section">
                <h1>
                    <i class="fas fa-graduation-cap"></i>
                    Welcome Back, <span class="student-name"><?= htmlspecialchars($student_name) ?></span>!
                </h1>
                <p>Track your learning progress and continue your educational journey</p>
            </div>
            <div class="header-actions">
                <a href="courses.php" class="header-btn">
                    <i class="fas fa-book-open"></i>
                    Browse Courses
                </a>
                <a href="../logout.php" class="header-btn logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <?php
            // Calculate stats
            $total_courses = $courses->num_rows;
            $total_completed = 0;
            $total_lessons = 0;
            $completed_lessons = 0;
            
            if ($total_courses > 0) {
                $courses->data_seek(0); // Reset pointer
                while ($course = $courses->fetch_assoc()) {
                    $completed = $conn->query("
                        SELECT COUNT(p.id) AS completed
                        FROM progress p
                        JOIN lessons l ON p.lesson_id = l.id
                        WHERE p.student_id = $student_id AND l.course_id = {$course['id']}
                    ")->fetch_assoc()['completed'];
                    
                    $total_lessons += $course['total_lessons'];
                    $completed_lessons += $completed;
                    if ($course['total_lessons'] > 0 && $completed == $course['total_lessons']) {
                        $total_completed++;
                    }
                }
                $courses->data_seek(0); // Reset again for main loop
            }
            
            $completion_rate = $total_courses > 0 ? round(($total_completed / $total_courses) * 100) : 0;
            ?>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-number"><?= $total_courses ?></div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?= $total_completed ?></div>
                <div class="stat-label">Courses Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-number"><?= $completed_lessons ?>/<?= $total_lessons ?></div>
                <div class="stat-label">Lessons Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number"><?= $completion_rate ?>%</div>
                <div class="stat-label">Completion Rate</div>
            </div>
        </div>

        <!-- Courses Section -->
        <div class="courses-section">
            <h2 class="section-title">
                <i class="fas fa-laptop-code"></i>
                Your Learning Journey
            </h2>
            
            <?php if ($courses->num_rows == 0) { ?>
                <div class="empty-state">
                    <i class="fas fa-book-open"></i>
                    <h3>No Courses Enrolled</h3>
                    <p>You haven't enrolled in any courses yet. Start learning by browsing available courses!</p>
                    <a href="courses.php" class="header-btn" style="display: inline-flex; width: auto;">
                        <i class="fas fa-search"></i>
                        Browse Courses
                    </a>
                </div>
            <?php } else { ?>
                <div class="courses-grid">
                    <?php while ($course = $courses->fetch_assoc()) { 
                        $completed = $conn->query("
                            SELECT COUNT(p.id) AS completed
                            FROM progress p
                            JOIN lessons l ON p.lesson_id = l.id
                            WHERE p.student_id = $student_id AND l.course_id = {$course['id']}
                        ")->fetch_assoc()['completed'];

                        $total_lessons = $course['total_lessons'];
                        $percent = $total_lessons ? round(($completed / $total_lessons) * 100) : 0;
                    ?>
                    <div class="course-card">
                        <div class="course-header">
                            <h3 class="course-title">
                                <i class="fas fa-book"></i>
                                <?= htmlspecialchars($course['title']) ?>
                            </h3>
                            <?php if (!empty($course['description'])): ?>
                                <p class="course-description">
                                    <?= htmlspecialchars(substr($course['description'], 0, 120)) . (strlen($course['description']) > 120 ? '...' : '') ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="progress-section">
                            <div class="progress-info">
                                <span>Progress</span>
                                <span><?= $percent ?>%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
                            </div>
                            <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
                                <i class="fas fa-check-circle" style="color: #10b981;"></i>
                                <?= $completed ?> of <?= $total_lessons ?> lessons completed
                            </p>
                            <div class="course-actions">
                                <a href="view_course.php?course_id=<?= $course['id'] ?>" class="course-btn view">
                                    <i class="fas fa-play-circle"></i>
                                    Continue Learning
                                </a>
                                <a href="take_quiz.php?lesson_id=<?= $course['id'] ?>" class="course-btn view">
                                    <i class="fas fa-play-circle"></i>
                                    Take Quiz
                                </a>
                                <a href="courses.php" class="course-btn all">
                                    <i class="fas fa-list"></i>
                                    All Courses
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <!-- Badges Section -->
        <?php if ($badges_result->num_rows > 0): ?>
        <div class="badges-section">
            <h2 class="section-title">
                <i class="fas fa-trophy"></i>
                Your Achievements
            </h2>
            <div class="badges-grid">
                <?php while ($badge = $badges_result->fetch_assoc()): ?>
                    <div class="badge-card">
                        <div class="badge-icon">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div class="badge-title"><?= htmlspecialchars($badge['title']) ?></div>
                        <div class="badge-desc"><?= htmlspecialchars($badge['description']) ?></div>
                        <div class="badge-date">
                            <i class="far fa-calendar"></i>
                            <?= date('M d, Y', strtotime($badge['awarded_at'])) ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Footer -->
        <div class="dashboard-footer">
            <p>
                <i class="fas fa-clock"></i>
                Last updated: <?= date('F j, Y g:i A') ?> • 
                <i class="fas fa-user-graduate"></i>
                Student Dashboard v2.0
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate progress bars
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.transition = 'width 1.5s ease';
                    bar.style.width = width;
                }, 300);
            });

            // Add hover animations to cards
            const cards = document.querySelectorAll('.course-card, .badge-card, .stat-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Add shine effect to badges on hover
            const badges = document.querySelectorAll('.badge-card');
            badges.forEach(badge => {
                badge.addEventListener('mouseenter', function() {
                    this.style.background = 'linear-gradient(135deg, #fcd34d, #f59e0b)';
                });
                badge.addEventListener('mouseleave', function() {
                    this.style.background = 'linear-gradient(135deg, #fbbf24, #f59e0b)';
                });
            });
        });
    </script>
</body>
</html>