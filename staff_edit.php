<?php
require_once 'config.php';
check_login();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: staff_list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM staff WHERE id = :id");
$stmt->execute(['id' => $id]);
$staff = $stmt->fetch();

if (!$staff) {
    header('Location: staff_list.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name   = trim($_POST['full_name']);
    $email       = trim($_POST['email']);
    $phone       = trim($_POST['phone']);
    $department  = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $status      = $_POST['status'];

    if (empty($full_name) || empty($email) || empty($phone) || empty($department) || empty($designation)) {
        $error = 'All fields are required.';
    } else {
        $photo_name = $staff['photo'];

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['photo']['tmp_name'];
            $fileName = $_FILES['photo']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = $staff['staff_code'] . '_' . time() . '.' . $fileExtension;
                $dest_path = './uploads/' . $newFileName;

                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $photo_name = $newFileName;
                }
            }
        }

        $stmt = $pdo->prepare("
            UPDATE staff 
            SET full_name = :full_name, email = :email, phone = :phone, 
                department = :department, designation = :designation, 
                photo = :photo, status = :status 
            WHERE id = :id
        ");

        $updated = $stmt->execute([
            'full_name'   => $full_name,
            'email'       => $email,
            'phone'       => $phone,
            'department'  => $department,
            'designation' => $designation,
            'photo'       => $photo_name,
            'status'      => $status,
            'id'          => $id
        ]);

        if ($updated) {
            $success = 'Staff profile updated successfully.';
            // Refresh local staff variable
            $staff['full_name'] = $full_name;
            $staff['email'] = $email;
            $staff['phone'] = $phone;
            $staff['department'] = $department;
            $staff['designation'] = $designation;
            $staff['photo'] = $photo_name;
            $staff['status'] = $status;
        } else {
            $error = 'Failed to update record.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Staff - Staff QR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php"><i class="bi bi-qr-code-scan me-2"></i>Staff QR Portal</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="staff_list.php">Staff Directory</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold py-3">Edit Staff: <?= htmlspecialchars($staff['staff_code']); ?></div>
                <div class="card-body p-4">
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2"><?= htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success py-2"><?= htmlspecialchars($success); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($staff['full_name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($staff['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($staff['phone']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($staff['department']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" class="form-control" value="<?= htmlspecialchars($staff['designation']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Active" <?= $staff['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?= $staff['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Update Photo (Leave empty to keep current)</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <a href="staff_list.php" class="btn btn-secondary me-2">Back to List</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update Staff</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>