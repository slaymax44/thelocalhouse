<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('login.php');
}

$success_message = '';
$error_message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $name = clean_input($_POST['name']);
            $description = clean_input($_POST['description']);
            $price = floatval($_POST['price']);
            $category_id = intval($_POST['category_id']);
            
            if (empty($name) || empty($price) || empty($category_id)) {
                $error_message = 'Please fill in all required fields.';
            } else {
                // Handle image upload
                $image_path = '';
                if (isset($_FILES['image']) && $_FILES['image']['tmp_name'] != '') {
                    $upload_result = upload_image($_FILES['image'], '../assets/images/menu/');
                    if ($upload_result['success']) {
                        $image_path = $upload_result['filename'];
                    } else {
                        $error_message = $upload_result['message'];
                    }
                }
                
                if (empty($error_message)) {
                    $stmt = $conn->prepare("INSERT INTO menu_items (category_id, name, description, price, image) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("issds", $category_id, $name, $description, $price, $image_path);
                    
                    if ($stmt->execute()) {
                        $success_message = 'Menu item added successfully!';
                    } else {
                        $error_message = 'Error adding menu item.';
                    }
                    
                    $stmt->close();
                }
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = intval($_POST['id']);
            $name = clean_input($_POST['name']);
            $description = clean_input($_POST['description']);
            $price = floatval($_POST['price']);
            $category_id = intval($_POST['category_id']);
            
            if (empty($name) || empty($price) || empty($category_id)) {
                $error_message = 'Please fill in all required fields.';
            } else {
                // Handle image upload
                $image_update = '';
                $params = [$name, $description, $price, $category_id, $id];
                $types = "ssdsi";
                
                if (isset($_FILES['image']) && $_FILES['image']['tmp_name'] != '') {
                    $upload_result = upload_image($_FILES['image'], '../assets/images/menu/');
                    if ($upload_result['success']) {
                        $image_update = ", image = ?";
                        array_splice($params, -1, 0, $upload_result['filename']);
                        $types = "ssdssi";
                    } else {
                        $error_message = $upload_result['message'];
                    }
                }
                
                if (empty($error_message)) {
                    $stmt = $conn->prepare("UPDATE menu_items SET name = ?, description = ?, price = ?, category_id = ? $image_update WHERE id = ?");
                    $stmt->bind_param($types, ...$params);
                    
                    if ($stmt->execute()) {
                        $success_message = 'Menu item updated successfully!';
                    } else {
                        $error_message = 'Error updating menu item.';
                    }
                    
                    $stmt->close();
                }
            }
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get image path before deleting
    $stmt = $conn->prepare("SELECT image FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $item = $result->fetch_assoc();
        
        // Delete from database
        $delete_stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        
        if ($delete_stmt->execute()) {
            // Delete image file
            if (!empty($item['image'])) {
                delete_file('../assets/images/menu/' . $item['image']);
            }
            $success_message = 'Menu item deleted successfully!';
        } else {
            $error_message = 'Error deleting menu item.';
        }
        
        $delete_stmt->close();
    }
    
    $stmt->close();
}

// Get categories for dropdown
$categories_query = "SELECT * FROM categories WHERE status = 'active' ORDER BY name";
$categories_result = $conn->query($categories_query);

// Get menu items
$menu_query = "SELECT mi.*, c.name as category_name FROM menu_items mi 
               JOIN categories c ON mi.category_id = c.id 
               ORDER BY c.display_order, mi.name";
$menu_result = $conn->query($menu_query);

// Get item for editing
$edit_item = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $edit_item = $result->fetch_assoc();
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manage Menu - The Local House Restaurant Admin Panel">
    
    <title>Manage Menu - Admin Panel | The Local House</title>
    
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
        
        .btn-danger {
            background: #dc3545;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.875rem;
        }
        
        .btn-danger:hover {
            background: #c82333;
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
        
        .image-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid rgba(212, 175, 55, 0.3);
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
            <a href="manage-menu.php" class="nav-link active">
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
                <h2 class="mb-0 d-inline-block">Manage Menu</h2>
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

        <!-- Add/Edit Form -->
        <div class="content-card">
            <h4>
                <span><?php echo $edit_item ? 'Edit Menu Item' : 'Add New Menu Item'; ?></span>
                <?php if ($edit_item): ?>
                    <a href="manage-menu.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                <?php endif; ?>
            </h4>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $edit_item ? 'edit' : 'add'; ?>">
                <?php if ($edit_item): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Item Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo $edit_item ? htmlspecialchars($edit_item['name']) : ''; ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="category_id" class="form-label">Category *</label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php if ($categories_result): ?>
                                <?php while ($category = $categories_result->fetch_assoc()): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo ($edit_item && $edit_item['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price (₹) *</label>
                        <input type="number" class="form-control" id="price" name="price" 
                               value="<?php echo $edit_item ? $edit_item['price'] : ''; ?>" 
                               step="0.01" min="0" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <?php if ($edit_item && !empty($edit_item['image'])): ?>
                            <small class="text-muted">Current: <?php echo htmlspecialchars($edit_item['image']); ?></small>
                            <br>
                            <img src="../assets/images/menu/<?php echo htmlspecialchars($edit_item['image']); ?>" 
                                 class="image-preview mt-2" alt="Current image">
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo $edit_item ? htmlspecialchars($edit_item['description']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    <?php echo $edit_item ? 'Update Item' : 'Add Item'; ?>
                </button>
            </form>
        </div>

        <!-- Menu Items List -->
        <div class="content-card">
            <h4>
                <span>Menu Items</span>
                <span class="badge bg-warning text-dark">
                    <?php echo $menu_result ? $menu_result->num_rows : 0; ?> items
                </span>
            </h4>
            
            <?php if ($menu_result && $menu_result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = $menu_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($item['image'])): ?>
                                            <img src="../assets/images/menu/<?php echo htmlspecialchars($item['image']); ?>" 
                                                 class="image-preview" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <?php else: ?>
                                            <div class="image-preview d-flex align-items-center justify-content-center bg-secondary">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                                    <td><?php echo format_price($item['price']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $item['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo ucfirst($item['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="manage-menu.php?edit=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="manage-menu.php?delete=<?php echo $item['id']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Are you sure you want to delete this item?')">
                                            <i class="fas fa-trash"></i>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
        
        // Image preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add image preview functionality here if needed
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
