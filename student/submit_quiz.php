<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'student') die("Access Denied");

$student_id = $_SESSION['user_id'];
$lesson_id  = $_POST['lesson_id'];
$answers    = $_POST['answer'];

$score = 0;
$total = count($answers);
$results = [];

foreach ($answers as $quiz_id => $selected) {
    $q = $conn->query(
        "SELECT question, correct_option FROM quizzes WHERE id=$quiz_id"
    )->fetch_assoc();

    $correct = ($selected === $q['correct_option']) ? 1 : 0;
    if ($correct) $score++;
    
    $results[] = [
        'quiz_id' => $quiz_id,
        'question' => $q['question'],
        'selected' => $selected,
        'correct_option' => $q['correct_option'],
        'is_correct' => $correct
    ];

    $stmt = $conn->prepare(
        "INSERT INTO quiz_results 
        (student_id, quiz_id, selected_option, is_correct)
        VALUES (?,?,?,?)"
    );
    $stmt->bind_param("iisi", $student_id, $quiz_id, $selected, $correct);
    $stmt->execute();
}

$percentage = $total > 0 ? round(($score / $total) * 100) : 0;

// Get lesson info
$lesson = $conn->query("
    SELECT l.*, c.title as course_title 
    FROM lessons l 
    JOIN courses c ON l.course_id = c.id 
    WHERE l.id = $lesson_id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            padding: 30px 40px;
            text-align: center;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .header h1 i {
            font-size: 1.8rem;
        }

        .lesson-info {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
        }

        .results-section {
            padding: 40px;
        }

        .score-card {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 16px;
            padding: 35px;
            text-align: center;
            margin-bottom: 40px;
            border-left: 6px solid #4f46e5;
        }

        .score-percentage {
            font-size: 4rem;
            font-weight: 800;
            color: #4f46e5;
            line-height: 1;
            margin-bottom: 10px;
        }

        .score-fraction {
            font-size: 1.8rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 20px;
        }

        .score-message {
            font-size: 1.3rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 15px;
        }

        .score-bar {
            height: 12px;
            background: #e2e8f0;
            border-radius: 6px;
            margin: 25px 0;
            overflow: hidden;
        }

        .score-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 6px;
            width: <?= $percentage ?>%;
        }

        .performance-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 15px;
        }

        .badge-excellent {
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
        }

        .badge-good {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
            color: white;
        }

        .badge-average {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            color: white;
        }

        .badge-poor {
            background: linear-gradient(90deg, #ef4444, #f87171);
            color: white;
        }

        .details-section {
            margin-top: 30px;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: #4f46e5;
        }

        .question-review {
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px dashed #e2e8f0;
        }

        .question-review:last-child {
            border-bottom: none;
        }

        .question-number {
            display: inline-block;
            width: 28px;
            height: 28px;
            background: #4f46e5;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 28px;
            font-weight: 600;
            margin-right: 10px;
        }

        .question-text {
            font-weight: 600;
            color: #334155;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .answer-status {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 500;
        }

        .correct-answer {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border-left: 4px solid #10b981;
        }

        .incorrect-answer {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-left: 4px solid #ef4444;
        }

        .status-icon {
            font-size: 1.2rem;
        }

        .answer-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 15px;
        }

        .answer-box {
            padding: 15px;
            border-radius: 10px;
            background: #f8fafc;
        }

        .answer-box h4 {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .answer-box p {
            color: #334155;
            font-weight: 500;
        }

        .your-answer .answer-box {
            border: 2px solid #e2e8f0;
        }

        .correct-answer .answer-box {
            border: 2px solid #10b981;
            background: rgba(16, 185, 129, 0.05);
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #e2e8f0;
        }

        .btn {
            padding: 16px 35px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.3);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .container {
                border-radius: 16px;
            }
            
            .header {
                padding: 25px 20px;
            }
            
            .header h1 {
                font-size: 1.6rem;
            }
            
            .results-section {
                padding: 25px;
            }
            
            .score-card {
                padding: 25px;
            }
            
            .score-percentage {
                font-size: 3rem;
            }
            
            .answer-details {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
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
                <i class="fas fa-trophy"></i>
                Quiz Results
            </h1>
            <?php if ($lesson): ?>
                <div class="lesson-info">
                    <?= htmlspecialchars($lesson['course_title']) ?> • <?= htmlspecialchars($lesson['title']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Results Section -->
        <div class="results-section">
            <!-- Score Card -->
            <div class="score-card">
                <div class="score-percentage"><?= $percentage ?>%</div>
                <div class="score-fraction"><?= $score ?> / <?= $total ?></div>
                
                <div class="score-bar">
                    <div class="score-fill"></div>
                </div>
                
                <div class="score-message">
                    <?php 
                    if ($percentage >= 80) {
                        echo "Excellent! You've mastered this lesson.";
                        $badge_class = "badge-excellent";
                        $badge_text = "Excellent Performance";
                    } elseif ($percentage >= 60) {
                        echo "Good job! You understand the material well.";
                        $badge_class = "badge-good";
                        $badge_text = "Good Performance";
                    } elseif ($percentage >= 40) {
                        echo "Fair attempt. Review the material to improve.";
                        $badge_class = "badge-average";
                        $badge_text = "Average Performance";
                    } else {
                        echo "Needs improvement. Please review the lesson.";
                        $badge_class = "badge-poor";
                        $badge_text = "Needs Review";
                    }
                    ?>
                </div>
                
                <div class="performance-badge <?= $badge_class ?>">
                    <i class="fas fa-medal"></i>
                    <?= $badge_text ?>
                </div>
            </div>

            <!-- Question Review -->
            <?php if (count($results) > 0): ?>
                <div class="details-section">
                    <h2 class="section-title">
                        <i class="fas fa-list-check"></i>
                        Question Review
                    </h2>
                    
                    <?php foreach ($results as $index => $result): ?>
                        <div class="question-review">
                            <div>
                                <span class="question-number"><?= $index + 1 ?></span>
                                <span class="question-text"><?= htmlspecialchars($result['question']) ?></span>
                            </div>
                            
                            <div class="answer-status <?= $result['is_correct'] ? 'correct-answer' : 'incorrect-answer' ?>">
                                <i class="fas <?= $result['is_correct'] ? 'fa-check-circle' : 'fa-times-circle' ?> status-icon"></i>
                                <span>
                                    <?= $result['is_correct'] ? 'Correct!' : 'Incorrect' ?> 
                                    You selected option <?= $result['selected'] ?>
                                </span>
                            </div>
                            
                            <div class="answer-details">
                                <div class="your-answer">
                                    <div class="answer-box">
                                        <h4>YOUR ANSWER</h4>
                                        <p>Option <?= $result['selected'] ?></p>
                                    </div>
                                </div>
                                <div class="correct-answer">
                                    <div class="answer-box">
                                        <h4>CORRECT ANSWER</h4>
                                        <p>Option <?= $result['correct_option'] ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="fas fa-home"></i>
                    Back to Dashboard
                </a>
                <a href="view_lesson.php?lesson_id=<?= $lesson_id ?>" class="btn btn-secondary">
                    <i class="fas fa-book-open"></i>
                    Review Lesson
                </a>
            </div>
        </div>
    </div>

    <script>
        // Animate score bar
        document.addEventListener('DOMContentLoaded', function() {
            const scoreFill = document.querySelector('.score-fill');
            const currentWidth = scoreFill.style.width;
            scoreFill.style.width = '0';
            
            setTimeout(() => {
                scoreFill.style.width = currentWidth;
            }, 300);
        });

        // Print results (optional)
        function printResults() {
            window.print();
        }
    </script>
</body>
</html>