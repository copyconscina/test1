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
    <title>Add Task</title>
    <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/style.css">
</head>
<body>

<div class="login-container">
    <h2 style="text-align:center; margin-bottom:16px;">Tambah Tugas</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-msg"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-msg"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <form method="POST" 
      action="../../controllers/TaskController.php"
      enctype="multipart/form-data">


        <input type="hidden" name="action" value="create">

        <input type="text" name="title" class="input-field" placeholder="Judul tugas" required>

        <textarea name="description" class="input-field" placeholder="Deskripsi tugas" style="height:120px;"></textarea>

        <label>Lampiran (opsional)</label>
        <input type="file" name="file" class="input-field">

        <button class="btn-primary" type="submit" name="save_task">Simpan Tugas</button>
    </form>

    <div style="margin-top:10px; text-align:center;">
        <a href="../dashboard/main.php">⬅ Kembali</a>
    </div>
</div>

</body>
</html>
