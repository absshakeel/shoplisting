<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>Admin - ShopListing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
</head>
<body class="admin-body">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="sidebar-logo">
                <i class="fas fa-store"></i>
                <span>ShopListing</span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/shops.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'shops.php' || basename($_SERVER['PHP_SELF']) == 'shop_form.php' ? 'active' : ''; ?>">
                <i class="fas fa-store"></i> Shops
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/products.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' || basename($_SERVER['PHP_SELF']) == 'product_form.php' ? 'active' : ''; ?>">
                <i class="fas fa-box"></i> Products
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?php echo SITE_URL; ?>" class="sidebar-link" target="_blank">
                <i class="fas fa-external-link-alt"></i> View Site
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/logout.php" class="sidebar-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="admin-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></span>
            </div>
        </header>
        <div class="admin-content">
            <?php
            $flash = getFlash();
            if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo $flash['message']; ?>
                    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            <?php endif; ?>
