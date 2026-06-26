<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Please enter both email and password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT user_id, full_name, email, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | LexGuard CMS</title>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-banner">
            <svg viewBox="0 0 64 64" class="logo-icon" xmlns="http://www.w3.org/2000/svg">
                <path d="M32 4 L56 14 V28 C56 44 46 54 32 60 C18 54 8 44 8 28 V14 Z" fill="none" stroke="#c9a227" stroke-width="2"/>
                <circle cx="32" cy="26" r="9" fill="none" stroke="#c9a227" stroke-width="2.2"/>
                <line x1="32" y1="35" x2="32" y2="48" stroke="#c9a227" stroke-width="2.2"/>
                <line x1="24" y1="48" x2="40" y2="48" stroke="#c9a227" stroke-width="2.2"/>
                <line x1="24" y1="22" x2="40" y2="22" stroke="#c9a227" stroke-width="1.6"/>
            </svg>
            <h1>LexGuard</h1>
            <p>Criminal Management System</p>
        </div>
        <div class="auth-body">
            <h2>Welcome Back</h2>
            <p class="auth-helper">Login to access the criminal records portal.</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo e($error); ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success">Account created. Please login.</div>
            <?php endif; ?>

            <form method="POST" action="login.php" autocomplete="off">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo e($email); ?>" placeholder="e.g. admin@999" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-navy btn-block">Login</button>
            </form>

            <p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p>

            <div class="alert alert-warning" style="margin-top:18px;">
                <strong>First time setup?</strong> Run <code>setup_admin.php</code> once
                (see README) to safely create the default admin login
                <strong>admin@999</strong>, or just use Register above to create
                your own account.
            </div>
        </div>
    </div>
</div>
</body>
</html>
