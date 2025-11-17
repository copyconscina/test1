<?php
require_once __DIR__ . '/../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

if (isset($_POST['create_task'])) {

    $user_id    = $_SESSION['user_id'];
    $title      = trim($_POST['title']);
    $desc       = $_POST['description'] ?? null;
    $deadline   = $_POST['deadline'] ?? null;
    $filePath   = null;

    // Handle file upload
    if (!empty($_FILES['file']['name'])) {
        $uploadDir = __DIR__ . "/../uploads/tasks/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['file']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            $filePath = "uploads/tasks/" . $fileName;
        }
    }

    $query = "INSERT INTO tasks (user_id, title, description, deadline, file_path, created_at)
              VALUES (?, ?, ?, ?, ?, NOW())";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$user_id, $title, $desc, $deadline, $filePath]);

    header("Location: /organize-app-ocean-blue/src/views/tugas/index.php?success=created");
    exit;
}

echo "Invalid Request";
