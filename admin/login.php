<?php
require '../config.php';
require '../includes/helpers.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $usernameEsc = mysqli_real_escape_string($conn, $username);
    $result = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$usernameEsc' LIMIT 1");
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Galat username ya password.';
    }
}
?>
<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Tadka Express</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="login-shell">
    <div class="form-card">
        <span class="brand">Tadka Express — Admin</span>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo h($error); ?></div>
        <?php endif; ?>
        <?php if (!empty($_GET['setup'])): ?>
            <div class="alert alert-success">Admin account ready hai! Ab login karein.</div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="checkout-btn" style="border:none; width:100%;">Login</button>
        </form>
    </div>
</div>
</body>
</html>
