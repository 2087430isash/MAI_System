<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Member']);
$userId = (int) $_SESSION['user_id'];
$userName = $_SESSION['fullname'] ?? '';
$stmt = $conn->prepare("
    SELECT d.dispensing_id, d.dispense_date, d.actual_return,
           sg.title, c.copy_no, c.voice_part, di.returned_at, di.remarks
    FROM tbl_dispensing d
    JOIN tbl_dispensing_items di ON di.dispensing_id = d.dispensing_id
    JOIN tbl_copies c ON c.copy_id = di.copy_id
    JOIN tbl_songs sg ON sg.song_id = c.song_id
    WHERE di.returned = 1 AND
      (d.recipient_user_id = ? OR (d.recipient_user_id IS NULL AND d.recipient_name = ?))
    ORDER BY di.returned_at DESC, d.dispense_date DESC
");
$stmt->bind_param('is', $userId, $userName);
$stmt->execute();
$items = $stmt->get_result();

portalPageStart('Issuance History', 'Past copies issued to you and received back into the archive.');
?>
<div class="card-panel content-pad">
  <div class="panel-title">Received Copies</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Transaction</th><th>Score</th><th>Copy</th><th>Issued</th><th>Received</th><th>Remarks</th></tr></thead><tbody>
  <?php $hasItems = false; while ($item = $items->fetch_assoc()): $hasItems = true; ?>
    <tr>
      <td>#<?= (int) $item['dispensing_id'] ?></td>
      <td><strong><?= portalEscape($item['title']) ?></strong></td>
      <td>#<?= portalEscape(sprintf('%02d', $item['copy_no'])) ?> · <?= portalEscape($item['voice_part']) ?></td>
      <td><?= portalEscape(date('M j, Y', strtotime($item['dispense_date']))) ?></td>
      <td><?= $item['returned_at'] ? portalEscape(date('M j, Y', strtotime($item['returned_at']))) : '—' ?></td>
      <td><?= portalEscape($item['remarks'] ?: '—') ?></td>
    </tr>
  <?php endwhile; if (!$hasItems): ?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-clock-rotate-left"></i></div><h4>No issuance history yet</h4><p>Copies received back from you will appear here.</p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
