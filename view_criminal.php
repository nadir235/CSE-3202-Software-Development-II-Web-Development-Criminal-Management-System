<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

$page_title = "Criminal Record Detail";

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: criminals.php");
    exit();
}
$id = (int)$id;

$stmt = mysqli_prepare($conn, "SELECT c.*, cc.category_name
    FROM criminals c
    LEFT JOIN crime_categories cc ON c.crime_category_id = cc.category_id
    WHERE c.criminal_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$record = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if (!$record) {
    header("Location: criminals.php?error=not_found");
    exit();
}

function status_badge_class($status) {
    switch ($status) {
        case 'Guilty': return 'badge-guilty';
        case 'Not Guilty': return 'badge-notguilty';
        case 'Bailed': return 'badge-bailed';
        default: return 'badge-undertrial';
    }
}

include 'includes/header.php';
?>
<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1><?php echo e($record['full_name']); ?></h1>
            <p class="subtitle">Case Record #<?php echo $record['criminal_id']; ?></p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="edit_criminal.php?id=<?php echo $id; ?>" class="btn btn-gold">Edit Record</a>
            <a href="criminals.php" class="btn btn-outline">Back to List</a>
        </div>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Record updated successfully.</div>
    <?php endif; ?>

    <div class="panel">
        <div class="detail-grid">
            <div>
                <div class="photo-frame">
                    <?php if (!empty($record['photo'])): ?>
                        <img src="uploads/<?php echo e($record['photo']); ?>" alt="<?php echo e($record['full_name']); ?>">
                    <?php else: ?>
                        No Photo<br>Available
                    <?php endif; ?>
                </div>
                <div style="text-align:center; margin-top:12px;">
                    <span class="badge <?php echo status_badge_class($record['case_status']); ?>"><?php echo e($record['case_status']); ?></span>
                </div>
            </div>
            <div>
                <div class="info-row"><div class="info-label">Full Name</div><div class="info-value"><?php echo e($record['full_name']); ?></div></div>
                <div class="info-row"><div class="info-label">Age</div><div class="info-value"><?php echo e($record['age']); ?></div></div>
                <div class="info-row"><div class="info-label">Gender</div><div class="info-value"><?php echo e($record['gender']); ?></div></div>
                <div class="info-row"><div class="info-label">Address</div><div class="info-value"><?php echo e($record['address'] ?: '—'); ?></div></div>
                <div class="info-row"><div class="info-label">Crime Category</div><div class="info-value"><?php echo e($record['category_name'] ?? '—'); ?></div></div>
                <div class="info-row"><div class="info-label">Crime Description</div><div class="info-value"><?php echo e($record['crime_description'] ?: '—'); ?></div></div>
                <div class="info-row"><div class="info-label">Arrest Date</div><div class="info-value"><?php echo $record['arrest_date'] ? date('d M Y', strtotime($record['arrest_date'])) : '—'; ?></div></div>
                <div class="info-row"><div class="info-label">Court Name</div><div class="info-value"><?php echo e($record['court_name'] ?: '—'); ?></div></div>
                <div class="info-row"><div class="info-label">Judgement Date</div><div class="info-value"><?php echo $record['judgement_date'] ? date('d M Y', strtotime($record['judgement_date'])) : 'Pending'; ?></div></div>
                <div class="info-row"><div class="info-label">Punishment / Verdict</div><div class="info-value"><?php echo e($record['punishment'] ?: '—'); ?></div></div>
                <div class="info-row"><div class="info-label">Record Added</div><div class="info-value"><?php echo date('d M Y, h:i A', strtotime($record['created_at'])); ?></div></div>
                <div class="info-row"><div class="info-label">Last Updated</div><div class="info-value"><?php echo date('d M Y, h:i A', strtotime($record['updated_at'])); ?></div></div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
