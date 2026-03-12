<?php
require_once 'config/config.php';

try {
    $pdo = getDBConnection();
    
    // Get project statistics
    $stats = $pdo->query("SELECT 
        COUNT(*) as total_projects,
        COUNT(CASE WHEN status = 'Operational' THEN 1 END) as operational,
        SUM(CASE WHEN status = 'Operational' THEN capacity ELSE 0 END) as total_capacity
        FROM projects")->fetch();
    
    // Get recent projects
    $recent_projects = $pdo->query("SELECT p.*, u.full_name 
        FROM projects p 
        JOIN users u ON p.citizen_id = u.id 
        ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
        
} catch (Exception $e) {
    $stats = ['total_projects' => 0, 'operational' => 0, 'total_capacity' => 0];
    $recent_projects = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #198754 0%, #20c997 100%); position: relative; overflow: hidden; }
        .hero-gradient::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>'); }
        .hero-content { position: relative; z-index: 2; }
        .hero-title { text-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .floating-elements { position: absolute; width: 100%; height: 100%; overflow: hidden; z-index: 1; }
        .floating-elements::before, .floating-elements::after { content: ''; position: absolute; border-radius: 50%; background: rgba(255,255,255,0.1); animation: float 6s ease-in-out infinite; }
        .floating-elements::before { width: 200px; height: 200px; top: 20%; right: 10%; animation-delay: -2s; }
        .floating-elements::after { width: 150px; height: 150px; bottom: 20%; left: 5%; animation-delay: -4s; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .stat-card { border-radius: 15px; border: none; }
        .project-card { border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .navbar-brand { font-weight: 600; font-size: 1.5rem; }
        .btn-custom { border-radius: 25px; padding: 12px 30px; font-weight: 500; }
        .section-title { font-weight: 600; color: #2d3748; }
        .navbar-nav .nav-link { position: relative; transition: all 0.3s ease; }
        .navbar-nav .nav-link:hover { color: #f8f9fa !important; transform: translateY(-2px); }
        .navbar-nav .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -5px; left: 50%; background: #fff; transition: all 0.3s ease; }
        .navbar-nav .nav-link:hover::after { width: 100%; left: 0; }
        .navbar { backdrop-filter: blur(10px); transition: all 0.3s ease; }
        .navbar.scrolled { background: rgba(25, 135, 84, 0.95) !important; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/images/logo.png" alt="LGU 1 Logo" height="40" class="me-2">
                <span>LGU 1 REPM</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item mx-2"><a class="nav-link fw-500 px-3" href="#home"><i class="bi bi-house me-1"></i>Home</a></li>
                    <li class="nav-item mx-2"><a class="nav-link fw-500 px-3" href="#projects"><i class="bi bi-folder me-1"></i>Projects</a></li>
                    <li class="nav-item mx-2"><a class="nav-link fw-500 px-3" href="#about"><i class="bi bi-info-circle me-1"></i>About</a></li>
                    <li class="nav-item mx-2"><a class="nav-link fw-500 px-3" href="#contact"><i class="bi bi-envelope me-1"></i>Contact</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-light btn-sm rounded-pill px-3" href="https://local-government-unit-1-ph.com/login.php">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                    <a class="btn btn-light btn-sm rounded-pill px-3 text-success fw-500" href="https://local-government-unit-1-ph.com/register">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <section id="home" class="hero-gradient text-white py-5 min-vh-100 d-flex align-items-center" style="margin-top: 76px;">
        <div class="floating-elements"></div>
        <div class="container py-4 hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="hero-text">
                        <h1 class="display-3 fw-bold mb-4 hero-title">LGU 1 Renewable Energy Project Management</h1>
                        <p class="lead mb-4 fs-4 opacity-90">Empowering communities through sustainable energy solutions and innovative green technology for a cleaner future</p>
                        <div class="d-flex gap-3 flex-wrap mb-4">
                            <a href="https://local-government-unit-1-ph.com/register" class="btn btn-light btn-lg btn-custom shadow-sm">
                                <i class="bi bi-plus-circle me-2"></i>Submit Proposal
                            </a>
                            <a href="#projects" class="btn btn-outline-light btn-lg btn-custom">
                                <i class="bi bi-eye me-2"></i>View Projects
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-4 text-white-50">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-shield-check me-2"></i>
                                <small>Government Approved</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-people me-2"></i>
                                <small>Community Focused</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card stat-card bg-white text-dark card-hover border-0 shadow-lg">
                                    <div class="card-body text-center py-4">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="bi bi-folder-fill text-success fs-3"></i>
                                        </div>
                                        <h3 class="text-success fw-bold mb-1"><?= $stats['total_projects'] ?></h3>
                                        <small class="text-muted fw-500">Total Projects</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card stat-card bg-white text-dark card-hover border-0 shadow-lg">
                                    <div class="card-body text-center py-4">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="bi bi-check-circle-fill text-success fs-3"></i>
                                        </div>
                                        <h3 class="text-success fw-bold mb-1"><?= $stats['operational'] ?></h3>
                                        <small class="text-muted fw-500">Operational</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card stat-card bg-white text-dark card-hover border-0 shadow-lg">
                                    <div class="card-body text-center py-4">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="bi bi-lightning-fill text-success fs-3"></i>
                                        </div>
                                        <h3 class="text-success fw-bold mb-1"><?= number_format($stats['total_capacity'], 1) ?> kW</h3>
                                        <small class="text-muted fw-500">Total Capacity Generated</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="position-absolute top-0 end-0 translate-middle">
                            <div class="bg-warning rounded-circle p-2 shadow-sm">
                                <i class="bi bi-star-fill text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Recent Projects Section -->
    <section id="projects" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title mb-3">Recent Projects</h2>
                <p class="text-muted fs-5">Discover our latest renewable energy initiatives</p>
            </div>
            <div class="row g-4">
                <?php foreach ($recent_projects as $project): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card project-card h-100 card-hover">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-<?= $project['project_type'] == 'Solar' ? 'sun' : ($project['project_type'] == 'Wind' ? 'wind' : 'leaf') ?>-fill text-success"></i>
                                    </div>
                                    <h5 class="card-title mb-0 fw-600"><?= ucfirst($project['project_type']) ?> Project</h5>
                                </div>
                                <span class="badge bg-<?= $project['status'] == 'Operational' ? 'success' : ($project['status'] == 'Under Installation' ? 'warning' : 'info') ?> rounded-pill">
                                    <?= $project['status'] ?>
                                </span>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-geo-alt-fill text-muted me-2"></i>
                                    <span class="text-dark"><?= htmlspecialchars($project['location']) ?></span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-person-fill text-muted me-2"></i>
                                    <span class="text-dark"><?= htmlspecialchars($project['full_name']) ?></span>
                                </div>
                                <?php if ($project['capacity']): ?>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-lightning-fill text-muted me-2"></i>
                                    <span class="text-dark fw-500"><?= $project['capacity'] ?> kW</span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Created: <?= date('M d, Y', strtotime($project['created_at'])) ?></small>
                                <a href="#" class="btn btn-outline-success btn-sm rounded-pill" onclick="viewProject(<?= $project['id'] ?>); return false;">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (empty($recent_projects)): ?>
            <div class="text-center py-5">
                <i class="bi bi-folder2-open text-muted" style="font-size: 4rem;"></i>
                <h4 class="text-muted mt-3">No projects available yet</h4>
                <p class="text-muted">Be the first to submit a renewable energy project proposal!</p>
                <a href="https://local-government-unit-1-ph.com/register" class="btn btn-success btn-custom">Submit First Project</a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title mb-4">About LGU 1 REPM</h2>
                    <p class="text-muted mb-4">Our Renewable Energy Project Management system is designed to streamline the process of implementing sustainable energy solutions across our local government unit.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Easy Proposal Submission</h6>
                                    <small class="text-muted">Streamlined process for citizens</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="bi bi-graph-up text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Real-time Monitoring</h6>
                                    <small class="text-muted">Track project progress</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="bi bi-people-fill text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Community Engagement</h6>
                                    <small class="text-muted">Collaborative approach</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="bi bi-shield-check text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Government Approved</h6>
                                    <small class="text-muted">Fully compliant system</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="#projects" class="btn btn-success btn-custom">Explore Projects</a>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <i class="bi bi-sun-fill text-warning fs-1 mb-2"></i>
                                <h6>Solar Energy</h6>
                                <small class="text-muted">Clean & Efficient</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <i class="bi bi-wind text-info fs-1 mb-2"></i>
                                <h6>Wind Power</h6>
                                <small class="text-muted">Sustainable Energy</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <i class="bi bi-leaf text-success fs-1 mb-2"></i>
                                <h6>Biomass Solutions</h6>
                                <small class="text-muted">Renewable & Eco-friendly</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title mb-3">Contact Us</h2>
                <p class="text-muted fs-5">Get in touch with our renewable energy team</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 60px; height: 60px;">
                            <i class="bi bi-geo-alt-fill text-success fs-3"></i>
                        </div>
                        <h5 class="mb-2">Office Address</h5>
                        <p class="text-muted mb-0">LGU 1 Municipal Hall<br>Renewable Energy Department<br>Main Street, City Center</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 60px; height: 60px;">
                            <i class="bi bi-telephone-fill text-success fs-3"></i>
                        </div>
                        <h5 class="mb-2">Phone Number</h5>
                        <p class="text-muted mb-0">+63 (02) 123-4567<br>+63 (02) 765-4321<br>Mon-Fri: 8:00 AM - 5:00 PM</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 60px; height: 60px;">
                            <i class="bi bi-envelope-fill text-success fs-3"></i>
                        </div>
                        <h5 class="mb-2">Email Address</h5>
                        <p class="text-muted mb-0">repm@lgu1.gov.ph<br>info@lgu1-renewable.ph<br>Quick response guaranteed</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center mb-3">
                        <img src="assets/images/logo.png" alt="LGU 1 Logo" height="40" class="me-3">
                        <h5 class="mb-0">LGU 1 REPM</h5>
                    </div>
                    <p class="text-light opacity-75 mb-3">Building sustainable communities through renewable energy solutions and innovative green technology.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 40px; height: 40px;">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 40px; height: 40px;">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 40px; height: 40px;">
                            <i class="bi bi-envelope"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-success mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-light text-decoration-none opacity-75 hover-opacity-100">Home</a></li>
                        <li class="mb-2"><a href="#projects" class="text-light text-decoration-none opacity-75 hover-opacity-100">Projects</a></li>
                        <li class="mb-2"><a href="#about" class="text-light text-decoration-none opacity-75 hover-opacity-100">About</a></li>
                        <li class="mb-2"><a href="#contact" class="text-light text-decoration-none opacity-75 hover-opacity-100">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-success mb-3">Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><span class="text-light opacity-75">Solar Energy Projects</span></li>
                        <li class="mb-2"><span class="text-light opacity-75">Wind Power Solutions</span></li>
                        <li class="mb-2"><span class="text-light opacity-75">Biomass Systems</span></li>
                        <li class="mb-2"><span class="text-light opacity-75">Project Monitoring</span></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-12">
                    <h6 class="text-success mb-3">Contact Info</h6>
                    <div class="d-flex align-items-start mb-2">
                        <i class="bi bi-geo-alt-fill text-success me-2 mt-1"></i>
                        <span class="text-light opacity-75">LGU 1 Municipal Hall<br>Main Street, City Center</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-telephone-fill text-success me-2"></i>
                        <span class="text-light opacity-75">+63 (02) 123-4567</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-envelope-fill text-success me-2"></i>
                        <span class="text-light opacity-75">repm@lgu1.gov.ph</span>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light opacity-75">&copy; 2024 LGU 1. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="text-light opacity-75">Powered by Renewable Energy</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href && href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });

        // View project details modal
        const projectsData = <?= json_encode($recent_projects) ?>;
        
        function viewProject(projectId) {
            const project = projectsData.find(p => p.id == projectId);
            if (!project) return;
            
            const iconClass = project.project_type === 'Solar' ? 'sun-fill text-warning' : 
                            (project.project_type === 'Wind' ? 'wind text-info' : 'leaf-fill text-success');
            const statusColor = project.status === 'Operational' ? 'success' : 
                              (project.status === 'Under Installation' ? 'warning' : 'info');
            
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-${iconClass} me-2"></i>
                                ${project.project_type} Energy Project
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-success mb-3">Project Information</h6>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Project Type</small>
                                        <p class="mb-0 fw-500">${project.project_type} Energy</p>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Location</small>
                                        <p class="mb-0 fw-500">${project.location}</p>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Barangay</small>
                                        <p class="mb-0 fw-500">${project.barangay}</p>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Status</small>
                                        <span class="badge bg-${statusColor}">${project.status}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-success mb-3">Technical Details</h6>
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Project Owner</small>
                                        <p class="mb-0 fw-500">${project.full_name}</p>
                                    </div>
                                    ${project.capacity ? `
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Capacity</small>
                                        <p class="mb-0 fw-500">${project.capacity} kW</p>
                                    </div>
                                    ` : ''}
                                    ${project.estimated_output ? `
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Estimated Output</small>
                                        <p class="mb-0 fw-500">${project.estimated_output} kWh</p>
                                    </div>
                                    ` : ''}
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Created Date</small>
                                        <p class="mb-0 fw-500">${new Date(project.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                                    </div>
                                </div>
                                ${project.beneficiaries ? `
                                <div class="col-12">
                                    <h6 class="fw-bold text-success mb-3">Beneficiaries</h6>
                                    <p class="text-muted">${project.beneficiaries}</p>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <a href="https://local-government-unit-1-ph.com/register" class="btn btn-success">
                                <i class="bi bi-plus-circle me-2"></i>Submit Your Project
                            </a>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
            
            modal.addEventListener('hidden.bs.modal', function () {
                modal.remove();
            });
        }
    </script>
</body>
</html>