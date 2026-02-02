<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$faculty_id = $_SESSION['user_id'];
$course_id = (int)$_GET['course_id'];

// Security: ensure this faculty owns the course
$check = $conn->query("SELECT * FROM courses WHERE id=$course_id AND faculty_id=$faculty_id");
if ($check->num_rows == 0) die("Unauthorized");

$course = $check->fetch_assoc();

// Get course statistics
$lesson_count = $conn->query("SELECT COUNT(*) as count FROM lessons WHERE course_id=$course_id")->fetch_assoc()['count'];
$student_count = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE course_id=$course_id")->fetch_assoc()['count'];
$completion_rate = $conn->query("
    SELECT AVG(completion_rate) as rate FROM (
        SELECT (COUNT(p.lesson_id) / $lesson_count * 100) as completion_rate
        FROM enrollments e
        LEFT JOIN progress p ON e.student_id = p.student_id AND p.lesson_id IN (SELECT id FROM lessons WHERE course_id=$course_id)
        WHERE e.course_id=$course_id
        GROUP BY e.student_id
    ) rates
")->fetch_assoc()['rate'];
$completion_rate = round($completion_rate ?: 0);

// Handle form submission
$success_message = '';
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE courses SET title=?, description=? WHERE id=? AND faculty_id=?");
    $stmt->bind_param("ssii", $title, $description, $course_id, $faculty_id);
    
    if ($stmt->execute()) {
        $success_message = '<div class="success-message">✅ Course updated successfully!</div>';
        $course['title'] = $title;
        $course['description'] = $description;
    } else {
        $success_message = '<div class="error-message">❌ Error updating course. Please try again.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - <?= htmlspecialchars($course['title']) ?></title>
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
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 25px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .header-content h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-content h1 i {
            color: #4f46e5;
        }

        .course-meta {
            color: #64748b;
            font-size: 1.1rem;
            margin-left: 34px;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .course-id {
            background: linear-gradient(90deg, #8b5cf6, #a78bfa);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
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
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .icon-lessons {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }

        .icon-students {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .icon-progress {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3748;
            line-height: 1;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.95rem;
            margin-top: 8px;
        }

        .progress-bar {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            margin-top: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 4px;
            transition: width 1s ease;
        }

        .form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .form-header {
            margin-bottom: 35px;
            text-align: center;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .form-header h2 i {
            color: #4f46e5;
        }

        .form-header p {
            color: #64748b;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 30px;
        }

        .form-label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label i {
            color: #4f46e5;
            width: 24px;
        }

        .form-input {
            width: 100%;
            padding: 18px 22px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        textarea.form-input {
            min-height: 180px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-help {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-help i {
            color: #4f46e5;
        }

        .preview-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 16px;
            padding: 25px;
            margin-top: 30px;
            border-left: 5px solid #4f46e5;
        }

        .preview-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .preview-title i {
            color: #4f46e5;
        }

        .preview-content {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .preview-course-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .preview-course-description {
            color: #4a5568;
            line-height: 1.6;
        }

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }

        .update-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 45px;
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .update-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .reset-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 45px;
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .reset-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            color: white;
        }

        .cancel-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 45px;
            background: linear-gradient(90deg, #6b7280, #9ca3af);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(107, 114, 128, 0.3);
        }

        .cancel-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);
            color: white;
        }

        .success-message {
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            animation: slideIn 0.5s ease-out;
        }

        .error-message {
            background: linear-gradient(90deg, #ef4444, #f87171);
            color: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .advanced-options {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
        }

        .options-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .options-title i {
            color: #4f46e5;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .option-card {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .option-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .option-card i {
            font-size: 2rem;
            color: #4f46e5;
            margin-bottom: 10px;
        }

        .option-card h4 {
            color: #2d3748;
            font-size: 1.1rem;
            margin-bottom: 8px;
        }

        .option-card p {
            color: #64748b;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 25px 20px;
            }
            
            .header-content h1 {
                font-size: 1.8rem;
                justify-content: center;
            }
            
            .course-meta {
                justify-content: center;
                margin-left: 0 !important;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .form-container {
                padding: 25px;
            }
            
            .form-header h2 {
                font-size: 1.6rem;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .update-btn,
            .reset-btn,
            .cancel-btn {
                width: 100%;
                justify-content: center;
            }
            
            .options-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .header {
                padding: 20px 15px;
            }
            
            .header-content h1 {
                font-size: 1.6rem;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-input {
                padding: 16px 18px;
            }
            
            .form-header h2 {
                font-size: 1.4rem;
            }
            
            .stat-value {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h1><i class="fas fa-edit"></i> Edit Course</h1>
                <div class="course-meta">
                    <span class="course-id">Course ID: #<?= $course_id ?></span>
                    <span><strong>Status:</strong> <?= ucfirst($course['status'] ?? 'active') ?></span>
                    <span><strong>Faculty:</strong> <?= htmlspecialchars($_SESSION['name'] ?? 'You') ?></span>
                </div>
            </div>
            <a href="my_courses.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Courses
            </a>
        </div>

        <!-- Success/Error Message -->
        <?php echo $success_message; ?>

        <!-- Stats Dashboard -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon icon-lessons">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $lesson_count ?></div>
                <div class="stat-label">Total Lessons</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon icon-students">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $student_count ?></div>
                <div class="stat-label">Enrolled Students</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon icon-progress">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $completion_rate ?>%</div>
                <div class="stat-label">Average Completion</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $completion_rate ?>%"></div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-cogs"></i> Update Course Details</h2>
                <p>Edit your course information. Changes will affect all enrolled students.</p>
            </div>

            <form method="POST" id="courseForm">
                <!-- Course Title -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-heading"></i>
                        Course Title
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        value="<?= htmlspecialchars($course['title']) ?>" 
                        placeholder="Enter course title"
                        class="form-input"
                        required
                    >
                    <div class="form-help">
                        <i class="fas fa-lightbulb"></i>
                        A clear, descriptive title helps students understand the course content
                    </div>
                </div>

                <!-- Course Description -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-file-alt"></i>
                        Course Description
                    </label>
                    <textarea 
                        name="description" 
                        placeholder="Describe your course in detail..." 
                        class="form-input"
                    ><?= htmlspecialchars($course['description']) ?></textarea>
                    <div class="form-help">
                        <i class="fas fa-lightbulb"></i>
                        Include learning objectives, prerequisites, and what students will achieve
                    </div>
                </div>

                <!-- Live Preview -->
                <div class="preview-section">
                    <h3 class="preview-title">
                        <i class="fas fa-eye"></i>
                        Live Preview
                    </h3>
                    <div class="preview-content">
                        <div class="preview-course-title" id="titlePreview">
                            <?= htmlspecialchars($course['title']) ?>
                        </div>
                        <div class="preview-course-description" id="descriptionPreview">
                            <?= nl2br(htmlspecialchars($course['description'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Advanced Options -->
                <div class="advanced-options">
                    <h3 class="options-title">
                        <i class="fas fa-sliders-h"></i>
                        Course Management
                    </h3>
                    <div class="options-grid">
                        <div class="option-card" onclick="window.location.href='add_lesson.php?course_id=<?= $course_id ?>'">
                            <i class="fas fa-plus-circle"></i>
                            <h4>Add Lesson</h4>
                            <p>Create new lessons for this course</p>
                        </div>
                        <div class="option-card" onclick="window.location.href='manage_lessons.php?course_id=<?= $course_id ?>'">
                            <i class="fas fa-list-ol"></i>
                            <h4>Manage Lessons</h4>
                            <p>View and edit existing lessons</p>
                        </div>
                        <div class="option-card" onclick="window.location.href='view_enrollments.php?course_id=<?= $course_id ?>'">
                            <i class="fas fa-user-graduate"></i>
                            <h4>View Students</h4>
                            <p>See enrolled students and progress</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" name="update" class="update-btn">
                        <i class="fas fa-save"></i>
                        Update Course
                    </button>
                    <button type="reset" class="reset-btn" onclick="return confirm('Reset all changes?')">
                        <i class="fas fa-redo"></i>
                        Reset Changes
                    </button>
                    <a href="my_courses.php" class="cancel-btn">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Live preview updates
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.querySelector('input[name="title"]');
            const descriptionInput = document.querySelector('textarea[name="description"]');
            const titlePreview = document.getElementById('titlePreview');
            const descriptionPreview = document.getElementById('descriptionPreview');
            
            titleInput.addEventListener('input', function() {
                titlePreview.textContent = this.value || 'No title entered';
            });
            
            descriptionInput.addEventListener('input', function() {
                const content = this.value || 'No description entered';
                descriptionPreview.innerHTML = content.replace(/\n/g, '<br>');
            });
            
            // Auto-resize textarea
            descriptionInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
            
            // Trigger initial resize
            descriptionInput.style.height = descriptionInput.scrollHeight + 'px';
            
            // Animate progress bars
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
        });

        // Form validation
        document.getElementById('courseForm').addEventListener('submit', function(e) {
            const title = this.querySelector('input[name="title"]');
            const description = this.querySelector('textarea[name="description"]');
            
            if (title.value.trim().length < 5) {
                e.preventDefault();
                alert('Please enter a course title with at least 5 characters.');
                title.focus();
                return;
            }
            
            if (description.value.trim().length < 50) {
                if (!confirm('The course description is quite short. Recommended length is 50+ characters. Continue?')) {
                    e.preventDefault();
                    description.focus();
                }
            }
            
            if (!confirm('Are you sure you want to update this course? All enrolled students will see the changes.')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>