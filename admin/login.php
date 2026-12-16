<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT id, username, password_hash
         FROM gallery_admins
         WHERE username = ?
         LIMIT 1"
    );

    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header('Location: dashboard.php');
        exit;

    } else {
        $error = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Harsha Homoeo Clinic - Owner Login</title>
</head>
<body>

<h2>Harsha Homoeo Clinic</h2>
<h3>Gallery Admin Login</h3>

<p><?php echo htmlspecialchars($error); ?></p>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username" required autocomplete="username"><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required autocomplete="current-password"><br><br>

    <button type="submit">Login</button>

</form>

</body>
</html>