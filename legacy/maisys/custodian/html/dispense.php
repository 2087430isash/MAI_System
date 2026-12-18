<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Custodian']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!portalVerifyCsrf($_POST['csrf_token'] ?? null)) {
        portalSetFlash('Your session expired. Please try again.', 'error');
    } else {
        $recipientName = portalStringInput($_POST['recipient_name'] ?? null);
        $recipientId = portalIntegerInput($_POST['recipient_user_id'] ?? null);
        $purpose = portalStringInput($_POST['purpose'] ?? null);
        $expectedReturn = portalStringInput($_POST['expected_return'] ?? null);
        $submittedCopyIds = $_POST['copy_ids'] ?? [];
        $copyIds = [];
        if (is_array($submittedCopyIds)) {
            foreach ($submittedCopyIds as $submittedCopyId) {
                $copyId = portalIntegerInput($submittedCopyId);
                if ($copyId > 0) {
                    $copyIds[] = $copyId;
                }
            }
        }
        $copyIds = array_values(array_unique($copyIds));

        if ($recipientId > 0) {
            $member = $conn->prepare("SELECT full_name FROM tbl_users WHERE user_id = ? AND position = 'Member' AND status = 'Active'");
            $member->bind_param('i', $recipientId);
            $member->execute();
            $memberRow = $member->get_result()->fetch_assoc();
            if ($memberRow) {
                $recipientName = $memberRow['full_name'];
            } else {
                $recipientId = 0;
            }
        }

        if ($recipientName === '' || !$copyIds || count($copyIds) > 100) {
            portalSetFlash('Enter a recipient and select between 1 and 100 available copies.', 'error');
        } else {
            try {
                $conn->begin_transaction();
                $songIds = [];
                $copyCheck = $conn->prepare("SELECT song_id, status, `condition` FROM tbl_copies WHERE copy_id = ? FOR UPDATE");
                foreach ($copyIds as $copyId) {
                    $copyCheck->bind_param('i', $copyId);
                    $copyCheck->execute();
                    $copy = $copyCheck->get_result()->fetch_assoc();
                    if (!$copy || $copy['status'] !== 'Available' || $copy['condition'] === 'Damaged') {
                        throw new RuntimeException('One or more selected copies are no longer available.');
                    }
                    $songIds[] = (int) $copy['song_id'];
                }

                $recipientIdValue = $recipientId > 0 ? $recipientId : null;
                $expectedValue = $expectedReturn !== '' ? $expectedReturn : null;
                $issuedBy = (int) $_SESSION['user_id'];
                $insert = $conn->prepare("INSERT INTO tbl_dispensing(recipient_name, recipient_user_id, purpose, expected_return, issued_by, status) VALUES(?, ?, ?, ?, ?, 'Dispensed')");
                $insert->bind_param('sissi', $recipientName, $recipientIdValue, $purpose, $expectedValue, $issuedBy);
                $insert->execute();
                $dispensingId = $conn->insert_id;
                $itemInsert = $conn->prepare('INSERT INTO tbl_dispensing_items(dispensing_id, copy_id) VALUES(?, ?)');
                foreach ($copyIds as $copyId) {
                    $itemInsert->bind_param('ii', $dispensingId, $copyId);
                    $itemInsert->execute();
                }

                if ($recipientId > 0) {
                    $fulfill = $conn->prepare("UPDATE tbl_copy_requests SET status = 'Fulfilled', reviewed_by = ?, reviewed_at = NOW() WHERE user_id = ? AND song_id = ? AND status IN ('Pending', 'Approved')");
                    foreach (array_unique($songIds) as $songId) {
                        $fulfill->bind_param('iii', $issuedBy, $recipientId, $songId);
                        $fulfill->execute();
                    }
                }
                $conn->commit();
                portalSetFlash('Copies dispensed successfully.');
            } catch (mysqli_sql_exception $e) {
                $conn->rollback();
                error_log('Copy dispensing failed: ' . $e->getMessage());
                portalSetFlash('Copies could not be dispensed. Verify the selected copies and try again.', 'error');
            } catch (RuntimeException $e) {
                $conn->rollback();
                portalSetFlash($e->getMessage(), 'error');
            }
        }
    }
    header('Location: dispense.php');
    exit;
}

$members = $conn->query("SELECT user_id, full_name FROM tbl_users WHERE position = 'Member' AND status = 'Active' ORDER BY full_name");
$available = $conn->query("
    SELECT c.copy_id, c.copy_no, c.voice_part, sg.song_id, sg.title, sg.composer,
           s.section_code, g.genre_no, b.box_no, c.`condition`
    FROM tbl_copies c
    JOIN tbl_songs sg ON sg.song_id = c.song_id
    JOIN tbl_boxes b ON b.box_id = sg.box_id
    JOIN tbl_genres g ON g.genre_id = b.genre_id
    JOIN tbl_sections s ON s.section_id = g.section_id
    WHERE c.status = 'Available' AND c.`condition` != 'Damaged'
    ORDER BY sg.title, c.copy_no
");
$memberId = portalIntegerInput($_GET['member_id'] ?? null);
$songId = portalIntegerInput($_GET['song_id'] ?? null);

portalPageStart('Dispense Copies', 'Record copies issued to a recipient.');
?>
<form method="post" class="card-panel content-pad">
  <input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>">
  <div class="row g-3 mb-3">
    <div class="col-md-6"><label class="form-label" for="recipientName">Recipient name</label><input id="recipientName" name="recipient_name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label" for="recipientUser">Link to Member account <span class="text-muted">(optional)</span></label>
      <select id="recipientUser" name="recipient_user_id" class="form-select"><option value="0">No linked account</option><?php while ($member = $members->fetch_assoc()): ?><option value="<?= (int) $member['user_id'] ?>" <?= $memberId === (int) $member['user_id'] ? 'selected' : '' ?>><?= portalEscape($member['full_name']) ?></option><?php endwhile; ?></select>
    </div>
    <div class="col-md-6"><label class="form-label" for="expectedReturn">Expected return date</label><input id="expectedReturn" name="expected_return" type="date" min="<?= date('Y-m-d') ?>" class="form-control"></div>
    <div class="col-md-6"><label class="form-label" for="purpose">Purpose <span class="text-muted">(optional)</span></label><input id="purpose" name="purpose" maxlength="150" class="form-control"></div>
  </div>
  <div class="panel-title">Available copies</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Select</th><th>Reference</th><th>Score</th><th>Copy / Voice</th><th>Condition</th></tr></thead><tbody>
  <?php $hasAvailable = false; while ($copy = $available->fetch_assoc()): $hasAvailable = true; ?>
    <tr>
      <td><input type="checkbox" class="form-check-input" name="copy_ids[]" value="<?= (int) $copy['copy_id'] ?>" <?= $songId === (int) $copy['song_id'] ? 'checked' : '' ?>></td>
      <td><?= portalEscape(sprintf('%s-%02d-%02d-%02d', $copy['section_code'], $copy['genre_no'], $copy['box_no'], $copy['copy_no'])) ?></td>
      <td><strong><?= portalEscape($copy['title']) ?></strong><small class="d-block text-muted"><?= portalEscape($copy['composer'] ?: '') ?></small></td>
      <td>#<?= portalEscape(sprintf('%02d', $copy['copy_no'])) ?> · <?= portalEscape($copy['voice_part']) ?></td>
      <td><?= portalEscape($copy['condition']) ?></td>
    </tr>
  <?php endwhile; if (!$hasAvailable): ?><tr><td colspan="5" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-box-open"></i></div><h4>No available copies</h4><p>Eligible available copies will appear here.</p></div></td></tr><?php endif; ?>
  </tbody></table></div>
  <button class="btn btn-gold mt-3" <?= !$hasAvailable ? 'disabled' : '' ?>><i class="fas fa-share-from-square me-2"></i>Confirm Dispensing</button>
</form>
<script>
document.getElementById('recipientUser').addEventListener('change', function () {
  const selected = this.options[this.selectedIndex];
  if (this.value !== '0') document.getElementById('recipientName').value = selected.text;
});
if (document.getElementById('recipientUser').value !== '0') {
  document.getElementById('recipientUser').dispatchEvent(new Event('change'));
}
</script>
<?php portalPageEnd(); ?>
