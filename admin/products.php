<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $product = $conn->query("SELECT image FROM products WHERE id = $id")->fetch_assoc();
    if ($product) {
        deleteImage($product['image'], 'products');
        $conn->query("DELETE FROM products WHERE id = $id");
        setFlash('success', 'Product deleted successfully.');
    }
    redirect(SITE_URL . '/admin/products.php');
}

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE products SET status = NOT status WHERE id = $id");
    setFlash('success', 'Product status updated.');
    redirect(SITE_URL . '/admin/products.php');
}

$pageTitle = 'Manage Products';
$search = sanitize($_GET['search'] ?? '');
$shopFilter = (int)($_GET['shop'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = [];
if ($search) {
    $searchEsc = $conn->real_escape_string($search);
    $where[] = "(p.name LIKE '%$searchEsc%' OR p.description LIKE '%$searchEsc%')";
}
if ($shopFilter) {
    $where[] = "p.shop_id = $shopFilter";
}
$whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = $conn->query("SELECT COUNT(*) as c FROM products p $whereStr")->fetch_assoc()['c'];
$totalPages = ceil($total / $perPage);

$products = $conn->query("SELECT p.*, s.name as shop_name FROM products p JOIN shops s ON p.shop_id = s.id $whereStr ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset");
$allShops = $conn->query("SELECT id, name FROM shops ORDER BY name");

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-box"></i> Products</h1>
    <a href="product_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="search-bar">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="shop" class="form-control">
                <option value="0">All Shops</option>
                <?php while ($s = $allShops->fetch_assoc()): ?>
                    <option value="<?php echo $s['id']; ?>" <?php echo $shopFilter == $s['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            <?php if ($search || $shopFilter): ?>
                <a href="products.php" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>

        <?php if ($products->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Shop</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = $products->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="<?php echo getImageUrl($product['image'], 'products'); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" class="table-img">
                        </td>
                        <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($product['shop_name']); ?></td>
                        <td class="price">$<?php echo number_format($product['price'], 2); ?></td>
                        <td>
                            <span class="badge <?php echo $product['status'] ? 'badge-success' : 'badge-danger'; ?>">
                                <?php echo $product['status'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="product_form.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?toggle=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning" title="Toggle Status">
                                <i class="fas fa-power-off"></i>
                            </a>
                            <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirm('Delete this product?')" title="Delete">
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
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&shop=<?php echo $shopFilter; ?>" class="btn btn-sm btn-outline">&laquo; Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&shop=<?php echo $shopFilter; ?>" 
                   class="btn btn-sm <?php echo $i === $page ? 'btn-primary' : 'btn-outline'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&shop=<?php echo $shopFilter; ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>No products found</h3>
                <p>Start by adding products to your shops.</p>
                <a href="product_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
