<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Custodian']);

$stats = $conn->query("
    SELECT
      (SELECT COUNT(*) FROM tbl_copies WHERE status = 'Available' AND `condition` != 'Damaged') AS available_count,
      (SELECT COUNT(*) FROM tbl_dispensing_items WHERE returned = 0) AS issued_count,
      (SELECT COUNT(*) FROM tbl_dispensing_items di
       JOIN tbl_dispensing d ON d.dispensing_id = di.dispensing_id
       WHERE di.returned = 0 AND d.expected_return < CURDATE()) AS overdue_count,
      (SELECT COUNT(*) FROM tbl_copy_requests WHERE status = 'Pending') AS pending_request_count
")->fetch_assoc();
$recent = $conn->query("
    SELECT d.dispensing_id, d.recipient_name, d.dispense_date,
           sg.title, c.copy_no, c.voice_part
    FROM tbl_dispensing d
    JOIN tbl_dispensing_items di ON di.dispensing_id = d.dispensing_id
    JOIN tbl_copies c ON c.copy_id = di.copy_id
    JOIN tbl_songs sg ON sg.song_id = c.song_id
    ORDER BY d.dispense_date DESC, di.item_id DESC
    LIMIT 8
");

portalPageStart('Custodian Overview', 'Track issued copies and manage archive activity.');
?>
<div class="stat-grid">
  <a class="stat-card text-decoration-none text-reset" href="inventory.php"><div><h3><?= (int) $stats['available_count'] ?></h3><p>Available copies</p></div><span class="icon"><i class="fas fa-boxes-stacked"></i></span></a>
  <a class="stat-card text-decoration-none text-reset" href="receive.php"><div><h3><?= (int) $stats['issued_count'] ?></h3><p>Currently issued</p></div><span class="icon"><i class="fas fa-share-from-square"></i></span></a>
  <a class="stat-card text-decoration-none text-reset" href="receive.php"><div><h3><?= (int) $stats['overdue_count'] ?></h3><p>Past expected date</p></div><span class="icon"><i class="fas fa-calendar-xmark"></i></span></a>
  <a class="stat-card text-decoration-none text-reset" href="requests.php"><div><h3><?= (int) $stats['pending_request_count'] ?></h3><p>Requests to review</p></div><span class="icon"><i class="fas fa-inbox"></i></span></a>
</div>
<div class="card-panel content-pad mb-3">
  <div class="panel-title">Circulation actions</div>
  <div class="quick-actions">
    <a class="quick-action-item" href="dispense.php"><span class="quick-action-button"><i class="fas fa-share-from-square"></i></span><span class="quick-action-label">Dispense Copies</span></a>
    <a class="quick-action-item" href="receive.php"><span class="quick-action-button"><i class="fas fa-box-open"></i></span><span class="quick-action-label">Receive Copies</span></a>
    <a class="quick-action-item" href="inventory.php"><span class="quick-action-button"><i class="fas fa-magnifying-glass"></i></span><span class="quick-action-label">Inventory Lookup</span></a>
  </div>
</div>
<div class="card-panel content-pad">
  <div class="panel-title">Recent issuance activity <a class="btn btn-sm btn-outline-secondary" href="records.php">View all records</a></div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Transaction</th><th>Recipient</th><th>Score</th><th>Copy</th><th>Issued</th></tr></thead><tbody>
  <?php $hasRecent = false; while ($row = $recent->fetch_assoc()): $hasRecent = true; ?>
    <tr><td>#<?= (int) $row['dispensing_id'] ?></td><td><?= portalEscape($row['recipient_name']) ?></td><td><?= portalEscape($row['title']) ?></td><td>#<?= portalEscape(sprintf('%02d', $row['copy_no'])) ?> · <?= portalEscape($row['voice_part']) ?></td><td><?= portalEscape(date('M j, Y', strtotime($row['dispense_date']))) ?></td></tr>
  <?php endwhile; if (!$hasRecent): ?><tr><td colspan="5" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-clock-rotate-left"></i></div><h4>No issuance activity</h4><p>Dispensing transactions will appear here.</p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
