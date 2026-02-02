<?php
session_start();
include "../config/db.php";

if ($_SESSION['role'] !== 'faculty') {
    die("Access Denied");
}

$faculty_id = $_SESSION['user_id'];

// Get this faculty's courses
$sql = "SELECT * FROM courses WHERE faculty_id=$faculty_id ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Courses | Faculty Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            padding: 40px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
        }

        .title-section h2 {
            font-size: 32px;
            font-weight: 700;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .title-section h2 i {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .title-section p {
            color: #718096;
            margin-top: 8px;
            font-size: 16px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 25px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.2);
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .action-btn.secondary {
            background: #f8fafc;
            color: #4a5568;
            border: 2px solid #e2e8f0;
        }

        .action-btn.secondary:hover {
            background: #edf2f7;
            border-color: #cbd5e0;
        }

        /* Courses Grid */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .course-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 2px solid #f1f5f9;
            transition: all 0.3s ease;
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: #4361ee;
        }

        .course-header {
            padding: 25px;
            border-bottom: 2px solid #f1f5f9;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            position: relative;
        }

        .course-title {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
            line-height: 1.4;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .course-title i {
            color: #4361ee;
            font-size: 22px;
            margin-top: 3px;
        }

        .course-description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
            margin-top: 15px;
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            font-size: 13px;
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 12px;
        }

        .status-published {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .status-draft {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .course-date {
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .course-actions {
            padding: 25px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .course-action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 15px;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            color: #4a5568;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .course-action-btn:hover {
            background: #4361ee;
            color: white;
            border-color: #4361ee;
            transform: translateY(-2px);
            color: white;
        }

        .course-action-btn.add {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(67, 97, 238, 0.05));
            border-color: rgba(67, 97, 238, 0.2);
            color:rgb(250, 167, 167);

        }

        .course-action-btn.edit {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
            border-color: rgba(16, 185, 129, 0.2);
            color:rgb(0, 0, 0);
        }

        .course-action-btn.delete {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
            border-color: rgba(239, 68, 68, 0.2);
            color:rgb(0, 0, 0);
        }

        .course-action-btn.view {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.05));
            border-color: rgba(245, 158, 11, 0.2);
            color:rgb(0, 0, 0);
        }

        .course-action-btn.add:hover { background: #4361ee; }
        .course-action-btn.edit:hover { background: #10b981; }
        .course-action-btn.delete:hover { background: #ef4444; }
        .course-action-btn.view:hover { background: #f59e0b; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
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
        .footer {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: flex-start;
            }
            
            .courses-grid {
                grid-template-columns: 1fr;
            }
            
            .course-actions {
                grid-template-columns: 1fr;
            }
            
            .title-section h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .container {
                padding: 20px;
            }
            
            .action-btn {
                padding: 12px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="title-section">
                <h2>
                    <i class="fas fa-book-open"></i>
                    My Courses
                </h2>
                <p>Manage your courses, lessons, and track student progress</p>
            </div>
            <div class="action-buttons">
                <a href="dashboard.php" class="action-btn secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
                <a href="add_course.php" class="action-btn">
                    <i class="fas fa-plus"></i>
                    Add New Course
                </a>
            </div>
        </div>

        <?php if ($result->num_rows == 0) { ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3>No Courses Found</h3>
                <p>You haven't created any courses yet. Start by creating your first course to begin teaching!</p>
                <a href="add_course.php" class="action-btn">
                    <i class="fas fa-plus"></i>
                    Create Your First Course
                </a>
            </div>
        <?php } else { ?>
            <div class="courses-grid">
                <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="course-card">
                    <div class="course-header">
                        <div class="course-title">
                            <i class="fas fa-book"></i>
                            <?= htmlspecialchars($row['title']) ?>
                        </div>
                        <?php if (!empty($row['description'])): ?>
                            <div class="course-description">
                                <?= htmlspecialchars(substr($row['description'], 0, 120)) . (strlen($row['description']) > 120 ? '...' : '') ?>
                            </div>
                        <?php endif; ?>
                        <div class="course-meta">
                            <span class="status-badge <?= $row['status'] === 'published' ? 'status-published' : 'status-draft' ?>">
                                <i class="fas fa-circle"></i> <?= $row['status'] ?>
                            </span>
                            <span class="course-date">
                                <i class="far fa-calendar"></i>
                                <?= date('M d, Y', strtotime($row['created_at'])) ?>
                            </span>
                        </div>
                    </div>
                    <div class="course-actions">
                        <a href="add_lesson.php?course_id=<?= $row['id'] ?>" class="course-action-btn add">
                            <i class="fas fa-plus-circle"></i> Add Lessons
                        </a>
                        <a href="edit_course.php?course_id=<?= $row['id'] ?>" class="course-action-btn edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="delete_course.php?course_id=<?= $row['id'] ?>" 
                           class="course-action-btn delete"
                           onclick="return confirm('Are you sure you want to delete this course? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                        <a href="course_progress.php?course_id=<?= $row['id'] ?>" class="course-action-btn view">
                            <i class="fas fa-chart-line"></i> View Progress
                        </a>
                        <a href="add_quiz.php?lesson_id=<?= $row['id'] ?>" class="course-action-btn view">
                            <i class="fas fa-chart-line"></i> Add Quiz
                        </a>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php } ?>

        <div class="footer">
            <p><i class="fas fa-info-circle"></i> Showing all your courses • Last updated: <?= date('F j, Y g:i A') ?></p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover animations to cards
            const cards = document.querySelectorAll('.course-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Add confirmation for delete action
            const deleteLinks = document.querySelectorAll('.course-action-btn.delete');
            deleteLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this course? All lessons, assignments, and student progress will be permanently deleted.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>