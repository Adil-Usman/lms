<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduSystem LMS - Comprehensive Learning Management System Platform</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Base styles with enhanced typography */
* { 
    margin:0; 
    padding:0; 
    box-sizing:border-box; 
    font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
}
body { 
    background: linear-gradient(135deg, #667eea, #764ba2, #f093fb); 
    color: #333; 
    line-height: 1.8;
}

/* Enhanced Hero Section */
.hero {
    display: flex; 
    flex-direction: column; 
    align-items: center; 
    justify-content: center;
    text-align: center; 
    padding: 120px 20px 80px; 
    color: #fff;
    background: linear-gradient(rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
    background-size: cover;
}
.hero h1 { 
    font-size: 3.8rem; 
    font-weight: 800; 
    margin-bottom: 25px; 
    animation: fadeInDown 1s ease forwards; 
    opacity:0;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    letter-spacing: -0.5px;
}
.hero p { 
    font-size: 1.3rem; 
    margin-bottom: 50px; 
    animation: fadeInUp 1s 0.3s ease forwards; 
    opacity:0;
    max-width: 800px;
    font-weight: 300;
    opacity: 0.95;
}

/* Enhanced Role Buttons */
.role-buttons { 
    display: flex; 
    gap: 25px; 
    flex-wrap: wrap; 
    justify-content: center; 
    animation: fadeInUp 1s 0.6s ease forwards; 
    opacity:0;
    margin-top: 20px;
}
.role-button {
    background: rgba(255,255,255,0.98); 
    color: #667eea; 
    text-decoration: none;
    padding: 22px 40px; 
    border-radius: 18px; 
    font-weight: 700; 
    display: flex;
    align-items: center; 
    gap: 15px; 
    font-size: 1.1rem; 
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 2px solid transparent;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    position: relative;
    overflow: hidden;
}
.role-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s ease;
}
.role-button:hover::before {
    left: 100%;
}
.role-button i { 
    font-size: 1.8rem; 
}
.role-button:hover { 
    transform: translateY(-8px) scale(1.05); 
    box-shadow: 0 20px 40px rgba(0,0,0,0.25); 
    border-color: #764ba2;
    color: #764ba2;
}

/* Enhanced Features Section */
.features { 
    background: #f8f9fa; 
    padding: 100px 20px; 
    position: relative;
}
.features::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 100px;
    background: linear-gradient(to bottom, #667eea, transparent);
    opacity: 0.1;
}
.features h2 { 
    text-align: center; 
    font-size: 2.8rem; 
    margin-bottom: 60px; 
    color:#2d3748;
    font-weight: 800;
    position: relative;
    padding-bottom: 20px;
}
.features h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(to right, #667eea, #764ba2);
    border-radius: 2px;
}
.feature-cards { 
    display: flex; 
    flex-wrap: wrap; 
    gap: 35px; 
    justify-content: center; 
    max-width: 1400px;
    margin: 0 auto;
}
.card {
    background: #fff; 
    padding: 35px 30px; 
    border-radius: 25px; 
    width: 320px; 
    text-align: center;
    box-shadow: 0 18px 35px rgba(0,0,0,0.08); 
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    border: 1px solid rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}
.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(to right, #667eea, #764ba2);
}
.card i { 
    font-size: 2.8rem; 
    color: #667eea; 
    margin-bottom: 25px; 
    display: inline-block;
    padding: 20px;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    border-radius: 15px;
}
.card h3 { 
    font-size: 1.5rem; 
    margin-bottom: 15px; 
    color:#2d3748;
    font-weight: 700;
}
.card p { 
    font-size: 1rem; 
    color:#4a5568;
    line-height: 1.7;
    margin-bottom: 20px;
}
.card:hover { 
    transform: translateY(-12px) scale(1.02); 
    box-shadow: 0 25px 50px rgba(0,0,0,0.15); 
}

/* Detailed Content Section */
.detailed-content {
    background: linear-gradient(135deg, #ffffff, #f7fafc);
    padding: 100px 20px;
    border-top: 1px solid rgba(0,0,0,0.05);
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
.content-container {
    max-width: 1200px;
    margin: 0 auto;
}
.content-title {
    font-size: 2.5rem;
    color: #2d3748;
    text-align: center;
    margin-bottom: 60px;
    font-weight: 800;
    position: relative;
}
.content-title::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(to right, #667eea, #764ba2);
    border-radius: 2px;
}
.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 40px;
}
.content-block {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
}
.content-block:hover {
    transform: translateY(-5px);
}
.content-block h3 {
    color: #667eea;
    font-size: 1.5rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}
.content-block h3 i {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}
.content-block p {
    color: #4a5568;
    line-height: 1.8;
    margin-bottom: 15px;
    font-size: 1.05rem;
}
.benefits-list {
    list-style: none;
    margin-top: 20px;
}
.benefits-list li {
    padding: 10px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    gap: 12px;
    color: #4a5568;
}
.benefits-list li i {
    color: #48bb78;
    font-size: 1.2rem;
}

/* Platform Statistics */
.stats-section {
    background: linear-gradient(135deg, #667eea, #764ba2);
    padding: 80px 20px;
    color: white;
    text-align: center;
}
.stats-container {
    max-width: 1200px;
    margin: 0 auto;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    margin-top: 50px;
}
.stat-item {
    padding: 30px;
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
}
.stat-number {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 10px;
    display: block;
}

.stat-label {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* Call to Action */
.cta-section {
    background: #f8f9fa;
    padding: 100px 20px;
    text-align: center;
}
.cta-container {
    max-width: 800px;
    margin: 0 auto;
}
.cta-title {
    font-size: 2.5rem;
    color: #2d3748;
    margin-bottom: 30px;
    font-weight: 800;
}
.cta-text {
    font-size: 1.2rem;
    color: #4a5568;
    margin-bottom: 50px;
    line-height: 1.8;
}
.cta-button {
    display: inline-flex;
    align-items: center;
    gap: 15px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    text-decoration: none;
    padding: 22px 45px;
    border-radius: 18px;
    font-size: 1.2rem;
    font-weight: 700;
    transition: all 0.3s ease;
    box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
}
.cta-button:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
}

/* Enhanced Footer */
footer { 
    text-align: center; 
    padding: 60px 20px 40px; 
    background: #2d3748; 
    color: #fff; 
    font-size: 1rem;
    position: relative;
}
.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    text-align: left;
    margin-bottom: 40px;
}
.footer-section h4 {
    font-size: 1.3rem;
    margin-bottom: 20px;
    color: #667eea;
}
.footer-section p {
    color: #cbd5e0;
    line-height: 1.7;
    margin-bottom: 15px;
}
.footer-links {
    list-style: none;
}
.footer-links li {
    margin-bottom: 12px;
}
.footer-links a {
    color: #cbd5e0;
    text-decoration: none;
    transition: color 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}
.footer-links a:hover {
    color: #667eea;
}
.copyright {
    padding-top: 40px;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #a0aec0;
    font-size: 0.95rem;
}

/* Animations */
@keyframes fadeInDown { 
    to { 
        opacity:1; 
        transform: translateY(0);
    } 
    from { 
        opacity:0; 
        transform: translateY(-30px);
    }
}
@keyframes fadeInUp { 
    to { 
        opacity:1; 
        transform: translateY(0);
    } 
    from { 
        opacity:0; 
        transform: translateY(30px);
    }
}

/* Responsive Design */
@media(max-width:768px){
    .hero h1 { font-size: 2.5rem; }
    .hero p { font-size: 1.1rem; }
    .role-buttons { 
        flex-direction: column; 
        width: 100%;
        max-width: 400px;
    }
    .role-button {
        width: 100%;
        justify-content: center;
    }
    .feature-cards, .content-grid, .stats-grid, .footer-content { 
        flex-direction: column; 
        align-items: center; 
    }
    .content-title, .features h2 { 
        font-size: 2rem; 
    }
    .card, .content-block {
        width: 100%;
        max-width: 320px;
    }
    .cta-title {
        font-size: 2rem;
    }
}
</style>
</head>
<body>
    

<!-- Hero Section -->
<section class="hero">
    <h1>EduSystem Learning Management Platform</h1>
    <p>An enterprise-grade educational ecosystem designed to revolutionize digital learning experiences for academic institutions, corporate training centers, and individual educators worldwide. Our platform bridges the gap between traditional classroom learning and modern digital education through cutting-edge technology and intuitive design.</p>

    <div class="role-buttons">
        <a href="auth/login.php?role=admin" class="role-button"><i class="fas fa-user-shield"></i> Administrative Portal Access</a>
        <a href="auth/login.php?role=faculty" class="role-button"><i class="fas fa-chalkboard-teacher"></i> Faculty & Instructor Dashboard</a>
        <a href="auth/login.php?role=student" class="role-button"><i class="fas fa-user-graduate"></i> Student Learning Interface</a>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <h2>Comprehensive Platform Features & Capabilities</h2>
    <div class="feature-cards">
        <div class="card">
            <i class="fas fa-tasks"></i>
            <h3>Advanced Course Management System</h3>
            <p>Design, publish, and manage comprehensive courses with multimedia content integration, modular lesson structures, automated grading systems, and detailed progress tracking. Our platform supports SCORM compliance, xAPI integration, and customizable learning paths tailored to individual student needs and institutional requirements.</p>
        </div>
        <div class="card">
            <i class="fas fa-chart-line"></i>
            <h3>Real-Time Analytics & Performance Monitoring</h3>
            <p>Access detailed analytics dashboards with real-time student performance metrics, engagement tracking, learning pattern analysis, and predictive performance indicators. Generate comprehensive reports for accreditation compliance, identify at-risk students, and measure learning outcomes against established educational standards and benchmarks.</p>
        </div>
        <div class="card">
            <i class="fas fa-certificate"></i>
            <h3>Digital Credentialing & Achievement Recognition</h3>
            <p>Issue verifiable digital certificates, badges, and micro-credentials upon course completion. Our system integrates with blockchain technology for tamper-proof credential verification and supports sharing to LinkedIn, professional portfolios, and digital resumes. Customize certificate templates with institutional branding and automated issuance workflows.</p>
        </div>
        <div class="card">
            <i class="fas fa-comments"></i>
            <h3>Collaborative Learning Environment</h3>
            <p>Foster interactive learning through threaded discussion forums, real-time Q&A sessions, peer review systems, and virtual study groups. Our platform includes integrated video conferencing, collaborative document editing, and social learning features that encourage knowledge sharing and community building among learners.</p>
        </div>
        <div class="card">
            <i class="fas fa-bell"></i>
            <h3>Intelligent Notification Ecosystem</h3>
            <p>Stay informed with multi-channel notifications including email alerts, in-platform messaging, SMS updates, and mobile push notifications. Configure automated reminders for assignment deadlines, course updates, forum responses, and institutional announcements with customizable frequency and delivery preferences.</p>
        </div>
        <div class="card">
            <i class="fas fa-shield-alt"></i>
            <h3>Enterprise Security & Data Protection</h3>
            <p>Protect sensitive educational data with military-grade encryption, role-based access controls, GDPR compliance features, and regular security audits. Our platform includes single sign-on (SSO) integration, two-factor authentication, data backup systems, and privacy controls to ensure complete compliance with global data protection regulations.</p>
        </div>
    </div>
</section>

<!-- Detailed Content Section -->
<section class="detailed-content">
    <div class="content-container">
        <h2 class="content-title">Platform Architecture & Technical Excellence</h2>
        <div class="content-grid">
            <div class="content-block">
                <h3><i class="fas fa-laptop-code"></i> Technical Infrastructure</h3>
                <p>Built on a modern, scalable microservices architecture using cloud-native technologies with containerized deployment options. Our platform leverages cutting-edge frameworks including React.js for frontend interfaces, Node.js for backend services, and MongoDB/PostgreSQL for data persistence.</p>
                <p>The system supports RESTful APIs for third-party integrations, webhook configurations for automated workflows, and OAuth 2.0 for secure authentication. We utilize CDN networks for global content delivery, ensuring optimal performance regardless of user location or device capabilities.</p>
                <ul class="benefits-list">
                    <li><i class="fas fa-check-circle"></i> 99.9% uptime SLA guarantee</li>
                    <li><i class="fas fa-check-circle"></i> Automatic scaling for traffic spikes</li>
                    <li><i class="fas fa-check-circle"></i> Global data center redundancy</li>
                </ul>
            </div>
            
            <div class="content-block">
                <h3><i class="fas fa-users-cog"></i> User Experience Design</h3>
                <p>Designed with universal accessibility principles, following WCAG 2.1 AA standards to ensure inclusive learning experiences for all users. Our responsive interface adapts seamlessly across desktop, tablet, and mobile devices with touch-optimized navigation and gesture controls.</p>
                <p>The platform features customizable dashboards, personalized learning recommendations, and adaptive content delivery based on individual learning styles and performance patterns. We incorporate cognitive load management principles and multimedia learning theory into our interface design to maximize knowledge retention.</p>
                <ul class="benefits-list">
                    <li><i class="fas fa-check-circle"></i> Screen reader compatibility</li>
                    <li><i class="fas fa-check-circle"></i> Keyboard navigation support</li>
                    <li><i class="fas fa-check-circle"></i> High contrast mode options</li>
                </ul>
            </div>
            
            <div class="content-block">
                <h3><i class="fas fa-graduation-cap"></i> Pedagogical Framework</h3>
                <p>Incorporating evidence-based educational methodologies including constructivist learning theory, mastery learning approaches, and social learning principles. Our platform supports multiple instructional design models including ADDIE, SAM, and backward design frameworks.</p>
                <p>We provide tools for creating interactive assessments with various question types (multiple choice, essay, matching, fill-in-blank), automated feedback systems, and plagiarism detection integration. The platform supports competency-based education, personalized learning paths, and differentiated instruction strategies.</p>
                <ul class="benefits-list">
                    <li><i class="fas fa-check-circle"></i> Learning object repository</li>
                    <li><i class="fas fa-check-circle"></i> Standards alignment tools</li>
                    <li><i class="fas fa-check-circle"></i> Bloom's taxonomy integration</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Platform Statistics -->
<section class="stats-section">
    <div class="stats-container">
        <h2 style="font-size: 2.5rem; margin-bottom: 20px; font-weight: 700;">Platform Impact & Adoption Metrics</h2>
        <p style="font-size: 1.2rem; opacity: 0.9; max-width: 800px; margin: 0 auto 50px;">Trusted by educational institutions worldwide to deliver exceptional learning experiences</p>
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Educational Institutions</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">150K+</span>
                <span class="stat-label">Active Users Worldwide</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">98.7%</span>
                <span class="stat-label">User Satisfaction Rate</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Technical Support Availability</span>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="cta-container">
        <h2 class="cta-title">Ready to Transform Your Educational Experience?</h2>
        <p class="cta-text">Join thousands of educational institutions that have revolutionized their teaching and learning processes with EduSystem LMS. Whether you're a small private school, a large university, or a corporate training department, our platform scales to meet your specific needs while maintaining the highest standards of educational excellence and technological innovation.</p>
        <a href="#role-buttons" class="cta-button">
            <i class="fas fa-rocket"></i>
            <span>Start Your Educational Transformation Today</span>
        </a>
    </div>
</section>

<!-- Enhanced Footer -->
<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h4>About EduSystem LMS</h4>
            <p>Founded in 2015, EduSystem LMS has grown to become a global leader in educational technology solutions. Our mission is to democratize access to quality education through innovative digital learning platforms that bridge geographical, economic, and accessibility barriers.</p>
            <p>We partner with educational institutions, corporate organizations, and government agencies to create customized learning ecosystems that drive measurable educational outcomes and professional development.</p>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul class="footer-links">
                <li><a href="#"><i class="fas fa-chevron-right"></i> Platform Documentation</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> System Requirements</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> API Integration Guide</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Security White Paper</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Contact Information</h4>
            <p><i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i> 123 Education Drive, Tech Valley, CA 94000</p>
            <p><i class="fas fa-phone" style="margin-right: 10px;"></i> +1 (800) EDU-LMS1</p>
            <p><i class="fas fa-envelope" style="margin-right: 10px;"></i> support@edusystem-lms.com</p>
            <p><i class="fas fa-clock" style="margin-right: 10px;"></i> Support Hours: 24/7/365</p>
        </div>
    </div>
    <div class="copyright">
        &copy; <?= date("Y") ?> EduSystem Learning Management System . Made by Adil Usman 
    </div>
</footer>

</body>
</html>