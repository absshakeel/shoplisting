<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$shop = null;
$errors = [];

if ($isEdit) {
    $stmt = $conn->prepare("SELECT * FROM shops WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $shop = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$shop) {
        setFlash('danger', 'Shop not found.');
        redirect(SITE_URL . '/admin/shops.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;

    if (empty($name)) $errors[] = 'Shop name is required.';

    $slug = generateSlug($name);
    $slugCheck = $conn->prepare("SELECT id FROM shops WHERE slug = ? AND id != ?");
    $slugCheck->bind_param("si", $slug, $id);
    $slugCheck->execute();
    if ($slugCheck->get_result()->num_rows > 0) {
        $slug .= '-' . time();
    }
    $slugCheck->close();

    $image = $isEdit ? $shop['image'] : null;
    if (isset($_FILES['image'])) {
        $fileErr = $_FILES['image']['error'];
        if ($fileErr === UPLOAD_ERR_OK) {
            $upload = uploadImage($_FILES['image'], 'shops');
            if ($upload['success']) {
                if ($isEdit && $shop['image']) {
                    deleteImage($shop['image'], 'shops');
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
            $stmt = $conn->prepare("UPDATE shops SET name=?, slug=?, description=?, address=?, phone=?, email=?, image=?, status=? WHERE id=?");
            $stmt->bind_param("sssssssii", $name, $slug, $description, $address, $phone, $email, $image, $status, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO shops (name, slug, description, address, phone, email, image, status) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssssi", $name, $slug, $description, $address, $phone, $email, $image, $status);
        }

        if ($stmt->execute()) {
            setFlash('success', $isEdit ? 'Shop updated successfully.' : 'Shop created successfully.');
            redirect(SITE_URL . '/admin/shops.php');
        } else {
            $errors[] = 'Database error: ' . $stmt->error;
        }
        $stmt->close();
    }

    $shop = [
        'name' => $name, 'description' => $description, 'address' => $address,
        'phone' => $phone, 'email' => $email, 'status' => $status, 'image' => $image
    ];
}

$pageTitle = $isEdit ? 'Edit Shop' : 'Add Shop';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus'; ?>"></i> <?php echo $pageTitle; ?></h1>
    <a href="shops.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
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
                    <label for="name">Shop Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required
                           value="<?php echo htmlspecialchars($shop['name'] ?? ''); ?>">
                </div>
                <div class="form-group col-2">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($shop['email'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-2">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" class="form-control"
                           value="<?php echo htmlspecialchars($shop['address'] ?? ''); ?>">
                </div>
                <div class="form-group col-2">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control"
                           value="<?php echo htmlspecialchars($shop['phone'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4"><?php echo htmlspecialchars($shop['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="image">Shop Image</label>
                <input type="file" id="image" name="image" class="form-control-file" accept="image/*">
                <?php if ($isEdit && $shop['image']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImageUrl($shop['image'], 'shops'); ?>" alt="Current image">
                        <span>Current image</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="status" <?php echo ($shop['status'] ?? 1) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
                    Active
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?php echo $isEdit ? 'Update Shop' : 'Create Shop'; ?>
                </button>
                <a href="shops.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
