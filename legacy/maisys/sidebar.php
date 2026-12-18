<?php
$position = $_SESSION['position'] ?? '';
$fullname = $_SESSION['fullname'] ?? 'User';
$base = '/MAI_System/legacy/maisys';
$roleBase = $base . '/' . strtolower($position) . '/html';
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-mark"><i class="fas fa-music"></i></div>
    <div><strong>MUSIKArch</strong><small>Music Archive</small></div>
  </div>
  <nav class="sidebar-nav">
    <?php if (in_array($position, ['Administrator', 'Moderator', 'Conductor'], true)): ?>
      <a href="<?= $base ?>/admin/html/dashboard.php"><i class="fas fa-gauge-high"></i><span>Dashboard</span></a>
      <a href="<?= $base ?>/admin/html/users.php"><i class="fas fa-users"></i><span>Users</span></a>
      <a href="<?= $base ?>/admin/html/archives.php"><i class="fas fa-sitemap"></i><span>Archive Catalog</span></a>
      <a href="<?= $base ?>/admin/html/general_settings.php"><i class="fas fa-gear"></i><span>Settings</span></a>
      <a href="<?= $base ?>/admin/html/reports.php"><i class="fas fa-chart-pie"></i><span>Reports</span></a>
      <a href="<?= $base ?>/admin/html/audit_logs.php"><i class="fas fa-clock-rotate-left"></i><span>Audit Logs</span></a>
    <?php elseif ($position === 'Custodian'): ?>
      <a href="<?= $base ?>/custodian/html/dashboard.php"><i class="fas fa-gauge-high"></i><span>Dashboard</span></a>
      <a href="<?= $base ?>/custodian/html/dispense.php"><i class="fas fa-share-from-square"></i><span>Dispense Copies</span></a>
      <a href="<?= $base ?>/custodian/html/receive.php"><i class="fas fa-box-open"></i><span>Receive Copies</span></a>
      <a href="<?= $base ?>/custodian/html/records.php"><i class="fas fa-clock-rotate-left"></i><span>Issuance Records</span></a>
      <a href="<?= $base ?>/custodian/html/inventory.php"><i class="fas fa-warehouse"></i><span>Inventory Lookup</span></a>
      <a href="<?= $base ?>/custodian/html/requests.php"><i class="fas fa-inbox"></i><span>Copy Requests</span></a>
      <a href="<?= $base ?>/member/html/catalog.php"><i class="fas fa-music"></i><span>Browse Catalog</span></a>
    <?php else: ?>
      <a href="<?= $base ?>/member/html/dashboard.php"><i class="fas fa-gauge-high"></i><span>Overview</span></a>
      <a href="<?= $base ?>/member/html/catalog.php"><i class="fas fa-music"></i><span>Browse Catalog</span></a>
      <a href="<?= $base ?>/member/html/issued_copies.php"><i class="fas fa-compact-disc"></i><span>My Issued Copies</span></a>
      <a href="<?= $base ?>/member/html/issuance_history.php"><i class="fas fa-clock-rotate-left"></i><span>Issuance History</span></a>
      <a href="<?= $base ?>/member/html/saved_scores.php"><i class="fas fa-bookmark"></i><span>Saved Scores</span></a>
      <a href="<?= $base ?>/member/html/requests.php"><i class="fas fa-paper-plane"></i><span>Copy Requests</span></a>
    <?php endif; ?>
  </nav>
  <div class="sidebar-user">
    <div class="avatar"><?= strtoupper(substr($fullname, 0, 1)) ?></div>
    <div class="user-meta"><strong><?= htmlspecialchars($fullname) ?></strong><small><?= htmlspecialchars($position) ?></small></div>
    <a href="/MAI_System/legacy/auth/logout.php" title="Logout"><i class="fas fa-right-from-bracket"></i></a>
  </div>
</aside>