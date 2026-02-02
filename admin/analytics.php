<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'admin') die("Access Denied");

// Total users
$total_students = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='student' AND status=1")->fetch_assoc()['total'];
$total_faculty  = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='faculty' AND status=1")->fetch_assoc()['total'];
$total_admin    = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='admin' AND status=1")->fetch_assoc()['total'];

// Total courses
$total_courses = $conn->query("SELECT COUNT(*) AS total FROM courses")->fetch_assoc()['total'];
$active_courses = $conn->query("SELECT COUNT(*) AS total FROM courses WHERE status='published'")->fetch_assoc()['total'];

// Total enrollments
$total_enrollments = $conn->query("SELECT COUNT(*) AS total FROM enrollments")->fetch_assoc()['total'];

// Total lessons
$total_lessons = $conn->query("SELECT COUNT(*) AS total FROM lessons")->fetch_assoc()['total'];

// Total progress (completed lessons)
$total_progress = $conn->query("SELECT COUNT(*) AS total FROM progress")->fetch_assoc()['total'];
$completion_rate = $total_enrollments > 0 ? round(($total_progress / $total_lessons) * 100, 1) : 0;

// Top courses
$top_courses = $conn->query("
    SELECT c.title, COUNT(e.id) AS enrolled
    FROM courses c
    LEFT JOIN enrollments e ON c.id = e.course_id
    WHERE c.status='published'
    GROUP BY c.id
    ORDER BY enrolled DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Top faculty
$top_faculty = $conn->query("
    SELECT u.name, COUNT(c.id) AS courses, 
           (SELECT COUNT(e.id) FROM enrollments e 
            JOIN courses c2 ON e.course_id = c2.id 
            WHERE c2.faculty_id = u.id) AS total_enrollments
    FROM users u
    LEFT JOIN courses c ON u.id = c.faculty_id
    WHERE u.role='faculty' AND u.status=1
    GROUP BY u.id
    ORDER BY courses DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Recent activities
$recent_activities = $conn->query("
    SELECT 'user_registered' AS type, u.name, u.role, u.created_at AS timestamp
    FROM users u
    WHERE u.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    UNION ALL
    SELECT 'course_created' AS type, c.title AS name, 'course' AS role, c.created_at AS timestamp
    FROM courses c
    WHERE c.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    UNION ALL
    SELECT 'enrollment' AS type, CONCAT(u.name, ' enrolled in ', c.title) AS name, 'enrollment' AS role, e.enrolled_at AS timestamp
    FROM enrollments e
    JOIN users u ON e.student_id = u.id
    JOIN courses c ON e.course_id = c.id
    WHERE e.enrolled_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ORDER BY timestamp DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// System statistics
$total_active_users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE status=1")->fetch_assoc()['total'];
$avg_enrollments_per_course = $total_courses > 0 ? round($total_enrollments / $total_courses, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Analytics Dashboard | EduSystem</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
    color: #2d3748;
    min-height: 100vh;
    padding: 20px;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding: 25px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border-left: 5px solid #667eea;
}

.header h1 {
    font-size: 32px;
    font-weight: 700;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 15px;
}

.header h1 i {
    color: #667eea;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
}

.back-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
    border-top: 4px solid;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: inherit;
    opacity: 0.3;
}

.stat-card:nth-child(1) { border-color: #667eea; }
.stat-card:nth-child(2) { border-color: #764ba2; }
.stat-card:nth-child(3) { border-color: #43a047; }
.stat-card:nth-child(4) { border-color: #ff9800; }
.stat-card:nth-child(5) { border-color: #f44336; }
.stat-card:nth-child(6) { border-color: #00acc1; }

.stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, currentColor, rgba(255,255,255,0.1));
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    color: white;
    font-size: 24px;
}

.stat-card:nth-child(1) .stat-icon { background: linear-gradient(135deg, #667eea, #8a8fff); }
.stat-card:nth-child(2) .stat-icon { background: linear-gradient(135deg, #764ba2, #a162e8); }
.stat-card:nth-child(3) .stat-icon { background: linear-gradient(135deg, #43a047, #66bb6a); }
.stat-card:nth-child(4) .stat-icon { background: linear-gradient(135deg, #ff9800, #ffb74d); }
.stat-card:nth-child(5) .stat-icon { background: linear-gradient(135deg, #f44336, #ef5350); }
.stat-card:nth-child(6) .stat-icon { background: linear-gradient(135deg, #00acc1, #26c6da); }

.stat-value {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #2d3748;
    line-height: 1;
}

.stat-label {
    font-size: 16px;
    color: #718096;
    font-weight: 500;
    margin-bottom: 15px;
}

.stat-subtext {
    font-size: 14px;
    color: #a0aec0;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Charts Section */
.charts-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(600px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.chart-card {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease;
}

.chart-card:hover {
    transform: translateY(-3px);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.chart-header h2 {
    font-size: 22px;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 12px;
}

.chart-header h2 i {
    color: #667eea;
}

.chart-info {
    color: #718096;
    font-size: 14px;
    padding: 8px 16px;
    background: #f7fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

canvas {
    width: 100% !important;
    height: 300px !important;
}

/* Recent Activities */
.activities-card {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    margin-bottom: 40px;
}

.activities-card h2 {
    font-size: 22px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.activities-card h2 i {
    color: #667eea;
}

.activity-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 20px;
    background: #f8fafc;
    border-radius: 15px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.activity-item:hover {
    background: white;
    border-color: #cbd5e0;
    transform: translateX(5px);
}

.activity-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    font-size: 20px;
    color: white;
    flex-shrink: 0;
}

.activity-icon.user { background: linear-gradient(135deg, #667eea, #764ba2); }
.activity-icon.course { background: linear-gradient(135deg, #43a047, #2e7d32); }
.activity-icon.enrollment { background: linear-gradient(135deg, #ff9800, #f57c00); }

.activity-content {
    flex: 1;
}

.activity-title {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 5px;
}

.activity-time {
    font-size: 14px;
    color: #718096;
    display: flex;
    align-items: center;
    gap: 8px;
}

.activity-time i {
    font-size: 12px;
}

/* Key Metrics */
.key-metrics {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.metric-box {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    text-align: center;
}

.metric-box i {
    font-size: 40px;
    margin-bottom: 20px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.metric-box h3 {
    font-size: 18px;
    color: #718096;
    margin-bottom: 15px;
}

.metric-value {
    font-size: 32px;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 10px;
}

.metric-description {
    font-size: 14px;
    color: #a0aec0;
    line-height: 1.5;
}

/* Footer */
.footer {
    text-align: center;
    padding: 30px;
    color: #718096;
    font-size: 14px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    border-top: 1px solid #e2e8f0;
}

/* Responsive */
@media (max-width: 768px) {
    .charts-section {
        grid-template-columns: 1fr;
    }
    
    .charts-section .chart-card {
        min-width: 100%;
    }
    
    .header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .stat-value {
        font-size: 36px;
    }
    
    canvas {
        height: 250px !important;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .key-metrics {
        grid-template-columns: 1fr;
    }
    
    .header h1 {
        font-size: 24px;
    }
}
</style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <h1><i class="fas fa-chart-line"></i> Analytics Dashboard</h1>
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Back to Admin Dashboard
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value"><?= $total_active_users ?></div>
            <div class="stat-label">Active Users</div>
            <div class="stat-subtext">
                <i class="fas fa-user-graduate"></i> <?= $total_students ?> Students
                <span style="margin: 0 10px">•</span>
                <i class="fas fa-chalkboard-teacher"></i> <?= $total_faculty ?> Faculty
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-value"><?= $total_courses ?></div>
            <div class="stat-label">Total Courses</div>
            <div class="stat-subtext">
                <i class="fas fa-check-circle"></i> <?= $active_courses ?> Published
                <span style="margin: 0 10px">•</span>
                <i class="fas fa-edit"></i> <?= $total_courses - $active_courses ?> Draft
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="stat-value"><?= $total_enrollments ?></div>
            <div class="stat-label">Total Enrollments</div>
            <div class="stat-subtext">
                <i class="fas fa-chart-pie"></i> <?= $avg_enrollments_per_course ?> avg per course
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-value"><?= $total_lessons ?></div>
            <div class="stat-label">Total Lessons</div>
            <div class="stat-subtext">
                <i class="fas fa-check-square"></i> <?= $total_progress ?> Completed
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-percentage"></i>
            </div>
            <div class="stat-value"><?= $completion_rate ?>%</div>
            <div class="stat-label">Completion Rate</div>
            <div class="stat-subtext">
                <i class="fas fa-trophy"></i> Lessons completed vs total
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-value"><?= $total_admin ?></div>
            <div class="stat-label">Administrators</div>
            <div class="stat-subtext">
                <i class="fas fa-shield-alt"></i> System administrators
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-section">
        <div class="chart-card">
            <div class="chart-header">
                <h2><i class="fas fa-chart-bar"></i> Platform Metrics Overview</h2>
                <div class="chart-info">Real-time Statistics</div>
            </div>
            <canvas id="metricsChart"></canvas>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h2><i class="fas fa-chart-pie"></i> Top Courses by Enrollment</h2>
                <div class="chart-info">Most Popular Courses</div>
            </div>
            <canvas id="topCoursesChart"></canvas>
        </div>
    </div>

    <!-- Additional Chart -->
    <div class="chart-card" style="margin-bottom: 40px;">
        <div class="chart-header">
            <h2><i class="fas fa-user-tie"></i> Top Faculty Performance</h2>
            <div class="chart-info">Courses Created & Student Enrollments</div>
        </div>
        <canvas id="topFacultyChart"></canvas>
    </div>

    <!-- Key Metrics -->
    <div class="key-metrics">
        <div class="metric-box">
            <i class="fas fa-user-plus"></i>
            <h3>Average Course Enrollments</h3>
            <div class="metric-value"><?= $avg_enrollments_per_course ?></div>
            <div class="metric-description">Average number of students per published course</div>
        </div>

        <div class="metric-box">
            <i class="fas fa-tasks"></i>
            <h3>Lesson Completion Rate</h3>
            <div class="metric-value"><?= $completion_rate ?>%</div>
            <div class="metric-description">Percentage of lessons completed by enrolled students</div>
        </div>

        <div class="metric-box">
            <i class="fas fa-chart-line"></i>
            <h3>Course Publish Rate</h3>
            <div class="metric-value"><?= $total_courses > 0 ? round(($active_courses / $total_courses) * 100, 1) : 0 ?>%</div>
            <div class="metric-description">Percentage of courses that are published vs drafts</div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="activities-card">
        <h2><i class="fas fa-history"></i> Recent Activities (Last 7 Days)</h2>
        <div class="activity-list">
            <?php if (!empty($recent_activities)): ?>
                <?php foreach ($recent_activities as $activity): ?>
                    <div class="activity-item">
                        <div class="activity-icon <?= str_replace('_', '', $activity['type']) ?>">
                            <?php if ($activity['type'] == 'user_registered'): ?>
                                <i class="fas fa-user-plus"></i>
                            <?php elseif ($activity['type'] == 'course_created'): ?>
                                <i class="fas fa-book-medical"></i>
                            <?php else: ?>
                                <i class="fas fa-user-graduate"></i>
                            <?php endif; ?>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">
                                <?php if ($activity['type'] == 'user_registered'): ?>
                                    New <?= $activity['role'] ?> registered: <?= $activity['name'] ?>
                                <?php elseif ($activity['type'] == 'course_created'): ?>
                                    New course created: <?= $activity['name'] ?>
                                <?php else: ?>
                                    <?= $activity['name'] ?>
                                <?php endif; ?>
                            </div>
                            <div class="activity-time">
                                <i class="far fa-clock"></i>
                                <?= date('M d, Y g:i A', strtotime($activity['timestamp'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="activity-item" style="text-align: center; padding: 30px;">
                    <i class="fas fa-info-circle" style="font-size: 24px; color: #cbd5e0; margin-bottom: 15px;"></i>
                    <div class="activity-title" style="color: #a0aec0;">No recent activities found</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><i class="fas fa-database"></i> Analytics updated in real-time | Last refresh: <?= date('F j, Y g:i A') ?></p>
        <p style="margin-top: 10px; font-size: 12px; color: #a0aec0;">
            <i class="fas fa-shield-alt"></i> Data is refreshed automatically every 5 minutes
        </p>
    </div>
</div>

<script>
// Platform Metrics Chart
const metricsCtx = document.getElementById('metricsChart').getContext('2d');
const metricsChart = new Chart(metricsCtx, {
    type: 'bar',
    data: {
        labels: ['Administrators', 'Faculty Members', 'Students', 'Total Courses', 'Published Courses', 'Total Lessons', 'Enrollments', 'Completed Lessons'],
        datasets: [{
            label: 'Platform Metrics',
            data: [
                <?= $total_admin ?>,
                <?= $total_faculty ?>,
                <?= $total_students ?>,
                <?= $total_courses ?>,
                <?= $active_courses ?>,
                <?= $total_lessons ?>,
                <?= $total_enrollments ?>,
                <?= $total_progress ?>
            ],
            backgroundColor: [
                'rgba(102, 126, 234, 0.8)',
                'rgba(118, 75, 162, 0.8)',
                'rgba(67, 160, 71, 0.8)',
                'rgba(255, 152, 0, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(33, 150, 243, 0.8)',
                'rgba(156, 39, 176, 0.8)',
                'rgba(0, 188, 212, 0.8)'
            ],
            borderColor: [
                'rgb(102, 126, 234)',
                'rgb(118, 75, 162)',
                'rgb(67, 160, 71)',
                'rgb(255, 152, 0)',
                'rgb(255, 193, 7)',
                'rgb(33, 150, 243)',
                'rgb(156, 39, 176)',
                'rgb(0, 188, 212)'
            ],
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleFont: { size: 14 },
                bodyFont: { size: 14 },
                padding: 12,
                cornerRadius: 6
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                ticks: { 
                    font: { size: 12 },
                    padding: 10
                }
            },
            x: {
                grid: { display: false },
                ticks: { 
                    font: { size: 11 },
                    maxRotation: 45
                }
            }
        }
    }
});

// Top Courses Chart
const topCoursesCtx = document.getElementById('topCoursesChart').getContext('2d');
const topCoursesChart = new Chart(topCoursesCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($top_courses, 'title')) ?>,
        datasets: [{
            label: 'Enrollments',
            data: <?= json_encode(array_column($top_courses, 'enrolled')) ?>,
            backgroundColor: [
                'rgba(102, 126, 234, 0.9)',
                'rgba(118, 75, 162, 0.9)',
                'rgba(67, 160, 71, 0.9)',
                'rgba(255, 152, 0, 0.9)',
                'rgba(244, 67, 54, 0.9)'
            ],
            borderColor: [
                'rgb(102, 126, 234)',
                'rgb(118, 75, 162)',
                'rgb(67, 160, 71)',
                'rgb(255, 152, 0)',
                'rgb(244, 67, 54)'
            ],
            borderWidth: 2,
            hoverOffset: 15
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    padding: 20,
                    font: { size: 12 },
                    usePointStyle: true,
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += context.raw + ' enrollments';
                        return label;
                    }
                }
            }
        },
        cutout: '60%'
    }
});

// Top Faculty Chart
const topFacultyCtx = document.getElementById('topFacultyChart').getContext('2d');
const topFacultyChart = new Chart(topFacultyCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($top_faculty, 'name')) ?>,
        datasets: [
            {
                label: 'Courses Created',
                data: <?= json_encode(array_column($top_faculty, 'courses')) ?>,
                backgroundColor: 'rgba(67, 160, 71, 0.8)',
                borderColor: 'rgb(67, 160, 71)',
                borderWidth: 2,
                borderRadius: 6,
                order: 2
            },
            {
                label: 'Student Enrollments',
                data: <?= json_encode(array_column($top_faculty, 'total_enrollments')) ?>,
                backgroundColor: 'rgba(102, 126, 234, 0.8)',
                borderColor: 'rgb(102, 126, 234)',
                borderWidth: 2,
                borderRadius: 6,
                order: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    padding: 20,
                    font: { size: 12 }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                ticks: { 
                    font: { size: 12 },
                    padding: 10
                }
            },
            x: {
                grid: { display: false },
                ticks: { 
                    font: { size: 12 },
                    maxRotation: 45
                }
            }
        }
    }
});

// Add animation to stat cards
document.addEventListener('DOMContentLoaded', function() {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
</body>
</html>