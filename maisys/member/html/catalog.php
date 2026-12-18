<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Member', 'Custodian']);
$isMember = $_SESSION['position'] === 'Member';
$userId = (int) $_SESSION['user_id'];
$query = portalStringInput($_GET['q'] ?? null);

if ($isMember && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!portalVerifyCsrf($_POST['csrf_token'] ?? null)) {
        portalSetFlash('Your session expired. Please try again.', 'error');
    } else {
        $songId = portalIntegerInput($_POST['song_id'] ?? null);
        $action = $_POST['action'] ?? '';
        if ($songId < 1 || !in_array($action, ['save', 'remove', 'request'], true)) {
            portalSetFlash('That catalog action could not be completed.', 'error');
        } elseif ($action === 'save' || $action === 'remove') {
            $songCheck = $conn->prepare('SELECT song_id FROM tbl_songs WHERE song_id = ?');
            $songCheck->bind_param('i', $songId);
            $songCheck->execute();
            if (!$songCheck->get_result()->fetch_assoc()) {
                portalSetFlash('That score is no longer in the catalog.', 'error');
            } elseif ($action === 'save') {
                $stmt = $conn->prepare('INSERT INTO tbl_member_favorites(user_id, song_id) VALUES(?, ?)');
                try {
                    $stmt->bind_param('ii', $userId, $songId);
                    $stmt->execute();
                    portalSetFlash('Score saved to your list.');
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        portalSetFlash('That score is already in your saved list.');
                    } else {
                        error_log('Saving member score failed: ' . $e->getMessage());
                        portalSetFlash('Unable to save that score.', 'error');
                    }
                }
            } else {
                $stmt = $conn->prepare('DELETE FROM tbl_member_favorites WHERE user_id = ? AND song_id = ?');
                $stmt->bind_param('ii', $userId, $songId);
                $stmt->execute();
                portalSetFlash($stmt->affected_rows ? 'Score removed from your saved list.' : 'That score was not in your saved list.', $stmt->affected_rows ? 'success' : 'error');
            }
        } else {
            $activeRequest = $conn->prepare("SELECT request_id FROM tbl_copy_requests WHERE user_id = ? AND song_id = ? AND status IN ('Pending', 'Approved') LIMIT 1");
            $activeRequest->bind_param('ii', $userId, $songId);
            $activeRequest->execute();
            if ($activeRequest->get_result()->fetch_assoc()) {
                portalSetFlash('You already have an active request for this score.', 'error');
            } else {
                $stmt = $conn->prepare("INSERT INTO tbl_copy_requests(user_id, song_id, status) VALUES(?, ?, 'Pending')");
                try {
                    $stmt->bind_param('ii', $userId, $songId);
                    $stmt->execute();
                    portalSetFlash('Your copy request was sent to the Custodian.');
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        portalSetFlash('You already have an active request for this score.', 'error');
                    } else {
                        error_log('Member copy request failed: ' . $e->getMessage());
                        portalSetFlash('Unable to send the copy request.', 'error');
                    }
                }
            }
        }
    }

    $redirect = 'catalog.php' . ($query !== '' ? '?q=' . rawurlencode($query) : '');
    header('Location: ' . $redirect);
    exit;
}

$sql = "
    SELECT sg.song_id, sg.song_no, sg.title, sg.composer, sg.arranger,
           g.genre_no, g.genre_name, b.box_no, b.box_description, s.section_code,
           COUNT(DISTINCT CASE WHEN c.status = 'Available' AND c.condition != 'Damaged' THEN c.copy_id END) AS available_copies,
           mf.favorite_id
    FROM tbl_songs sg
    JOIN tbl_boxes b ON b.box_id = sg.box_id
    JOIN tbl_genres g ON g.genre_id = b.genre_id
    JOIN tbl_sections s ON s.section_id = g.section_id
    LEFT JOIN tbl_copies c ON c.song_id = sg.song_id
    LEFT JOIN tbl_member_favorites mf ON mf.song_id = sg.song_id AND mf.user_id = ?
";
if ($query !== '') {
    $sql .= " WHERE sg.title LIKE ? OR sg.composer LIKE ? OR sg.arranger LIKE ?
              OR g.genre_name LIKE ? OR b.box_description LIKE ? OR s.section_code LIKE ?";
}
$sql .= ' GROUP BY sg.song_id, sg.song_no, sg.title, sg.composer, sg.arranger,
          g.genre_no, g.genre_name, b.box_no, b.box_description, s.section_code, mf.favorite_id
          ORDER BY s.section_code, g.genre_no, b.box_no, sg.song_no';
$stmt = $conn->prepare($sql);
if ($query !== '') {
    $like = '%' . $query . '%';
    $stmt->bind_param('issssss', $userId, $like, $like, $like, $like, $like, $like);
} else {
    $stmt->bind_param('i', $userId);
}
$stmt->execute();
$songs = $stmt->get_result();

portalPageStart('Browse Catalog', 'Search music scores and check available copies.');
?>
<form method="get" class="card-panel content-pad mb-3 d-flex gap-2">
  <input name="q" value="<?= portalEscape($query) ?>" class="form-control" placeholder="Search title, composer, genre, or reference" aria-label="Search catalog">
  <button class="btn btn-gold">Search</button>
  <?php if ($query !== ''): ?><a class="btn btn-outline-secondary d-flex align-items-center" href="catalog.php">Clear</a><?php endif; ?>
</form>
<div class="card-panel content-pad">
  <div class="panel-title">Music Scores</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Title</th><th>Composer</th><th>Genre / Box</th><th>Availability</th><?php if ($isMember): ?><th>Actions</th><?php endif; ?></tr></thead><tbody>
  <?php $hasSongs = false; while ($song = $songs->fetch_assoc()): $hasSongs = true; ?>
    <tr>
      <td><?= portalEscape(sprintf('%s-%02d-%02d-%02d', $song['section_code'], $song['genre_no'], $song['box_no'], $song['song_no'])) ?></td>
      <td><strong><?= portalEscape($song['title']) ?></strong></td>
      <td><?= portalEscape($song['composer'] ?: '—') ?></td>
      <td><?= portalEscape($song['genre_name']) ?><small class="d-block text-muted">Box <?= portalEscape(sprintf('%02d', $song['box_no'])) ?> · <?= portalEscape($song['box_description'] ?: 'No description') ?></small></td>
      <td><span class="badge <?= (int) $song['available_copies'] > 0 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= (int) $song['available_copies'] ?> available</span></td>
      <?php if ($isMember): ?>
      <td><div class="d-flex gap-2">
        <form method="post"><input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>"><input type="hidden" name="song_id" value="<?= (int) $song['song_id'] ?>"><input type="hidden" name="action" value="<?= $song['favorite_id'] ? 'remove' : 'save' ?>"><button class="btn btn-sm btn-outline-secondary" title="<?= $song['favorite_id'] ? 'Remove saved score' : 'Save score' ?>"><i class="fas fa-bookmark"></i></button></form>
        <?php if ((int) $song['available_copies'] > 0): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>"><input type="hidden" name="song_id" value="<?= (int) $song['song_id'] ?>"><input type="hidden" name="action" value="request"><button class="btn btn-sm btn-outline-danger">Request copy</button></form><?php endif; ?>
      </div></td>
      <?php endif; ?>
    </tr>
  <?php endwhile; if (!$hasSongs): ?><tr><td colspan="<?= $isMember ? 6 : 5 ?>" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-music"></i></div><h4><?= $query !== '' ? 'No scores found' : 'The catalog is empty' ?></h4><p><?= $query !== '' ? 'Try another title, composer, genre, or reference.' : 'Scores will appear here once they are added to the archive.' ?></p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
