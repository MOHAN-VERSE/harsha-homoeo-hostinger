\<?php  require_once \_\_DIR\_\_ . '/auth.php'; require_once \_\_DIR\_\_ . '/../config/database.php';  // Generate CSRF token if (empty($\_SESSION['csrf_token'])) {     $\_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }  // Fetch gallery images $stmt = $pdo->query(     "SELECT id, image_path, title, category, is_published, created_at      FROM gallery_images      ORDER BY created_at DESC" );  $images = $stmt->fetchAll();  ?>

\<!DOCTYPE html>

\<html lang="en">

\<head>
&#x20;   \<meta charset="UTF-8">
&#x20;   \<meta name="viewport" content="width=device-width, initial-scale=1">

```
<title>Harsha Homoeo Clinic - Gallery Admin</title>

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
        max-width: 1100px;
        margin: auto;
    }

    .header,
    .card {
        background: white;
        padding: 25px;
        margin-bottom: 22px;
        border-radius: 12px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    input,
    select {
        width: 100%;
        padding: 12px;
        margin: 8px 0 18px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    button {
        background: #28734c;
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 6px;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    .preview {
        width: 90px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
    }

    a {
        color: #28734c;
        text-decoration: none;
    }

    @media(max-width:700px) {
        body {
            padding: 10px;
        }

        .header {
            flex-direction: column;
            align-items: flex-start;
        }

        .table-wrapper {
            overflow-x: auto;
        }
    }
</style>
```

\</head>

\<body>

\<div class="container">

```
<div class="header">
    <h2>Harsha Homoeo Clinic</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="card">

    <h3>Upload New Gallery Image</h3>

    <?php if (isset($_GET['upload']) && $_GET['upload'] === 'success'): ?>
        <p style="color:green;">Image uploaded successfully!</p>
    <?php endif; ?>

    <form action="upload.php" method="POST" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
        >

        <label>Image Title</label>

        <input
            type="text"
            name="title"
            maxlength="255"
            placeholder="Enter image title"
            required
        >

        <label>Category</label>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Clinic Camp Photos">Clinic Camp Photos</option>
            <option value="Clinic Activity Photos">Clinic Activity Photos</option>
            <option value="Patient Journey Posters">Patient Journey Posters</option>
            <option value="Report Comparison Posters">Report Comparison Posters</option>
            <option value="General">General</option>
        </select>

        <label>Select Image (JPG, PNG or WebP, max 5 MB)</label>

        <input
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
            required
        >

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

            <?php foreach ($images as $image): ?>

                <tr>

                    <td>
                        <img
                            class="preview"
                            src="../<?php echo htmlspecialchars($image['image_path']); ?>"
                            alt=""
                        >
                    </td>

                    <td><?php echo htmlspecialchars($image['title']); ?></td>

                    <td><?php echo htmlspecialchars($image['category']); ?></td>

                    <td>
                        <?php echo $image['is_published'] ? 'Published' : 'Draft'; ?>
                    </td>

                    <td><?php echo htmlspecialchars($image['created_at']); ?></td>

                </tr>

            <?php endforeach; ?>

            <?php if (empty($images)): ?>

                <tr>
                    <td colspan="5">No images uploaded yet.</td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
```

\</div>

\</body>
\</html>
