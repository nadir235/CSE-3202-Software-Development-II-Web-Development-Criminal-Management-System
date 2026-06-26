<?php
// Expects $page_title to be set by the including file
if (!isset($page_title)) { $page_title = "Criminal Management System"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($page_title); ?> | CMS</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<header class="navbar">
    <div class="navbar-left">
        <div class="logo-badge">
            <svg viewBox="0 0 64 64" class="logo-icon" xmlns="http://www.w3.org/2000/svg">
                <path d="M32 4 L56 14 V28 C56 44 46 54 32 60 C18 54 8 44 8 28 V14 Z" fill="#0a1a3c" stroke="#c9a227" stroke-width="2"/>
                <path d="M32 4 L56 14 V28 C56 44 46 54 32 60 C18 54 8 44 8 28 V14 Z" fill="none" stroke="#c9a227" stroke-width="2"/>
                <circle cx="32" cy="26" r="9" fill="none" stroke="#c9a227" stroke-width="2.2"/>
                <line x1="32" y1="35" x2="32" y2="48" stroke="#c9a227" stroke-width="2.2"/>
                <line x1="24" y1="48" x2="40" y2="48" stroke="#c9a227" stroke-width="2.2"/>
                <line x1="24" y1="22" x2="40" y2="22" stroke="#c9a227" stroke-width="1.6"/>
            </svg>
        </div>
        <div class="brand-text">
            <span class="brand-name">LexGuard</span>
            <span class="brand-sub">Criminal Management System</span>
        </div>
    </div>

    <nav class="navbar-links">
        <a href="dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='dashboard.php')?'active':''; ?>">Dashboard</a>
        <a href="criminals.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='criminals.php' || basename($_SERVER['PHP_SELF'])=='view_criminal.php')?'active':''; ?>">Criminal Records</a>
        <a href="add_criminal.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='add_criminal.php')?'active':''; ?>">Add Record</a>
        <?php if (is_admin()): ?>
        <a href="manage_users.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='manage_users.php')?'active':''; ?>">Manage Officers</a>
        <?php endif; ?>
        <a href="profile.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='profile.php')?'active':''; ?>">My Profile</a>
    </nav>

    <div class="navbar-right">
        <span class="user-chip">
            <span class="role-dot role-<?php echo e($_SESSION['role']); ?>"></span>
            <?php echo e($_SESSION['full_name']); ?>
            <small>(<?php echo e(ucfirst($_SESSION['role'])); ?>)</small>
        </span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</header>
<?php endif; ?>
