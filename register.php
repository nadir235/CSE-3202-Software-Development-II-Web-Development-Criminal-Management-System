<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';

$errors = [];
$success = '';

// Pre-fill values to redisplay on error
$full_name = $badge_id = $email = $role = $station = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $badge_id  = trim($_POST['badge_id'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';
    $role      = $_POST['role'] ?? 'police';
    $station   = trim($_POST['station'] ?? '');

    if ($full_name === '') $errors[] = "Full name is required.";
    if ($badge_id === '') $errors[] = "Badge ID is required.";
    if ($email === '') $errors[] = "Email is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";
    if (!in_array($role, ['admin', 'police'])) $errors[] = "Invalid role selected.";

    if (empty($errors)) {
        // Check duplicate email/badge
        $stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ? OR badge_id = ?");
        mysqli_stmt_bind_param($stmt, "ss", $email, $badge_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "An account with this email or badge ID already exists.";
        }
        mysqli_stmt_close($stmt);
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, badge_id, email, password, role, station) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $full_name, $badge_id, $email, $hashed, $role, $station);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Account created successfully! You can now log in.";
            $full_name = $badge_id = $email = $station = '';
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | LexGuard CMS</title>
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
            <h2>Create an Account</h2>
            <p class="auth-helper">Register as an Administrator or Police Officer.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $err) echo e($err) . "<br>"; ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo e($success); ?> &nbsp;<a href="login.php" style="text-decoration:underline;">Go to Login</a></div>
            <?php endif; ?>

            <form method="POST" action="register.php" autocomplete="off">
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="full_name" value="<?php echo e($full_name); ?>" placeholder="e.g. Daniel Reyes" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Badge / Staff ID <span class="required">*</span></label>
                        <input type="text" name="badge_id" value="<?php echo e($badge_id); ?>" placeholder="e.g. PLC-1002" required>
                    </div>
                    <div class="form-group">
                        <label>Role <span class="required">*</span></label>
                        <select name="role" required>
                            <option value="police" <?php echo ($role==='police')?'selected':''; ?>>Police Officer</option>
                            <option value="admin" <?php echo ($role==='admin')?'selected':''; ?>>Administrator</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" value="<?php echo e($email); ?>" placeholder="name@policedept.gov" required>
                </div>

                <div class="form-group">
                    <label>Station / Department</label>
                    <input type="text" name="station" value="<?php echo e($station); ?>" placeholder="e.g. Central Precinct">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" name="password" placeholder="Min. 6 characters" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password <span class="required">*</span></label>
                        <input type="password" name="confirm_password" placeholder="Re-enter password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy btn-block">Create Account</button>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>
</body>
</html>
