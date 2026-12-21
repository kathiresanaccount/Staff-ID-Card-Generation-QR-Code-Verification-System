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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - <?= htmlspecialchars($staff['staff_code']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background-color: #eef2f5; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        
        .id-card-wrapper {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .id-card {
            width: 330px;
            height: 500px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            overflow: hidden;
            position: relative;
            border: 1px solid #c0c0c0;
            display: flex;
            flex-direction: column;
        }

        /* Official Header Banner */
        .card-header-tn {
            background: linear-gradient(180deg, #072a6b 0%, #0c3e98 100%);
            color: #ffffff;
            padding: 10px 10px 12px 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid #e2a017;
        }

        .tn-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .header-text-container {
            flex-grow: 1;
            text-align: left;
        }

        .header-top-title {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            color: #dbe7ff;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .header-main-dept {
            font-size: 0.72rem;
            font-weight: 800;
            line-height: 1.15;
            color: #ffffff;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .header-address {
            font-size: 0.62rem;
            color: #f0f4ff;
            line-height: 1.1;
        }

        /* Profile Image Container */
        .profile-container {
            text-align: center;
            padding-top: 18px;
            padding-bottom: 5px;
        }

        .profile-img-frame {
            display: inline-block;
            padding: 3px;
            background: linear-gradient(135deg, #dfa837, #986d14);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .profile-img {
            width: 105px;
            height: 130px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
            background-color: #f0f0f0;
        }

        /* Details Section */
        .details-box {
            padding: 10px 20px;
            text-align: center;
            flex-grow: 1;
        }

        .details-box h6 {
            font-weight: 800;
            color: #111;
            margin-bottom: 2px;
            font-size: 1.05rem;
            text-transform: uppercase;
        }

        .details-box .designation {
            color: #0c3e98;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .meta-list {
            font-size: 0.8rem;
            text-align: left;
            margin-top: 8px;
            background: #f8fafc;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .meta-list div {
            margin-bottom: 3px;
            color: #334155;
        }

        .meta-list div strong {
            color: #0f172a;
            width: 65px;
            display: inline-block;
        }

        .card-footer-bg {
            background: #072a6b;
            color: #ffffff;
            padding: 6px;
            text-align: center;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Back Side Styling */
        .qr-back-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 20px;
            text-align: center;
        }

        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .id-card-wrapper { margin-top: 0; gap: 10px; }
            .id-card { box-shadow: none; page-break-inside: avoid; }
        }
    </style>
</head>
<body>

<div class="container py-4 no-print text-center">
    <a href="staff_list.php" class="btn btn-secondary me-2"><i class="bi bi-arrow-left me-1"></i> Back to Staff Directory</a>
    <button onclick="window.print();" class="btn btn-primary"><i class="bi bi-printer me-1"></i> Print ID Card</button>
</div>

<div class="id-card-wrapper">
    
    <!-- FRONT SIDE -->
    <div class="id-card">
        <!-- Official TN Government Header Header -->
        <div class="card-header-tn">
            <img src="https://upload.wikimedia.org/wikipedia/commons/7/7c/Seal_of_Tamil_Nadu.svg" alt="TN Logo" class="tn-logo">
            <div class="header-text-container">
                <div class="header-top-title">Government of Tamil Nadu</div>
                <div class="header-main-dept">Directorate of Rural Development and Panchayat Raj</div>
                <div class="header-address">Panagal Building, Saidapet, Chennai - 15.</div>
            </div>
        </div>

        <!-- Profile Photo -->
        <div class="profile-container">
            <div class="profile-img-frame">
                <img src="uploads/<?= htmlspecialchars($staff['photo']); ?>" alt="Photo" class="profile-img">
            </div>
        </div>

        <!-- Dynamic Details Section -->
        <div class="details-box">
            <h6><?= htmlspecialchars($staff['full_name']); ?></h6>
            <div class="designation"><?= htmlspecialchars($staff['designation']); ?></div>

            <div class="meta-list">
                <div><strong>ID No:</strong> <?= htmlspecialchars($staff['staff_code']); ?></div>
                <div><strong>Dept:</strong> <?= htmlspecialchars($staff['department']); ?></div>
                <div><strong>Phone:</strong> <?= htmlspecialchars($staff['phone']); ?></div>
                <div><strong>Email:</strong> <?= htmlspecialchars($staff['email']); ?></div>
            </div>
        </div>

        <div class="card-footer-bg">
            Directorate of Rural Development & Panchayat Raj
        </div>
    </div>

    <!-- BACK SIDE -->
    <div class="id-card">
        <div class="card-header-tn">
            <img src="https://upload.wikimedia.org/wikipedia/commons/7/7c/Seal_of_Tamil_Nadu.svg" alt="TN Logo" class="tn-logo">
            <div class="header-text-container">
                <div class="header-top-title">Government of Tamil Nadu</div>
                <div class="header-main-dept">Directorate of Rural Development and Panchayat Raj</div>
            </div>
        </div>

        <div class="qr-back-container">
            <h6 class="fw-bold text-uppercase mb-1" style="font-size: 0.85rem; color: #072a6b;">SCAN FOR VERIFICATION</h6>
            <small class="text-muted mb-3" style="font-size: 0.7rem;">Official Identity Validation</small>

            <?php if (!empty($staff['qr_image']) && file_exists('qr/' . $staff['qr_image'])): ?>
                <img src="qr/<?= htmlspecialchars($staff['qr_image']); ?>" alt="QR" width="140" class="border p-2 rounded mb-2">
            <?php else: ?>
                <div class="alert alert-warning py-2 small">QR Code not generated yet.</div>
            <?php endif; ?>

            <div class="fw-bold text-primary mb-1"><?= htmlspecialchars($staff['staff_code']); ?></div>
            <small class="text-muted px-2" style="font-size: 0.7rem;">If found, please return to Panagal Building, Saidapet, Chennai - 15.</small>
        </div>

        <div class="card-footer-bg">
            Property of Government of Tamil Nadu &bull; Non-Transferable
        </div>
    </div>

</div>

</body>
</html>