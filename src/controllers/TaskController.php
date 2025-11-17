<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../views/auth/login.php");
    exit;
}

if (isset($_POST['save_task']) && ($_POST['action'] ?? '') === 'create') {

    $user_id   = $_SESSION['user']['id'];
    $title     = trim($_POST['title']);
    $desc      = trim($_POST['description']);
    $file_name = null;

    if ($title === '') {
        header("Location: ../views/tugas/create.php?error=Judul tidak boleh kosong");
        exit;
    }

    // upload file (kalau ada)
    if (!empty($_FILES['file']['name'])) {
        $uploadDir = __DIR__ . '/../../uploads/tasks/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $safeName = time() . '_' . basename($_FILES['file']['name']);
        $target   = $uploadDir . $safeName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            $file_name = $safeName;
        }
    }

    $stmt = $pdo->prepare(
        "INSERT INTO tasks (user_id, title, description, attachment)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$user_id, $title, $desc, $file_name]);

    header("Location: ../views/tugas/create.php?success=Tugas berhasil ditambahkan");
    exit;
}
