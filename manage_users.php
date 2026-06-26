<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_admin();

$page_title = "Manage Officers";

// Handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    if ($del_id !== current_user_id()) { // safety: prevent self-delete
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $del_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: manage_users.php?deleted=1");
        exit();
    } else {
        header("Location: manage_users.php?error=self_delete");
        exit();
    }
}

// Handle role change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $target_id = (int)$_POST['user_id'];
    $new_role = $_POST['role'];
    if (in_array($new_role, ['admin','police'])) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET role = ? WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "si", $new_role, $target_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: manage_users.php?updated=1");
        exit();
    }
}

$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY role DESC, created_at DESC");

include 'includes/header.php';
?>
<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>Manage Officers &amp; Admins</h1>
            <p class="subtitle">Admin-only: view and manage all user accounts in the system.</p>
        </div>
        <a href="register.php" class="btn btn-gold" target="_blank">+ Create New Account</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">User account deleted.</div>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">User role updated.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error']==='self_delete'): ?>
        <div class="alert alert-error">You cannot delete your own account while logged in.</div>
    <?php endif; ?>

    <div class="panel" style="padding:0;">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Badge ID</th>
                        <th>Email</th>
                        <th>Station</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($u = mysqli_fetch_assoc($users_result)): ?>
                    <tr>
                        <td>#<?php echo $u['user_id']; ?></td>
                        <td><strong><?php echo e($u['full_name']); ?></strong></td>
                        <td><?php echo e($u['badge_id']); ?></td>
                        <td><?php echo e($u['email']); ?></td>
                        <td><?php echo e($u['station'] ?: '—'); ?></td>
                        <td>
                            <span class="badge <?php echo $u['role']==='admin' ? 'badge-undertrial' : 'badge-bailed'; ?>">
                                <?php echo e(ucfirst($u['role'])); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <div class="action-icons">
                                <form method="POST" action="manage_users.php" style="display:inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">
                                    <input type="hidden" name="change_role" value="1">
                                    <input type="hidden" name="role" value="<?php echo $u['role']==='admin' ? 'police' : 'admin'; ?>">
                                    <button type="submit" class="edit" onclick="return confirm('Change this user role to <?php echo $u['role']==='admin' ? 'Police' : 'Admin'; ?>?');">
                                        Make <?php echo $u['role']==='admin' ? 'Police' : 'Admin'; ?>
                                    </button>
                                </form>
                                <?php if ($u['user_id'] !== current_user_id()): ?>
                                <a href="manage_users.php?delete=<?php echo $u['user_id']; ?>" class="delete" onclick="return confirm('Delete this account permanently?');">Delete</a>
                                <?php else: ?>
                                <span class="badge" style="background:var(--gray-100); color:var(--gray-500);">You</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
