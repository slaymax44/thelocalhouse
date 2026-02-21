<?php
require_once 'config.php';

// Handle form submission
$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $phone = clean_input($_POST['phone']);
    $email = clean_input($_POST['email']);
    $message = clean_input($_POST['message']);
    
    // Validation
    if (empty($name) || empty($phone) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error_message = 'Please enter a valid 10-digit phone number.';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        // Insert message into database
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, phone, email, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $phone, $email, $message);
        
        if ($stmt->execute()) {
            $message_sent = true;
        } else {
            $error_message = 'Something went wrong. Please try again.';
        }
        
        $stmt->close();
    }
}

// Get settings
$restaurant_name = get_setting('restaurant_name');
$restaurant_address = get_setting('restaurant_address');
$restaurant_phone = get_setting('restaurant_phone');
$restaurant_email = get_setting('restaurant_email');
$reservation_info = get_setting('reservation_info');
$opening_hours = get_setting('opening_hours');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact <?php echo $restaurant_name; ?> - Make reservations, inquire about our services, or send us a message. Visit us in Panchkula.">
    <meta name="keywords" content="contact, reservation, panchkula restaurant, phone, address, email">
    
    <title>Contact Us - <?php echo $restaurant_name; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        .contact-section {
            background: var(--bg-light);
            border-radius: 15px;
            padding: 3rem;
            margin-bottom: 3rem;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .contact-info-card {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .contact-info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.15);
            border-color: var(--primary-color);
        }
        
        .contact-info-card i {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .contact-info-card h4 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            height: 450px;
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        .reservation-info {
            background: linear-gradient(135deg, var(--bg-medium), var(--bg-light));
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 3rem;
        }
        
        .reservation-info h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.5rem;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .alert-danger {
            background: rgba(244, 67, 54, 0.1);
            color: #f44336;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }
        
        .form-floating label {
            color: var(--text-secondary);
        }
        
        .form-floating .form-control:focus ~ label {
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .contact-section {
                padding: 2rem;
            }
            
            .contact-info-card {
                margin-bottom: 2rem;
            }
            
            .map-container {
                height: 350px;
            }
        }
    </style>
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
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(rgba(13, 13, 13, 0.8), rgba(13, 13, 13, 0.8)), url('assets/images/contact-header.jpg') center/cover; height: 60vh; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="container">
            <h1 class="fade-in">Contact Us</h1>
            <p class="lead fade-in">Get in touch for reservations, inquiries, or feedback</p>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="section section-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="contact-info-card">
                        <i class="fas fa-phone"></i>
                        <h4>Phone</h4>
                        <p><a href="tel:<?php echo str_replace([' ', '-'], '', $restaurant_phone); ?>" style="color: var(--text-secondary); text-decoration: none;"><?php echo $restaurant_phone; ?></a></p>
                        <p class="small">Call us for reservations and inquiries</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="contact-info-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h4>Address</h4>
                        <p style="color: var(--text-secondary);"><?php echo $restaurant_address; ?></p>
                        <p class="small">Visit us for an unforgettable dining experience</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="contact-info-card">
                        <i class="fas fa-envelope"></i>
                        <h4>Email</h4>
                        <p><a href="mailto:<?php echo $restaurant_email; ?>" style="color: var(--text-secondary); text-decoration: none;"><?php echo $restaurant_email; ?></a></p>
                        <p class="small">Send us your feedback and inquiries</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reservation Information -->
    <section class="section section-dark">
        <div class="container">
            <div class="reservation-info fade-in">
                <h3><i class="fas fa-clock me-2"></i>Reservation Information</h3>
                <p><?php echo $reservation_info; ?></p>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <h5><i class="fas fa-phone me-2"></i>For Reservations:</h5>
                        <p>Call us at <strong><?php echo $restaurant_phone; ?></strong></p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-clock me-2"></i>Opening Hours:</h5>
                        <p><?php echo $opening_hours; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form and Map -->
    <section class="section section-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="contact-section fade-in">
                        <h3 class="mb-4">Send Us a Message</h3>
                        
                        <?php if ($message_sent): ?>
                            <div class="alert alert-success mb-4">
                                <i class="fas fa-check-circle me-2"></i>
                                Thank you for your message! We'll get back to you soon.
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger mb-4">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form id="contactForm" method="POST" action="">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                                <label for="name">Your Name *</label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone Number" pattern="[0-9]{10}" required>
                                <label for="phone">Phone Number *</label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email Address">
                                <label for="email">Email Address</label>
                            </div>
                            
                            <div class="form-floating mb-4">
                                <textarea class="form-control" id="message" name="message" placeholder="Your Message" style="height: 120px" required></textarea>
                                <label for="message">Your Message *</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="map-container fade-in">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3430.263874634!2d76.8467!3d30.6942!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDQxJzQxLjEiTiA3NsKwNTAnNDguMSJF!5e0!3m2!1sen!2sin!4v1234567890"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Contact Actions -->
    <section class="section section-dark">
        <div class="container">
            <div class="text-center">
                <h3 class="mb-4 fade-in">Quick Actions</h3>
                <div class="row justify-content-center">
                    <div class="col-md-3 col-6 mb-3 fade-in">
                        <a href="tel:<?php echo str_replace([' ', '-'], '', $restaurant_phone); ?>" class="btn btn-primary w-100">
                            <i class="fas fa-phone me-2"></i>Call Now
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3 fade-in">
                        <a href="mailto:<?php echo $restaurant_email; ?>" class="btn btn-outline w-100">
                            <i class="fas fa-envelope me-2"></i>Email Us
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3 fade-in">
                        <a href="https://wa.me/<?php echo str_replace([' ', '-'], '', $restaurant_phone); ?>" target="_blank" class="btn btn-outline w-100">
                            <i class="fab fa-whatsapp me-2"></i>WhatsApp
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3 fade-in">
                        <a href="menu.php" class="btn btn-outline w-100">
                            <i class="fas fa-book-open me-2"></i>View Menu
                        </a>
                    </div>
                </div>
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
                        <p><i class="fas fa-envelope me-2"></i> <?php echo $restaurant_email; ?></p>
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
    
    <script>
        // Form validation and submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            
            // Client-side validation
            if (!name || !phone || !message) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            if (!/^[0-9]{10}$/.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit phone number.');
                return false;
            }
            
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
        });
        
        // Phone number formatting
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.slice(0, 10);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>
