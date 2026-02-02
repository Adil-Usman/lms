<?php
session_start();
if ($_SESSION['role'] !== 'faculty') die("Access Denied");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard | EduSystem</title>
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
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #3a0ca3, #4361ee);
            color: white;
            position: fixed;
            height: 100vh;
            padding: 30px 0;
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.15);
            z-index: 100;
            overflow-y: auto;
        }

        .profile-section {
            text-align: center;
            padding: 0 25px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4cc9f0, #4895ef);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            font-weight: 700;
            color: white;
            border: 4px solid rgba(255, 255, 255, 0.2);
        }

        .profile-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .profile-role {
            display: inline-block;
            padding: 6px 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .nav-menu {
            list-style: none;
            padding: 0 15px;
        }

        .nav-item {
            margin-bottom: 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            gap: 15px;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .nav-link.logout {
            background: rgba(239, 68, 68, 0.15);
            color: #fecaca;
            margin-top: 20px;
        }

        .nav-link.logout:hover {
            background: rgba(239, 68, 68, 0.25);
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            min-height: 100vh;
        }

        /* Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 2px solid #e2e8f0;
        }

        .header-left h1 {
            font-size: 36px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-left h1 i {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-left p {
            color: #64748b;
            font-size: 16px;
            margin-top: 8px;
        }

        .date-time {
            text-align: right;
        }

        .current-date {
            font-size: 18px;
            font-weight: 600;
            color: #3a0ca3;
            margin-bottom: 5px;
        }

        .current-time {
            font-size: 24px;
            font-weight: 700;
            color: #4361ee;
            font-family: 'Courier New', monospace;
        }

        /* Quick Stats */
        .quick-stats {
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
            display: flex;
            align-items: center;
            gap: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .stat-card:nth-child(1) { border-color: #4361ee; }
        .stat-card:nth-child(2) { border-color: #3a0ca3; }
        .stat-card:nth-child(3) { border-color: #4cc9f0; }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }

        .stat-card:nth-child(1) .stat-icon { background: linear-gradient(135deg, #4361ee, #4895ef); }
        .stat-card:nth-child(2) .stat-icon { background: linear-gradient(135deg, #3a0ca3, #560bad); }
        .stat-card:nth-child(3) .stat-icon { background: linear-gradient(135deg, #4cc9f0, #4895ef); }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #64748b;
            font-size: 15px;
        }

        /* Action Cards */
        .action-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: #4361ee;
        }

        .action-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .action-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-color: #4361ee;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #4361ee, #3a0ca3);
        }

        .action-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .action-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(58, 12, 163, 0.1));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4361ee;
            font-size: 24px;
        }

        .action-title {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
        }

        .action-description {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
            gap: 15px;
        }

        /* Recent Updates */
        .updates-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .updates-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .update-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .update-item:hover {
            background: white;
            border-color: #cbd5e0;
            transform: translateX(5px);
        }

        .update-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(58, 12, 163, 0.1));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4361ee;
            font-size: 20px;
            flex-shrink: 0;
        }

        .update-content h4 {
            color: #1e293b;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .update-content p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .update-time {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 40px;
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .profile-section .profile-name,
            .profile-section .profile-role,
            .nav-link span {
                display: none;
            }
            
            .profile-avatar {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .nav-link {
                justify-content: center;
                padding: 20px 0;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 25px;
            }
            
            .dashboard-header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .date-time {
                text-align: left;
            }
            
            .action-cards {
                grid-template-columns: 1fr;
            }
            
            .quick-stats {
                grid-template-columns: 1fr;
            }
            
            .header-left h1 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 20px 15px;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .action-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="profile-section">
            <div class="profile-avatar">
                <?= strtoupper(substr($_SESSION['name'] ?? 'F', 0, 2)) ?>
            </div>
            <div class="profile-name"><?= $_SESSION['name'] ?? 'Faculty' ?></div>
            <div class="profile-role">Faculty Member</div>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="my_courses.php" class="nav-link">
                    <i class="fas fa-book-open"></i>
                    <span>My Courses</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Schedule</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Analytics</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-comments"></i>
                    <span>Messages</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../logout.php" class="nav-link logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="header-left">
                <h1>
                    <i class="fas fa-chalkboard-teacher"></i>
                    Faculty Dashboard
                </h1>
                <p>Welcome back! Manage your courses, track progress, and engage with students.</p>
            </div>
            <div class="date-time">
                <div class="current-date" id="currentDate">Loading...</div>
                <div class="current-time" id="currentTime">00:00:00</div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="stat-info">
                    <h3>5</h3>
                    <p>Active Courses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>142</h3>
                    <p>Total Students</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-info">
                    <h3>87%</h3>
                    <p>Completion Rate</p>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="action-section">
            <h2 class="section-title">
                <i class="fas fa-rocket"></i>
                Quick Actions
            </h2>
            <div class="action-cards">
                <div class="action-card">
                    <div class="action-header">
                        <div class="action-icon">
                            <i class="fas fa-book-medical"></i>
                        </div>
                        <h3 class="action-title">Create New Course</h3>
                    </div>
                    <p class="action-description">
                        Design and publish a new course with multimedia content, assignments, and assessments. Set up course structure, grading criteria, and enrollment settings.
                    </p>
                    <a href="add_course.php" class="action-button">
                        <i class="fas fa-plus"></i>
                        <span>Create Course</span>
                    </a>
                </div>
                
                
                <div class="action-card">
                    <div class="action-header">
                        <div class="action-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 class="action-title">Manage Courses</h3>
                    </div>
                    <p class="action-description">
                        View all your courses, update content, manage enrollments, track student progress, and publish/unpublish courses as needed.
                    </p>
                    <a href="my_courses.php" class="action-button">
                        <i class="fas fa-external-link-alt"></i>
                        <span>Go to My Courses</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Updates -->
        <div class="updates-section">
            <h2 class="section-title">
                <i class="fas fa-bell"></i>
                Recent Updates
            </h2>
            <div class="updates-list">
                <div class="update-item">
                    <div class="update-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="update-content">
                        <h4>New Student Enrollments</h4>
                        <p>15 new students enrolled in your "Advanced Web Development" course</p>
                        <div class="update-time">
                            <i class="far fa-clock"></i>
                            2 hours ago
                        </div>
                    </div>
                </div>
                
                <div class="update-item">
                    <div class="update-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="update-content">
                        <h4>Assignment Submissions</h4>
                        <p>42 students submitted the "Project Proposal" assignment</p>
                        <div class="update-time">
                            <i class="far fa-clock"></i>
                            1 day ago
                        </div>
                    </div>
                </div>
                
                <div class="update-item">
                    <div class="update-icon">
                        <i class="fas fa-comment"></i>
                    </div>
                    <div class="update-content">
                        <h4>Forum Activity</h4>
                        <p>New discussions started in the "Database Design" course forum</p>
                        <div class="update-time">
                            <i class="far fa-clock"></i>
                            2 days ago
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="dashboard-footer">
            <p>EduSystem Faculty Portal • v2.1 • Last login: <?= date('F j, Y g:i A') ?></p>
            <p style="margin-top: 10px; font-size: 12px; color: #cbd5e1;">
                <i class="fas fa-shield-alt"></i> Secure Faculty Access | System Status: <span style="color: #10b981;">●</span> Online
            </p>
        </div>
    </div>

    <script>
        // Update date and time
        function updateDateTime() {
            const now = new Date();
            
            // Format date
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', options);
            
            // Format time
            const timeString = now.toLocaleTimeString('en-US', { 
                hour12: true, 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('currentTime').textContent = timeString;
        }
        
        // Update immediately and every second
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        // Add loading animation to action buttons
        document.addEventListener('DOMContentLoaded', function() {
            const actionButtons = document.querySelectorAll('.action-button');
            actionButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                        const originalHTML = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                        setTimeout(() => {
                            this.innerHTML = originalHTML;
                        }, 2000);
                    }
                });
            });
            
            // Animate stat cards on load
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150);
            });
            
            // Highlight active nav item
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                if ((currentPage === '' || currentPage === 'dashboard.php') && linkHref === '#') {
                    link.classList.add('active');
                } else if (linkHref && linkHref.includes(currentPage)) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>