<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kshitiz Paudel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body class="admin-page">
    
    <header class="admin-header">
        <nav class="admin-nav container">
            <div class="logo">
                <a href="<?php echo SITE_URL; ?>/admin/dashboard.php">Admin Panel</a>
            </div>
            
            <ul class="admin-menu">
                <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="active">Dashboard</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/blog.php">Blog Posts</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/portfolio.php">Portfolio</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/downloads.php">Downloads</a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/messages.php">Messages</a></li>
            </ul>
            
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <button id="theme-toggle" class="theme-toggle">🌙</button>
                <a href="<?php echo SITE_URL; ?>" class="btn btn-secondary">View Site</a>
                <a href="<?php echo SITE_URL; ?>/admin/logout.php" class="btn btn-primary">Logout</a>
            </div>
        </nav>
    </header>
    
    <main style="padding: 2rem 0;">
        <div class="container">
            <h1>Dashboard</h1>
            
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-number"><?php echo $stats['total_posts']; ?></span>
                    <span>Total Posts</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $stats['published_posts']; ?></span>
                    <span>Published Posts</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $stats['total_projects']; ?></span>
                    <span>Portfolio Items</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $stats['total_downloads']; ?></span>
                    <span>Downloads</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $stats['unread_messages']; ?></span>
                    <span>Unread Messages</span>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="grid grid-2" style="margin-top: 2rem;">
                <div class="card">
                    <h3>Quick Actions</h3>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <a href="<?php echo SITE_URL; ?>/admin/blog.php?action=add" class="btn btn-primary">Add New Blog Post</a>
                        <a href="<?php echo SITE_URL; ?>/admin/portfolio.php?action=add" class="btn btn-primary">Add Portfolio Item</a>
                        <a href="<?php echo SITE_URL; ?>/admin/downloads.php?action=add" class="btn btn-primary">Add Download</a>
                        <a href="<?php echo SITE_URL; ?>/admin/messages.php" class="btn btn-secondary">View Messages</a>
                    </div>
                </div>
                
                <div class="card">
                    <h3>System Info</h3>
                    <div style="color: var(--text-secondary);">
                        <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
                        <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
                        <p><strong>MySQL:</strong> Connected</p>
                        <p><strong>Upload Max Size:</strong> <?php echo ini_get('upload_max_filesize'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>
</body>
</html>