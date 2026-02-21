<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('login.php');
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'restaurant_name' => clean_input($_POST['restaurant_name']),
        'restaurant_address' => clean_input($_POST['restaurant_address']),
        'restaurant_phone' => clean_input($_POST['restaurant_phone']),
        'restaurant_email' => clean_input($_POST['restaurant_email']),
        'about_text' => clean_input($_POST['about_text']),
        'reservation_info' => clean_input($_POST['reservation_info']),
        'opening_hours' => clean_input($_POST['opening_hours'])
    ];
    
    foreach ($settings as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        
        if (!$stmt->execute()) {
            $error_message = 'Error updating settings.';
            break;
        }
        
        $stmt->close();
    }
    
    if (empty($error_message)) {
        $success_message = 'Settings updated successfully!';
    }
}

// Get current settings
$current_settings = [];
$settings_keys = ['restaurant_name', 'restaurant_address', 'restaurant_phone', 'restaurant_email', 'about_text', 'reservation_info', 'opening_hours'];

foreach ($settings_keys as $key) {
    $current_settings[$key] = get_setting($key);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Settings - The Local House Restaurant Admin Panel">
    
    <title>Settings - Admin Panel | The Local House</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #d4af37;
            --secondary-color: #1a1a1a;
            --accent-color: #f8f8f8;
            --text-primary: #ffffff;
            --text-secondary: #cccccc;
            --bg-dark: #0d0d0d;
            --bg-medium: #1a1a1a;
            --bg-light: #2a2a2a;
        }
        
        body {
            background: var(--bg-dark);
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
        }
        
        .sidebar {
            background: var(--bg-medium);
            min-height: 100vh;
            border-right: 1px solid rgba(212, 175, 55, 0.3);
            position: fixed;
            width: 250px;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
            text-align: center;
        }
        
        .sidebar-header h3 {
            color: var(--primary-color);
            font-size: 1.5rem;
            margin: 0;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .sidebar-menu .nav-link {
            color: var(--text-secondary);
            padding: 1rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            background: rgba(212, 175, 55, 0.1);
            color: var(--primary-color);
            border-left: 3px solid var(--primary-color);
        }
        
        .sidebar-menu .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 2rem;
            min-height: 100vh;
        }
        
        .content-card {
            background: var(--bg-medium);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .content-card h4 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .form-control {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: var(--text-primary);
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            background: var(--bg-medium);
            border-color: var(--primary-color);
            color: var(--text-primary);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
        
        .form-label {
            color: var(--text-secondary);
            font-weight: 500;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            color: var(--bg-dark);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #b8941f;
            transform: translateY(-2px);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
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
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--bg-dark);
            font-weight: 600;
        }
        
        .top-header {
            background: var(--bg-medium);
            padding: 1rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .settings-section {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .settings-section h5 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .settings-section h5 i {
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
        }
        
        .mobile-menu-toggle {
            display: none;
            background: var(--primary-color);
            border: none;
            color: var(--bg-dark);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-utensils me-2"></i><?php echo get_setting('restaurant_name'); ?></h3>
            <small class="text-muted">Admin Panel</small>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="manage-menu.php" class="nav-link">
                <i class="fas fa-utensils"></i> Manage Menu
            </a>
            <a href="manage-category.php" class="nav-link">
                <i class="fas fa-tags"></i> Categories
            </a>
            <a href="manage-gallery.php" class="nav-link">
                <i class="fas fa-images"></i> Gallery
            </a>
            <a href="messages.php" class="nav-link">
                <i class="fas fa-envelope"></i> Messages
            </a>
            <a href="settings.php" class="nav-link active">
                <i class="fas fa-cog"></i> Settings
            </a>
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div>
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 class="mb-0 d-inline-block">Website Settings</h2>
            </div>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Settings Form -->
        <div class="content-card">
            <h4>
                <span>General Settings</span>
                <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i>View Website
                </a>
            </h4>
            
            <form method="POST">
                <!-- Basic Information -->
                <div class="settings-section">
                    <h5><i class="fas fa-info-circle"></i> Basic Information</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="restaurant_name" class="form-label">Restaurant Name *</label>
                            <input type="text" class="form-control" id="restaurant_name" name="restaurant_name" 
                                   value="<?php echo htmlspecialchars($current_settings['restaurant_name']); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="restaurant_phone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" id="restaurant_phone" name="restaurant_phone" 
                                   value="<?php echo htmlspecialchars($current_settings['restaurant_phone']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="restaurant_email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="restaurant_email" name="restaurant_email" 
                                   value="<?php echo htmlspecialchars($current_settings['restaurant_email']); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="opening_hours" class="form-label">Opening Hours</label>
                            <input type="text" class="form-control" id="opening_hours" name="opening_hours" 
                                   value="<?php echo htmlspecialchars($current_settings['opening_hours']); ?>"
                                   placeholder="e.g., Monday to Sunday: 11:00 AM - 11:00 PM">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="restaurant_address" class="form-label">Address *</label>
                        <textarea class="form-control" id="restaurant_address" name="restaurant_address" rows="2" required><?php echo htmlspecialchars($current_settings['restaurant_address']); ?></textarea>
                    </div>
                </div>

                <!-- Content Settings -->
                <div class="settings-section">
                    <h5><i class="fas fa-file-alt"></i> Content Settings</h5>
                    
                    <div class="mb-3">
                        <label for="about_text" class="form-label">About Us Text</label>
                        <textarea class="form-control" id="about_text" name="about_text" rows="4"><?php echo htmlspecialchars($current_settings['about_text']); ?></textarea>
                        <small class="text-muted">This text appears on the About Us page</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reservation_info" class="form-label">Reservation Information</label>
                        <textarea class="form-control" id="reservation_info" name="reservation_info" rows="3"><?php echo htmlspecialchars($current_settings['reservation_info']); ?></textarea>
                        <small class="text-muted">This text appears on the Contact page for reservation information</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Settings
                </button>
            </form>
        </div>

        <!-- System Information -->
        <div class="content-card">
            <h4><i class="fas fa-server me-2"></i>System Information</h4>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="settings-section">
                        <h5><i class="fas fa-database"></i> Database</h5>
                        <p><strong>Status:</strong> <span class="badge bg-success">Connected</span></p>
                        <p><strong>Database:</strong> thelocalhouse</p>
                        <p><strong>Version:</strong> MySQL</p>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="settings-section">
                        <h5><i class="fas fa-code"></i> Application</h5>
                        <p><strong>Version:</strong> 1.0.0</p>
                        <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
                        <p><strong>Last Updated:</strong> <?php echo date('Y-m-d'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const restaurantName = document.getElementById('restaurant_name').value.trim();
            const restaurantPhone = document.getElementById('restaurant_phone').value.trim();
            const restaurantAddress = document.getElementById('restaurant_address').value.trim();
            
            if (!restaurantName || !restaurantPhone || !restaurantAddress) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            // Phone number validation
            const phoneRegex = /^[0-9\s\-\+\(\)]+$/;
            if (!phoneRegex.test(restaurantPhone)) {
                e.preventDefault();
                alert('Please enter a valid phone number.');
                return false;
            }
            
            // Email validation if provided
            const email = document.getElementById('restaurant_email').value.trim();
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return false;
            }
        });
    </script>
</body>
</html>
