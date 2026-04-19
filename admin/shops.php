<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $shop = $conn->query("SELECT image FROM shops WHERE id = $id")->fetch_assoc();
    if ($shop) {
        deleteImage($shop['image'], 'shops');
        $conn->query("DELETE FROM shops WHERE id = $id");
        setFlash('success', 'Shop deleted successfully.');
    }
    redirect(SITE_URL . '/admin/shops.php');
}

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE shops SET status = NOT status WHERE id = $id");
    setFlash('success', 'Shop status updated.');
    redirect(SITE_URL . '/admin/shops.php');
}

$pageTitle = 'Manage Shops';
$search = sanitize($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = '';
if ($search) {
    $searchEsc = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$searchEsc%' OR address LIKE '%$searchEsc%'";
}

$totalResult = $conn->query("SELECT COUNT(*) as c FROM shops $where");
$total = $totalResult->fetch_assoc()['c'];
$totalPages = ceil($total / $perPage);

$shops = $conn->query("SELECT s.*, (SELECT COUNT(*) FROM products WHERE shop_id = s.id) as product_count FROM shops s $where ORDER BY s.created_at DESC LIMIT $perPage OFFSET $offset");

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-store"></i> Shops</h1>
    <a href="shop_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Shop</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="search-bar">
            <input type="text" name="search" class="form-control" placeholder="Search shops..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            <?php if ($search): ?>
                <a href="shops.php" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>

        <?php if ($shops->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($shop = $shops->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="<?php echo getImageUrl($shop['image'], 'shops'); ?>" 
                                 alt="<?php echo htmlspecialchars($shop['name']); ?>" class="table-img">
                        </td>
                        <td><strong><?php echo htmlspecialchars($shop['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($shop['address'] ?? '—'); ?></td>
                        <td><span class="badge badge-info"><?php echo $shop['product_count']; ?></span></td>
                        <td>
                            <span class="badge <?php echo $shop['status'] ? 'badge-success' : 'badge-danger'; ?>">
                                <?php echo $shop['status'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="shop_form.php?id=<?php echo $shop['id']; ?>" class="btn btn-sm btn-outline" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?toggle=<?php echo $shop['id']; ?>" class="btn btn-sm btn-warning" title="Toggle Status">
                                <i class="fas fa-power-off"></i>
                            </a>
                            <a href="?delete=<?php echo $shop['id']; ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Delete this shop and all its products?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="btn btn-sm btn-outline">&laquo; Prev</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                   class="btn btn-sm <?php echo $i === $page ? 'btn-primary' : 'btn-outline'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-store"></i>
                <h3>No shops found</h3>
                <p>Get started by creating your first shop.</p>
                <a href="shop_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Shop</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
