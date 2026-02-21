<?php
require_once 'config.php';

// Get gallery images
$gallery_query = "SELECT * FROM gallery WHERE status = 'active' ORDER BY display_order";
$gallery_result = $conn->query($gallery_query);

// Get settings
$restaurant_name = get_setting('restaurant_name');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore our gallery at <?php echo $restaurant_name; ?> - See our beautiful restaurant, dishes, and ambiance in Panchkula.">
    <meta name="keywords" content="gallery, restaurant photos, panchkula, dining ambiance, food photography">
    
    <title>Gallery - <?php echo $restaurant_name; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            cursor: pointer;
            height: 300px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.3);
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent, rgba(212, 175, 55, 0.9));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding: 2rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-caption {
            color: var(--bg-dark);
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
            margin-bottom: 0.5rem;
        }
        
        .gallery-description {
            color: var(--bg-dark);
            font-size: 0.9rem;
            text-align: center;
            opacity: 0.9;
        }
        
        .gallery-filter {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .filter-btn {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: var(--text-primary);
            padding: 0.5rem 1.5rem;
            margin: 0.25rem;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: var(--gradient-gold);
            color: var(--bg-dark);
            border-color: var(--primary-color);
        }
        
        .lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .lightbox.show {
            opacity: 1;
            visibility: visible;
        }
        
        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
            position: relative;
        }
        
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 40px;
            font-size: 3rem;
            color: var(--text-primary);
            cursor: pointer;
            transition: color 0.3s ease;
            z-index: 10000;
        }
        
        .lightbox-close:hover {
            color: var(--primary-color);
        }
        
        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 2rem;
            color: var(--text-primary);
            cursor: pointer;
            transition: color 0.3s ease;
            background: rgba(0, 0, 0, 0.5);
            padding: 1rem;
            border-radius: 50%;
        }
        
        .lightbox-nav:hover {
            color: var(--primary-color);
        }
        
        .lightbox-prev {
            left: 20px;
        }
        
        .lightbox-next {
            right: 20px;
        }
        
        .lightbox-caption {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--text-primary);
            text-align: center;
            background: rgba(0, 0, 0, 0.7);
            padding: 1rem 2rem;
            border-radius: 10px;
            max-width: 80%;
        }
        
        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 1.5rem;
            }
            
            .gallery-item {
                height: 250px;
            }
            
            .lightbox-close {
                font-size: 2rem;
                right: 20px;
            }
            
            .lightbox-nav {
                font-size: 1.5rem;
                padding: 0.5rem;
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
                        <a class="nav-link active" href="gallery.php">Gallery</a>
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
    <section class="page-header" style="background: linear-gradient(rgba(13, 13, 13, 0.8), rgba(13, 13, 13, 0.8)), url('assets/images/gallery-header.jpg') center/cover; height: 60vh; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="container">
            <h1 class="fade-in">Gallery</h1>
            <p class="lead fade-in">Experience the ambiance and flavors of The Local House</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section section-light">
        <div class="container">
            <!-- Gallery Filter -->
            <div class="gallery-filter fade-in">
                <button class="filter-btn active" data-filter="all">All Images</button>
                <button class="filter-btn" data-filter="restaurant">Restaurant</button>
                <button class="filter-btn" data-filter="food">Food & Dishes</button>
                <button class="filter-btn" data-filter="ambiance">Ambiance</button>
                <button class="filter-btn" data-filter="events">Events</button>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-grid">
                <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
                    <?php while ($image = $gallery_result->fetch_assoc()): ?>
                        <div class="gallery-item fade-in" 
                             data-category="<?php echo htmlspecialchars($image['title'] ?? 'restaurant'); ?>"
                             data-src="assets/images/gallery/<?php echo htmlspecialchars($image['image_path']); ?>"
                             data-title="<?php echo htmlspecialchars($image['title'] ?? 'Gallery Image'); ?>"
                             data-caption="<?php echo htmlspecialchars($image['caption'] ?? ''); ?>">
                            <img src="assets/images/gallery/<?php echo htmlspecialchars($image['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($image['title'] ?? 'Gallery Image'); ?>"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="gallery-caption"><?php echo htmlspecialchars($image['title'] ?? 'Gallery Image'); ?></div>
                                <?php if (!empty($image['caption'])): ?>
                                    <div class="gallery-description"><?php echo htmlspecialchars($image['caption']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- Placeholder images when no gallery images exist -->
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <div class="gallery-item fade-in" 
                             data-category="<?php echo $i <= 4 ? 'restaurant' : ($i <= 8 ? 'food' : 'ambiance'); ?>"
                             data-src="assets/images/gallery/placeholder<?php echo $i; ?>.jpg"
                             data-title="Gallery Image <?php echo $i; ?>"
                             data-caption="Beautiful view of our restaurant">
                            <img src="assets/images/gallery/placeholder<?php echo $i; ?>.jpg" 
                                 alt="Gallery Image <?php echo $i; ?>"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="gallery-caption">Gallery Image <?php echo $i; ?></div>
                                <div class="gallery-description">Experience the beauty of The Local House</div>
                            </div>
                        </div>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <span class="lightbox-close" id="lightboxClose">&times;</span>
        <div class="lightbox-nav lightbox-prev" id="lightboxPrev">
            <i class="fas fa-chevron-left"></i>
        </div>
        <div class="lightbox-nav lightbox-next" id="lightboxNext">
            <i class="fas fa-chevron-right"></i>
        </div>
        <img class="lightbox-content" id="lightboxImage" src="" alt="">
        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>

    <!-- Call to Action -->
    <section class="section section-dark">
        <div class="container text-center">
            <h2 class="fade-in">Visit Us Today</h2>
            <p class="lead fade-in">Experience the ambiance and flavors in person</p>
            <div class="fade-in">
                <a href="contact.php" class="btn btn-primary me-3">Make Reservation</a>
                <a href="menu.php" class="btn btn-outline">View Menu</a>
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
                        <p><i class="fas fa-phone me-2"></i> <?php echo get_setting('restaurant_phone'); ?></p>
                        <p><i class="fas fa-map-marker-alt me-2"></i> <?php echo get_setting('restaurant_address'); ?></p>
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lightbox = document.getElementById('lightbox');
            const lightboxImage = document.getElementById('lightboxImage');
            const lightboxCaption = document.getElementById('lightboxCaption');
            const lightboxClose = document.getElementById('lightboxClose');
            const lightboxPrev = document.getElementById('lightboxPrev');
            const lightboxNext = document.getElementById('lightboxNext');
            
            const galleryItems = document.querySelectorAll('.gallery-item');
            const filterBtns = document.querySelectorAll('.filter-btn');
            
            let currentImageIndex = 0;
            let currentImages = [];
            
            // Gallery Filter
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');
                    
                    // Update active button
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Filter gallery items
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 100);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
            
            // Lightbox functionality
            galleryItems.forEach((item, index) => {
                item.addEventListener('click', function() {
                    currentImageIndex = index;
                    currentImages = Array.from(galleryItems).filter(img => img.style.display !== 'none');
                    const actualIndex = currentImages.indexOf(this);
                    currentImageIndex = actualIndex;
                    
                    openLightbox(this);
                });
            });
            
            function openLightbox(item) {
                const src = item.getAttribute('data-src');
                const title = item.getAttribute('data-title');
                const caption = item.getAttribute('data-caption');
                
                lightboxImage.src = src;
                lightboxImage.alt = title;
                
                if (caption) {
                    lightboxCaption.innerHTML = `<h4>${title}</h4><p>${caption}</p>`;
                } else {
                    lightboxCaption.innerHTML = `<h4>${title}</h4>`;
                }
                
                lightbox.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
            
            function closeLightbox() {
                lightbox.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
            
            function navigateLightbox(direction) {
                currentImageIndex += direction;
                
                if (currentImageIndex < 0) {
                    currentImageIndex = currentImages.length - 1;
                } else if (currentImageIndex >= currentImages.length) {
                    currentImageIndex = 0;
                }
                
                const nextItem = currentImages[currentImageIndex];
                openLightbox(nextItem);
            }
            
            // Event listeners
            lightboxClose.addEventListener('click', closeLightbox);
            
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) {
                    closeLightbox();
                }
            });
            
            lightboxPrev.addEventListener('click', function() {
                navigateLightbox(-1);
            });
            
            lightboxNext.addEventListener('click', function() {
                navigateLightbox(1);
            });
            
            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (lightbox.classList.contains('show')) {
                    if (e.key === 'Escape') {
                        closeLightbox();
                    } else if (e.key === 'ArrowLeft') {
                        navigateLightbox(-1);
                    } else if (e.key === 'ArrowRight') {
                        navigateLightbox(1);
                    }
                }
            });
            
            // Touch/swipe support for mobile
            let touchStartX = 0;
            let touchEndX = 0;
            
            lightbox.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
            });
            
            lightbox.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            });
            
            function handleSwipe() {
                if (touchEndX < touchStartX - 50) {
                    navigateLightbox(1); // Swipe left, go to next
                }
                if (touchEndX > touchStartX + 50) {
                    navigateLightbox(-1); // Swipe right, go to previous
                }
            }
        });
    </script>
</body>
</html>
