<?php
session_start();
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM presensi WHERE user_id=? ORDER BY tanggal DESC");
$stmt->execute([$user_id]);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Presensi</title>
    <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/style.css">
</head>
<body>


<div class="content">
    <h2>Daftar Presensi</h2>
    <a href="create.php" class="btn-primary">+ Tambah Presensi</a>

    <table class="table" style="margin-top:14px;">
        <tr>
            <th>Kegiatan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php if (!$rows): ?>
            <tr><td colspan="4">Belum ada presensi.</td></tr>
        <?php else: ?>
            <?php foreach($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['kegiatan']) ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td>
                        <a class="btn-sm" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a class="btn-sm-danger"
                           onclick="return confirm('Yakin hapus?')"
                           href="../../controllers/PresensiController.php?action=delete&id=<?= $row['id'] ?>">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
