<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>ShopListing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo SITE_URL; ?>" class="logo">
                <i class="fas fa-store"></i> ShopListing
            </a>
            <div class="nav-links">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <a href="<?php echo SITE_URL; ?>/public/shops.php">Shops</a>
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="btn btn-sm btn-primary">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/admin/login.php" class="btn btn-sm btn-outline">Admin Login</a>
                <?php endif; ?>
            </div>
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
    <div class="mobile-nav" id="mobileNav">
        <a href="<?php echo SITE_URL; ?>">Home</a>
        <a href="<?php echo SITE_URL; ?>/public/shops.php">Shops</a>
        <?php if (isLoggedIn()): ?>
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php">Dashboard</a>
        <?php else: ?>
            <a href="<?php echo SITE_URL; ?>/admin/login.php">Admin Login</a>
        <?php endif; ?>
    </div>
