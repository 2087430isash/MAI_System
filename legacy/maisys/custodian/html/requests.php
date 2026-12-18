<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Custodian']);
$custodianId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!portalVerifyCsrf($_POST['csrf_token'] ?? null)) {
        portalSetFlash('Your session expired. Please try again.', 'error');
    } else {
        $requestId = portalIntegerInput($_POST['request_id'] ?? null);
        $action = portalStringInput($_POST['action'] ?? null);
        if ($requestId < 1 || !in_array($action, ['approve', 'decline'], true)) {
            portalSetFlash('That request action could not be completed.', 'error');
        } elseif ($action === 'approve') {
            $stmt = $conn->prepare("
                UPDATE tbl_copy_requests AS r
                SET status = 'Approved', reviewed_by = ?, reviewed_at = NOW()
                WHERE r.request_id = ? AND r.status = 'Pending'
                  AND EXISTS (
                    SELECT 1 FROM tbl_copies c
                    WHERE c.song_id = r.song_id AND c.status = 'Available' AND c.`condition` != 'Damaged'
                  )
            ");
            $stmt->bind_param('ii', $custodianId, $requestId);
            $stmt->execute();
            portalSetFlash(
                $stmt->affected_rows ? 'Request approved. No copy is reserved; dispense it when ready.' : 'Unable to approve: the request may no longer be pending or no eligible copy is available.',
                $stmt->affected_rows ? 'success' : 'error'
            );
        } else {
            $stmt = $conn->prepare("UPDATE tbl_copy_requests SET status = 'Declined', reviewed_by = ?, reviewed_at = NOW() WHERE request_id = ? AND status = 'Pending'");
            $stmt->bind_param('ii', $custodianId, $requestId);
            $stmt->execute();
            portalSetFlash($stmt->affected_rows ? 'Request declined.' : 'That request is no longer pending.', $stmt->affected_rows ? 'success' : 'error');
        }
    }
    header('Location: requests.php');
    exit;
}

$requests = $conn->query("
    SELECT r.request_id, r.request_note, r.status, r.created_at,
           u.user_id, u.full_name, sg.title, sg.song_id,
           (SELECT COUNT(*) FROM tbl_copies c
            WHERE c.song_id = sg.song_id AND c.status = 'Available' AND c.`condition` != 'Damaged') AS available_copies
    FROM tbl_copy_requests r
    JOIN tbl_users u ON u.user_id = r.user_id
    JOIN tbl_songs sg ON sg.song_id = r.song_id
    ORDER BY r.status = 'Pending' DESC, r.created_at DESC
");

portalPageStart('Copy Requests', 'Review Member requests. Approval does not reserve a copy.');
?>
<div class="alert alert-info">Approving a request confirms it can be issued, but does not reserve inventory. Use Dispense Copies to record issuance.</div>
<div class="card-panel content-pad">
  <div class="panel-title">Member requests</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Member</th><th>Score</th><th>Available</th><th>Note</th><th>Requested</th><th>Status / Action</th></tr></thead><tbody>
  <?php $hasRequests = false; while ($request = $requests->fetch_assoc()): $hasRequests = true; ?>
    <tr>
      <td><?= portalEscape($request['full_name']) ?></td>
      <td><strong><?= portalEscape($request['title']) ?></strong></td>
      <td><span class="badge <?= (int) $request['available_copies'] > 0 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= (int) $request['available_copies'] ?></span></td>
      <td><?= portalEscape($request['request_note'] ?: '—') ?></td>
      <td><?= portalEscape(date('M j, Y', strtotime($request['created_at']))) ?></td>
      <td>
        <?php if ($request['status'] === 'Pending'): ?>
          <div class="d-flex gap-1">
            <form method="post"><input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>"><input type="hidden" name="request_id" value="<?= (int) $request['request_id'] ?>"><input type="hidden" name="action" value="approve"><button class="btn btn-sm btn-outline-success" <?= (int) $request['available_copies'] < 1 ? 'disabled' : '' ?>>Approve</button></form>
            <form method="post"><input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>"><input type="hidden" name="request_id" value="<?= (int) $request['request_id'] ?>"><input type="hidden" name="action" value="decline"><button class="btn btn-sm btn-outline-danger">Decline</button></form>
          </div>
        <?php else: ?>
          <span class="badge <?= $request['status'] === 'Approved' ? 'text-bg-success' : ($request['status'] === 'Declined' ? 'text-bg-danger' : 'text-bg-secondary') ?>"><?= portalEscape($request['status']) ?></span>
          <?php if ($request['status'] === 'Approved'): ?><a class="btn btn-sm btn-outline-secondary ms-1" href="dispense.php?member_id=<?= (int) $request['user_id'] ?>&amp;song_id=<?= (int) $request['song_id'] ?>">Issue</a><?php endif; ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; if (!$hasRequests): ?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-inbox"></i></div><h4>No copy requests</h4><p>Member requests will appear here.</p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
