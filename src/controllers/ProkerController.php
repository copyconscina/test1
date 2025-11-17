<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../views/auth/login.php");
    exit;
}

if (isset($_POST['save_proker']) && ($_POST['action'] ?? '') === 'create') {
    $user_id     = $_SESSION['user']['id'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $start_date  = $_POST['start_date'] ?: null;
    $end_date    = $_POST['end_date']   ?: null;

    if ($title === '') {
        header("Location: ../views/proker/create.php?error=Nama proker wajib diisi");
        exit;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO proker (user_id, nama, deskripsi, start_date, end_date, progress)
         VALUES (?, ?, ?, ?, ?, 0)"
    );
    $stmt->execute([$user_id, $title, $description, $start_date, $end_date]);

    header("Location: ../views/proker/create.php?success=Program kerja berhasil ditambahkan");
    exit;
}
