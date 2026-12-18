<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Custodian']);
$query = portalStringInput($_GET['q'] ?? null);
$sql = "
    SELECT d.dispensing_id, d.recipient_name, d.purpose, d.dispense_date,
           d.expected_return, d.status, u.full_name AS issuer,
           COUNT(di.item_id) AS item_count,
           SUM(CASE WHEN di.returned = 1 THEN 1 ELSE 0 END) AS received_count,
           GROUP_CONCAT(CONCAT(sg.title, ' · #', LPAD(c.copy_no, 2, '0')) ORDER BY sg.title SEPARATOR ', ') AS copy_list
    FROM tbl_dispensing d
    JOIN tbl_users u ON u.user_id = d.issued_by
    LEFT JOIN tbl_dispensing_items di ON di.dispensing_id = d.dispensing_id
    LEFT JOIN tbl_copies c ON c.copy_id = di.copy_id
    LEFT JOIN tbl_songs sg ON sg.song_id = c.song_id
";
if ($query !== '') {
    $sql .= " WHERE d.recipient_name LIKE ? OR CAST(d.dispensing_id AS CHAR) LIKE ? OR sg.title LIKE ?";
}
$sql .= ' GROUP BY d.dispensing_id, d.recipient_name, d.purpose, d.dispense_date,
          d.expected_return, d.status, u.full_name
          ORDER BY d.dispense_date DESC';
$stmt = $conn->prepare($sql);
if ($query !== '') {
    $like = '%' . $query . '%';
    $stmt->bind_param('sss', $like, $like, $like);
}
$stmt->execute();
$records = $stmt->get_result();

portalPageStart('Issuance Records', 'Review and search all copy issuance transactions.');
?>
<form method="get" class="card-panel content-pad mb-3 d-flex gap-2">
  <input name="q" value="<?= portalEscape($query) ?>" class="form-control" placeholder="Search recipient, transaction, or score" aria-label="Search issuance records">
  <button class="btn btn-gold">Search</button>
  <?php if ($query !== ''): ?><a class="btn btn-outline-secondary d-flex align-items-center" href="records.php">Clear</a><?php endif; ?>
</form>
<div class="card-panel content-pad">
  <div class="panel-title">Transactions</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Transaction</th><th>Recipient</th><th>Copies</th><th>Issued</th><th>Expected</th><th>Status</th><th>Issued by</th></tr></thead><tbody>
  <?php $hasRecords = false; while ($record = $records->fetch_assoc()): $hasRecords = true; ?>
    <tr>
      <td>#<?= (int) $record['dispensing_id'] ?><small class="d-block text-muted"><?= portalEscape($record['purpose'] ?: '') ?></small></td>
      <td><?= portalEscape($record['recipient_name']) ?></td>
      <td><?= (int) $record['received_count'] ?>/<?= (int) $record['item_count'] ?> received<small class="d-block text-muted"><?= portalEscape($record['copy_list'] ?: 'No copies') ?></small></td>
      <td><?= portalEscape(date('M j, Y', strtotime($record['dispense_date']))) ?></td>
      <td><?= $record['expected_return'] ? portalEscape(date('M j, Y', strtotime($record['expected_return']))) : '—' ?></td>
      <td><span class="badge <?= $record['status'] === 'Returned' ? 'text-bg-success' : ($record['status'] === 'Overdue' ? 'text-bg-danger' : 'text-bg-warning') ?>"><?= portalEscape($record['status']) ?></span></td>
      <td><?= portalEscape($record['issuer']) ?></td>
    </tr>
  <?php endwhile; if (!$hasRecords): ?><tr><td colspan="7" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-clock-rotate-left"></i></div><h4>No issuance records found</h4><p><?= $query !== '' ? 'Try another search.' : 'Transactions will appear here after copies are dispensed.' ?></p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
