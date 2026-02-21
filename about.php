<?php
require_once 'config.php';

// Get settings
$restaurant_name = get_setting('restaurant_name');
$restaurant_address = get_setting('restaurant_address');
$restaurant_phone = get_setting('restaurant_phone');
$about_text = get_setting('about_text');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about <?php echo $restaurant_name; ?> - Our story, mission, and commitment to exceptional dining in Panchkula.">
    <meta name="keywords" content="about, restaurant story, panchkula, fine dining, mission">
    
    <title>About Us - <?php echo $restaurant_name; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Loading Animation -->
    <div class="loading">
        <div class="spinner"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-utensils me-2"></i><?php echo $restaurant_name; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(rgba(13, 13, 13, 0.8), rgba(13, 13, 13, 0.8)), url('assets/images/about-header.jpg') center/cover; height: 60vh; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="container">
            <h1 class="fade-in">About Us</h1>
            <p class="lead fade-in">Discover our story and passion for exceptional dining</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="section section-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 slide-in-left">
                    <h2>Our Story</h2>
                    <p><?php echo $about_text; ?></p>
                    <p>Founded with a vision to bring authentic flavors to Panchkula, The Local House has become synonymous with quality dining. Our journey began over a decade ago, and since then, we've been committed to serving our guests with the finest culinary experiences.</p>
                    <p>We believe that great food is not just about taste, but about the entire experience - from the ambiance to the service, from the presentation to the memories created around the dining table.</p>
                </div>
                <div class="col-lg-6 slide-in-right">
                    <img src="assets/images/restaurant-interior.jpg" alt="Restaurant Interior" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section section-dark">
        <div class="container">
            <h2 class="text-center fade-in">Our Mission & Vision</h2>
            <div class="row">
                <div class="col-md-6 mb-4 fade-in">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-bullseye fa-3x mb-3" style="color: var(--primary-color);"></i>
                            <h3>Our Mission</h3>
                            <p>To provide exceptional dining experiences by combining authentic flavors, warm hospitality, and a commitment to quality in every dish we serve.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4 fade-in">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-eye fa-3x mb-3" style="color: var(--primary-color);"></i>
                            <h3>Our Vision</h3>
                            <p>To be the most preferred dining destination in Panchkula, known for our culinary excellence, innovative dishes, and unforgettable guest experiences.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="section section-light">
        <div class="container">
            <h2 class="text-center fade-in">Our Values</h2>
            <div class="row">
                <div class="col-md-3 col-6 mb-4 text-center fade-in">
                    <i class="fas fa-leaf fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h4>Fresh Ingredients</h4>
                    <p>We source only the freshest ingredients to ensure quality in every dish.</p>
                </div>
                <div class="col-md-3 col-6 mb-4 text-center fade-in">
                    <i class="fas fa-heart fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h4>Passion</h4>
                    <p>Our team is passionate about creating memorable dining experiences.</p>
                </div>
                <div class="col-md-3 col-6 mb-4 text-center fade-in">
                    <i class="fas fa-award fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h4>Excellence</h4>
                    <p>We strive for excellence in everything we do, from food to service.</p>
                </div>
                <div class="col-md-3 col-6 mb-4 text-center fade-in">
                    <i class="fas fa-users fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h4>Community</h4>
                    <p>We believe in giving back to our community and building lasting relationships.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="section section-dark">
        <div class="container">
            <h2 class="text-center fade-in">Meet Our Team</h2>
            <div class="row">
                <div class="col-md-4 mb-4 fade-in">
                    <div class="card text-center">
                        <img src="assets/images/chef-1.jpg" alt="Executive Chef" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Chef Rajesh Kumar</h5>
                            <p class="text-muted">Executive Chef</p>
                            <p class="card-text">With over 20 years of experience, Chef Rajesh brings authentic flavors and innovative techniques to our kitchen.</p>
                            <div class="social-links justify-content-center">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 fade-in">
                    <div class="card text-center">
                        <img src="assets/images/manager-1.jpg" alt="Restaurant Manager" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Anita Sharma</h5>
                            <p class="text-muted">Restaurant Manager</p>
                            <p class="card-text">Anita ensures every guest has a memorable dining experience with her exceptional service and attention to detail.</p>
                            <div class="social-links justify-content-center">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 fade-in">
                    <div class="card text-center">
                        <img src="assets/images/sous-chef-1.jpg" alt="Sous Chef" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Vikram Singh</h5>
                            <p class="text-muted">Sous Chef</p>
                            <p class="card-text">Vikram specializes in fusion cuisine and brings creative flair to our traditional recipes.</p>
                            <div class="social-links justify-content-center">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Awards & Recognition -->
    <section class="section section-light">
        <div class="container">
            <h2 class="text-center fade-in">Awards & Recognition</h2>
            <div class="row">
                <div class="col-md-6 mb-4 fade-in">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-trophy fa-2x me-3" style="color: var(--primary-color);"></i>
                        <div>
                            <h5 class="mb-0">Best Restaurant in Panchkula</h5>
                            <p class="text-muted mb-0">Panchkula Food Awards 2023</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4 fade-in">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-medal fa-2x me-3" style="color: var(--primary-color);"></i>
                        <div>
                            <h5 class="mb-0">Excellence in Hospitality</h5>
                            <p class="text-muted mb-0">Haryana Tourism Awards 2022</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4 fade-in">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-star fa-2x me-3" style="color: var(--primary-color);"></i>
                        <div>
                            <h5 class="mb-0">5-Star Rating</h5>
                            <p class="text-muted mb-0">Food & Beverage Association</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4 fade-in">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-certificate fa-2x me-3" style="color: var(--primary-color);"></i>
                        <div>
                            <h5 class="mb-0">Quality Certification</h5>
                            <p class="text-muted mb-0">FSSAI Certified</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section section-dark">
        <div class="container text-center">
            <h2 class="fade-in">Experience The Local House</h2>
            <p class="lead fade-in">Join us for an unforgettable dining experience</p>
            <div class="fade-in">
                <a href="menu.php" class="btn btn-primary me-3">View Menu</a>
                <a href="contact.php" class="btn btn-outline">Make Reservation</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-widget">
                        <h4><i class="fas fa-utensils me-2"></i><?php echo $restaurant_name; ?></h4>
                        <p>Your premium dining destination in Panchkula, offering authentic flavors and exceptional service.</p>
                        <div class="social-links">
                            <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="footer-widget">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="menu.php">Menu</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="contact.php">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="footer-widget">
                        <h4>Contact Info</h4>
                        <p><i class="fas fa-phone me-2"></i> <?php echo $restaurant_phone; ?></p>
                        <p><i class="fas fa-map-marker-alt me-2"></i> <?php echo $restaurant_address; ?></p>
                        <p><i class="fas fa-envelope me-2"></i> <?php echo get_setting('restaurant_email'); ?></p>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(212, 175, 55, 0.3);">
            <div class="text-center py-3">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo $restaurant_name; ?>. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #d4af37;"></i> for fine dining</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-top">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>
