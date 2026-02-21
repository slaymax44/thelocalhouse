<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Get dashboard statistics
$total_menu_items = 0;
$total_categories = 0;
$total_messages = 0;
$total_gallery_images = 0;

// Count menu items
$result = $conn->query("SELECT COUNT(*) as count FROM menu_items WHERE status = 'active'");
if ($result) {
    $total_menu_items = $result->fetch_assoc()['count'];
}

// Count categories
$result = $conn->query("SELECT COUNT(*) as count FROM categories WHERE status = 'active'");
if ($result) {
    $total_categories = $result->fetch_assoc()['count'];
}

// Count unread messages
$result = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'");
if ($result) {
    $total_messages = $result->fetch_assoc()['count'];
}

// Count gallery images
$result = $conn->query("SELECT COUNT(*) as count FROM gallery WHERE status = 'active'");
if ($result) {
    $total_gallery_images = $result->fetch_assoc()['count'];
}

// Get recent messages
$recent_messages_query = "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5";
$recent_messages_result = $conn->query($recent_messages_query);

// Get recent menu items
$recent_menu_query = "SELECT mi.*, c.name as category_name FROM menu_items mi 
                      JOIN categories c ON mi.category_id = c.id 
                      ORDER BY mi.created_at DESC LIMIT 5";
$recent_menu_result = $conn->query($recent_menu_query);

// Get restaurant settings
$restaurant_name = get_setting('restaurant_name');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Dashboard - The Local House Restaurant Management System">
    
    <title>Dashboard - Admin Panel | The Local House</title>
    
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
        
        .top-header {
            background: var(--bg-medium);
            padding: 1rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .stat-card {
            background: var(--bg-medium);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.15);
            border-color: var(--primary-color);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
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
        
        .table {
            color: var(--text-primary);
        }
        
        .table th {
            background: var(--bg-light);
            border-color: rgba(212, 175, 55, 0.2);
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .table td {
            border-color: rgba(212, 175, 55, 0.1);
            vertical-align: middle;
        }
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .badge-success {
            background: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .badge-warning {
            background: rgba(255, 152, 0, 0.2);
            color: #FF9800;
            border: 1px solid rgba(255, 152, 0, 0.3);
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            color: var(--bg-dark);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #b8941f;
            transform: translateY(-2px);
        }
        
        .btn-sm {
            padding: 0.25rem 0.75rem;
            font-size: 0.875rem;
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
            <h3><i class="fas fa-utensils me-2"></i><?php echo $restaurant_name; ?></h3>
            <small class="text-muted">Admin Panel</small>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="nav-link active">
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
                <?php if ($total_messages > 0): ?>
                    <span class="badge badge-warning ms-auto"><?php echo $total_messages; ?></span>
                <?php endif; ?>
            </a>
            <a href="settings.php" class="nav-link">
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
                <h2 class="mb-0 d-inline-block">Dashboard</h2>
            </div>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-utensils"></i>
                    <div class="stat-number"><?php echo $total_menu_items; ?></div>
                    <div class="stat-label">Menu Items</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-tags"></i>
                    <div class="stat-number"><?php echo $total_categories; ?></div>
                    <div class="stat-label">Categories</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-envelope"></i>
                    <div class="stat-number"><?php echo $total_messages; ?></div>
                    <div class="stat-label">Unread Messages</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-images"></i>
                    <div class="stat-number"><?php echo $total_gallery_images; ?></div>
                    <div class="stat-label">Gallery Images</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Messages -->
            <div class="col-lg-6 mb-4">
                <div class="content-card">
                    <h4>
                        <span><i class="fas fa-envelope me-2"></i>Recent Messages</span>
                        <a href="messages.php" class="btn btn-primary btn-sm">View All</a>
                    </h4>
                    <?php if ($recent_messages_result && $recent_messages_result->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($message = $recent_messages_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($message['name']); ?></td>
                                            <td><?php echo htmlspecialchars($message['phone']); ?></td>
                                            <td>
                                                <span class="badge <?php echo $message['status'] === 'unread' ? 'badge-warning' : 'badge-success'; ?>">
                                                    <?php echo ucfirst($message['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="messages.php?view=<?php echo $message['id']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No messages found.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Menu Items -->
            <div class="col-lg-6 mb-4">
                <div class="content-card">
                    <h4>
                        <span><i class="fas fa-utensils me-2"></i>Recent Menu Items</span>
                        <a href="manage-menu.php" class="btn btn-primary btn-sm">Manage</a>
                    </h4>
                    <?php if ($recent_menu_result && $recent_menu_result->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($item = $recent_menu_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                                            <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                                            <td><?php echo format_price($item['price']); ?></td>
                                            <td>
                                                <a href="manage-menu.php?edit=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No menu items found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="content-card">
            <h4><i class="fas fa-bolt me-2"></i>Quick Actions</h4>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="manage-menu.php?action=add" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-2"></i>Add Menu Item
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="manage-category.php?action=add" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-2"></i>Add Category
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="manage-gallery.php?action=add" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-2"></i>Upload Image
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="../index.php" target="_blank" class="btn btn-outline-light w-100">
                        <i class="fas fa-external-link-alt me-2"></i>View Website
                    </a>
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
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('mobileMenuToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !toggle.contains(e.target) && 
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
        
        // Auto-refresh dashboard every 30 seconds
        setInterval(function() {
            // You can implement AJAX refresh here if needed
            console.log('Dashboard refresh check');
        }, 30000);
    </script>
</body>
</html>
