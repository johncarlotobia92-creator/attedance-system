<?php
session_start();
require_once 'config.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | Attendance</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-body">

<div class="login-wrap">

    <!-- BRAND -->
    <div class="login-brand">
        <div class="brand-mark">A</div>
        <span><b>ATTENDANCE</b></span>
    </div>

    <!-- LOGIN CARD -->
    <div class="login-card">

        <span class="eyebrow">ADMIN PORTAL</span>

        <h1>Welcome back</h1>

        <p class="muted">
            Sign in to manage student attendance.
        </p>

        <?php if ($error): ?>
            <div class="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">

            <label>Username</label>

            <input
                type="text"
                name="username"
                required
                autocomplete="off"
                placeholder="Enter username"
                value=""
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Enter password"
                value=""
            >

            <button class="btn btn-primary full" type="submit">
                Sign in <span>→</span>
            </button>

        </form>

        <p class="login-foot">
            Attendance Management System
        </p>

    </div>

    <!-- FOOTER -->
    <p class="copyright">
        © <?= date('Y') ?> Attendance • Simple attendance, organized records.
    </p>

</div>

</body>
</html>