<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

try {
    $sql = "SELECT id, image_path, title, category, created_at
            FROM gallery_images
            WHERE is_published = 1
            ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $images = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'images' => $images
    ]);

} catch (PDOException $e) {
    error_log("Gallery API error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load gallery images.'
    ]);
}
?>