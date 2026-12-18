<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Member']);
$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!portalVerifyCsrf($_POST['csrf_token'] ?? null)) {
        portalSetFlash('Your session expired. Please try again.', 'error');
    } else {
        $action = $_POST['action'] ?? '';
        $songId = portalIntegerInput($_POST['song_id'] ?? null);
        if ($action === 'create' && $songId > 0) {
            $note = portalStringInput($_POST['request_note'] ?? null);
            $activeRequest = $conn->prepare("SELECT request_id FROM tbl_copy_requests WHERE user_id = ? AND song_id = ? AND status IN ('Pending', 'Approved') LIMIT 1");
            $activeRequest->bind_param('ii', $userId, $songId);
            $activeRequest->execute();
            if ($activeRequest->get_result()->fetch_assoc()) {
                portalSetFlash('You already have an active request for that score.', 'error');
            } else {
                $stmt = $conn->prepare("INSERT INTO tbl_copy_requests(user_id, song_id, request_note, status) VALUES(?, ?, ?, 'Pending')");
                try {
                    $stmt->bind_param('iis', $userId, $songId, $note);
                    $stmt->execute();
                    portalSetFlash('Your copy request was sent to the Custodian.');
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        portalSetFlash('You already have an active request for that score.', 'error');
                    } else {
                        error_log('Member copy request failed: ' . $e->getMessage());
                        portalSetFlash('Unable to send the copy request.', 'error');
                    }
                }
            }
        } elseif ($action === 'cancel') {
            $requestId = portalIntegerInput($_POST['request_id'] ?? null);
            $stmt = $conn->prepare("UPDATE tbl_copy_requests SET status = 'Cancelled' WHERE request_id = ? AND user_id = ? AND status IN ('Pending', 'Approved')");
            $stmt->bind_param('ii', $requestId, $userId);
            $stmt->execute();
            portalSetFlash($stmt->affected_rows ? 'Request cancelled.' : 'That pending request could not be found.', $stmt->affected_rows ? 'success' : 'error');
        } else {
            portalSetFlash('Choose a score before sending a request.', 'error');
        }
    }
    header('Location: requests.php');
    exit;
}

$songs = $conn->query("
    SELECT sg.song_id, sg.title, sg.composer
    FROM tbl_songs sg
    ORDER BY sg.title, sg.composer
");
$stmt = $conn->prepare("
    SELECT r.request_id, r.request_note, r.status, r.created_at, r.reviewed_at,
           sg.title, sg.composer
    FROM tbl_copy_requests r
    JOIN tbl_songs sg ON sg.song_id = r.song_id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->bind_param('i', $userId);
$stmt->execute();
$requests = $stmt->get_result();

portalPageStart('Copy Requests', 'Ask the Custodian to review a score request.');
?>
<div class="alert alert-info">Requests are reviewed by the Custodian. Sending a request does not reserve or hold a copy.</div>
<form method="post" class="card-panel content-pad mb-3">
  <input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>">
  <input type="hidden" name="action" value="create">
  <label class="form-label" for="requestSong">Score</label>
  <select id="requestSong" name="song_id" class="form-select mb-3" required><option value="">Select a score</option>
    <?php while ($song = $songs->fetch_assoc()): ?><option value="<?= (int) $song['song_id'] ?>"><?= portalEscape($song['title']) ?><?= $song['composer'] ? ' · ' . portalEscape($song['composer']) : '' ?></option><?php endwhile; ?>
  </select>
  <label class="form-label" for="requestNote">Note <span class="text-muted">(optional)</span></label>
  <textarea id="requestNote" name="request_note" maxlength="255" class="form-control mb-3" rows="2" placeholder="Add a short note for the Custodian"></textarea>
  <button class="btn btn-gold"><i class="fas fa-paper-plane me-2"></i>Send Request</button>
</form>
<div class="card-panel content-pad">
  <div class="panel-title">Your Requests</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Score</th><th>Requested</th><th>Status</th><th>Your note</th><th></th></tr></thead><tbody>
  <?php $hasRequests = false; while ($request = $requests->fetch_assoc()): $hasRequests = true; ?>
    <tr>
      <td><strong><?= portalEscape($request['title']) ?></strong><small class="d-block text-muted"><?= portalEscape($request['composer'] ?: '') ?></small></td>
      <td><?= portalEscape(date('M j, Y', strtotime($request['created_at']))) ?></td>
      <td><span class="badge <?= $request['status'] === 'Approved' ? 'text-bg-success' : ($request['status'] === 'Declined' ? 'text-bg-danger' : 'text-bg-secondary') ?>"><?= portalEscape($request['status']) ?></span></td>
      <td><?= portalEscape($request['request_note'] ?: '—') ?></td>
      <td><?php if (in_array($request['status'], ['Pending', 'Approved'], true)): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>"><input type="hidden" name="action" value="cancel"><input type="hidden" name="request_id" value="<?= (int) $request['request_id'] ?>"><button class="btn btn-sm btn-outline-secondary">Cancel</button></form><?php endif; ?></td>
    </tr>
  <?php endwhile; if (!$hasRequests): ?><tr><td colspan="5" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-paper-plane"></i></div><h4>No copy requests</h4><p>Your submitted requests will appear here.</p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
