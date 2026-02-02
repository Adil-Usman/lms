<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'student') die("Access Denied");

$lesson_id = $_GET['lesson_id'];

// Get lesson info
$lesson = $conn->query("
    SELECT l.*, c.title as course_title 
    FROM lessons l 
    JOIN courses c ON l.course_id = c.id 
    WHERE l.id = $lesson_id
")->fetch_assoc();

$quiz = $conn->query(
    "SELECT * FROM quizzes WHERE lesson_id=$lesson_id ORDER BY id"
);

$question_count = $quiz->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lesson Quiz</title>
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

        .quiz-info {
            padding: 20px 35px;
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
        }

        .quiz-stats {
            display: flex;
            gap: 30px;
            margin-top: 10px;
        }

        .stat-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #4f46e5;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-text strong {
            display: block;
            color: #334155;
            font-weight: 600;
        }

        .quiz-container {
            padding: 35px;
        }

        .question-container {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px dashed #e2e8f0;
        }

        .question-container:last-child {
            border-bottom: none;
        }

        .question-number {
            display: inline-block;
            background: #4f46e5;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            text-align: center;
            line-height: 32px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .question-text {
            font-size: 1.2rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .options-container {
            display: grid;
            gap: 15px;
        }

        .option-label {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .option-label:hover {
            border-color: #4f46e5;
            background: #f5f3ff;
        }

        .option-label.selected {
            border-color: #10b981;
            background: #ecfdf5;
        }

        .option-radio {
            display: none;
        }

        .option-letter {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: all 0.3s;
        }

        .option-label:hover .option-letter {
            background: #4f46e5;
            color: white;
        }

        .option-label.selected .option-letter {
            background: #10b981;
            color: white;
        }

        .option-text {
            flex: 1;
            color: #475569;
            font-weight: 500;
        }

        .quiz-footer {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .progress-text {
            color: #64748b;
            font-weight: 500;
        }

        .progress-text strong {
            color: #4f46e5;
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

        .warning-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 18px 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #92400e;
        }

        .warning-box i {
            font-size: 1.2rem;
        }

        .time-warning {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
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
            
            .quiz-container {
                padding: 25px;
            }
            
            .quiz-stats {
                flex-direction: column;
                gap: 15px;
            }
            
            .option-label {
                padding: 15px;
            }
            
            .quiz-footer {
                flex-direction: column;
                gap: 20px;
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
                <i class="fas fa-question-circle"></i>
                Lesson Quiz
            </h1>
        </div>

        <!-- Quiz Info -->
        <?php if ($lesson): ?>
            <div class="quiz-info">
                <strong>Course:</strong> <?= htmlspecialchars($lesson['course_title']) ?> • 
                <strong>Lesson:</strong> <?= htmlspecialchars($lesson['title']) ?>
                
                <div class="quiz-stats">
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas fa-question"></i>
                        </div>
                        <div class="stat-text">
                            <strong><?= $question_count ?></strong>
                            <span>Questions</span>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-text">
                            <strong>10 min</strong>
                            <span>Estimated Time</span>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-text">
                            <strong>Required</strong>
                            <span>For Completion</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Warning -->
        <div class="warning-box">
            <i class="fas fa-exclamation-circle"></i>
            <span>Please answer all questions before submitting. You cannot change answers after submission.</span>
        </div>

        <!-- Quiz Container -->
        <form method="POST" action="submit_quiz.php" id="quizForm">
            <input type="hidden" name="lesson_id" value="<?= $lesson_id ?>">
            
            <div class="quiz-container">
                <?php 
                $question_num = 1;
                $quiz->data_seek(0); // Reset pointer
                while ($q = $quiz->fetch_assoc()): 
                ?>
                <div class="question-container">
                    <div class="question-number"><?= $question_num ?></div>
                    
                    <div class="question-text">
                        <?= htmlspecialchars($q['question']) ?>
                    </div>

                    <div class="options-container">
                        <label class="option-label" data-question="<?= $q['id'] ?>" data-option="A">
                            <input class="option-radio" type="radio" name="answer[<?= $q['id'] ?>]" value="A">
                            <div class="option-letter">A</div>
                            <div class="option-text"><?= htmlspecialchars($q['option_a']) ?></div>
                        </label>

                        <label class="option-label" data-question="<?= $q['id'] ?>" data-option="B">
                            <input class="option-radio" type="radio" name="answer[<?= $q['id'] ?>]" value="B">
                            <div class="option-letter">B</div>
                            <div class="option-text"><?= htmlspecialchars($q['option_b']) ?></div>
                        </label>

                        <label class="option-label" data-question="<?= $q['id'] ?>" data-option="C">
                            <input class="option-radio" type="radio" name="answer[<?= $q['id'] ?>]" value="C">
                            <div class="option-letter">C</div>
                            <div class="option-text"><?= htmlspecialchars($q['option_c']) ?></div>
                        </label>

                        <label class="option-label" data-question="<?= $q['id'] ?>" data-option="D">
                            <input class="option-radio" type="radio" name="answer[<?= $q['id'] ?>]" value="D">
                            <div class="option-letter">D</div>
                            <div class="option-text"><?= htmlspecialchars($q['option_d']) ?></div>
                        </label>
                    </div>
                </div>
                <?php 
                $question_num++;
                endwhile; 
                ?>

                <!-- Footer -->
                <div class="quiz-footer">
                    <div class="progress-text">
                        <strong id="answered-count">0</strong> of <?= $question_count ?> questions answered
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i>
                        Submit Quiz
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Option selection
        document.querySelectorAll('.option-label').forEach(label => {
            label.addEventListener('click', function() {
                const questionId = this.dataset.question;
                const option = this.dataset.option;
                
                // Remove selected class from all options in this question
                document.querySelectorAll(`[data-question="${questionId}"]`).forEach(opt => {
                    opt.classList.remove('selected');
                });
                
                // Add selected class to clicked option
                this.classList.add('selected');
                
                // Update radio button
                const radio = this.querySelector('.option-radio');
                radio.checked = true;
                
                // Update progress
                updateProgress();
            });
        });

        // Update progress counter
        function updateProgress() {
            const totalQuestions = <?= $question_count ?>;
            const answered = document.querySelectorAll('.option-radio:checked').length;
            document.getElementById('answered-count').textContent = answered;
        }

        // Form validation
        document.getElementById('quizForm').addEventListener('submit', function(e) {
            const totalQuestions = <?= $question_count ?>;
            const answered = document.querySelectorAll('.option-radio:checked').length;
            
            if (answered < totalQuestions) {
                e.preventDefault();
                const unanswered = totalQuestions - answered;
                alert(`Please answer all questions. You have ${unanswered} unanswered question(s).`);
                return;
            }
            
            if (!confirm('Are you sure you want to submit your quiz? You cannot change answers after submission.')) {
                e.preventDefault();
            }
        });

        // Initialize progress
        updateProgress();

        // Auto-save every 30 seconds (simulated)
        let saveTimer = setInterval(() => {
            const answered = document.querySelectorAll('.option-radio:checked').length;
            if (answered > 0) {
                console.log('Auto-saving progress...');
                // In a real app, you would save to localStorage or send to server
            }
        }, 30000);
    </script>
</body>
</html>