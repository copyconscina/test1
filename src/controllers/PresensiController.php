<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../views/auth/login.php");
    exit;
}

if (isset($_POST['save_presensi']) && ($_POST['action'] ?? '') === 'take') {

    $user_id = $_SESSION['user']['id'];
    $status  = $_POST['status'];

    $stmt = $pdo->prepare(
        "INSERT INTO presensi (user_id, tanggal, kegiatan)
         VALUES (?, CURDATE(), ?)"
    );
    $stmt->execute([$user_id, $status]);

    header("Location: ../views/presensi/take.php?success=Presensi tersimpan");
    exit;
}
