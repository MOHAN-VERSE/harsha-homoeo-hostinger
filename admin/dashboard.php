
<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch all gallery images
$stmt = $pdo->query(
    "SELECT id, image_path, title, category, is_published, created_at
     FROM gallery_images
     ORDER BY created_at DESC"
);

$images = $stmt->fetchAll();

// Calculate statistics
$totalImages = count($images);
$publishedImages = count(array_filter($images, function ($image) {
    return (int)$image['is_published'] === 1;
}));
$draftImages = $totalImages - $publishedImages;

// Safe HTML output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Harsha Homoeo Clinic | Gallery Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f7f3;
            margin: 0;
            padding: 25px;
            color: #263b30;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .header, .card, .stat-box {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .header {
            padding: 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
            color: #28734c;
        }

        .header p {
            margin-bottom: 0;
            color: #777;
        }

        .logout {
            background: #b83b3b;
            color: white;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
        }

        .stats {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-box {
            flex: 1;
            padding: 20px;
        }

        .stat-box p {
            margin-top: 0;
        }

        .stat-box h2 {
            color: #28734c;
            margin-bottom: 0;
        }

        .card {
            padding: 25px;
            margin-bottom: 25px;
        }

        .card h3 {
            margin-top: 0;
            color: #28734c;
        }

        label {
            display: block;
            font-weight: 600;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #d5ddd7;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            background: #28734c;
            color: white;
            border: none;
            padding: 13px 25px;
            margin-top: 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1e593a;
        }

        .success {
            background: #e5f5e9;
            color: #23713d;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #fde8e8;
            color: #a12626;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e5e5e5;
            text-align: left;
        }

        th {
            background: #f3f7f3;
            color: #28734c;
        }

        .preview {
            width: 90px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
        }

        .published {
            color: #238044;
            font-weight: bold;
        }

        .draft {
            color: #b7791f;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        @media(max-width: 700px) {
            body {
                padding: 10px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .stats {
                flex-direction: column;
            }

            .card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>Harsha Homoeo Clinic</h2>
            <p>Gallery Management Dashboard</p>
        </div>

        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="stats">

        <div class="stat-box">
            <p>Total Images</p>
            <h2><?php echo $totalImages; ?></h2>
        </div>

        <div class="stat-box">
            <p>Published Images</p>
            <h2><?php echo $publishedImages; ?></h2>
        </div>

        <div class="stat-box">
            <p>Draft Images</p>
            <h2><?php echo $draftImages; ?></h2>
        </div>

    </div>

    <div class="card">

        <h3>Upload New Gallery Image</h3>

        <?php if (isset($_GET['upload']) && $_GET['upload'] === 'success'): ?>
            <div class="success">
                Image uploaded successfully!
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['upload']) && $_GET['upload'] === 'error'): ?>
            <div class="error">
                Image upload failed. Please check the image and try again.
            </div>
        <?php endif; ?>

        <form action="upload.php"
              method="POST"
              enctype="multipart/form-data">

            <input type="hidden"
                   name="csrf_token"
                   value="<?php echo e($_SESSION['csrf_token']); ?>">

            <label>Image Title</label>

            <input type="text"
                   name="title"
                   maxlength="255"
                   placeholder="Enter image title"
                   required>

            <label>Category</label>

            <select name="category" required>
                <option value="">Select Category</option>
                <option value="Clinic Camp Photos">Clinic Camp Photos</option>
                <option value="Clinic Activity Photos">Clinic Activity Photos</option>
                <option value="Patient Journey Posters">Patient Journey Posters</option>
                <option value="Report Comparison Posters">Report Comparison Posters</option>
                <option value="General">General</option>
            </select>

            <label>Select Image (JPG, PNG or WebP - Maximum 5 MB)</label>

            <input type="file"
                   name="image"
                   accept=".jpg,.jpeg,.png,.webp"
                   required>

            <button type="submit">Upload Image</button>

        </form>

    </div>

    <div class="card">

        <h3>Uploaded Gallery Images</h3>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($images)): ?>

                        <?php foreach ($images as $image): ?>

                            <tr>
                                <td>
                                    <img
                                        class="preview"
                                        src="../<?php echo e($image['image_path']); ?>"
                                        alt="<?php echo e($image['title']); ?>"
                                        loading="lazy">
                                </td>

                                <td><?php echo e($image['title']); ?></td>

                                <td><?php echo e($image['category']); ?></td>

                                <td>
                                    <?php if ((int)$image['is_published'] === 1): ?>
                                        <span class="published">Published</span>
                                    <?php else: ?>
                                        <span class="draft">Draft</span>
                                    <?php endif; ?>
                                </td>

                                <td><?php echo e($image['created_at']); ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty">
                                No images uploaded yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>