<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Member']);
$userId = (int) $_SESSION['user_id'];
$userName = $_SESSION['fullname'] ?? '';
$stmt = $conn->prepare("
    SELECT d.dispensing_id, d.dispense_date, d.expected_return, d.purpose,
           sg.title, c.copy_no, c.voice_part, di.item_id
    FROM tbl_dispensing d
    JOIN tbl_dispensing_items di ON di.dispensing_id = d.dispensing_id
    JOIN tbl_copies c ON c.copy_id = di.copy_id
    JOIN tbl_songs sg ON sg.song_id = c.song_id
    WHERE di.returned = 0 AND
      (d.recipient_user_id = ? OR (d.recipient_user_id IS NULL AND d.recipient_name = ?))
    ORDER BY d.expected_return IS NULL, d.expected_return, d.dispense_date DESC
");
$stmt->bind_param('is', $userId, $userName);
$stmt->execute();
$items = $stmt->get_result();

portalPageStart('My Issued Copies', 'Copies currently recorded as issued to you.');
?>
<div class="card-panel content-pad">
  <div class="panel-title">Currently Issued</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Transaction</th><th>Score</th><th>Copy</th><th>Issued</th><th>Expected return</th><th>Status</th></tr></thead><tbody>
  <?php $hasItems = false; while ($item = $items->fetch_assoc()): $hasItems = true; $overdue = $item['expected_return'] && $item['expected_return'] < date('Y-m-d'); ?>
    <tr>
      <td>#<?= (int) $item['dispensing_id'] ?></td>
      <td><strong><?= portalEscape($item['title']) ?></strong></td>
      <td>#<?= portalEscape(sprintf('%02d', $item['copy_no'])) ?> · <?= portalEscape($item['voice_part']) ?></td>
      <td><?= portalEscape(date('M j, Y', strtotime($item['dispense_date']))) ?></td>
      <td><?= $item['expected_return'] ? portalEscape(date('M j, Y', strtotime($item['expected_return']))) : '—' ?></td>
      <td><span class="badge <?= $overdue ? 'text-bg-danger' : 'text-bg-warning' ?>"><?= $overdue ? 'Overdue' : 'Issued' ?></span></td>
    </tr>
  <?php endwhile; if (!$hasItems): ?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-compact-disc"></i></div><h4>No issued copies</h4><p>Copies issued to you will appear here.</p><a class="btn btn-gold" href="catalog.php">Browse Catalog</a></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
