<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'student') die("Access Denied");

$student_id = $_SESSION['user_id'];

$sql = "
SELECT c.*, u.name AS faculty_name
FROM courses c
JOIN users u ON c.faculty_id = u.id
WHERE c.status = 'published'
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses - Student Dashboard</title>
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
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .header h1 {
            color: #2d3748;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header h1 i {
            color: #4f46e5;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .back-btn:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.4);
        }

        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-item {
            text-align: center;
            padding: 15px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #4f46e5;
            line-height: 1;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.95rem;
            margin-top: 8px;
        }

        .courses-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .course-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }

        .course-header {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
            padding: 20px;
            position: relative;
        }

        .course-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .course-code {
            font-size: 0.9rem;
            opacity: 0.9;
            background: rgba(255, 255, 255, 0.15);
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .course-body {
            padding: 25px;
        }

        .course-info {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .faculty-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .faculty-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .faculty-details h4 {
            font-size: 1rem;
            color: #2d3748;
            margin-bottom: 4px;
        }

        .faculty-details p {
            font-size: 0.85rem;
            color: #64748b;
        }

        .course-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .detail-item {
            text-align: center;
        }

        .detail-label {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
        }

        .action-section {
            text-align: center;
        }

        .enroll-btn {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            text-align: center;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .enroll-btn:hover {
            background: linear-gradient(90deg, #0da271, #2bb884);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        }

        .enrolled-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            background: #e2e8f0;
            color: #4a5568;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            justify-content: center;
        }

        .enrolled-badge i {
            color: #10b981;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 40px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .empty-state i {
            font-size: 4rem;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #4a5568;
            margin-bottom: 10px;
            font-size: 1.5rem;
        }

        .empty-state p {
            color: #718096;
            max-width: 500px;
            margin: 0 auto 30px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats-card {
                flex-direction: column;
                gap: 20px;
            }
            
            .courses-container {
                grid-template-columns: 1fr;
            }
            
            .course-details {
                flex-wrap: wrap;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .course-body {
                padding: 20px;
            }
            
            .enroll-btn, .enrolled-badge {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-book-open"></i> Available Courses</h1>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <?php 
        $totalCourses = $result->num_rows;
        $enrolledCount = 0;
        
        // Reset pointer to beginning for second loop
        $result->data_seek(0);
        ?>
        
        <div class="stats-card">
            <div class="stat-item">
                <div class="stat-number"><?= $totalCourses ?></div>
                <div class="stat-label">Total Courses</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">
                    <?php 
                    // Count enrolled courses
                    while ($row = $result->fetch_assoc()) {
                        $check = $conn->query("SELECT id FROM enrollments WHERE student_id=$student_id AND course_id={$row['id']}");
                        if ($check->num_rows > 0) $enrolledCount++;
                    }
                    echo $enrolledCount;
                    
                    // Reset pointer for main display
                    $result->data_seek(0);
                    ?>
                </div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $totalCourses - $enrolledCount ?></div>
                <div class="stat-label">Available to Enroll</div>
            </div>
        </div>

        <div class="courses-container">
            <?php if ($totalCourses > 0): ?>
                <?php while ($row = $result->fetch_assoc()): 
                    $check = $conn->query("SELECT id FROM enrollments WHERE student_id=$student_id AND course_id={$row['id']}");
                    $enrolled = $check->num_rows > 0;
                    
                    // Get faculty initials for avatar
                    $facultyName = $row['faculty_name'];
                    $initials = '';
                    $nameParts = explode(' ', $facultyName);
                    foreach ($nameParts as $part) {
                        $initials .= strtoupper(substr($part, 0, 1));
                    }
                    $initials = substr($initials, 0, 2);
                ?>
                <div class="course-card">
                    <div class="course-header">
                        <div class="course-title"><?= htmlspecialchars($row['title']) ?></div>
                        <span class="course-code"><?= isset($row['code']) ? $row['code'] : 'CS-' . $row['id'] ?></span>
                    </div>
                    
                    <div class="course-body">
                        <div class="course-info">
                            <div class="faculty-info">
                                <div class="faculty-avatar"><?= $initials ?></div>
                                <div class="faculty-details">
                                    <h4>Prof. <?= htmlspecialchars($row['faculty_name']) ?></h4>
                                    <p>Course Instructor</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="course-details">
                            <div class="detail-item">
                                <div class="detail-label">Credits</div>
                                <div class="detail-value"><?= isset($row['credits']) ? $row['credits'] : '3' ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Duration</div>
                                <div class="detail-value">15 Weeks</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Level</div>
                                <div class="detail-value"><?= isset($row['level']) ? $row['level'] : 'Undergraduate' ?></div>
                            </div>
                        </div>
                        
                        <div class="action-section">
                            <?php if ($enrolled): ?>
                                <div class="enrolled-badge">
                                    <i class="fas fa-check-circle"></i> Already Enrolled
                                </div>
                            <?php else: ?>
                                <a href="enroll.php?course_id=<?= $row['id'] ?>" class="enroll-btn">
                                    <i class="fas fa-user-plus"></i> Enroll Now
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-book"></i>
                    <h3>No Courses Available</h3>
                    <p>There are currently no published courses available for enrollment. Please check back later or contact the administration.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>