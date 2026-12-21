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
    <title>ID Card - <?= htmlspecialchars($staff['staff_code'] ?? ''); ?></title>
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
            margin-bottom: 30px;
        }

        .id-card {
            width: 330px;
            height: 520px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            overflow: hidden;
            position: relative;
            border: 1px solid #c0c0c0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Header Banner */
        .card-header-tn {
            background: linear-gradient(180deg, #072a6b 0%, #0c3e98 100%);
            color: #ffffff;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid #e2a017;
        }

        .tn-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .header-text-container {
            flex-grow: 1;
            text-align: left;
        }

        .header-top-title {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #dbe7ff;
            text-transform: uppercase;
        }

        .header-main-dept {
            font-size: 0.68rem;
            font-weight: 800;
            line-height: 1.15;
            color: #ffffff;
            text-transform: uppercase;
        }

        .header-address {
            font-size: 0.58rem;
            color: #f0f4ff;
            line-height: 1.1;
        }

        /* Profile Image Container */
        .profile-container {
            text-align: center;
            padding-top: 10px;
            padding-bottom: 2px;
        }

        .profile-img-frame {
            display: inline-block;
            padding: 2px;
            background: linear-gradient(135deg, #dfa837, #986d14);
            border-radius: 6px;
        }

        .profile-img {
            width: 95px;
            height: 115px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
            background-color: #f0f0f0;
        }

        /* Details Section */
        .details-box {
            padding: 4px 15px;
            text-align: center;
        }

        .details-box h6 {
            font-weight: 800;
            color: #111;
            margin-bottom: 1px;
            font-size: 0.95rem;
            text-transform: uppercase;
        }

        .details-box .designation {
            color: #0c3e98;
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .meta-list {
            font-size: 0.72rem;
            text-align: left;
            background: #f8fafc;
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .meta-list div {
            margin-bottom: 2px;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .meta-list div strong {
            color: #0f172a;
            width: 60px;
            display: inline-block;
        }

        /* Signatures Container */
        .signature-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 8px 15px 4px 15px;
            font-size: 0.62rem;
            font-weight: 700;
            color: #334155;
        }

        .sig-box {
            text-align: center;
            width: 45%;
        }

        .sig-line {
            border-top: 1px dashed #64748b;
            margin-top: 22px;
            padding-top: 2px;
        }

        .card-footer-bg {
            background: #072a6b;
            color: #ffffff;
            padding: 5px;
            text-align: center;
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Back Side Details */
        .back-body {
            padding: 10px 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .back-meta-list {
            font-size: 0.72rem;
            text-align: left;
            background: #f8fafc;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .back-meta-list div {
            margin-bottom: 4px;
            color: #334155;
        }

        .back-meta-list div strong {
            color: #0f172a;
            width: 90px;
            display: inline-block;
        }

        .qr-section {
            text-align: center;
            margin: 6px 0;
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
        <div>
            <!-- Header Banner -->
            <div class="card-header-tn">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/7c/Seal_of_Tamil_Nadu.svg" alt="TN Logo" class="tn-logo">
                <div class="header-text-container">
                    <div class="header-top-title">Government of Tamil Nadu</div>
                    <div class="header-main-dept">Directorate of Rural Development and Panchayat Raj</div>
                    <div class="header-address">Panagal Building, Saidapet, Chennai - 15</div>
                </div>
            </div>

            <!-- Profile Photo -->
            <div class="profile-container">
                <div class="profile-img-frame">
                    <img src="uploads/<?= htmlspecialchars($staff['photo'] ?? 'default.jpg'); ?>" alt="Photo" class="profile-img">
                </div>
            </div>

            <!-- Dynamic Details -->
            <div class="details-box">
                <h6><?= htmlspecialchars($staff['full_name'] ?? ''); ?></h6>
                <div class="designation"><?= htmlspecialchars($staff['designation'] ?? ''); ?></div>

                <div class="meta-list">
                    <div><strong>ID No:</strong> <?= htmlspecialchars($staff['staff_code'] ?? ''); ?></div>
                    <div><strong>Dept:</strong> <?= htmlspecialchars($staff['department'] ?? ''); ?></div>
                    <div><strong>Phone:</strong> <?= htmlspecialchars($staff['phone'] ?? ''); ?></div>
                    <div><strong>Email:</strong> <?= htmlspecialchars($staff['email'] ?? ''); ?></div>
                </div>
            </div>
        </div>

        <div>
            <!-- Signatures -->
            <div class="signature-container">
                <div class="sig-box">
                    <div class="sig-line">Holder Signature</div>
                </div>
                <div class="sig-box">
                    <div class="sig-line">Authorised Signatory</div>
                </div>
            </div>

            <div class="card-footer-bg">
                Directorate of Rural Development & Panchayat Raj
            </div>
        </div>
    </div>

    <!-- BACK SIDE -->
    <div class="id-card">
        <div>
            <div class="card-header-tn">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/7c/Seal_of_Tamil_Nadu.svg" alt="TN Logo" class="tn-logo">
                <div class="header-text-container">
                    <div class="header-top-title">Government of Tamil Nadu</div>
                    <div class="header-main-dept">Directorate of Rural Development and Panchayat Raj</div>
                </div>
            </div>

            <div class="back-body">
                <!-- Personal Details -->
                <div class="back-meta-list my-2">
                    <div><strong>DOB:</strong> <?= htmlspecialchars($staff['dob'] ?? 'N/A'); ?></div>
                    <div><strong>Date of Joining:</strong> <?= htmlspecialchars($staff['doj'] ?? 'N/A'); ?></div>
                    <div><strong>Blood Group:</strong> <span class="badge bg-danger"><?= htmlspecialchars($staff['blood_group'] ?? 'N/A'); ?></span></div>
                    <div style="white-space: normal;"><strong>Res. Address:</strong> <?= htmlspecialchars($staff['address'] ?? 'N/A'); ?></div>
                </div>

                <!-- QR Code Section -->
                <div class="qr-section">
                    <?php if (!empty($staff['qr_image']) && file_exists('qr/' . $staff['qr_image'])): ?>
                        <img src="qr/<?= htmlspecialchars($staff['qr_image']); ?>" alt="QR" width="100" class="border p-1 rounded mb-1">
                    <?php else: ?>
                        <div class="alert alert-warning py-1 small mb-1" style="font-size:0.65rem;">QR Code not generated</div>
                    <?php endif; ?>
                    <div class="fw-bold text-primary" style="font-size: 0.72rem;"><?= htmlspecialchars($staff['staff_code'] ?? ''); ?></div>
                </div>

                <div class="text-center">
                    <small class="text-muted d-block" style="font-size: 0.62rem; line-height: 1.2;">
                        If found, please return to:<br>
                        Panagal Building, Saidapet, Chennai - 600015.
                    </small>
                </div>
            </div>
        </div>

        <div class="card-footer-bg">
            Property of Government of Tamil Nadu &bull; Non-Transferable
        </div>
    </div>

</div>

</body>
</html>