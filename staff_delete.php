<?php
require_once 'config.php';
check_login();

$id = $_GET['id'] ?? null;

if ($id) {
    // Fetch image references to remove files
    $stmt = $pdo->prepare("SELECT photo, qr_image FROM staff WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $staff = $stmt->fetch();

    if ($staff) {
        if ($staff['photo'] !== 'default.jpg' && file_exists('./uploads/' . $staff['photo'])) {
            unlink('./uploads/' . $staff['photo']);
        }
        if (!empty($staff['qr_image']) && file_exists('./qr/' . $staff['qr_image'])) {
            unlink('./qr/' . $staff['qr_image']);
        }

        $deleteStmt = $pdo->prepare("DELETE FROM staff WHERE id = :id");
        $deleteStmt->execute(['id' => $id]);
    }
}

header('Location: staff_list.php');
exit;
?>