<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$pageTitle = 'Dashboard';

$shopCount = $conn->query("SELECT COUNT(*) as c FROM shops")->fetch_assoc()['c'];
$productCount = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$activeShops = $conn->query("SELECT COUNT(*) as c FROM shops WHERE status = 1")->fetch_assoc()['c'];
$activeProducts = $conn->query("SELECT COUNT(*) as c FROM products WHERE status = 1")->fetch_assoc()['c'];

$recentShops = $conn->query("SELECT * FROM shops ORDER BY created_at DESC LIMIT 5");
$recentProducts = $conn->query("SELECT p.*, s.name as shop_name FROM products p JOIN shops s ON p.shop_id = s.id ORDER BY p.created_at DESC LIMIT 5");

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
</div>

<div class="stats-grid">
    <div class="stat-card stat-blue">
        <div class="stat-icon"><i class="fas fa-store"></i></div>
        <div class="stat-info">
            <h3><?php echo $shopCount; ?></h3>
            <p>Total Shops</p>
        </div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h3><?php echo $activeShops; ?></h3>
            <p>Active Shops</p>
        </div>
    </div>
    <div class="stat-card stat-purple">
        <div class="stat-icon"><i class="fas fa-box"></i></div>
        <div class="stat-info">
            <h3><?php echo $productCount; ?></h3>
            <p>Total Products</p>
        </div>
    </div>
    <div class="stat-card stat-orange">
        <div class="stat-icon"><i class="fas fa-tags"></i></div>
        <div class="stat-info">
            <h3><?php echo $activeProducts; ?></h3>
            <p>Active Products</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-store"></i> Recent Shops</h2>
            <a href="shops.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="card-body">
            <?php if ($recentShops->num_rows > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($shop = $recentShops->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($shop['name']); ?></td>
                            <td>
                                <span class="badge <?php echo $shop['status'] ? 'badge-success' : 'badge-danger'; ?>">
                                    <?php echo $shop['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($shop['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No shops yet. <a href="shop_form.php">Create one</a></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-box"></i> Recent Products</h2>
            <a href="products.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="card-body">
            <?php if ($recentProducts->num_rows > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Shop</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($product = $recentProducts->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['shop_name']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No products yet. <a href="product_form.php">Add one</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
