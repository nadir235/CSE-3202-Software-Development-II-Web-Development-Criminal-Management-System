<?php
/**
 * ONE-TIME SETUP SCRIPT
 * Run this once in your browser (http://localhost/criminal_management/setup_admin.php)
 * to safely create the default Admin and Police accounts with properly
 * hashed passwords. After running it successfully, you may delete this file.
 *
 * Default accounts created:
 *   Admin   -> email: admin@999      | password: Admin@999
 *   Police  -> email: d.reyes@police.gov | password: Police@999
 */
require_once 'includes/db_connect.php';

$messages = [];

function create_account($conn, $full_name, $badge_id, $email, $plain_password, $role, $station, &$messages) {
    $check = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        // Already exists - update password hash to make sure it's valid
        $hash = password_hash($plain_password, PASSWORD_BCRYPT);
        $update = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
        mysqli_stmt_bind_param($update, "ss", $hash, $email);
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);
        $messages[] = "Account <strong>$email</strong> already existed — password reset to <strong>$plain_password</strong>.";
    } else {
        $hash = password_hash($plain_password, PASSWORD_BCRYPT);
        $insert = mysqli_prepare($conn, "INSERT INTO users (full_name, badge_id, email, password, role, station) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($insert, "ssssss", $full_name, $badge_id, $email, $hash, $role, $station);
        mysqli_stmt_execute($insert);
        mysqli_stmt_close($insert);
        $messages[] = "Created account <strong>$email</strong> with password <strong>$plain_password</strong>.";
    }
    mysqli_stmt_close($check);
}

create_account($conn, 'System Administrator', 'ADM-0001', 'admin@999', 'Admin@999', 'admin', 'Headquarters', $messages);
create_account($conn, 'Officer Daniel Reyes', 'PLC-1001', 'd.reyes@police.gov', 'Police@999', 'police', 'Central Precinct', $messages);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Setup | LexGuard CMS</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="padding:40px; max-width:700px; margin:0 auto; font-family:Inter,sans-serif;">
    <h1 style="margin-bottom:20px;">Setup Complete</h1>
    <div class="alert alert-success">
        <?php foreach ($messages as $m) echo $m . "<br>"; ?>
    </div>
    <div class="alert alert-warning">
        For security, please delete <strong>setup_admin.php</strong> from your project folder now that setup is done.
    </div>
    <a href="login.php" class="btn btn-navy">Go to Login</a>
</body>
</html>
