<?php
// src/views/dashboard/main.php
session_start();
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header("Location: ../auth/login.php?error=Silakan login");
    exit;
}

// AMBIL DARI $_SESSION['user'], BUKAN $_SESSION['user_id']
$user     = $_SESSION['user'] ?? null;
$user_id  = $user['id'] ?? null;
$username = $user['username'] ?? 'User';

// quick stats (example queries)
$taskStmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=?");
$taskStmt->execute([$user_id]);
$totalTasks = $taskStmt->fetchColumn();

$doneStmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=?");
$doneStmt->execute([$user_id]);
$doneTasks = $doneStmt->fetchColumn();

$presStmt = $pdo->prepare("SELECT COUNT(*) FROM presensi WHERE user_id=? AND MONTH(tanggal)=MONTH(CURRENT_DATE())");
$presStmt->execute([$user_id]);
$presensiThisMonth = $presStmt->fetchColumn();

$prokerStmt = $pdo->prepare("SELECT COUNT(*) FROM proker WHERE user_id=? AND progress<100");
$prokerStmt->execute([$user_id]);
$activeProker = $prokerStmt->fetchColumn();

// recent activity (5)
$actStmt = $pdo->prepare("
    SELECT 'Tugas' as type, title as text, created_at as at
      FROM tasks WHERE user_id=?
    UNION
    SELECT 'Presensi', kegiatan, created_at
      FROM presensi WHERE user_id=?
    UNION
    SELECT 'Proker', nama, created_at
      FROM proker WHERE user_id=?
    ORDER BY at DESC
    LIMIT 8
");
$actStmt->execute([$user_id, $user_id, $user_id]);
$activities = $actStmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard — Organize App</title>

  <!-- global styles -->
  <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/style.css">
  <!-- dashboard specific -->
  <link rel="stylesheet" href="/organize-app-ocean-blue/assets/css/dashboard.css">

  <!-- Google font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">

<main class="dash-main">

  <section class="hero hero-centered">
    <h1>Good afternoon,<br><span><?= htmlspecialchars($username) ?></span></h1>
    <p class="hero-sub">Keep your team organized. Quick actions and most important updates are here.</p>

    <div class="hero-actions centered-actions">
  <a href="/organize-app-ocean-blue/src/views/tugas/create.php" class="btn btn-primary">+ Add Task</a>
  <a href="/organize-app-ocean-blue/src/views/presensi/take.php" class="btn btn-ghost">Take Presensi</a>
  <a href="/organize-app-ocean-blue/src/views/proker/create.php" class="btn btn-outline">New Proker</a>
</div>


    <div class="stats-row centered-stats">
      <div class="stat-card">
        <div class="stat-value"><?= $totalTasks ?></div>
        <div class="stat-label">Tasks</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $presensiThisMonth ?></div>
        <div class="stat-label">Presensi (this month)</div>
      </div>
      <div class="stat-card">
        <div class="stat-value"><?= $activeProker ?></div>
        <div class="stat-label">Active Proker</div>
      </div>
    </div>
  </section>

  <section class="cards-row centered-cards">
    <article class="card glass">
      <h3>Tasks</h3>
      <p>View and manage tasks. Quick add, assign, upload attachments.</p>
      <a class="card-cta" href="/organize-app-ocean-blue/src/views/tugas/index.php">Open Tasks →</a>
    </article>

    <article class="card glass">
      <h3>Presensi</h3>
      <p>Fast check-in & attendance history with export.</p>
      <a class="card-cta" href="/organize-app-ocean-blue/src/views/presensi/index.php">Open Presensi →</a>
    </article>

    <article class="card glass">
      <h3>Proker</h3>
      <p>Track program kerja with deadlines and progress bars.</p>
      <a class="card-cta" href="/organize-app-ocean-blue/src/views/proker/index.php">Open Proker →</a>
    </article>
  </section>

  <section class="recent-activity">
    <h3>Recent Activity</h3>
    <ul>
      <?php if (!$activities): ?>
        <li class="muted">No activities yet.</li>
      <?php else: foreach($activities as $act): ?>
        <li>
          <span class="act-type"><?= htmlspecialchars($act['type']) ?></span>
          <div class="act-body">
            <div class="act-text"><?= htmlspecialchars($act['text']) ?></div>
            <div class="act-time"><?= htmlspecialchars($act['at']) ?></div>
          </div>
        </li>
      <?php endforeach; endif; ?>
    </ul>
  </section>

</main>

<?php include __DIR__ . '/../tugas/add-panel.php'; ?>

<script src="/organize-app-ocean-blue/assets/js/dashboard.js"></script>
<!-- Floating Add Button -->
<button class="fab" id="openAdd">+</button>

</body>
</html>
