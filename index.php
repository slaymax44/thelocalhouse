<?php
require_once 'config.php';

// Get featured menu items
$featured_query = "SELECT mi.*, c.name as category_name FROM menu_items mi 
                   JOIN categories c ON mi.category_id = c.id 
                   WHERE mi.status = 'active' ORDER BY RAND() LIMIT 6";
$featured_result = $conn->query($featured_query);

// Get gallery images
$gallery_query = "SELECT * FROM gallery WHERE status = 'active' ORDER BY display_order LIMIT 6";
$gallery_result = $conn->query($gallery_query);

// Get settings
$restaurant_name = get_setting('restaurant_name');
$restaurant_address = get_setting('restaurant_address');
$restaurant_phone = get_setting('restaurant_phone');
$about_text = get_setting('about_text');
$reservation_info = get_setting('reservation_info');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $restaurant_name; ?> - Premium Restaurant in Panchkula. Experience fine dining with authentic flavors and warm hospitality.">
    <meta name="keywords" content="restaurant, panchkula, fine dining, premium restaurant, the local house">
    <meta name="author" content="<?php echo $restaurant_name; ?>">
    
    <title><?php echo $restaurant_name; ?> - Premium Restaurant in Panchkula</title>
    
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
                        <a class="nav-link active" href="index.php">Home</a>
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
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="container">
                <h1 class="fade-in">Welcome to <?php echo $restaurant_name; ?></h1>
                <p class="lead fade-in">Experience the finest dining with authentic flavors and warm hospitality</p>
                <div class="fade-in">
                    <a href="menu.php" class="btn btn-primary me-3">View Menu</a>
                    <a href="contact.php" class="btn btn-outline reservation-btn">Make Reservation</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview Section -->
    <section class="section section-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 slide-in-left">
                    <h2>About Our Restaurant</h2>
                    <p><?php echo $about_text; ?></p>
                    <p>Located in the heart of Panchkula, we pride ourselves on serving authentic flavors with a modern twist. Our team of experienced chefs uses only the finest ingredients to create memorable dining experiences.</p>
                    <a href="about.php" class="btn btn-primary">Learn More</a>
                </div>
                <div class="col-lg-6 slide-in-right">
                    <img src="assets/images/about-preview.jpg" alt="About <?php echo $restaurant_name; ?>" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Dishes Section -->
    <section class="section section-dark">
        <div class="container">
            <h2 class="text-center fade-in">Featured Dishes</h2>
            <div class="row">
                <?php if ($featured_result && $featured_result->num_rows > 0): ?>
                    <?php while ($item = $featured_result->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4 mb-4 fade-in">
                            <div class="card">
                                <img src="assets/images/menu/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" class="card-img-top" alt="<?php echo $item['name']; ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $item['name']; ?></h5>
                                    <p class="card-text"><?php echo substr($item['description'], 0, 100); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="menu-price"><?php echo format_price($item['price']); ?></span>
                                        <small class="text-muted"><?php echo $item['category_name']; ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No featured dishes available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="text-center mt-4">
                <a href="menu.php" class="btn btn-outline">View Full Menu</a>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="section section-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <div class="counter" data-target="500">0</div>
                    <h4>Happy Customers</h4>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="counter" data-target="50">0</div>
                    <h4>Menu Items</h4>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="counter" data-target="15">0</div>
                    <h4>Years Experience</h4>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="counter" data-target="10">0</div>
                    <h4>Awards Won</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section section-dark">
        <div class="container">
            <h2 class="text-center fade-in">What Our Customers Say</h2>
            <div class="testimonial-slider">
                <div class="testimonial">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Absolutely amazing food and service! The ambiance is perfect for a special dinner. Highly recommend the butter chicken!"</p>
                    <p class="testimonial-author">- Rahul Sharma</p>
                </div>
                <div class="testimonial">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Best restaurant in Panchkula! The quality of food is exceptional and the staff is very courteous. Will definitely visit again."</p>
                    <p class="testimonial-author">- Priya Patel</p>
                </div>
                <div class="testimonial">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"The Local House never disappoints! Great food, amazing atmosphere, and excellent service. A must-visit place!"</p>
                    <p class="testimonial-author">- Amit Kumar</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Preview Section -->
    <section class="section section-light">
        <div class="container">
            <h2 class="text-center fade-in">Gallery</h2>
            <div class="row">
                <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
                    <?php while ($image = $gallery_result->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4 mb-4 fade-in">
                            <div class="gallery-item">
                                <img src="assets/images/gallery/<?php echo $image['image_path']; ?>" alt="<?php echo $image['title']; ?>">
                                <div class="gallery-overlay">
                                    <p class="gallery-caption"><?php echo $image['title']; ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <div class="col-md-6 col-lg-4 mb-4 fade-in">
                            <div class="gallery-item">
                                <img src="assets/images/gallery/placeholder<?php echo $i; ?>.jpg" alt="Gallery Image <?php echo $i; ?>">
                                <div class="gallery-overlay">
                                    <p class="gallery-caption">Restaurant View</p>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>
            <div class="text-center mt-4">
                <a href="gallery.php" class="btn btn-primary">View Full Gallery</a>
            </div>
        </div>
    </section>

    <!-- Reservation Information Section -->
    <section class="section section-dark">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2>Make a Reservation</h2>
                    <p><?php echo $reservation_info; ?></p>
                    <div class="contact-info">
                        <p><i class="fas fa-phone me-2"></i> <strong>Phone:</strong> <?php echo $restaurant_phone; ?></p>
                        <p><i class="fas fa-map-marker-alt me-2"></i> <strong>Address:</strong> <?php echo $restaurant_address; ?></p>
                        <p><i class="fas fa-clock me-2"></i> <strong>Hours:</strong> <?php echo get_setting('opening_hours'); ?></p>
                    </div>
                    <a href="contact.php" class="btn btn-primary mt-3">Contact Us</a>
                </div>
                <div class="col-lg-6">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3430.263874634!2d76.8467!3d30.6942!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDQxJzQxLjEiTiA3NsKwNTAnNDguMSJF!5e0!3m2!1sen!2sin!4v1234567890"
                            width="100%" 
                            height="350" 
                            style="border:0; border-radius: 15px;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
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

    <!-- Lightbox -->
    <div class="lightbox">
        <span class="lightbox-close">&times;</span>
        <img class="lightbox-content" src="" alt="">
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>
