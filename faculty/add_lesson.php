<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$course_id = $_GET['course_id'];

// Get course info for display
$course = $conn->query("SELECT * FROM courses WHERE id=$course_id")->fetch_assoc();

// Handle form submission
$success_message = '';
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $video_url = $_POST['video_url'];

    $stmt = $conn->prepare(
        "INSERT INTO lessons (course_id, title, content, video_url)
         VALUES (?,?,?,?)"
    );
    $stmt->bind_param("isss", $course_id, $title, $content, $video_url);
    
    if ($stmt->execute()) {
        $success_message = '<div class="success-message">✅ Lesson added successfully!</div>';
    } else {
        $success_message = '<div class="error-message">❌ Error adding lesson. Please try again.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Lesson - <?= htmlspecialchars($course['title'] ?? 'Course') ?></title>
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
            max-width: 1000px;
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
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-content h1 i {
            color: #4f46e5;
        }

        .header-content .course-name {
            color: #64748b;
            font-size: 1.1rem;
            margin-left: 34px;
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
            min-height: 200px;
            resize: vertical;
            line-height: 1.6;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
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

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }

        .submit-btn {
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

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .reset-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 45px;
            background: linear-gradient(90deg, #ef4444, #f87171);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .reset-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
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

        .feature-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .feature-card {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            border-left: 5px solid #4f46e5;
        }

        .feature-card i {
            font-size: 2.5rem;
            color: #4f46e5;
            margin-bottom: 15px;
        }

        .feature-card h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 0.95rem;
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
            
            .form-container {
                padding: 25px;
            }
            
            .form-header h2 {
                font-size: 1.6rem;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .submit-btn,
            .reset-btn {
                width: 100%;
                justify-content: center;
            }
            
            .feature-cards {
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
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h1><i class="fas fa-plus-circle"></i> Add New Lesson</h1>
                <?php if ($course): ?>
                    <p class="course-name">Course: <strong><?= htmlspecialchars($course['title']) ?></strong></p>
                <?php endif; ?>
            </div>
            <a href="my_courses.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Courses
            </a>
        </div>

        <!-- Success/Error Message -->
        <?php echo $success_message; ?>

        <!-- Form Container -->
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-chalkboard-teacher"></i> Create Lesson Content</h2>
                <p>Fill in the details below to create a new lesson for your students. Make sure to provide clear and engaging content.</p>
            </div>

            <form method="POST" id="lessonForm">
                <!-- Lesson Title -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-heading"></i>
                        Lesson Title
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        placeholder="Enter lesson title (e.g., 'Introduction to Web Development')" 
                        class="form-input"
                        required
                    >
                    <div class="form-help">
                        <i class="fas fa-lightbulb"></i>
                        Choose a clear and descriptive title that reflects the lesson content
                    </div>
                </div>

                <!-- Lesson Content -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-file-alt"></i>
                        Lesson Content
                    </label>
                    <textarea 
                        name="content" 
                        placeholder="Enter the main content of your lesson. You can include explanations, examples, and key points..." 
                        class="form-input"
                    ></textarea>
                    <div class="form-help">
                        <i class="fas fa-lightbulb"></i>
                        Use clear formatting, headings, and examples to make the content easy to understand
                    </div>
                </div>

                <!-- Video URL -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-video"></i>
                        Video URL (Optional)
                    </label>
                    <div class="input-with-icon">
                        <input 
                            type="url" 
                            name="video_url" 
                            placeholder="Paste YouTube, Vimeo, or direct video URL" 
                            class="form-input"
                        >
                        <i class="fas fa-link input-icon"></i>
                    </div>
                    <div class="form-help">
                        <i class="fas fa-lightbulb"></i>
                        Supports YouTube, Vimeo, or direct MP4 links. Leave empty if no video is needed.
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" name="add" class="submit-btn">
                        <i class="fas fa-plus-circle"></i>
                        Add Lesson
                    </button>
                    <button type="reset" class="reset-btn">
                        <i class="fas fa-redo"></i>
                        Clear Form
                    </button>
                </div>
            </form>

            <!-- Features Section -->
            <div class="feature-cards">
                <div class="feature-card">
                    <i class="fas fa-graduation-cap"></i>
                    <h4>Engage Students</h4>
                    <p>Create interactive lessons with multimedia content to keep students engaged and motivated.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h4>Track Progress</h4>
                    <p>Monitor student progress and completion rates for each lesson you create.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-clock"></i>
                    <h4>Save Time</h4>
                    <p>Create once, use forever. Lessons can be reused across multiple semesters.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form validation and enhancement
        document.getElementById('lessonForm').addEventListener('submit', function(e) {
            const title = this.querySelector('input[name="title"]');
            const content = this.querySelector('textarea[name="content"]');
            
            if (title.value.trim().length < 5) {
                e.preventDefault();
                alert('Please enter a lesson title with at least 5 characters.');
                title.focus();
                return;
            }
            
            if (content.value.trim().length < 20) {
                if (!confirm('The lesson content is quite short. Are you sure you want to proceed?')) {
                    e.preventDefault();
                    content.focus();
                }
            }
        });

        // Auto-resize textarea
        const textarea = document.querySelector('textarea[name="content"]');
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Clear form confirmation
        document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to clear all form fields?')) {
                e.preventDefault();
            }
        });

        // Focus on title field on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('input[name="title"]').focus();
        });
    </script>
</body>
</html>