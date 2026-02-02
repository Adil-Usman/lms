<?php
session_start();
include "../config/db.php";

// Only students can access
if ($_SESSION['role'] !== 'student') die("Access Denied");

$student_id = $_SESSION['user_id'];

// Check lesson_id in URL
if (!isset($_GET['lesson_id'])) {
    die("Lesson ID missing");
}
$lesson_id = intval($_GET['lesson_id']);

// Fetch lesson info
$lesson = $conn->query("SELECT * FROM lessons WHERE id=$lesson_id")->fetch_assoc();
if (!$lesson) die("Lesson not found");

// Fetch course info
$course = $conn->query("SELECT * FROM courses WHERE id={$lesson['course_id']}")->fetch_assoc();

// Check if student is enrolled in this course
$enrolled = $conn->query("
    SELECT * FROM enrollments
    WHERE student_id=$student_id AND course_id={$lesson['course_id']}
")->num_rows;

if (!$enrolled) die("You are not enrolled in this course.");

// Mark lesson as completed if not already
$completed_check = $conn->query("
    SELECT * FROM progress 
    WHERE student_id=$student_id AND lesson_id=$lesson_id
")->num_rows;

if (!$completed_check) {
    $conn->query("
        INSERT INTO progress (student_id, lesson_id)
        VALUES ($student_id, $lesson_id)
    ");
}

// Prepare video URL
$video_embed = null;
if (!empty($lesson['video_url'])) {
    $video_url = trim($lesson['video_url']);

    // Convert YouTube watch URL to embed
    if (strpos($video_url, 'youtube.com/watch') !== false) {
        parse_str(parse_url($video_url, PHP_URL_QUERY), $params);
        if (isset($params['v'])) {
            $video_embed = "https://www.youtube.com/embed/" . $params['v'];
        }
    }
    // Convert Vimeo normal URL to embed
    elseif (strpos($video_url, 'vimeo.com') !== false) {
        preg_match('/vimeo\.com\/(\d+)/', $video_url, $matches);
        if (isset($matches[1])) {
            $video_embed = "https://player.vimeo.com/video/" . $matches[1];
        }
    }
    // Direct MP4 file
    else {
        $video_embed = $video_url;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($lesson['title']) ?> - <?= htmlspecialchars($course['title']) ?></title>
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
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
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

        .lesson-info {
            flex: 1;
        }

        .lesson-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .course-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            color: #64748b;
        }

        .course-breadcrumb a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .course-breadcrumb a:hover {
            color: #3730a3;
            text-decoration: underline;
        }

        .course-breadcrumb .separator {
            color: #cbd5e0;
        }

        .lesson-meta {
            display: flex;
            gap: 30px;
            margin-top: 20px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #64748b;
        }

        .meta-item i {
            color: #4f46e5;
            font-size: 1.1rem;
        }

        .nav-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 28px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            white-space: nowrap;
            text-align: center;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .nav-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .nav-btn.dashboard {
            background: linear-gradient(90deg, #10b981, #34d399);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .nav-btn.dashboard:hover {
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .lesson-content {
            background: white;
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: #4f46e5;
        }

        .lesson-description {
            color: #4a5568;
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: 40px;
        }

        .lesson-description p {
            margin-bottom: 20px;
        }

        .media-section {
            margin: 40px 0;
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            height: 0;
            margin-bottom: 25px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .video-container iframe,
        .video-container video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 12px;
        }

        .resource-card {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 16px;
            padding: 25px;
            margin-top: 30px;
            border-left: 5px solid #4f46e5;
        }

        .resource-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .resource-title i {
            color: #4f46e5;
        }

        .resource-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 28px;
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .resource-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            color: white;
        }

        .completion-card {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
            border-radius: 16px;
            padding: 30px;
            margin-top: 40px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
            animation: pulse 2s infinite;
        }

        .completion-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .completion-icon {
            font-size: 2.5rem;
        }

        .completion-text h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .completion-text p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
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
            
            .lesson-title {
                font-size: 2rem;
            }
            
            .lesson-meta {
                flex-wrap: wrap;
                gap: 15px;
            }
            
            .nav-buttons {
                width: 100%;
            }
            
            .nav-btn {
                justify-content: center;
            }
            
            .lesson-content {
                padding: 25px;
            }
            
            .completion-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .lesson-title {
                font-size: 1.8rem;
            }
            
            .lesson-content {
                padding: 20px;
            }
            
            .section-title {
                font-size: 1.3rem;
            }
            
            .resource-btn,
            .nav-btn {
                padding: 14px 20px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Lesson Header -->
        <div class="header">
            <div class="lesson-info">
                <h1 class="lesson-title"><?= htmlspecialchars($lesson['title']) ?></h1>
                
                <div class="course-breadcrumb">
                    <a href="dashboard.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <span class="separator">›</span>
                    <a href="view_course.php?course_id=<?= $course['id'] ?>">
                        <?= htmlspecialchars($course['title']) ?>
                    </a>
                    <span class="separator">›</span>
                    <span>Lesson</span>
                </div>
                
                <div class="lesson-meta">
                    <div class="meta-item">
                        <i class="fas fa-book"></i>
                        <span>Course: <?= htmlspecialchars($course['title']) ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span>Estimated: 20-30 minutes</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Last updated: <?= date('F j, Y') ?></span>
                    </div>
                </div>
            </div>
            
            <div class="nav-buttons">
                <a href="view_course.php?course_id=<?= $course['id'] ?>" class="nav-btn">
                    <i class="fas fa-arrow-left"></i> Back to Lessons
                </a>
                <a href="dashboard.php" class="nav-btn dashboard">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </div>
        </div>

        <!-- Lesson Content -->
        <div class="lesson-content">
            <div class="section-title">
                <i class="fas fa-info-circle"></i>
                Lesson Description
            </div>
            
            <?php if (!empty($lesson['description'])): ?>
                <div class="lesson-description">
                    <?= nl2br(htmlspecialchars($lesson['description'])) ?>
                </div>
            <?php else: ?>
                <div class="lesson-description">
                    <p>No detailed description available for this lesson. Please refer to the lesson video and resources below.</p>
                </div>
            <?php endif; ?>

            <!-- Video Section -->
            <?php if ($video_embed): ?>
                <div class="media-section">
                    <div class="section-title">
                        <i class="fas fa-play-circle"></i>
                        Lesson Video
                    </div>
                    
                    <div class="video-container">
                        <?php if (strpos($video_embed, 'youtube.com/embed') !== false || strpos($video_embed, 'player.vimeo.com') !== false): ?>
                            <iframe 
                                src="<?= htmlspecialchars($video_embed) ?>" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        <?php else: ?>
                            <video controls poster="../assets/video-thumbnail.jpg">
                                <source src="<?= htmlspecialchars($video_embed) ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Resource Section -->
            <?php if (!empty($lesson['resource_file'])): ?>
                <div class="resource-card">
                    <div class="resource-title">
                        <i class="fas fa-download"></i>
                        Lesson Resources
                    </div>
                    <p>Download additional materials to supplement your learning.</p>
                    <a href="../uploads/<?= htmlspecialchars($lesson['resource_file']) ?>" download class="resource-btn">
                        <i class="fas fa-file-download"></i>
                        Download Resource File
                    </a>
                </div>
            <?php endif; ?>

            <!-- Completion Badge -->
            <div class="completion-card">
                <div class="completion-content">
                    <div class="completion-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="completion-text">
                        <h3>Lesson Completed!</h3>
                        <p>Great job! This lesson has been marked as completed. Your progress has been saved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add play/pause functionality for video
        const video = document.querySelector('video');
        if (video) {
            video.addEventListener('click', function() {
                if (this.paused) {
                    this.play();
                } else {
                    this.pause();
                }
            });
        }
    </script>
</body>
</html>