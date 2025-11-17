<?php
session_start();
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/style.css">
</head>
<body>


<div class="content">
    <h2>Daftar Tugas</h2>

    <a href="create.php" class="btn-primary" style="margin-bottom:14px; display:inline-block;">
        + Tambah Tugas
    </a>

    <table class="table">
        <tr>
            <th>Judul</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>

        <?php if (!$data): ?>
            <tr><td colspan="3">Belum ada data.</td></tr>
        <?php else: ?>
            <?php foreach($data as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-sm">Edit</a>
                        <a href="../../controllers/TaskController.php?delete=<?= $row['id'] ?>" class="btn-sm-danger"
                           onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

</div>
</body>
</html>
