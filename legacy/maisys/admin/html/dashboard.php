<?php
session_start();
if (!isset($_SESSION['user_id'])) { $_SESSION['login_required']=true; header("Location:/MAI_System/legacy/maisys/index.php"); exit; }
if (!in_array($_SESSION['position'] ?? '', ['Administrator', 'Moderator', 'Conductor'], true)) { header("Location:/MAI_System/legacy/maisys/index.php"); exit; }
require_once '../../../config/db_con.php';
$count = fn($sql)=> (int)$conn->query($sql)->fetch_row()[0];
$counts=[
 'users'=>$count("SELECT COUNT(*) FROM tbl_users WHERE status!='Deleted'"),
 'songs'=>$count("SELECT COUNT(*) FROM tbl_songs"),
 'copies'=>$count("SELECT COUNT(*) FROM tbl_copies"),
 'dispensed'=>$count("SELECT COUNT(*) FROM tbl_copies WHERE status='Dispensed'")
];
$recent=$conn->query("SELECT a.audit_id,a.table_name,a.action,a.changed_at,u.full_name FROM tbl_audit_logs a LEFT JOIN tbl_users u ON u.user_id=a.changed_by ORDER BY a.changed_at DESC LIMIT 8");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Dashboard | MUSIKArch </title>
  <link rel="icon" href="/MAI_System/legacy/assets/images/maisys-logo.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/sidebar.css">
  <link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/dashboard.css">
</head>
<body>

  <!-- Sidebar -->
  <?php include '../../sidebar.php'; ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container-fluid">
      <div class="page-head"><div><h1>Administration Dashboard</h1><p>System overview and archive activity</p></div><span class="text-muted">Today: <?= date('F j, Y') ?></span></div>
      <div class="stat-grid">
        <div class="stat-card"><div><h3><?= $counts['users'] ?></h3><p>Active Users</p></div><div class="icon"><i class="fas fa-users"></i></div></div>
        <div class="stat-card"><div><h3><?= $counts['songs'] ?></h3><p>Song Titles</p></div><div class="icon"><i class="fas fa-music"></i></div></div>
        <div class="stat-card"><div><h3><?= $counts['copies'] ?></h3><p>Total Copies</p></div><div class="icon"><i class="fas fa-copy"></i></div></div>
        <div class="stat-card"><div><h3><?= $counts['dispensed'] ?></h3><p>Currently Dispensed</p></div><div class="icon"><i class="fas fa-share-from-square"></i></div></div>
      </div>
      <div class="quick-grid">
        <div class="card-panel content-pad"><div class="panel-title">Recent System Activity</div>
          <?php if($recent && $recent->num_rows): while($r=$recent->fetch_assoc()): ?>
          <div class="activity-item"><i class="fas fa-circle-dot"></i><div><strong><?= htmlspecialchars($r['action']) ?> <?= htmlspecialchars($r['table_name']) ?></strong><small><?= htmlspecialchars($r['full_name'] ?: 'System') ?> · <?= date('M j, Y h:i A', strtotime($r['changed_at'])) ?></small></div></div>
          <?php endwhile; else: ?>
          <div class="empty-state"><div class="empty-state-icon"><i class="fas fa-clock-rotate-left"></i></div><h4>No recent activity</h4><p>Actions performed in the archive will appear here.</p></div><?php endif; ?>
        </div>
        <div class="card-panel content-pad"><div class="panel-title">Quick Actions</div>
          <div class="quick-actions">
            <a class="quick-action-item" href="users.php" aria-label="Manage Users">
              <span class="quick-action-button" data-tooltip="Manage Users"><i class="fas fa-user-plus"></i></span>
              <span class="quick-action-label">Manage Users</span>
            </a>
            <a class="quick-action-item" href="reports.php" aria-label="Generate Reports">
              <span class="quick-action-button" data-tooltip="Generate Reports"><i class="fas fa-file-export"></i></span>
              <span class="quick-action-label">Generate Reports</span>
            </a>
            <a class="quick-action-item" href="archives.php" aria-label="Update Catalog">
              <span class="quick-action-button" data-tooltip="Update Catalog"><i class="fas fa-folder-plus"></i></span>
              <span class="quick-action-label">Update Catalog</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="/MAI_System/legacy/maisys/sidebar.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/MAI_System/legacy/maisys/toast.js?v=1"></script>
  <script>
    <?php if ($auto_open_modal): ?>
    document.addEventListener('DOMContentLoaded', function() {
        showMaiToast('Login Required!', 'error');
    });
    <?php endif; ?>
  </script>
</body>
</html>