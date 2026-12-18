<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Member']);
$userId = (int) $_SESSION['user_id'];
$userName = $_SESSION['fullname'] ?? '';

$summary = $conn->prepare("
    SELECT
      (SELECT COUNT(*) FROM tbl_dispensing_items di
       JOIN tbl_dispensing d ON d.dispensing_id = di.dispensing_id
       WHERE di.returned = 0 AND
         (d.recipient_user_id = ? OR (d.recipient_user_id IS NULL AND d.recipient_name = ?))) AS issued_count,
      (SELECT COUNT(*) FROM tbl_dispensing_items di
       JOIN tbl_dispensing d ON d.dispensing_id = di.dispensing_id
       WHERE di.returned = 0 AND d.expected_return BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND
         (d.recipient_user_id = ? OR (d.recipient_user_id IS NULL AND d.recipient_name = ?))) AS due_soon_count,
      (SELECT COUNT(*) FROM tbl_member_favorites WHERE user_id = ?) AS saved_count,
      (SELECT COUNT(*) FROM vw_song_catalog) AS catalog_count
");
$summary->bind_param('isisi', $userId, $userName, $userId, $userName, $userId);
$summary->execute();
$stats = $summary->get_result()->fetch_assoc();

portalPageStart('Member Overview', 'Your music archive at a glance.');
?>
<div class="stat-grid">
  <a class="stat-card text-decoration-none text-reset" href="catalog.php"><div><h3><?= (int) $stats['catalog_count'] ?></h3><p>Scores in catalog</p></div><span class="icon"><i class="fas fa-music"></i></span></a>
  <a class="stat-card text-decoration-none text-reset" href="issued_copies.php"><div><h3><?= (int) $stats['issued_count'] ?></h3><p>My issued copies</p></div><span class="icon"><i class="fas fa-compact-disc"></i></span></a>
  <a class="stat-card text-decoration-none text-reset" href="issued_copies.php"><div><h3><?= (int) $stats['due_soon_count'] ?></h3><p>Due in 7 days</p></div><span class="icon"><i class="fas fa-calendar-days"></i></span></a>
  <a class="stat-card text-decoration-none text-reset" href="saved_scores.php"><div><h3><?= (int) $stats['saved_count'] ?></h3><p>Saved scores</p></div><span class="icon"><i class="fas fa-bookmark"></i></span></a>
</div>
<div class="card-panel content-pad">
  <div class="panel-title">Explore your archive</div>
  <div class="quick-actions">
    <a class="quick-action-item" href="catalog.php"><span class="quick-action-button"><i class="fas fa-magnifying-glass"></i></span><span class="quick-action-label">Browse Catalog</span></a>
    <a class="quick-action-item" href="issued_copies.php"><span class="quick-action-button"><i class="fas fa-compact-disc"></i></span><span class="quick-action-label">My Issued Copies</span></a>
    <a class="quick-action-item" href="requests.php"><span class="quick-action-button"><i class="fas fa-paper-plane"></i></span><span class="quick-action-label">Copy Requests</span></a>
  </div>
</div>
<?php portalPageEnd(); ?>
