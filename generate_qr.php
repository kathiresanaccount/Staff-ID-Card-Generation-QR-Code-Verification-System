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

// Ensure destination folder exists
$qrDir = './qr/';
if (!is_dir($qrDir)) {
    mkdir($qrDir, 0755, true);
}

// Build payload URL encoded into the QR Code
$verifyUrl = BASE_URL . 'verify.php?code=' . urlencode($staff['staff_code']);

// Generate QR image via API stream & save locally
$qrFileName = 'qr_' . $staff['staff_code'] . '.png';
$qrFilePath = $qrDir . $qrFileName;

$apiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($verifyUrl);
$qrImageData = @file_get_contents($apiUrl);

if ($qrImageData !== false) {
    file_put_contents($qrFilePath, $qrImageData);

    // Save QR filename to DB
    $updateStmt = $pdo->prepare("UPDATE staff SET qr_image = :qr WHERE id = :id");
    $updateStmt->execute(['qr' => $qrFileName, 'id' => $id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Generated - Staff QR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5 text-center">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 450px;">
        <div class="card-body p-4">
            <i class="bi bi-check-circle-fill text-success fs-1"></i>
            <h4 class="mt-2">QR Code Ready!</h4>
            <p class="text-muted">Staff: <strong><?= htmlspecialchars($staff['full_name']); ?></strong> (<?= htmlspecialchars($staff['staff_code']); ?>)</p>

            <div class="my-4">
                <img src="qr/<?= htmlspecialchars($qrFileName); ?>" alt="QR Code" class="img-fluid border p-2 rounded" width="220">
            </div>

            <div class="d-grid gap-2">
                <a href="idcard.php?id=<?= $staff['id']; ?>" class="btn btn-primary"><i class="bi bi-card-heading me-1"></i> View & Print ID Card</a>
                <a href="staff_list.php" class="btn btn-outline-secondary">Return to Staff List</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>