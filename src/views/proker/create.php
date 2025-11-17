<?php
session_start();
require_once __DIR__ . '/../../core/auth.php';

if (!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Proker</title>
    <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/style.css">
</head>
<body>

<div class="login-container">
    <h2 style="text-align:center; margin-bottom:16px;">Tambah Program Kerja</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-msg"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <form method="POST"
      action="../../controllers/ProkerController.php">
        
        <input type="hidden" name="action" value="create">

        <input type="text" name="title" class="input-field" placeholder="Nama Proker" required>

        <textarea name="description" class="input-field" placeholder="Deskripsi proker" style="height:120px;"></textarea>

        <label>Tanggal Mulai</label>
        <input type="date" name="start_date" class="input-field">

        <label>Tanggal Selesai</label>
        <input type="date" name="end_date" class="input-field">

        <button class="btn-primary" type="submit" name="save_proker">Simpan Proker</button>
    </form>

    <div style="margin-top:10px; text-align:center;">
        <a href="../dashboard/main.php">⬅ Kembali</a>
    </div>
</div>

</body>
</html>
