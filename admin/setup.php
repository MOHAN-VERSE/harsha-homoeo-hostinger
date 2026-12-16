<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$message = '';

$stmt = $pdo->query("SELECT COUNT(*) FROM gallery_admins");
$adminCount = (int) $stmt->fetchColumn();

if ($adminCount > 0) {
    exit("Admin account already exists. Setup is disabled.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($username === '' || strlen($username) < 4) {
        $message = "Username must contain at least 4 characters.";

    } elseif (strlen($password) < 12) {
        $message = "Password must contain at least 12 characters.";

    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";

    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO gallery_admins (username, password_hash)
             VALUES (?, ?)"
        );

        $stmt->execute([$username, $hash]);

        exit("Owner account created successfully. Delete setup.php immediately.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Owner Account Setup</title>
</head>
<body>

<h2>Harsha Homoeo Clinic - Owner Setup</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username" required minlength="4"><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required minlength="12"><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit">Create Owner Account</button>

</form>

</body>
</html>