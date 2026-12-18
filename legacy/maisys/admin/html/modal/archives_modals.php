<div class="modal fade" id="addSong">
  <div class="modal-dialog"><form method="post" class="modal-content"><div class="modal-header"><h5>Add or Edit Song</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">
    <input type="hidden" name="action" value="song">
    <div class="row g-2"><div class="col-md-8 mb-2"><label class="form-label">Box</label><select name="box_id" class="form-select" required><?php $bs=$conn->query("SELECT b.box_id,b.box_no,g.genre_name,s.section_code FROM tbl_boxes b JOIN tbl_genres g ON g.genre_id=b.genre_id JOIN tbl_sections s ON s.section_id=g.section_id ORDER BY s.section_code,g.genre_no,b.box_no");while($b=$bs->fetch_assoc()):?><option value="<?= $b['box_id'] ?>"><?= htmlspecialchars($b['section_code'].' / '.$b['genre_name'].' / Box '.sprintf('%02d',$b['box_no'])) ?></option><?php endwhile;?></select></div><div class="col-md-4 mb-2"><label class="form-label">Song No.</label><input name="song_no" type="number" min="1" class="form-control" required></div></div>
    <label class="form-label">Title</label><input name="title" class="form-control mb-2" required>
    <label class="form-label">Composer</label><input name="composer" class="form-control mb-2">
    <label class="form-label">Arranger</label><input name="arranger" class="form-control mb-2">
    <label class="form-label">Lyricist</label><input name="lyricist" class="form-control">
  </div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold">Save Song</button></div></form></div>
</div>
<div class="modal fade" id="addCopy">
  <div class="modal-dialog"><form method="post" class="modal-content" id="copyForm"><div class="modal-header"><h5 id="copyModalTitle">Add Copies</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">
    <input type="hidden" name="action" value="copy">
    <input type="hidden" name="song_id">
    <label class="form-label" for="copySongSearch">Search for a song</label><input id="copySongSearch" type="search" class="form-control" autocomplete="off" placeholder="Type a song title or reference">
    <div id="copySongResults" class="list-group mt-1 d-none" role="listbox" style="max-height:220px;overflow:auto"></div>
    <div id="copySongSelected" class="form-text mb-3">Choose a song from the search results.</div>
    <div id="copyQuantityWrap" class="mb-3"><label class="form-label" for="copyQuantity">Copies to add</label><input id="copyQuantity" name="quantity" type="number" min="1" max="1000" value="1" class="form-control" required><div class="form-text">Copies are numbered sequentially after the selected song's current highest copy number. Copy roles follow Copy Slot Settings.</div></div>
    <div id="copyNumberWrap" class="mb-3 d-none"><label class="form-label" for="copyNumber">Copy No.</label><input id="copyNumber" name="copy_no" type="number" min="1" class="form-control" disabled><div class="form-text">The role is assigned automatically from Copy Slot Settings.</div></div>
    <div class="row g-2"><div class="col-md-6"><label class="form-label">Condition</label><select name="condition" class="form-select"><option>Excellent</option><option selected>Good</option><option>Damaged</option></select></div><div id="copyStatusWrap" class="col-md-6 d-none"><label class="form-label">Status</label><select name="status" class="form-select" disabled><option>Available</option><option>Dispensed</option><option>Reserved</option><option>Missing</option><option>Lost</option></select></div></div>
  </div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold" id="copySubmitButton">Create Copies</button></div></form></div>
</div>
<div class="modal fade" id="addGenre">
  <div class="modal-dialog"><form method="post" class="modal-content"><div class="modal-header"><h5>Add or Edit Genre</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">
    <input type="hidden" name="action" value="genre">
    <label class="form-label">Section</label><select name="section_id" class="form-select mb-2" required><?php $sc=$conn->query("SELECT * FROM tbl_sections ORDER BY section_code");while($s=$sc->fetch_assoc()):?><option value="<?= $s['section_id'] ?>"><?= htmlspecialchars($s['section_code'].' — '.$s['section_name']) ?></option><?php endwhile;?></select>
    <label class="form-label">Genre No.</label><input name="genre_no" type="number" min="1" class="form-control mb-2" required>
    <label class="form-label">Genre Name</label><input name="genre_name" class="form-control" required>
  </div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold">Save Genre</button></div></form></div>
</div>
<div class="modal fade" id="addBox">
  <div class="modal-dialog"><form method="post" class="modal-content"><div class="modal-header"><h5>Add or Edit Box</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">
    <input type="hidden" name="action" value="box">
    <label class="form-label">Genre</label><select name="genre_id" class="form-select mb-2" required><?php $gr=$conn->query("SELECT g.genre_id,g.genre_name,s.section_code FROM tbl_genres g JOIN tbl_sections s ON s.section_id=g.section_id ORDER BY s.section_code,g.genre_no");while($g=$gr->fetch_assoc()):?><option value="<?= $g['genre_id'] ?>"><?= htmlspecialchars($g['section_code'].' — '.$g['genre_name']) ?></option><?php endwhile;?></select>
    <div class="row g-2"><div class="col-md-4"><label class="form-label">Box No.</label><input name="box_no" type="number" min="1" class="form-control" required></div><div class="col-md-8"><label class="form-label">Description</label><input name="box_description" class="form-control"></div></div>
  </div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold">Save Box</button></div></form></div>
</div>
<div class="modal fade" id="addSection">
  <div class="modal-dialog"><form method="post" class="modal-content"><div class="modal-header"><h5>Add or Edit Section</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">
    <input type="hidden" name="action" value="section">
    <label class="form-label">Section Code</label><input name="section_code" maxlength="1" class="form-control mb-2" required>
    <label class="form-label">Section Name</label><input name="section_name" class="form-control" required>
  </div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold">Save Section</button></div></form></div>
</div>
