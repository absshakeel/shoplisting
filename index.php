<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';

$featuredShops = $conn->query("SELECT s.*, (SELECT COUNT(*) FROM products WHERE shop_id = s.id AND status = 1) as product_count FROM shops s WHERE s.status = 1 ORDER BY s.created_at DESC LIMIT 6");
$latestProducts = $conn->query("SELECT p.*, s.name as shop_name, s.slug as shop_slug FROM products p JOIN shops s ON p.shop_id = s.id WHERE p.status = 1 AND s.status = 1 ORDER BY p.created_at DESC LIMIT 8");

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Discover Local Shops<br>& Their Products</h1>
            <p>Browse through our curated collection of shops and find the products you love.</p>
            <a href="<?php echo SITE_URL; ?>/public/shops.php" class="btn btn-primary btn-lg">
                <i class="fas fa-store"></i> Browse Shops
            </a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Featured Shops</h2>
            <a href="<?php echo SITE_URL; ?>/public/shops.php" class="btn btn-outline">View All Shops</a>
        </div>
        
        <?php if ($featuredShops->num_rows > 0): ?>
        <div class="shop-grid">
            <?php while ($shop = $featuredShops->fetch_assoc()): ?>
            <a href="<?php echo SITE_URL; ?>/public/shop.php?slug=<?php echo urlencode($shop['slug']); ?>" class="shop-card">
                <div class="shop-card-img">
                    <img src="<?php echo getImageUrl($shop['image'], 'shops'); ?>" 
                         alt="<?php echo htmlspecialchars($shop['name']); ?>">
                </div>
                <div class="shop-card-body">
                    <h3><?php echo htmlspecialchars($shop['name']); ?></h3>
                    <?php if ($shop['address']): ?>
                        <p class="shop-address"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($shop['address']); ?></p>
                    <?php endif; ?>
                    <span class="product-count"><i class="fas fa-box"></i> <?php echo $shop['product_count']; ?> Products</span>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
            <div class="empty-state-public">
                <i class="fas fa-store"></i>
                <p>No shops available yet. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2>Latest Products</h2>
        </div>
        
        <?php if ($latestProducts->num_rows > 0): ?>
        <div class="product-grid">
            <?php while ($product = $latestProducts->fetch_assoc()): ?>
            <div class="product-card">
                <div class="product-card-img">
                    <img src="<?php echo getImageUrl($product['image'], 'products'); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-card-body">
                    <span class="product-shop"><?php echo htmlspecialchars($product['shop_name']); ?></span>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
            <div class="empty-state-public">
                <i class="fas fa-box-open"></i>
                <p>No products available yet.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
