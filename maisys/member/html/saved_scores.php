<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Member']);
$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!portalVerifyCsrf($_POST['csrf_token'] ?? null)) {
        portalSetFlash('Your session expired. Please try again.', 'error');
    } else {
        $songId = portalIntegerInput($_POST['song_id'] ?? null);
        $stmt = $conn->prepare('DELETE FROM tbl_member_favorites WHERE user_id = ? AND song_id = ?');
        $stmt->bind_param('ii', $userId, $songId);
        $stmt->execute();
        portalSetFlash('Score removed from your saved list.');
    }
    header('Location: saved_scores.php');
    exit;
}

$stmt = $conn->prepare("
    SELECT sg.song_id, sg.song_no, sg.title, sg.composer,
           g.genre_no, g.genre_name, b.box_no, s.section_code,
           COUNT(DISTINCT CASE WHEN c.status = 'Available' AND c.condition != 'Damaged' THEN c.copy_id END) AS available_copies
    FROM tbl_member_favorites mf
    JOIN tbl_songs sg ON sg.song_id = mf.song_id
    JOIN tbl_boxes b ON b.box_id = sg.box_id
    JOIN tbl_genres g ON g.genre_id = b.genre_id
    JOIN tbl_sections s ON s.section_id = g.section_id
    LEFT JOIN tbl_copies c ON c.song_id = sg.song_id
    WHERE mf.user_id = ?
    GROUP BY sg.song_id, sg.song_no, sg.title, sg.composer,
             g.genre_no, g.genre_name, b.box_no, s.section_code, mf.created_at
    ORDER BY mf.created_at DESC
");
$stmt->bind_param('i', $userId);
$stmt->execute();
$songs = $stmt->get_result();

portalPageStart('Saved Scores', 'A personal list of scores you want to find again.');
?>
<div class="card-panel content-pad">
  <div class="panel-title">Your Saved List <a class="btn btn-sm btn-outline-secondary" href="catalog.php">Browse Catalog</a></div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Score</th><th>Composer</th><th>Genre</th><th>Availability</th><th></th></tr></thead><tbody>
  <?php $hasSongs = false; while ($song = $songs->fetch_assoc()): $hasSongs = true; ?>
    <tr>
      <td><?= portalEscape(sprintf('%s-%02d-%02d-%02d', $song['section_code'], $song['genre_no'], $song['box_no'], $song['song_no'])) ?></td>
      <td><strong><?= portalEscape($song['title']) ?></strong></td>
      <td><?= portalEscape($song['composer'] ?: '—') ?></td>
      <td><?= portalEscape($song['genre_name']) ?></td>
      <td><span class="badge <?= (int) $song['available_copies'] > 0 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= (int) $song['available_copies'] ?> available</span></td>
      <td><form method="post"><input type="hidden" name="csrf_token" value="<?= portalEscape(portalCsrfToken()) ?>"><input type="hidden" name="song_id" value="<?= (int) $song['song_id'] ?>"><button class="btn btn-sm btn-outline-danger">Remove</button></form></td>
    </tr>
  <?php endwhile; if (!$hasSongs): ?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-bookmark"></i></div><h4>No saved scores yet</h4><p>Save a score from Browse Catalog to keep it here.</p><a class="btn btn-gold" href="catalog.php">Browse Catalog</a></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
