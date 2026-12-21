<?php
require_once 'config.php';
check_login();

$search = trim($_GET['search'] ?? '');

if (!empty($search)) {
    $stmt = $pdo->prepare("
        SELECT * FROM staff 
        WHERE full_name LIKE :s OR staff_code LIKE :s OR department LIKE :s OR designation LIKE :s
        ORDER BY id DESC
    ");
    $stmt->execute(['s' => '%' . $search . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM staff ORDER BY id DESC");
}

$staffMembers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Directory - Staff QR System</title>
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
                <li class="nav-item"><a class="nav-link" href="staff_add.php">Add Staff</a></li>
            </ul>
            <div class="navbar-nav ms-auto">
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Staff Directory</h2>
        <a href="staff_add.php" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Add Staff</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control" placeholder="Search by Name, Staff Code, Department..." value="<?= htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100"><i class="bi bi-search me-1"></i> Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Photo</th>
                            <th>Code</th>
                            <th>Full Name</th>
                            <th>Department & Designation</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($staffMembers)): ?>
                            <?php foreach ($staffMembers as $staff): ?>
                                <tr>
                                    <td>
                                        <img src="uploads/<?= htmlspecialchars($staff['photo']); ?>" alt="Photo" width="45" height="45" class="rounded-circle object-fit-cover border">
                                    </td>
                                    <td><strong><?= htmlspecialchars($staff['staff_code']); ?></strong></td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($staff['full_name']); ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($staff['email']); ?></small>
                                    </td>
                                    <td>
                                        <div><?= htmlspecialchars($staff['department']); ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($staff['designation']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $staff['status'] === 'Active' ? 'success' : 'secondary'; ?>">
                                            <?= $staff['status']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="idcard.php?id=<?= $staff['id']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Print ID Card">
                                            <i class="bi bi-card-heading"></i> ID Card
                                        </a>
                                        <a href="generate_qr.php?id=<?= $staff['id']; ?>" class="btn btn-sm btn-outline-info me-1" title="Re-Generate QR">
                                            <i class="bi bi-qr-code"></i>
                                        </a>
                                        <a href="staff_edit.php?id=<?= $staff['id']; ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="staff_delete.php?id=<?= $staff['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this staff record?');" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">No staff records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>