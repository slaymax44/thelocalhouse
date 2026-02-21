<?php
session_start();
require_once '../config.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('login.php');
}

$success_message = '';
$error_message = '';

// Handle mark as read
if (isset($_GET['mark_read'])) {
    $id = intval($_GET['mark_read']);
    $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = 'Message marked as read!';
    } else {
        $error_message = 'Error updating message status.';
    }
    
    $stmt->close();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success_message = 'Message deleted successfully!';
    } else {
        $error_message = 'Error deleting message.';
    }
    
    $stmt->close();
}

// Get messages with pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Count total messages
$count_query = "SELECT COUNT(*) as total FROM contact_messages";
$count_result = $conn->query($count_query);
$total_messages = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_messages / $per_page);

// Get messages
$messages_query = "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT $per_page OFFSET $offset";
$messages_result = $conn->query($messages_query);

// Get message for viewing
$view_message = null;
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    $stmt = $conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $view_message = $result->fetch_assoc();
        
        // Mark as read if unread
        if ($view_message['status'] === 'unread') {
            $update_stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
            $update_stmt->bind_param("i", $id);
            $update_stmt->execute();
            $update_stmt->close();
        }
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manage Messages - The Local House Restaurant Admin Panel">
    
    <title>Messages - Admin Panel | The Local House</title>
    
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
        
        .badge-warning {
            background: rgba(255, 152, 0, 0.2);
            color: #FF9800;
            border: 1px solid rgba(255, 152, 0, 0.3);
        }
        
        .badge-success {
            background: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
            color: var(--bg-dark);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.875rem;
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
        
        .message-view {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .message-header {
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }
        
        .message-meta {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .message-content {
            line-height: 1.6;
        }
        
        .pagination {
            justify-content: center;
        }
        
        .pagination .page-link {
            background: var(--bg-light);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: var(--text-primary);
            margin: 0 2px;
            border-radius: 5px;
        }
        
        .pagination .page-link:hover {
            background: var(--primary-color);
            color: var(--bg-dark);
            border-color: var(--primary-color);
        }
        
        .pagination .page-item.active .page-link {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--bg-dark);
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
            <a href="messages.php" class="nav-link active">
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
                <h2 class="mb-0 d-inline-block">Contact Messages</h2>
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

        <?php if ($view_message): ?>
            <!-- Message View -->
            <div class="content-card">
                <h4>
                    <span>Message Details</span>
                    <a href="messages.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back to Messages
                    </a>
                </h4>
                
                <div class="message-view">
                    <div class="message-header">
                        <h5><?php echo htmlspecialchars($view_message['name']); ?></h5>
                        <div class="message-meta">
                            <p class="mb-1">
                                <i class="fas fa-phone me-2"></i><?php echo htmlspecialchars($view_message['phone']); ?>
                            </p>
                            <?php if (!empty($view_message['email'])): ?>
                                <p class="mb-1">
                                    <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($view_message['email']); ?>
                                </p>
                            <?php endif; ?>
                            <p class="mb-0">
                                <i class="fas fa-clock me-2"></i><?php echo date('d M Y, h:i A', strtotime($view_message['created_at'])); ?>
                            </p>
                        </div>
                    </div>
                    <div class="message-content">
                        <p><?php echo nl2br(htmlspecialchars($view_message['message'])); ?></p>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="mailto:<?php echo htmlspecialchars($view_message['email']); ?>" class="btn btn-primary me-2">
                        <i class="fas fa-reply me-1"></i>Reply via Email
                    </a>
                    <a href="tel:<?php echo htmlspecialchars($view_message['phone']); ?>" class="btn btn-primary me-2">
                        <i class="fas fa-phone me-1"></i>Call
                    </a>
                    <a href="messages.php?delete=<?php echo $view_message['id']; ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Are you sure you want to delete this message?')">
                        <i class="fas fa-trash me-1"></i>Delete
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Messages List -->
            <div class="content-card">
                <h4>
                    <span>All Messages</span>
                    <span class="badge badge-warning">
                        <?php 
                        $unread_count = 0;
                        if ($messages_result) {
                            $messages_result->data_seek(0);
                            while ($msg = $messages_result->fetch_assoc()) {
                                if ($msg['status'] === 'unread') $unread_count++;
                            }
                            $messages_result->data_seek(0);
                        }
                        echo $unread_count; ?> unread
                    </span>
                </h4>
                
                <?php if ($messages_result && $messages_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($message = $messages_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                            <?php if ($message['status'] === 'unread'): ?>
                                                <i class="fas fa-circle text-warning ms-2" style="font-size: 0.5rem;"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($message['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($message['email']) ?: 'N/A'; ?></td>
                                        <td><?php echo date('d M Y', strtotime($message['created_at'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo $message['status'] === 'unread' ? 'badge-warning' : 'badge-success'; ?>">
                                                <?php echo ucfirst($message['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="messages.php?view=<?php echo $message['id']; ?>" class="btn btn-primary btn-sm me-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($message['status'] === 'unread'): ?>
                                                <a href="messages.php?mark_read=<?php echo $message['id']; ?>" class="btn btn-primary btn-sm me-1">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="messages.php?delete=<?php echo $message['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to delete this message?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Messages pagination">
                            <ul class="pagination">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted">No messages found.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
</body>
</html>
