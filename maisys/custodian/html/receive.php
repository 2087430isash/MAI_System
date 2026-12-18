<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Custodian']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!portalVerifyCsrf($_POST['csrf_token'] ?? null)) {
        portalSetFlash('Your session expired. Please try again.', 'error');
    } else {
        $itemId = portalIntegerInput($_POST['item_id'] ?? null);
        $remarks = portalStringInput($_POST['remarks'] ?? null);
        $condition = portalStringInput($_POST['condition'] ?? null);
        if (!in_array($condition, ['Excellent', 'Good', 'Damaged'], true)) {
            portalSetFlash('Choose a valid copy condition.', 'error');
        } else {
            try {
                $conn->begin_transaction();
                $stmt = $conn->prepare('UPDATE tbl_dispensing_items SET returned = 1, remarks = ? WHERE item_id = ? AND returned = 0');
                $stmt->bind_param('si', $remarks, $itemId);
                $stmt->execute();
                if (!$stmt->affected_rows) {
                    $conn->rollback();
                    portalSetFlash('That issued copy could not be found or was already received.', 'error');
                } else {
                    $updateCondition = $conn->prepare('UPDATE tbl_copies c JOIN tbl_dispensing_items di ON di.copy_id = c.copy_id SET c.`condition` = ? WHERE di.item_id = ?');
                    $updateCondition->bind_param('si', $condition, $itemId);
                    $updateCondition->execute();
                    $conn->commit();
                    portalSetFlash('Copy marked as received.');
                }
            } catch (mysqli_sql_exception $e) {
                $conn->rollback();
                error_log('Receiving copy failed: ' . $e->getMessage());
                portalSetFlash('Unable to record the received copy.', 'error');
            }
        }
    }
    header('Location: receive.php');
    exit;
}

$items = $conn->query("
    SELECT di.item_id, d.dispensing_id, d.recipient_name, d.expected_return,
           sg.title, c.copy_no, c.voice_part, c.`condition`,
           IF(d.expected_return < CURDATE(), 1, 0) AS is_overdue
    FROM tbl_dispensing d
    JOIN tbl_dispensing_items di ON di.dispensing_id = d.dispensing_id
    JOIN tbl_copies c ON c.copy_id = di.copy_id
    JOIN tbl_songs sg ON sg.song_id = c.song_id
    WHERE di.returned = 0
    ORDER BY is_overdue DESC, d.expected_return IS NULL, d.expected_return, d.dispense_date DESC
");

portalPageStart('Receive Copies', 'Record copies received back and update their condition if needed.');
?>
<div class="card-panel content-pad">
  <div class="panel-title">Currently Issued Copies</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Transaction</th><th>Recipient</th><th>Score / Copy</th><th>Voice</th><th>Expected</th><th>Condition</th><th>Action</th></tr></thead><tbody>
  <?php $hasItems = false; while ($item = $items->fetch_assoc()): $hasItems = true; ?>
    <tr>
      <td>#<?= (int) $item['dispensing_id'] ?></td>
      <td><?= portalEscape($item['recipient_name']) ?></td>
      <td><?= portalEscape($item['title']) ?> · #<?= portalEscape(sprintf('%02d', $item['copy_no'])) ?></td>
      <td><?= portalEscape($item['voice_part']) ?></td>
      <td><?= $item['expected_return'] ? '<span class="badge ' . ($item['is_overdue'] ? 'text-bg-danger' : 'text-bg-secondary') . '">' . portalEscape(date('M j, Y', strtotime($item['expected_return']))) . '</span>' : '—' ?></td>
      <td><?= portalEscape($item['condition']) ?></td>
      <td><form method="post" class="d-flex gap-1"><input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>"><input type="hidden" name="item_id" value="<?= (int) $item['item_id'] ?>"><select name="condition" class="form-select form-select-sm" aria-label="Received condition"><?php foreach (['Excellent', 'Good', 'Damaged'] as $condition): ?><option <?= $item['condition'] === $condition ? 'selected' : '' ?>><?= $condition ?></option><?php endforeach; ?></select><input name="remarks" maxlength="100" class="form-control form-control-sm" placeholder="Remarks" aria-label="Return remarks"><button class="btn btn-sm btn-outline-success">Receive</button></form></td>
    </tr>
  <?php endwhile; if (!$hasItems): ?><tr><td colspan="7" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-box-open"></i></div><h4>No copies to receive</h4><p>All currently issued copies have been received.</p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
