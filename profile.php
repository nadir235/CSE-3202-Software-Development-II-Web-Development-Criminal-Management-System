<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

$page_title = "My Profile";
$errors = [];
$success = '';
$user_id = current_user_id();

// Fetch current user data
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_name') {
        $new_name = trim($_POST['full_name'] ?? '');
        $new_station = trim($_POST['station'] ?? '');

        if ($new_name === '') {
            $errors[] = "Name cannot be empty.";
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, station = ? WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $new_name, $new_station, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['full_name'] = $new_name;
                $user['full_name'] = $new_name;
                $user['station'] = $new_station;
                $success = "Profile updated successfully.";
            } else {
                $errors[] = "Failed to update profile.";
            }
            mysqli_stmt_close($stmt);
        }
    }

    if ($action === 'change_password') {
        $current_pw = $_POST['current_password'] ?? '';
        $new_pw = $_POST['new_password'] ?? '';
        $confirm_pw = $_POST['confirm_password'] ?? '';

        if (!password_verify($current_pw, $user['password'])) {
            $errors[] = "Current password is incorrect.";
        } elseif (strlen($new_pw) < 6) {
            $errors[] = "New password must be at least 6 characters.";
        } elseif ($new_pw !== $confirm_pw) {
            $errors[] = "New passwords do not match.";
        } else {
            $hashed = password_hash($new_pw, PASSWORD_BCRYPT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "si", $hashed, $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $success = "Password changed successfully.";
        }
    }
}

include 'includes/header.php';
?>
<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>My Profile</h1>
            <p class="subtitle">View and update your account information.</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><?php foreach ($errors as $err) echo e($err) . "<br>"; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo e($success); ?></div>
    <?php endif; ?>

    <div class="panel">
        <h3>Account Information</h3>
        <div class="info-row"><div class="info-label">Badge / Staff ID</div><div class="info-value"><?php echo e($user['badge_id']); ?></div></div>
        <div class="info-row"><div class="info-label">Email</div><div class="info-value"><?php echo e($user['email']); ?></div></div>
        <div class="info-row"><div class="info-label">Role</div><div class="info-value"><?php echo e(ucfirst($user['role'])); ?></div></div>
        <div class="info-row"><div class="info-label">Account Created</div><div class="info-value"><?php echo date('d M Y', strtotime($user['created_at'])); ?></div></div>
    </div>

    <form method="POST" action="profile.php" class="panel">
        <input type="hidden" name="action" value="update_name">
        <h3>Update Name &amp; Station</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" value="<?php echo e($user['full_name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Station / Department</label>
                <input type="text" name="station" value="<?php echo e($user['station']); ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-navy">Save Changes</button>
    </form>

    <form method="POST" action="profile.php" class="panel">
        <input type="hidden" name="action" value="change_password">
        <h3>Change Password</h3>
        <div class="form-group">
            <label>Current Password <span class="required">*</span></label>
            <input type="password" name="current_password" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>New Password <span class="required">*</span></label>
                <input type="password" name="new_password" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password <span class="required">*</span></label>
                <input type="password" name="confirm_password" required>
            </div>
        </div>
        <button type="submit" class="btn btn-navy">Update Password</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
