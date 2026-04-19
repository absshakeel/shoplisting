<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'All Shops';
$search = sanitize($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$where = "WHERE s.status = 1";
if ($search) {
    $searchEsc = $conn->real_escape_string($search);
    $where .= " AND (s.name LIKE '%$searchEsc%' OR s.address LIKE '%$searchEsc%')";
}

$total = $conn->query("SELECT COUNT(*) as c FROM shops s $where")->fetch_assoc()['c'];
$totalPages = ceil($total / $perPage);

$shops = $conn->query("SELECT s.*, (SELECT COUNT(*) FROM products WHERE shop_id = s.id AND status = 1) as product_count FROM shops s $where ORDER BY s.created_at DESC LIMIT $perPage OFFSET $offset");

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>All Shops</h1>
        <p>Browse through our collection of shops</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="GET" class="public-search">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search shops by name or location..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <?php if ($search): ?>
                    <a href="shops.php" class="search-clear"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($search): ?>
            <p class="search-results-info">Found <strong><?php echo $total; ?></strong> shop(s) for "<?php echo htmlspecialchars($search); ?>"</p>
        <?php endif; ?>

        <?php if ($shops->num_rows > 0): ?>
        <div class="shop-grid">
            <?php while ($shop = $shops->fetch_assoc()): ?>
            <a href="shop.php?slug=<?php echo urlencode($shop['slug']); ?>" class="shop-card">
                <div class="shop-card-img">
                    <img src="<?php echo getImageUrl($shop['image'], 'shops'); ?>" 
                         alt="<?php echo htmlspecialchars($shop['name']); ?>">
                </div>
                <div class="shop-card-body">
                    <h3><?php echo htmlspecialchars($shop['name']); ?></h3>
                    <?php if ($shop['address']): ?>
                        <p class="shop-address"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($shop['address']); ?></p>
                    <?php endif; ?>
                    <?php if ($shop['phone']): ?>
                        <p class="shop-phone"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($shop['phone']); ?></p>
                    <?php endif; ?>
                    <span class="product-count"><i class="fas fa-box"></i> <?php echo $shop['product_count']; ?> Products</span>
                </div>
            </a>
            <?php endwhile; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination centered">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="btn btn-outline">&laquo; Previous</a>
            <?php endif; ?>
            
            <span class="pagination-info">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="btn btn-outline">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
            <div class="empty-state-public">
                <i class="fas fa-store-slash"></i>
                <h3>No shops found</h3>
                <p>Try a different search term or check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
