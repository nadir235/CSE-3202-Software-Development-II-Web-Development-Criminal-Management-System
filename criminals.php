<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

$page_title = "Criminal Records";

// ---- Handle delete (Admin + Police both allowed per spec) ----
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM criminals WHERE criminal_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: criminals.php?deleted=1");
    exit();
}

// ---- Search & filter ----
$search = trim($_GET['search'] ?? '');
$status_filter = $_GET['status'] ?? '';
$category_filter = $_GET['category'] ?? '';

$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = "(c.full_name LIKE ? OR c.address LIKE ? OR c.crime_description LIKE ?)";
    $like = "%$search%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}
if ($status_filter !== '') {
    $where[] = "c.case_status = ?";
    $params[] = $status_filter;
    $types .= 's';
}
if ($category_filter !== '' && is_numeric($category_filter)) {
    $where[] = "c.crime_category_id = ?";
    $params[] = (int)$category_filter;
    $types .= 'i';
}

$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$sql = "SELECT c.*, cc.category_name
        FROM criminals c
        LEFT JOIN crime_categories cc ON c.crime_category_id = cc.category_id
        $where_sql
        ORDER BY c.created_at DESC";

if (count($params) > 0) {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql);
}

$categories = mysqli_query($conn, "SELECT * FROM crime_categories ORDER BY category_name");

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
            <h1>Criminal Records</h1>
            <p class="subtitle">Full list of criminal case records in the system.</p>
        </div>
        <a href="add_criminal.php" class="btn btn-gold">+ Add New Record</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Record deleted successfully.</div>
    <?php endif; ?>
    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">Record saved successfully.</div>
    <?php endif; ?>

    <form method="GET" action="criminals.php" class="toolbar">
        <div class="search-box">
            <input type="text" name="search" placeholder="Search by name, address, or crime details..." value="<?php echo e($search); ?>">
            <button type="submit" class="btn btn-navy">Search</button>
        </div>
        <div class="filter-bar">
            <select name="status" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <?php foreach (['Under Trial','Guilty','Not Guilty','Bailed'] as $s): ?>
                    <option value="<?php echo e($s); ?>" <?php echo ($status_filter===$s)?'selected':''; ?>><?php echo e($s); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="category" onchange="this.form.submit()">
                <option value="">All Crime Types</option>
                <?php mysqli_data_seek($categories, 0); while ($cat = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?php echo $cat['category_id']; ?>" <?php echo ($category_filter==$cat['category_id'])?'selected':''; ?>><?php echo e($cat['category_name']); ?></option>
                <?php endwhile; ?>
            </select>
            <?php if ($search || $status_filter || $category_filter): ?>
                <a href="criminals.php" class="btn btn-outline btn-sm">Clear Filters</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="panel" style="padding:0;">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Crime Type</th>
                        <th>Arrest Date</th>
                        <th>Court</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($result) === 0): ?>
                    <tr><td colspan="9">
                        <div class="empty-state">
                            <div class="big-icon">🔍</div>
                            <p>No criminal records found matching your search.</p>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $row['criminal_id']; ?></td>
                        <td><strong><?php echo e($row['full_name']); ?></strong></td>
                        <td><?php echo e($row['age']); ?></td>
                        <td><?php echo e($row['gender']); ?></td>
                        <td><?php echo e($row['category_name'] ?? '—'); ?></td>
                        <td><?php echo $row['arrest_date'] ? date('d M Y', strtotime($row['arrest_date'])) : '—'; ?></td>
                        <td><?php echo e($row['court_name'] ?? '—'); ?></td>
                        <td><span class="badge <?php echo status_badge_class($row['case_status']); ?>"><?php echo e($row['case_status']); ?></span></td>
                        <td>
                            <div class="action-icons">
                                <a href="view_criminal.php?id=<?php echo $row['criminal_id']; ?>" class="view">View</a>
                                <a href="edit_criminal.php?id=<?php echo $row['criminal_id']; ?>" class="edit">Edit</a>
                                <a href="criminals.php?delete=<?php echo $row['criminal_id']; ?><?php echo $search?'&search='.urlencode($search):''; ?>"
                                   class="delete"
                                   onclick="return confirm('Are you sure you want to delete this record? This cannot be undone.');">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
