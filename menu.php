<?php
require_once 'config.php';

// Get categories
$categories_query = "SELECT * FROM categories WHERE status = 'active' ORDER BY display_order";
$categories_result = $conn->query($categories_query);

// Get menu items
$menu_query = "SELECT mi.*, c.name as category_name FROM menu_items mi 
               JOIN categories c ON mi.category_id = c.id 
               WHERE mi.status = 'active' AND c.status = 'active' 
               ORDER BY c.display_order, mi.name";
$menu_result = $conn->query($menu_query);

// Group menu items by category
$menu_items = [];
if ($menu_result) {
    while ($item = $menu_result->fetch_assoc()) {
        $menu_items[$item['category_name']][] = $item;
    }
}

// Get settings
$restaurant_name = get_setting('restaurant_name');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore our complete menu at <?php echo $restaurant_name; ?> - From beverages to main courses, discover authentic flavors in Panchkula.">
    <meta name="keywords" content="menu, restaurant menu, panchkula, dining, food, beverages, pizza, main course">
    
    <title>Menu - <?php echo $restaurant_name; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        .category-section {
            margin-bottom: 4rem;
        }
        .category-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .category-header h3 {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        .category-header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        .menu-card {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.05), transparent);
            transition: left 0.5s ease;
        }
        .menu-card:hover::before {
            left: 100%;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.15);
            border-color: var(--primary-color);
        }
        .menu-item-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        .menu-item-description {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        .menu-item-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        .category-nav {
            position: sticky;
            top: 80px;
            background: rgba(13, 13, 13, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            z-index: 100;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }
        .category-nav-list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .category-nav-item {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.3);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .category-nav-item:hover,
        .category-nav-item.active {
            background: var(--gradient-gold);
            color: var(--bg-dark);
            border-color: var(--primary-color);
        }
        @media (max-width: 768px) {
            .category-nav-list {
                gap: 0.5rem;
            }
            .category-nav-item {
                font-size: 0.9rem;
                padding: 0.4rem 0.8rem;
            }
            .menu-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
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
                        <a class="nav-link active" href="menu.php">Menu</a>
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

    <!-- Category Navigation -->
    <div class="category-nav">
        <div class="container">
            <ul class="category-nav-list">
                <li class="category-nav-item active" data-category="all">All Items</li>
                <?php if ($categories_result && $categories_result->num_rows > 0): ?>
                    <?php while ($category = $categories_result->fetch_assoc()): ?>
                        <li class="category-nav-item" data-category="<?php echo strtolower(str_replace(' ', '-', $category['name'])); ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </li>
                    <?php endwhile; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(rgba(13, 13, 13, 0.8), rgba(13, 13, 13, 0.8)), url('assets/images/menu-header.jpg') center/cover; height: 50vh; display: flex; align-items: center; justify-content: center; text-align: center; margin-top: 60px;">
        <div class="container">
            <h1 class="fade-in">Our Menu</h1>
            <p class="lead fade-in">Discover our authentic flavors and culinary delights</p>
        </div>
    </section>

    <!-- Menu Sections -->
    <section class="section section-light">
        <div class="container">
            <?php if (!empty($menu_items)): ?>
                <?php foreach ($menu_items as $category_name => $items): ?>
                    <div class="category-section fade-in" data-category-name="<?php echo strtolower(str_replace(' ', '-', $category_name)); ?>">
                        <div class="category-header">
                            <h3><?php echo htmlspecialchars($category_name); ?></h3>
                            <p><?php echo htmlspecialchars($items[0]['description'] ?? 'Delicious options to choose from'); ?></p>
                        </div>
                        <div class="menu-grid">
                            <?php foreach ($items as $item): ?>
                                <div class="menu-card">
                                    <div class="menu-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div class="menu-item-description">
                                        <?php echo htmlspecialchars($item['description'] ?? 'A delightful dish prepared with care and expertise.'); ?>
                                    </div>
                                    <div class="menu-item-price"><?php echo format_price($item['price']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <h3>Menu Coming Soon</h3>
                    <p>We're currently updating our menu. Please check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section section-dark">
        <div class="container text-center">
            <h2 class="fade-in">Ready to Dine With Us?</h2>
            <p class="lead fade-in">Experience these amazing dishes at our restaurant</p>
            <div class="fade-in">
                <a href="contact.php" class="btn btn-primary me-3">Make Reservation</a>
                <a href="tel:<?php echo str_replace([' ', '-'], '', get_setting('restaurant_phone')); ?>" class="btn btn-outline">Call Now</a>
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
        // Category Navigation
        document.addEventListener('DOMContentLoaded', function() {
            const categoryNavItems = document.querySelectorAll('.category-nav-item');
            const categorySections = document.querySelectorAll('.category-section');
            
            categoryNavItems.forEach(item => {
                item.addEventListener('click', function() {
                    const targetCategory = this.getAttribute('data-category');
                    
                    // Update active nav item
                    categoryNavItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show/hide category sections
                    categorySections.forEach(section => {
                        if (targetCategory === 'all') {
                            section.style.display = 'block';
                            setTimeout(() => {
                                section.style.opacity = '1';
                                section.style.transform = 'translateY(0)';
                            }, 100);
                        } else {
                            const sectionCategory = section.getAttribute('data-category-name');
                            if (sectionCategory === targetCategory) {
                                section.style.display = 'block';
                                setTimeout(() => {
                                    section.style.opacity = '1';
                                    section.style.transform = 'translateY(0)';
                                }, 100);
                            } else {
                                section.style.opacity = '0';
                                section.style.transform = 'translateY(20px)';
                                setTimeout(() => {
                                    section.style.display = 'none';
                                }, 300);
                            }
                        }
                    });
                });
            });
            
            // Smooth scroll to section when clicking nav items
            categoryNavItems.forEach(item => {
                item.addEventListener('click', function() {
                    const targetCategory = this.getAttribute('data-category');
                    if (targetCategory === 'all') {
                        window.scrollTo({
                            top: document.querySelector('.section').offsetTop - 120,
                            behavior: 'smooth'
                        });
                    } else {
                        const targetSection = document.querySelector(`[data-category-name="${targetCategory}"]`);
                        if (targetSection) {
                            window.scrollTo({
                                top: targetSection.offsetTop - 120,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
