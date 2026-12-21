<?php
require_once 'config.php';

$code = trim($_GET['code'] ?? '');
$staff = null;
$scan_recorded = false;

if (!empty($code)) {
    $stmt = $pdo->prepare("SELECT * FROM staff WHERE staff_code = :code");
    $stmt->execute(['code' => $code]);
    $staff = $stmt->fetch();

    if ($staff) {
        $status_flag = ($staff['status'] === 'Active') ? 'Valid' : 'Invalid';
        
        // Log scan event into database
        $logStmt = $pdo->prepare("INSERT INTO scan_history (staff_id, verification_status) VALUES (:staff_id, :status)");
        $logStmt->execute([
            'staff_id' => $staff['id'],
            'status'   => $status_flag
        ]);
        $scan_recorded = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credential Verification - Staff QR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .verification-card { max-width: 480px; margin: 40px auto; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .avatar-lg { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.15); }
    </style>
</head>
<body>

<div class="container">
    <div class="verification-card bg-white">
        
        <?php if ($staff): ?>
            <?php if ($staff['status'] === 'Active'): ?>
                <div class="bg-success text-white text-center py-4">
                    <i class="bi bi-shield-check fs-1"></i>
                    <h4 class="mb-0 fw-bold">VERIFIED CREDENTIAL</h4>
                    <small>Official Staff Identity</small>
                </div>
            <?php else: ?>
                <div class="bg-danger text-white text-center py-4">
                    <i class="bi bi-shield-x fs-1"></i>
                    <h4 class="mb-0 fw-bold">INACTIVE CREDENTIAL</h4>
                    <small>This staff record is currently suspended</small>
                </div>
            <?php endif; ?>

            <div class="card-body text-center p-4">
                <div class="mt-n5 mb-3">
                    <img src="uploads/<?= htmlspecialchars($staff['photo']); ?>" alt="Photo" class="avatar-lg">
                </div>

                <h3 class="fw-bold mb-1"><?= htmlspecialchars($staff['full_name']); ?></h3>
                <p class="text-primary fw-semibold mb-3"><?= htmlspecialchars($staff['designation']); ?></p>

                <div class="table-responsive text-start">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" width="40%">Staff ID:</td>
                            <td class="fw-bold"><?= htmlspecialchars($staff['staff_code']); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Department:</td>
                            <td class="fw-bold"><?= htmlspecialchars($staff['department']); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email:</td>
                            <td><?= htmlspecialchars($staff['email']); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Phone:</td>
                            <td><?= htmlspecialchars($staff['phone']); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Verification Time:</td>
                            <td><small class="text-secondary"><?= date('d M Y, h:i:s A'); ?></small></td>
                        </tr>
                    </table>
                </div>

                <div class="mt-4 pt-3 border-top text-muted small">
                    <i class="bi bi-lock-fill me-1"></i> Authenticated via Staff QR Verification Portal
                </div>
            </div>

        <?php else: ?>

            <div class="bg-warning text-dark text-center py-4">
                <i class="bi bi-exclamation-triangle fs-1"></i>
                <h4 class="mb-0 fw-bold">INVALID QR CODE</h4>
            </div>
            <div class="card-body text-center p-4">
                <p class="text-muted mb-4">No matching staff record found for the provided code.</p>
                <a href="login.php" class="btn btn-outline-primary btn-sm">Admin Portal Login</a>
            </div>

        <?php endif; ?>

    </div>
</div>

</body>
</html>