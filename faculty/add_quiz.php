<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'faculty') die("Access Denied");

$lesson_id = $_GET['lesson_id'] ?? null;

if (!$lesson_id) {
    die("Lesson ID missing. Open this page from lesson list.");
}

// Get lesson info
$lesson = $conn->query("
    SELECT l.*, c.title as course_title 
    FROM lessons l 
    JOIN courses c ON l.course_id = c.id 
    WHERE l.id = $lesson_id
")->fetch_assoc();

$success = '';
if (isset($_POST['add'])) {
    $q  = $_POST['question'];
    $a  = $_POST['a'];
    $b  = $_POST['b'];
    $c  = $_POST['c'];
    $d  = $_POST['d'];
    $ca = $_POST['correct'];

    $stmt = $conn->prepare(
        "INSERT INTO quizzes 
        (lesson_id, question, option_a, option_b, option_c, option_d, correct_option)
        VALUES (?,?,?,?,?,?,?)"
    );
    $stmt->bind_param("issssss", $lesson_id, $q, $a, $b, $c, $d, $ca);
    if ($stmt->execute()) {
        $success = '<div class="success-message">✅ Quiz question added successfully!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Quiz Question</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            padding: 25px 35px;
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

        .lesson-info {
            padding: 20px 35px;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
        }

        .lesson-info strong {
            color: #4f46e5;
        }

        .form-container {
            padding: 35px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label i {
            color: #4f46e5;
            width: 20px;
        }

        textarea, input, select {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            background: #f8fafc;
        }

        textarea:focus, input:focus, select:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
            line-height: 1.5;
        }

        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 15px;
        }

        .option-input {
            position: relative;
        }

        .option-label {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: #4f46e5;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .option-input input {
            padding-left: 55px;
        }

        .correct-option {
            margin-top: 20px;
        }

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 35px;
        }

        .submit-btn {
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
        }

        .reset-btn {
            background: linear-gradient(90deg, #ef4444, #f87171);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .reset-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        }

        .success-message {
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            padding: 18px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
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

        .quiz-tips {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .quiz-tips h3 {
            color: #92400e;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quiz-tips ul {
            padding-left: 20px;
            color: #92400e;
        }

        .quiz-tips li {
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .container {
                border-radius: 12px;
            }
            
            .header {
                padding: 20px 25px;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .form-container {
                padding: 25px;
            }
            
            .options-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .submit-btn, .reset-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>
                <i class="fas fa-question-circle"></i>
                Add Quiz Question
            </h1>
        </div>

        <!-- Lesson Info -->
        <?php if ($lesson): ?>
            <div class="lesson-info">
                <strong>Course:</strong> <?= htmlspecialchars($lesson['course_title']) ?> • 
                <strong>Lesson:</strong> <?= htmlspecialchars($lesson['title']) ?> • 
                <strong>ID:</strong> #<?= $lesson_id ?>
            </div>
        <?php endif; ?>

        <!-- Success Message -->
        <?php echo $success; ?>

        <!-- Form Container -->
        <div class="form-container">
            <form method="POST" id="quizForm">
                <!-- Question -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-question"></i>
                        Question
                    </label>
                    <textarea name="question" placeholder="Enter your quiz question here..." required></textarea>
                </div>

                <!-- Options -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-list-ol"></i>
                        Answer Options
                    </label>
                    <div class="options-grid">
                        <div class="option-input">
                            <span class="option-label">A</span>
                            <input type="text" name="a" placeholder="Option A" required>
                        </div>
                        <div class="option-input">
                            <span class="option-label">B</span>
                            <input type="text" name="b" placeholder="Option B" required>
                        </div>
                        <div class="option-input">
                            <span class="option-label">C</span>
                            <input type="text" name="c" placeholder="Option C" required>
                        </div>
                        <div class="option-input">
                            <span class="option-label">D</span>
                            <input type="text" name="d" placeholder="Option D" required>
                        </div>
                    </div>
                </div>

                <!-- Correct Answer -->
                <div class="form-group correct-option">
                    <label class="form-label">
                        <i class="fas fa-check-circle"></i>
                        Correct Answer
                    </label>
                    <select name="correct" required>
                        <option value="">Select correct option</option>
                        <option value="A">Option A</option>
                        <option value="B">Option B</option>
                        <option value="C">Option C</option>
                        <option value="D">Option D</option>
                    </select>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" name="add" class="submit-btn">
                        <i class="fas fa-plus-circle"></i>
                        Add Question
                    </button>
                    <button type="reset" class="reset-btn">
                        <i class="fas fa-redo"></i>
                        Clear Form
                    </button>
                </div>
            </form>

            <!-- Tips -->
            <div class="quiz-tips">
                <h3><i class="fas fa-lightbulb"></i> Tips for Good Quiz Questions</h3>
                <ul>
                    <li>Make questions clear and unambiguous</li>
                    <li>Ensure only one correct answer</li>
                    <li>Make all options plausible</li>
                    <li>Avoid trick questions</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.getElementById('quizForm').addEventListener('submit', function(e) {
            const question = this.querySelector('textarea[name="question"]');
            const correct = this.querySelector('select[name="correct"]');
            
            if (question.value.trim().length < 10) {
                e.preventDefault();
                alert('Please enter a question with at least 10 characters.');
                question.focus();
                return;
            }
            
            if (!correct.value) {
                e.preventDefault();
                alert('Please select the correct answer.');
                correct.focus();
                return;
            }
        });

        // Auto-resize textarea
        const textarea = document.querySelector('textarea[name="question"]');
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Reset confirmation
        document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to clear all form fields?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>