<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

$page_title = "Edit Criminal Record";
$errors = [];

$id = $_GET['id'] ?? $_POST['criminal_id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: criminals.php");
    exit();
}
$id = (int)$id;

// Fetch existing record
$stmt = mysqli_prepare($conn, "SELECT * FROM criminals WHERE criminal_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$record = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if (!$record) {
    header("Location: criminals.php?error=not_found");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $crime_category_id = $_POST['crime_category_id'] ?? '';
    $crime_description = trim($_POST['crime_description'] ?? '');
    $arrest_date = $_POST['arrest_date'] ?? '';
    $case_status = $_POST['case_status'] ?? 'Under Trial';
    $punishment = trim($_POST['punishment'] ?? '');
    $court_name = trim($_POST['court_name'] ?? '');
    $judgement_date = $_POST['judgement_date'] ?? '';

    if ($full_name === '') $errors[] = "Full name is required.";
    if (!is_numeric($age) || $age < 0 || $age > 120) $errors[] = "Please enter a valid age.";
    if (!in_array($gender, ['Male','Female','Other'])) $errors[] = "Please select a gender.";
    if (!in_array($case_status, ['Under Trial','Guilty','Not Guilty','Bailed'])) $errors[] = "Please select a valid case status.";

    $photo_filename = $record['photo']; // keep existing unless new one uploaded
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowed_ext = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext)) {
            $errors[] = "Photo must be a JPG, PNG, GIF, or WEBP image.";
        } elseif ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
            $errors[] = "Photo must be smaller than 5MB.";
        } else {
            $new_filename = 'criminal_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
            $upload_path = __DIR__ . '/uploads/' . $new_filename;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                // delete old photo file if it exists
                if ($record['photo'] && file_exists(__DIR__ . '/uploads/' . $record['photo'])) {
                    @unlink(__DIR__ . '/uploads/' . $record['photo']);
                }
                $photo_filename = $new_filename;
            } else {
                $errors[] = "Failed to upload new photo.";
            }
        }
    }

    if (empty($errors)) {
        $crime_category_id = $crime_category_id === '' ? null : (int)$crime_category_id;
        $arrest_date = $arrest_date === '' ? null : $arrest_date;
        $judgement_date = $judgement_date === '' ? null : $judgement_date;

        $stmt = mysqli_prepare($conn, "UPDATE criminals SET
            full_name=?, age=?, gender=?, address=?, photo=?, crime_category_id=?,
            crime_description=?, arrest_date=?, case_status=?, punishment=?, court_name=?, judgement_date=?
            WHERE criminal_id=?");

        mysqli_stmt_bind_param($stmt, "sisssissssssi",
            $full_name, $age, $gender, $address, $photo_filename, $crime_category_id,
            $crime_description, $arrest_date, $case_status, $punishment, $court_name, $judgement_date, $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: view_criminal.php?id=$id&updated=1");
            exit();
        } else {
            $errors[] = "Failed to update record. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
    // Keep edited values in record array for redisplay on error
    $record = array_merge($record, $_POST, ['photo' => $photo_filename]);
}

$categories = mysqli_query($conn, "SELECT * FROM crime_categories ORDER BY category_name");
include 'includes/header.php';
?>
<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>Edit Criminal Record</h1>
            <p class="subtitle">Update case details for <?php echo e($record['full_name']); ?> (#<?php echo $id; ?>)</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><?php foreach ($errors as $err) echo e($err) . "<br>"; ?></div>
    <?php endif; ?>

    <form method="POST" action="edit_criminal.php?id=<?php echo $id; ?>" enctype="multipart/form-data" class="panel">
        <input type="hidden" name="criminal_id" value="<?php echo $id; ?>">

        <h3>Personal Details</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" value="<?php echo e($record['full_name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Age <span class="required">*</span></label>
                <input type="number" name="age" min="0" max="120" value="<?php echo e($record['age']); ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Gender <span class="required">*</span></label>
                <select name="gender" required>
                    <?php foreach (['Male','Female','Other'] as $g): ?>
                        <option value="<?php echo $g; ?>" <?php echo ($record['gender']===$g)?'selected':''; ?>><?php echo $g; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Photo</label>
                <?php if (!empty($record['photo'])): ?>
                    <div style="margin-bottom:6px;">
                        <img src="uploads/<?php echo e($record['photo']); ?>" alt="Current photo" style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:2px solid var(--gold);">
                    </div>
                <?php endif; ?>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png,.gif,.webp">
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" value="<?php echo e($record['address']); ?>">
        </div>

        <h3 style="margin-top:24px;">Crime Details</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Crime Category</label>
                <select name="crime_category_id">
                    <option value="">Select Category</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo ($record['crime_category_id']==$cat['category_id'])?'selected':''; ?>><?php echo e($cat['category_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Arrest Date</label>
                <input type="date" name="arrest_date" value="<?php echo e($record['arrest_date']); ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Crime Description</label>
            <textarea name="crime_description"><?php echo e($record['crime_description']); ?></textarea>
        </div>

        <h3 style="margin-top:24px;">Court &amp; Case Status</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Case Status <span class="required">*</span></label>
                <select name="case_status" required>
                    <?php foreach (['Under Trial','Guilty','Not Guilty','Bailed'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo ($record['case_status']===$s)?'selected':''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Court Name</label>
                <input type="text" name="court_name" value="<?php echo e($record['court_name']); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Punishment / Verdict Details</label>
                <input type="text" name="punishment" value="<?php echo e($record['punishment']); ?>">
            </div>
            <div class="form-group">
                <label>Judgement Date</label>
                <input type="date" name="judgement_date" value="<?php echo e($record['judgement_date']); ?>">
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:10px;">
            <button type="submit" class="btn btn-navy">Update Record</button>
            <a href="view_criminal.php?id=<?php echo $id; ?>" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
