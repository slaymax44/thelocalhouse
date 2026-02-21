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
            $title = clean_input($_POST['title']);
            $caption = clean_input($_POST['caption']);
            $display_order = intval($_POST['display_order']);
            
            if (isset($_FILES['image']) && $_FILES['image']['tmp_name'] != '') {
                $upload_result = upload_image($_FILES['image'], '../assets/images/gallery/');
                if ($upload_result['success']) {
                    $image_path = $upload_result['filename'];
                    
                    $stmt = $conn->prepare("INSERT INTO gallery (title, caption, image_path, display_order) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("sssi", $title, $caption, $image_path, $display_order);
                    
                    if ($stmt->execute()) {
                        $success_message = 'Image uploaded successfully!';
                    } else {
                        $error_message = 'Error saving image to database.';
                    }
                    
                    $stmt->close();
                } else {
                    $error_message = $upload_result['message'];
                }
            } else {
                $error_message = 'Please select an image to upload.';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = intval($_POST['id']);
            $title = clean_input($_POST['title']);
            $caption = clean_input($_POST['caption']);
            $display_order = intval($_POST['display_order']);
            
            $stmt = $conn->prepare("UPDATE gallery SET title = ?, caption = ?, display_order = ? WHERE id = ?");
            $stmt->bind_param("ssii", $title, $caption, $display_order, $id);
            
            if ($stmt->execute()) {
                $success_message = 'Image details updated successfully!';
            } else {
                $error_message = 'Error updating image details.';
            }
            
            $stmt->close();
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get image path before deleting
    $stmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $image = $result->fetch_assoc();
        
        // Delete from database
        $delete_stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        
        if ($delete_stmt->execute()) {
            // Delete image file
            if (!empty($image['image_path'])) {
                delete_file('../assets/images/gallery/' . $image['image_path']);
            }
            $success_message = 'Image deleted successfully!';
        } else {
            $error_message = 'Error deleting image.';
        }
        
        $delete_stmt->close();
    }
    
    $stmt->close();
}

// Get gallery images
$gallery_query = "SELECT * FROM gallery ORDER BY display_order";
$gallery_result = $conn->query($gallery_query);

// Get image for editing
$edit_image = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $edit_image = $result->fetch_assoc();
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manage Gallery - The Local House Restaurant Admin Panel">
    
    <title>Manage Gallery - Admin Panel | The Local House</title>
    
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
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .gallery-item {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.15);
            border-color: var(--primary-color);
        }
        
        .gallery-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .gallery-info {
            padding: 1rem;
        }
        
        .gallery-title {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .gallery-caption {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .gallery-actions {
            display: flex;
            gap: 0.5rem;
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
        
        .badge-secondary {
            background: rgba(158, 158, 158, 0.2);
            color: #9e9e9e;
            border: 1px solid rgba(158, 158, 158, 0.3);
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
            
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1rem;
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
            <a href="manage-gallery.php" class="nav-link active">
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
                <h2 class="mb-0 d-inline-block">Manage Gallery</h2>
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

        <!-- Upload Form -->
        <div class="content-card">
            <h4>
                <span><?php echo $edit_image ? 'Edit Image Details' : 'Upload New Image'; ?></span>
                <?php if ($edit_image): ?>
                    <a href="manage-gallery.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                <?php endif; ?>
            </h4>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $edit_image ? 'edit' : 'add'; ?>">
                <?php if ($edit_image): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_image['id']; ?>">
                <?php endif; ?>
                
                <?php if (!$edit_image): ?>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image *</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        <small class="text-muted">Supported formats: JPG, JPEG, PNG, GIF. Max size: 2MB</small>
                    </div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo $edit_image ? htmlspecialchars($edit_image['title']) : ''; ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="display_order" class="form-label">Display Order</label>
                        <input type="number" class="form-control" id="display_order" name="display_order" 
                               value="<?php echo $edit_image ? $edit_image['display_order'] : '0'; ?>" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="caption" class="form-label">Caption</label>
                    <textarea class="form-control" id="caption" name="caption" rows="3"><?php echo $edit_image ? htmlspecialchars($edit_image['caption']) : ''; ?></textarea>
                </div>
                
                <?php if ($edit_image): ?>
                    <div class="mb-3">
                        <label class="form-label">Current Image</label>
                        <img src="../assets/images/gallery/<?php echo htmlspecialchars($edit_image['image_path']); ?>" 
                             class="img-thumbnail" style="max-width: 200px;" alt="Current image">
                    </div>
                <?php endif; ?>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    <?php echo $edit_image ? 'Update Details' : 'Upload Image'; ?>
                </button>
            </form>
        </div>

        <!-- Gallery Images -->
        <div class="content-card">
            <h4>
                <span>Gallery Images</span>
                <span class="badge bg-warning text-dark">
                    <?php echo $gallery_result ? $gallery_result->num_rows : 0; ?> images
                </span>
            </h4>
            
            <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
                <div class="gallery-grid">
                    <?php while ($image = $gallery_result->fetch_assoc()): ?>
                        <div class="gallery-item">
                            <img src="../assets/images/gallery/<?php echo htmlspecialchars($image['image_path']); ?>" 
                                 class="gallery-image" alt="<?php echo htmlspecialchars($image['title']); ?>">
                            <div class="gallery-info">
                                <div class="gallery-title"><?php echo htmlspecialchars($image['title']) ?: 'Untitled'; ?></div>
                                <div class="gallery-caption"><?php echo htmlspecialchars(substr($image['caption'], 0, 100)) ?: 'No caption'; ?></div>
                                <div class="gallery-actions">
                                    <a href="manage-gallery.php?edit=<?php echo $image['id']; ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="manage-gallery.php?delete=<?php echo $image['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this image?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">No images found in the gallery.</p>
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
        document.getElementById('image')?.addEventListener('change', function(e) {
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
