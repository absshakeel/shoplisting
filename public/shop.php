<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');

if (empty($slug)) {
    redirect(SITE_URL . '/public/shops.php');
}

$stmt = $conn->prepare("SELECT * FROM shops WHERE slug = ? AND status = 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$shop = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$shop) {
    $pageTitle = 'Shop Not Found';
    require_once __DIR__ . '/../includes/header.php';
    echo '<section class="section"><div class="container"><div class="empty-state-public">';
    echo '<i class="fas fa-store-slash"></i><h3>Shop not found</h3>';
    echo '<p>The shop you are looking for does not exist or is no longer available.</p>';
    echo '<a href="shops.php" class="btn btn-primary">Browse Shops</a>';
    echo '</div></div></section>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$pageTitle = $shop['name'];

$search = sanitize($_GET['search'] ?? '');
$sortBy = sanitize($_GET['sort'] ?? 'newest');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$where = "WHERE p.shop_id = {$shop['id']} AND p.status = 1";
if ($search) {
    $searchEsc = $conn->real_escape_string($search);
    $where .= " AND (p.name LIKE '%$searchEsc%' OR p.description LIKE '%$searchEsc%')";
}

$orderBy = match($sortBy) {
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'name' => 'p.name ASC',
    default => 'p.created_at DESC',
};

$total = $conn->query("SELECT COUNT(*) as c FROM products p $where")->fetch_assoc()['c'];
$totalPages = ceil($total / $perPage);

$products = $conn->query("SELECT p.* FROM products p $where ORDER BY $orderBy LIMIT $perPage OFFSET $offset");

require_once __DIR__ . '/../includes/header.php';
?>

<section class="shop-hero">
    <div class="shop-hero-bg" style="background-image: url('<?php echo getImageUrl($shop['image'], 'shops'); ?>')"></div>
    <div class="container">
        <div class="shop-hero-content">
            <h1><?php echo htmlspecialchars($shop['name']); ?></h1>
            <?php if ($shop['address']): ?>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($shop['address']); ?></p>
            <?php endif; ?>
            <div class="shop-hero-meta">
                <?php if ($shop['phone']): ?>
                    <span><i class="fas fa-phone"></i> <?php echo htmlspecialchars($shop['phone']); ?></span>
                <?php endif; ?>
                <?php if ($shop['email']): ?>
                    <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($shop['email']); ?></span>
                <?php endif; ?>
                <span><i class="fas fa-box"></i> <?php echo $total; ?> Products</span>
            </div>
        </div>
    </div>
</section>

<?php if ($shop['description']): ?>
<section class="shop-about">
    <div class="container">
        <h2>About This Shop</h2>
        <p><?php echo nl2br(htmlspecialchars($shop['description'])); ?></p>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="products-toolbar">
            <form method="GET" class="public-search compact">
                <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug); ?>">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search products..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </form>
            <div class="sort-controls">
                <label>Sort by:</label>
                <select id="sortSelect" onchange="applySort(this.value)">
                    <option value="newest" <?php echo $sortBy === 'newest' ? 'selected' : ''; ?>>Newest</option>
                    <option value="price_low" <?php echo $sortBy === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_high" <?php echo $sortBy === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="name" <?php echo $sortBy === 'name' ? 'selected' : ''; ?>>Name: A-Z</option>
                </select>
            </div>
        </div>

        <?php if ($products->num_rows > 0): ?>
        <div class="product-grid">
            <?php while ($product = $products->fetch_assoc()): ?>
            <div class="product-card" onclick="openModal(<?php echo htmlspecialchars(json_encode($product)); ?>, '<?php echo getImageUrl($product['image'], 'products'); ?>')">
                <div class="product-card-img">
                    <img src="<?php echo getImageUrl($product['image'], 'products'); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-card-body">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <?php if ($product['description']): ?>
                        <p class="product-desc"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?><?php echo strlen($product['description']) > 80 ? '...' : ''; ?></p>
                    <?php endif; ?>
                    <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination centered">
            <?php if ($page > 1): ?>
                <a href="?slug=<?php echo urlencode($slug); ?>&page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sortBy; ?>" class="btn btn-outline">&laquo; Previous</a>
            <?php endif; ?>
            <span class="pagination-info">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
            <?php if ($page < $totalPages): ?>
                <a href="?slug=<?php echo urlencode($slug); ?>&page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sortBy; ?>" class="btn btn-outline">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
            <div class="empty-state-public">
                <i class="fas fa-box-open"></i>
                <h3>No products found</h3>
                <p><?php echo $search ? 'Try a different search term.' : 'This shop has no products listed yet.'; ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="modal-overlay" id="productModal">
    <div class="modal">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        <div class="modal-body">
            <div class="modal-img">
                <img id="modalImage" src="" alt="">
            </div>
            <div class="modal-info">
                <h2 id="modalName"></h2>
                <p class="product-price" id="modalPrice"></p>
                <p id="modalDescription"></p>
            </div>
        </div>
    </div>
</div>

<script>
function applySort(value) {
    const url = new URL(window.location);
    url.searchParams.set('sort', value);
    window.location = url;
}

function openModal(product, imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('modalName').textContent = product.name;
    document.getElementById('modalPrice').textContent = '$' + parseFloat(product.price).toFixed(2);
    document.getElementById('modalDescription').textContent = product.description || 'No description available.';
    document.getElementById('productModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('productModal').classList.remove('active');
    document.body.style.overflow = '';
}

document.getElementById('productModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
