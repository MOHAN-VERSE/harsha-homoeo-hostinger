<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

// Verify CSRF token
if (
    empty($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    http_response_code(403);
    exit('Invalid request.');
}

$title = trim($_POST['title'] ?? '');
$category = $_POST['category'] ?? '';

$allowedCategories = [
    'Clinic Camp Photos',
    'Clinic Activity Photos',
    'Patient Journey Posters',
    'Report Comparison Posters',
    'General'
];

if ($title === '' || strlen($title) > 255) {
    exit('Please enter a valid image title.');
}

if (!in_array($category, $allowedCategories, true)) {
    exit('Invalid category.');
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    exit('Please select an image to upload.');
}

$file = $_FILES['image'];

if ($file['size'] > 5 * 1024 * 1024) {
    exit('Image size must not exceed 5 MB.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!isset($allowedTypes[$mime]) || !getimagesize($file['tmp_name'])) {
    exit('Only valid JPG, PNG and WebP images are allowed.');
}

$uploadDirectory = __DIR__ . '/../images/gallery/';

if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

$filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

$destination = $uploadDirectory . $filename;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    exit('Unable to save the uploaded image.');
}

$imagePath = 'images/gallery/' . $filename;

try {
    $stmt = $pdo->prepare(
        "INSERT INTO gallery_images
        (image_path, title, category, is_published)
        VALUES (?, ?, ?, 1)"
    );

    $stmt->execute([$imagePath, $title, $category]);

    header('Location: dashboard.php?upload=success');
    exit;

} catch (PDOException $e) {

    if (file_exists($destination)) {
        unlink($destination);
    }

    error_log('Gallery upload error: ' . $e->getMessage());

    http_response_code(500);
    exit('Unable to save image information.');
}
?>