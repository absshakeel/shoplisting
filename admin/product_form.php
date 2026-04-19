<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$product = null;
$errors = [];

if ($isEdit) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$product) {
        setFlash('danger', 'Product not found.');
        redirect(SITE_URL . '/admin/products.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $shop_id = (int)($_POST['shop_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;

    if (empty($name)) $errors[] = 'Product name is required.';
    if ($shop_id <= 0) $errors[] = 'Please select a shop.';
    if ($price < 0) $errors[] = 'Price cannot be negative.';

    $image = $isEdit ? $product['image'] : null;
    if (isset($_FILES['image'])) {
        $fileErr = $_FILES['image']['error'];
        if ($fileErr === UPLOAD_ERR_OK) {
            $upload = uploadImage($_FILES['image'], 'products');
            if ($upload['success']) {
                if ($isEdit && $product['image']) {
                    deleteImage($product['image'], 'products');
                }
                $image = $upload['filename'];
            } else {
                $errors[] = $upload['message'];
            }
        } elseif ($fileErr !== UPLOAD_ERR_NO_FILE) {
            $errors[] = uploadFieldErrorMessage($fileErr);
        }
    }

    if (empty($errors)) {
        if ($isEdit) {
            $stmt = $conn->prepare("UPDATE products SET shop_id=?, name=?, description=?, price=?, image=?, status=? WHERE id=?");
            $stmt->bind_param("issdsii", $shop_id, $name, $description, $price, $image, $status, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO products (shop_id, name, description, price, image, status) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("issdsi", $shop_id, $name, $description, $price, $image, $status);
        }

        if ($stmt->execute()) {
            setFlash('success', $isEdit ? 'Product updated successfully.' : 'Product created successfully.');
            redirect(SITE_URL . '/admin/products.php');
        } else {
            $errors[] = 'Database error: ' . $stmt->error;
        }
        $stmt->close();
    }

    $product = [
        'shop_id' => $shop_id, 'name' => $name, 'description' => $description,
        'price' => $price, 'status' => $status, 'image' => $image
    ];
}

$shops = $conn->query("SELECT id, name FROM shops WHERE status = 1 ORDER BY name");
$pageTitle = $isEdit ? 'Edit Product' : 'Add Product';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus'; ?>"></i> <?php echo $pageTitle; ?></h1>
    <a href="products.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?php echo $err; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="form">
            <div class="form-row">
                <div class="form-group col-2">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required
                           value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
                </div>
                <div class="form-group col-2">
                    <label for="shop_id">Shop *</label>
                    <select id="shop_id" name="shop_id" class="form-control" required>
                        <option value="">Select a shop</option>
                        <?php while ($shop = $shops->fetch_assoc()): ?>
                            <option value="<?php echo $shop['id']; ?>" 
                                <?php echo ($product['shop_id'] ?? '') == $shop['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($shop['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" min="0"
                       value="<?php echo htmlspecialchars($product['price'] ?? '0.00'); ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" class="form-control-file" accept="image/*">
                <?php if ($isEdit && $product['image']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImageUrl($product['image'], 'products'); ?>" alt="Current image">
                        <span>Current image</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="status" <?php echo ($product['status'] ?? 1) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
                    Active
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?php echo $isEdit ? 'Update Product' : 'Create Product'; ?>
                </button>
                <a href="products.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
