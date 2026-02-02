<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'admin') die("Access Denied");

$sql = "
SELECT c.*, u.name AS faculty_name
FROM courses c
JOIN users u ON c.faculty_id = u.id
ORDER BY c.created_at DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eaeaea;
        }

        .header h2 {
            color: #2d3748;
            font-size: 28px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header h2 i {
            color: #4361ee;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.2);
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }

        .back-btn:active {
            transform: translateY(0);
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(226, 232, 240, 0.6);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 14px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .stat-card .count {
            font-size: 36px;
            font-weight: 700;
            color: #4361ee;
            line-height: 1;
        }

        .courses-table-container {
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid #eaeaea;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 800px;
        }

        thead {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
        }

        thead tr {
            border-radius: 15px 15px 0 0;
            overflow: hidden;
        }

        th {
            padding: 20px 15px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }

        th:first-child {
            border-radius: 15px 0 0 0;
        }

        th:last-child {
            border-radius: 0 15px 0 0;
        }

        tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f1f5f9;
        }

        tbody tr:hover {
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        td {
            padding: 20px 15px;
            color: #475569;
            font-size: 15px;
            border: none;
            vertical-align: middle;
        }

        .course-title {
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .course-title i {
            color: #4361ee;
            font-size: 18px;
        }

        .faculty-name {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .faculty-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-published {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .status-draft {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .action-btn.publish {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .action-btn.unpublish {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .action-btn.publish:hover {
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .action-btn.unpublish:hover {
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        .no-courses {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .no-courses i {
            font-size: 48px;
            color: #cbd5e1;
            margin-bottom: 20px;
            display: block;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
            padding-top: 20px;
            border-top: 1px solid #eaeaea;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .header h2 {
                font-size: 24px;
            }
            
            th, td {
                padding: 15px 10px;
                font-size: 14px;
            }
            
            .stat-card .count {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .action-btn {
                padding: 8px 15px;
                font-size: 12px;
            }
            
            .status-badge {
                padding: 6px 12px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>
                <i class="fas fa-book-open"></i>
                Manage Courses
            </h2>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>

        <?php
        // Count courses by status
        $published_count = 0;
        $draft_count = 0;
        $total_count = 0;
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $total_count++;
                if ($row['status'] === 'published') {
                    $published_count++;
                } else {
                    $draft_count++;
                }
            }
            // Reset pointer for main loop
            $result->data_seek(0);
        }
        ?>

        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total Courses</h3>
                <div class="count"><?= $total_count ?></div>
            </div>
            <div class="stat-card">
                <h3>Published</h3>
                <div class="count"><?= $published_count ?></div>
            </div>
            <div class="stat-card">
                <h3>Drafts</h3>
                <div class="count"><?= $draft_count ?></div>
            </div>
        </div>

        <div class="courses-table-container">
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Faculty</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <div class="course-title">
                                    <i class="fas fa-book"></i>
                                    <?= htmlspecialchars($row['title']) ?>
                                </div>
                            </td>
                            <td>
                                <div class="faculty-name">
                                    <div class="faculty-icon">
                                        <?= strtoupper(substr($row['faculty_name'], 0, 2)) ?>
                                    </div>
                                    <?= htmlspecialchars($row['faculty_name']) ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'published') { ?>
                                    <span class="status-badge status-published">
                                        <i class="fas fa-check-circle"></i>
                                        Published
                                    </span>
                                <?php } else { ?>
                                    <span class="status-badge status-draft">
                                        <i class="fas fa-edit"></i>
                                        Draft
                                    </span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'draft') { ?>
                                    <a href="toggle_course.php?id=<?= $row['id'] ?>&action=publish" 
                                       class="action-btn publish">
                                        <i class="fas fa-upload"></i>
                                        Publish
                                    </a>
                                <?php } else { ?>
                                    <a href="toggle_course.php?id=<?= $row['id'] ?>&action=unpublish" 
                                       class="action-btn unpublish">
                                        <i class="fas fa-download"></i>
                                        Unpublish
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-courses">
                    <i class="fas fa-book-open"></i>
                    <h3>No Courses Found</h3>
                    <p>There are no courses in the system yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer">
            <p>EduSystem LMS • Course Management • Last updated: <?= date('F j, Y') ?></p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add subtle hover effects
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s ease';
                });
            });

            // Add confirmation for unpublish action
            const unpublishLinks = document.querySelectorAll('.action-btn.unpublish');
            unpublishLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to unpublish this course? Students will no longer be able to access it.')) {
                        e.preventDefault();
                    }
                });
            });

            // Add loading state to action buttons
            const actionButtons = document.querySelectorAll('.action-btn');
            actionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                    this.style.opacity = '0.8';
                    this.style.cursor = 'wait';
                    
                    // Reset after 3 seconds in case of error
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.style.opacity = '1';
                        this.style.cursor = 'pointer';
                    }, 3000);
                });
            });

            // Add animation to stats cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100 + 300);
            });
        });
    </script>
</body>
</html>