<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

$page_title = "Add Criminal Record";
$errors = [];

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

    // Photo upload (optional)
    $photo_filename = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowed_ext = ['jpg','jpeg','png','gif','webp'];
        $orig_name = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $errors[] = "Photo must be a JPG, PNG, GIF, or WEBP image.";
        } elseif ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
            $errors[] = "Photo must be smaller than 5MB.";
        } else {
            $photo_filename = 'criminal_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
            $upload_path = __DIR__ . '/uploads/' . $photo_filename;
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $errors[] = "Failed to upload photo. Please try again.";
                $photo_filename = null;
            }
        }
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO criminals
            (full_name, age, gender, address, photo, crime_category_id, crime_description, arrest_date, case_status, punishment, court_name, judgement_date, added_by)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");

        $crime_category_id = $crime_category_id === '' ? null : (int)$crime_category_id;
        $arrest_date = $arrest_date === '' ? null : $arrest_date;
        $judgement_date = $judgement_date === '' ? null : $judgement_date;
        $added_by = current_user_id();

        mysqli_stmt_bind_param($stmt, "sisssissssssi",
            $full_name, $age, $gender, $address, $photo_filename, $crime_category_id,
            $crime_description, $arrest_date, $case_status, $punishment, $court_name, $judgement_date, $added_by
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: criminals.php?saved=1");
            exit();
        } else {
            $errors[] = "Failed to save record. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}

$categories = mysqli_query($conn, "SELECT * FROM crime_categories ORDER BY category_name");
include 'includes/header.php';
?>
<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>Add Criminal Record</h1>
            <p class="subtitle">Fill in the details below to create a new case record.</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><?php foreach ($errors as $err) echo e($err) . "<br>"; ?></div>
    <?php endif; ?>

    <form method="POST" action="add_criminal.php" enctype="multipart/form-data" class="panel">
        <h3>Personal Details</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" value="<?php echo e($_POST['full_name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Age <span class="required">*</span></label>
                <input type="number" name="age" min="0" max="120" value="<?php echo e($_POST['age'] ?? ''); ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Gender <span class="required">*</span></label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Photo (optional)</label>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png,.gif,.webp">
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" value="<?php echo e($_POST['address'] ?? ''); ?>">
        </div>

        <h3 style="margin-top:24px;">Crime Details</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Crime Category</label>
                <select name="crime_category_id">
                    <option value="">Select Category</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $cat['category_id']; ?>"><?php echo e($cat['category_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Arrest Date</label>
                <input type="date" name="arrest_date" value="<?php echo e($_POST['arrest_date'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Crime Description</label>
            <textarea name="crime_description"><?php echo e($_POST['crime_description'] ?? ''); ?></textarea>
        </div>

        <h3 style="margin-top:24px;">Court &amp; Case Status</h3>
        <div class="form-row">
            <div class="form-group">
                <label>Case Status <span class="required">*</span></label>
                <select name="case_status" required>
                    <option value="Under Trial">Under Trial</option>
                    <option value="Guilty">Guilty</option>
                    <option value="Not Guilty">Not Guilty</option>
                    <option value="Bailed">Bailed</option>
                </select>
            </div>
            <div class="form-group">
                <label>Court Name</label>
                <input type="text" name="court_name" placeholder="e.g. Rivermont District Court" value="<?php echo e($_POST['court_name'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Punishment / Verdict Details</label>
                <input type="text" name="punishment" placeholder="e.g. 5 years imprisonment" value="<?php echo e($_POST['punishment'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Judgement Date</label>
                <input type="date" name="judgement_date" value="<?php echo e($_POST['judgement_date'] ?? ''); ?>">
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:10px;">
            <button type="submit" class="btn btn-navy">Save Record</button>
            <a href="criminals.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
