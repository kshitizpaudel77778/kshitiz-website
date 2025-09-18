<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Kshitiz Paudel - Web Developer'; ?></title>
    <meta name="description" content="<?php echo $pageDescription ?? 'Web Developer & Technical Support specialist'; ?>">
    
    <!-- CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/favicon.ico">
</head>
<body>
    <header class="header">
        <nav class="nav container">
            <div class="logo">
                <a href="<?php echo SITE_URL; ?>">Kshitiz Paudel</a>
            </div>
            
            <ul class="nav-menu" id="nav-menu">
                <li><a href="<?php echo SITE_URL; ?>" class="<?php echo ($page ?? 'home') === 'home' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>?page=portfolio" class="<?php echo ($page ?? '') === 'portfolio' ? 'active' : ''; ?>">Portfolio</a></li>
                <li><a href="<?php echo SITE_URL; ?>?page=blog" class="<?php echo ($page ?? '') === 'blog' ? 'active' : ''; ?>">Blog</a></li>
                <li><a href="<?php echo SITE_URL; ?>?page=downloads" class="<?php echo ($page ?? '') === 'downloads' ? 'active' : ''; ?>">Downloads</a></li>
                <li><a href="<?php echo SITE_URL; ?>?page=contact" class="<?php echo ($page ?? '') === 'contact' ? 'active' : ''; ?>">Contact</a></li>
            </ul>
            
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button id="theme-toggle" class="theme-toggle" title="Toggle theme">🌙</button>
                <button id="mobile-menu-btn" class="mobile-menu-btn">☰</button>
            </div>
        </nav>
    </header>