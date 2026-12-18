<?php
require_once '../../portal_helpers.php';
$conn = portalRequireRole(['Custodian']);
$query = portalStringInput($_GET['q'] ?? null);
$sql = 'SELECT * FROM vw_copy_inventory';
if ($query !== '') {
    $sql .= " WHERE title LIKE ? OR composer LIKE ? OR section_code LIKE ?
              OR genre_name LIKE ? OR box_description LIKE ? OR copy_status LIKE ?";
}
$sql .= ' ORDER BY section_code, genre_name, box_no, title, copy_no';
$stmt = $conn->prepare($sql);
if ($query !== '') {
    $like = '%' . $query . '%';
    $stmt->bind_param('ssssss', $like, $like, $like, $like, $like, $like);
}
$stmt->execute();
$copies = $stmt->get_result();

portalPageStart('Inventory Lookup', 'Search copy locations, conditions, and availability.');
?>
<form method="get" class="card-panel content-pad mb-3 d-flex gap-2">
  <input name="q" value="<?= portalEscape($query) ?>" class="form-control" placeholder="Search title, composer, genre, box, section, or status" aria-label="Search inventory">
  <button class="btn btn-gold">Search</button>
  <?php if ($query !== ''): ?><a class="btn btn-outline-secondary d-flex align-items-center" href="inventory.php">Clear</a><?php endif; ?>
</form>
<div class="card-panel content-pad">
  <div class="panel-title">Physical Copies</div>
  <div class="table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Score</th><th>Copy / Voice</th><th>Condition</th><th>Status</th><th>Location</th></tr></thead><tbody>
  <?php $hasCopies = false; while ($copy = $copies->fetch_assoc()): $hasCopies = true; ?>
    <tr>
      <td><?= portalEscape($copy['section_code']) ?>-<?= portalEscape($copy['box_no']) ?></td>
      <td><strong><?= portalEscape($copy['title']) ?></strong><small class="d-block text-muted"><?= portalEscape($copy['composer'] ?: '') ?></small></td>
      <td>#<?= portalEscape(sprintf('%02d', $copy['copy_no'])) ?> · <?= portalEscape($copy['voice_part']) ?></td>
      <td><?= portalEscape($copy['condition']) ?></td>
      <td><span class="badge <?= $copy['copy_status'] === 'Available' ? 'text-bg-success' : ($copy['copy_status'] === 'Dispensed' ? 'text-bg-warning' : 'text-bg-secondary') ?>"><?= portalEscape($copy['copy_status']) ?></span></td>
      <td><?= portalEscape($copy['genre_name']) ?><small class="d-block text-muted">Box <?= portalEscape($copy['box_no']) ?><?= $copy['box_description'] ? ' · ' . portalEscape($copy['box_description']) : '' ?></small></td>
    </tr>
  <?php endwhile; if (!$hasCopies): ?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-boxes-stacked"></i></div><h4><?= $query !== '' ? 'No copies found' : 'No inventory records' ?></h4><p>Try a different search or check the catalog.</p></div></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php portalPageEnd(); ?>
