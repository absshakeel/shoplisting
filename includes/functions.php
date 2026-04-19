<?php

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function uploadFieldErrorMessage($errorCode) {
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'The uploaded file exceeds the server size limit.';
        case UPLOAD_ERR_PARTIAL:
            return 'The file was only partially uploaded.';
        case UPLOAD_ERR_NO_TMP_DIR:
            return 'Server is missing a temporary folder for uploads.';
        case UPLOAD_ERR_CANT_WRITE:
            return 'Could not write file to disk.';
        case UPLOAD_ERR_EXTENSION:
            return 'A PHP extension stopped the file upload.';
        default:
            return 'File upload failed (error code ' . (int)$errorCode . ').';
    }
}

function uploadImageDetectMime($file) {
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return '';
    }
    if (function_exists('finfo_open')) {
        $f = finfo_open(FILEINFO_MIME_TYPE);
        if ($f) {
            $mime = finfo_file($f, $file['tmp_name']);
            finfo_close($f);
            if (is_string($mime) && $mime !== '') {
                return $mime;
            }
        }
    }
    return $file['type'] ?? '';
}

function uploadImage($file, $folder) {
    $mimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    $mime = uploadImageDetectMime($file);
    if (!isset($mimeToExt[$mime])) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File too large. Max 5MB.'];
    }

    $uploadDir = UPLOAD_PATH . $folder . '/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
        return ['success' => false, 'message' => 'Could not create upload directory.'];
    }
    if (!is_writable($uploadDir)) {
        return ['success' => false, 'message' => 'Upload directory is not writable by the web server. Fix permissions on assets/images/uploads/ (e.g. chmod so the Apache user can write).'];
    }

    $ext = $mimeToExt[$mime];
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }

    return ['success' => false, 'message' => 'Could not save the file. Check folder permissions for assets/images/uploads/.'];
}

function deleteImage($filename, $folder) {
    $path = UPLOAD_PATH . $folder . '/' . $filename;
    if ($filename && file_exists($path)) {
        unlink($path);
    }
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

function getImageUrl($filename, $folder) {
    if ($filename && file_exists(UPLOAD_PATH . $folder . '/' . $filename)) {
        return SITE_URL . '/assets/images/uploads/' . $folder . '/' . $filename;
    }
    return SITE_URL . '/assets/images/placeholder.svg';
}
