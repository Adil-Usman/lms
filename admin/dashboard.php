<?php
session_start();
if ($_SESSION['role'] !== 'admin') die("Access Denied");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4ade80;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --sidebar-width: 250px;
            --header-height: 70px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f5f7fb;
            color: var(--dark-color);
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            color: white;
            position: fixed;
            height: 100vh;
            padding: 20px 0;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }
        
        .logo-container {
            padding: 0 20px 30px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 700;
        }
        
        .logo i {
            margin-right: 10px;
            color: var(--accent-color);
        }
        
        .nav-links {
            list-style: none;
            padding: 0 15px;
        }
        
        .nav-links li {
            margin-bottom: 8px;
        }
        
        .nav-links a {
            display: flex;
            align-items: center;
            padding: 14px 15px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover, .nav-links a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .nav-links i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        
        .logout-link {
            position: absolute;
            bottom: 30px;
            width: calc(100% - 40px);
            left: 20px;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eaeaea;
        }
        
        .header h1 {
            color: var(--secondary-color);
            font-size: 32px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }
        
        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        
        .card-1 .card-icon {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }
        
        .card-2 .card-icon {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--accent-color);
        }
        
        .card-3 .card-icon {
            background-color: rgba(74, 222, 128, 0.1);
            color: var(--success-color);
        }
        
        .card-4 .card-icon {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
        }
        
        .card h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        
        .card p {
            color: #6c757d;
            line-height: 1.6;
        }
        
        /* Quick Actions */
        .quick-actions {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }
        
        .quick-actions h2 {
            margin-bottom: 25px;
            color: var(--secondary-color);
        }
        
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            background-color: #f8f9fa;
            border-radius: 8px;
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #eaeaea;
        }
        
        .action-btn:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(67, 97, 238, 0.2);
        }
        
        .action-btn i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        /* Recent Activity */
        .recent-activity {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .recent-activity h2 {
            margin-bottom: 25px;
            color: var(--secondary-color);
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(67, 97, 238, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--primary-color);
        }
        
        .activity-content h4 {
            margin-bottom: 5px;
            font-size: 16px;
        }
        
        .activity-content p {
            color: #6c757d;
            font-size: 14px;
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            padding-top: 20px;
            border-top: 1px solid #eaeaea;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .logo span, .nav-links a span {
                display: none;
            }
            
            .logo i, .nav-links i {
                margin-right: 0;
                width: 100%;
                font-size: 24px;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .nav-links a {
                justify-content: center;
                padding: 20px 0;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <span>EduAdmin</span>
            </div>
        </div>
        
        <ul class="nav-links">
            <li><a href="#" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a href="manage_courses.php"><i class="fas fa-book-open"></i> <span>Manage Courses</span></a></li>
            <li><a href="add_user.php"><i class="fas fa-user-plus"></i> <span>Add Users</span></a></li>
            <li><a href="analytics.php"><i class="fas fa-chart-line"></i> <span>Analytics</span></a></li>
            <li><a href="../logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h1>Admin Dashboard</h1>
            <div class="user-info">
                <div class="user-avatar">A</div>
                <div>
                    <h3>Administrator</h3>
                    <p>Welcome back!</p>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <div class="card card-1">
                <div class="card-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3>Manage Courses</h3>
                <p>Create, edit, or remove courses from the system. Manage course content and assignments.</p>
            </div>
            
            <div class="card card-2">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>User Management</h3>
                <p>Add new faculty or students, manage user roles and permissions across the platform.</p>
            </div>
            
            <div class="card card-3">
                <div class="card-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3>Analytics Dashboard</h3>
                <p>View system analytics, user engagement metrics, and platform performance reports.</p>
            </div>
            
            <div class="card card-4">
                <div class="card-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <h3>System Settings</h3>
                <p>Configure platform settings, manage system preferences and update configurations.</p>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="manage_courses.php" class="action-btn">
                    <i class="fas fa-book-open"></i> Manage Courses
                </a>
                <a href="add_user.php" class="action-btn">
                    <i class="fas fa-user-plus"></i> Add Faculty/Student
                </a>
                <a href="analytics.php" class="action-btn">
                    <i class="fas fa-chart-line"></i> Analytics Dashboard
                </a>
                <a href="settings.php" class="action-btn">
                    <i class="fas fa-cog"></i> System Settings
                </a>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="recent-activity">
            <h2>Recent Activity</h2>
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="activity-content">
                        <h4>New Faculty Added</h4>
                        <p>Dr. Smith was added to the system 2 hours ago</p>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="activity-content">
                        <h4>Course Updated</h4>
                        <p>"Advanced Web Development" course materials were updated yesterday</p>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="activity-content">
                        <h4>Analytics Report Generated</h4>
                        <p>Monthly user engagement report was generated 2 days ago</p>
                    </div>
                </li>
            </ul>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>Admin Dashboard v2.0 &copy; <?php echo date('Y'); ?> | Last Login: <?php echo date('F j, Y, g:i a'); ?></p>
        </div>
    </div>

    <script>
        // Simple JavaScript for interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Highlight current page in navigation
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-links a');
            
            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                if (linkHref === currentPage || (currentPage === '' && linkHref === '#')) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
            
            // Add click effects to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const link = this.querySelector('a');
                    if (link) {
                        window.location.href = link.getAttribute('href');
                    }
                });
            });
            
            // Update last login time every minute
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleDateString('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });
                
                const timeElement = document.querySelector('.footer p');
                if (timeElement) {
                    timeElement.innerHTML = `Admin Dashboard v2.0 &copy; ${now.getFullYear()} | Last Login: ${timeString}`;
                }
            }
            
            // Update time every minute
            setInterval(updateTime, 60000);
        });
    </script>
</body>
</html>