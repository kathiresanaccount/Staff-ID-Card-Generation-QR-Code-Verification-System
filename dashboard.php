<?php
require_once 'config.php';
check_login();

// Fetch summary metrics
$totalStaff = $pdo->query("SELECT COUNT(*) FROM staff")->fetchColumn();
$activeStaff = $pdo->query("SELECT COUNT(*) FROM staff WHERE status = 'Active'")->fetchColumn();
$totalScans = $pdo->query("SELECT COUNT(*) FROM scan_history")->fetchColumn();

// Fetch recent scans
$recentScans = $pdo->query("
    SELECT sh.*, s.full_name, s.staff_code, s.department 
    FROM scan_history sh 
    JOIN staff s ON sh.staff_id = s.id 
    ORDER BY sh.scanned_at DESC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Staff QR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php"><i class="bi bi-qr-code-scan me-2"></i>Staff QR Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="staff_list.php">Staff Directory</a></li>
                <li class="nav-item"><a class="nav-link" href="staff_add.php">Add Staff</a></li>
            </ul>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-light me-2">Welcome, <?= htmlspecialchars($_SESSION['admin_name']); ?></span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">System Overview</h2>
    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded p-3 me-3">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Staff</h6>
                        <h3 class="mb-0 fw-bold"><?= $totalStaff; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-success text-white rounded p-3 me-3">
                        <i class="bi bi-person-check fs-2"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Active Staff</h6>
                        <h3 class="mb-0 fw-bold"><?= $activeStaff; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-info text-white rounded p-3 me-3">
                        <i class="bi bi-qr-code fs-2"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Scans</h6>
                        <h3 class="mb-0 fw-bold"><?= $totalScans; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Recent Verification Scans</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Staff Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Scanned At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentScans)): ?>
                            <?php foreach ($recentScans as $scan): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($scan['staff_code']); ?></strong></td>
                                    <td><?= htmlspecialchars($scan['full_name']); ?></td>
                                    <td><?= htmlspecialchars($scan['department']); ?></td>
                                    <td><span class="badge bg-success"><?= htmlspecialchars($scan['verification_status']); ?></span></td>
                                    <td><?= date('d M Y, h:i A', strtotime($scan['scanned_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">No scans recorded yet.</td></tr>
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