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
    <title>Take Presensi</title>
    <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/style.css">
</head>
<body>

<div class="login-container">
    <h2 style="text-align:center; margin-bottom:16px;">Take Presensi</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-msg"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <form method="POST"
      action="../../controllers/PresensiController.php">
        
        <input type="hidden" name="action" value="take">

        <label>Status</label>
        <select name="status" class="input-field" required>
            <option value="hadir">Hadir</option>
            <option value="izin">Izin</option>
            <option value="alpha">Alpha</option>
        </select>

        <button class="btn-primary" type="submit" name="save_presensi">Simpan Presensi</button>
    </form>

    <div style="margin-top:10px; text-align:center;">
        <a href="../dashboard/main.php">⬅ Kembali</a>
    </div>
</div>

</body>
</html>
