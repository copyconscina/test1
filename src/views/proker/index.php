<?php
session_start();
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM proker WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Proker</title>
    <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/style.css">
</head>
<body>


<div class="content">
    <h2>Daftar Program Kerja</h2>
    <a href="create.php" class="btn-primary">+ Tambah Proker</a>

    <table class="table" style="margin-top:14px;">
        <tr>
            <th>Nama</th>
            <th>Penanggung Jawab</th>
            <th>Progress</th>
            <th>Deadline</th>
            <th>Aksi</th>
        </tr>

        <?php if (!$rows): ?>
            <tr><td colspan="5">Belum ada proker.</td></tr>
        <?php else: ?>
            <?php foreach($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['penanggung_jawab']) ?></td>
                    <td><?= $row['progress'] ?>%</td>
                    <td><?= $row['deadline'] ?></td>
                    <td>
                        <a class="btn-sm" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a class="btn-sm-danger"
                           onclick="return confirm('Yakin hapus?')"
                           href="../../controllers/ProkerController.php?action=delete&id=<?= $row['id'] ?>">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

</div>
</body>
</html>

