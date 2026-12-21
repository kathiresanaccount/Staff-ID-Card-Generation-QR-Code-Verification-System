<?php
require_once 'config.php';
check_login();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name   = trim($_POST['full_name']);
    $email       = trim($_POST['email']);
    $phone       = trim($_POST['phone']);
    $department  = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $status      = $_POST['status'] ?? 'Active';

    if (empty($full_name) || empty($email) || empty($phone) || empty($department) || empty($designation)) {
        $error = 'All fields are required.';
    } else {
        // Auto-generate Staff Code (e.g., STF-84920)
        $staff_code = 'STF-' . rand(10000, 99999);

        // Handle Photo Upload
        $photo_name = 'default.jpg';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['photo']['tmp_name'];
            $fileName = $_FILES['photo']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = $staff_code . '_' . time() . '.' . $fileExtension;
                $uploadFileDir = './uploads/';

                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }

                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $photo_name = $newFileName;
                } else {
                    $error = 'Error moving uploaded photo file.';
                }
            } else {
                $error = 'Upload failed. Allowed file types: ' . implode(',', $allowedExtensions);
            }
        }

        if (empty($error)) {
            $stmt = $pdo->prepare("
                INSERT INTO staff (staff_code, full_name, email, phone, department, designation, photo, status) 
                VALUES (:staff_code, :full_name, :email, :phone, :department, :designation, :photo, :status)
            ");

            $inserted = $stmt->execute([
                'staff_code'  => $staff_code,
                'full_name'   => $full_name,
                'email'       => $email,
                'phone'       => $phone,
                'department'  => $department,
                'designation' => $designation,
                'photo'       => $photo_name,
                'status'      => $status
            ]);

            if ($inserted) {
                $staff_id = $pdo->lastInsertId();
                
                // Redirect to QR Generator
                header('Location: generate_qr.php?id=' . $staff_id);
                exit;
            } else {
                $error = 'Failed to register staff record.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Staff - Staff QR System</title>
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
                <li class="nav-item"><a class="nav-link" href="staff_list.php">Staff Directory</a></li>
                <li class="nav-item"><a class="nav-link active" href="staff_add.php">Add Staff</a></li>
            </ul>
            <div class="navbar-nav ms-auto">
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold py-3">Register New Staff Member</div>
                <div class="card-body p-4">
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2"><?= htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="+1234567890" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" class="form-control" placeholder="IT / Engineering" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" class="form-control" placeholder="Software Engineer" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <a href="staff_list.php" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Save & Generate QR</button>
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