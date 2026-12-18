<?php
session_start();
if(!isset($_SESSION['user_id'])||!in_array($_SESSION['position']??'', ['Administrator','Moderator','Conductor'], true)){$_SESSION['login_required']=true;header("Location:/MAI_System/legacy/maisys/index.php");exit;}
require_once '../../../config/db_con.php';
$message='';
$slotRules=[];
$slotRuleResult=$conn->query("SELECT start_no,end_no,role_name FROM tbl_copy_slot_rules ORDER BY start_no");
while($slotRule=$slotRuleResult->fetch_assoc()){$slotRules[]=$slotRule;}
$resolveCopyRole=function($copyNo)use($slotRules){foreach($slotRules as $rule){if($copyNo>=(int)$rule['start_no']&&($rule['end_no']===null||$copyNo<=(int)$rule['end_no']))return $rule['role_name'];}return 'Others';};
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='section'){$code=strtoupper(substr(trim($_POST['section_code']),0,1));$name=trim($_POST['section_name']);$s=$conn->prepare("INSERT INTO tbl_sections(section_code,section_name)VALUES(?,?)");$s->bind_param('ss',$code,$name);$message=$s->execute()?'Section created successfully.':'Could not create section.';}
 elseif($action==='genre'){$section=(int)$_POST['section_id'];$no=(int)$_POST['genre_no'];$name=trim($_POST['genre_name']);$s=$conn->prepare("INSERT INTO tbl_genres(section_id,genre_no,genre_name)VALUES(?,?,?)");$s->bind_param('iis',$section,$no,$name);$message=$s->execute()?'Genre created successfully.':'Could not create genre.';}
 elseif($action==='box'){$genre=(int)$_POST['genre_id'];$no=(int)$_POST['box_no'];$desc=trim($_POST['box_description']);$s=$conn->prepare("INSERT INTO tbl_boxes(genre_id,box_no,box_description)VALUES(?,?,?)");$s->bind_param('iis',$genre,$no,$desc);$message=$s->execute()?'Box created successfully.':'Could not create box.';}
 elseif($action==='song'){$box=(int)$_POST['box_id'];$no=(int)$_POST['song_no'];$title=trim($_POST['title']);$composer=trim($_POST['composer']);$arranger=trim($_POST['arranger']);$lyricist=trim($_POST['lyricist']);$s=$conn->prepare("INSERT INTO tbl_songs(box_id,song_no,title,composer,arranger,lyricist)VALUES(?,?,?,?,?,?)");$s->bind_param('iissss',$box,$no,$title,$composer,$arranger,$lyricist);$message=$s->execute()?'Song created successfully.':'Could not create song.';}
 elseif($action==='copy'){
  $song=(int)($_POST['song_id']??0);$quantity=(int)($_POST['quantity']??0);$condition=$_POST['condition']??'';
  if($song<1||$quantity<1||$quantity>1000||!in_array($condition,['Excellent','Good','Damaged'],true)){$message='Could not create copies. Select a song, enter a quantity from 1 to 1000, and choose a valid condition.';}
  else{
   try{
    $conn->begin_transaction();
    $songLock=$conn->prepare("SELECT song_id FROM tbl_songs WHERE song_id=? FOR UPDATE");$songLock->bind_param('i',$song);$songLock->execute();
    if(!$songLock->get_result()->fetch_assoc()){$conn->rollback();$message='Could not create copies because the selected song no longer exists.';}
    else{
     $lastQuery=$conn->prepare("SELECT COALESCE(MAX(copy_no),0) AS last_copy_no FROM tbl_copies WHERE song_id=?");$lastQuery->bind_param('i',$song);$lastQuery->execute();$nextNo=(int)$lastQuery->get_result()->fetch_assoc()['last_copy_no']+1;
     if($nextNo+$quantity-1>2147483647){$conn->rollback();$message='Could not create copies because the next copy number exceeds the supported limit.';}
     else{
      $insert=$conn->prepare("INSERT INTO tbl_copies(song_id,copy_no,voice_part,`condition`,status)VALUES(?,?,?,?,'Available')");
      for($copyNo=$nextNo;$copyNo<$nextNo+$quantity;$copyNo++){$role=$resolveCopyRole($copyNo);$insert->bind_param('iiss',$song,$copyNo,$role,$condition);$insert->execute();}
      $conn->commit();$message=$quantity===1?'1 copy created successfully.':$quantity.' copies created successfully, numbered '.sprintf('%02d',$nextNo).'–'.sprintf('%02d',$nextNo+$quantity-1).'.';
     }
    }
   }catch(mysqli_sql_exception $e){$conn->rollback();error_log('Bulk copy creation failed: '.$e->getMessage());$message='Could not create copies because the database rejected the operation. No copies were added.';}
  }
 }
 elseif($action==='update_section'){$id=(int)$_POST['record_id'];$code=strtoupper(substr(trim($_POST['section_code']),0,1));$name=trim($_POST['section_name']);$s=$conn->prepare("UPDATE tbl_sections SET section_code=?,section_name=? WHERE section_id=?");$s->bind_param('ssi',$code,$name,$id);$message=$s->execute()?'Section updated.':'Could not update section.';}
 elseif($action==='update_genre'){$id=(int)$_POST['record_id'];$section=(int)$_POST['section_id'];$no=(int)$_POST['genre_no'];$name=trim($_POST['genre_name']);$s=$conn->prepare("UPDATE tbl_genres SET section_id=?,genre_no=?,genre_name=? WHERE genre_id=?");$s->bind_param('iisi',$section,$no,$name,$id);$message=$s->execute()?'Genre updated.':'Could not update genre.';}
 elseif($action==='update_box'){$id=(int)$_POST['record_id'];$genre=(int)$_POST['genre_id'];$no=(int)$_POST['box_no'];$desc=trim($_POST['box_description']);$s=$conn->prepare("UPDATE tbl_boxes SET genre_id=?,box_no=?,box_description=? WHERE box_id=?");$s->bind_param('iisi',$genre,$no,$desc,$id);$message=$s->execute()?'Box updated.':'Could not update box.';}
 elseif($action==='update_song'){$id=(int)$_POST['record_id'];$box=(int)$_POST['box_id'];$no=(int)$_POST['song_no'];$title=trim($_POST['title']);$composer=trim($_POST['composer']);$arranger=trim($_POST['arranger']);$lyricist=trim($_POST['lyricist']);$s=$conn->prepare("UPDATE tbl_songs SET box_id=?,song_no=?,title=?,composer=?,arranger=?,lyricist=? WHERE song_id=?");$s->bind_param('iissssi',$box,$no,$title,$composer,$arranger,$lyricist,$id);$message=$s->execute()?'Song updated.':'Could not update song.';}
 elseif($action==='update_copy'){$id=(int)($_POST['record_id']??0);$song=(int)($_POST['song_id']??0);$no=(int)($_POST['copy_no']??0);$condition=$_POST['condition']??'';$status=$_POST['status']??'';$allowedConditions=['Excellent','Good','Damaged'];$allowedStatuses=['Available','Dispensed','Reserved','Missing','Lost'];if($id<1||$song<1||$no<1||!in_array($condition,$allowedConditions,true)||!in_array($status,$allowedStatuses,true)){$message='Could not update copy. Check the selected song, copy number, condition, and status.';}else{$voice=$resolveCopyRole($no);$s=$conn->prepare("UPDATE tbl_copies SET song_id=?,copy_no=?,voice_part=?,`condition`=?,status=? WHERE copy_id=?");$s->bind_param('iisssi',$song,$no,$voice,$condition,$status,$id);$message=$s->execute()?'Copy updated.':'Could not update copy.';}}
 elseif($action==='delete_catalog'){
  $entity=$_POST['entity']??'';$ids=$_POST['selected']??[];
  $tables=['section'=>['tbl_sections','section_id'],'genre'=>['tbl_genres','genre_id'],'box'=>['tbl_boxes','box_id'],'song'=>['tbl_songs','song_id'],'copy'=>['tbl_copies','copy_id']];
  if(isset($tables[$entity])&&$ids){$ids=array_filter(array_map('intval',$ids));$table=$tables[$entity][0];$column=$tables[$entity][1];$placeholders=implode(',',array_fill(0,count($ids),'?'));try{$s=$conn->prepare("DELETE FROM $table WHERE $column IN ($placeholders)");$types=str_repeat('i',count($ids));$s->bind_param($types,...$ids);$message=$s->execute()?'Selected catalog records deleted.':'Could not delete selected records.';}catch(mysqli_sql_exception $e){$message='Record could not be deleted because it is referenced by another record.';}}
 }
 if($message!==''){$isError=str_contains(strtolower($message),'could not')||str_contains(strtolower($message),'unable')||str_contains(strtolower($message),'referenced');$_SESSION['catalog_notification']=['message'=>$message,'type'=>$isError?'error':'success'];}
 header("Location: archives.php");exit;
}
$notification=$_SESSION['catalog_notification']??null;unset($_SESSION['catalog_notification']);
$sections=$conn->query("SELECT * FROM tbl_sections ORDER BY section_code");
$genres=$conn->query("SELECT g.*,s.section_code,s.section_name FROM tbl_genres g JOIN tbl_sections s ON s.section_id=g.section_id ORDER BY s.section_code,g.genre_no");
$boxes=$conn->query("SELECT b.*,g.genre_no,g.genre_name,s.section_code FROM tbl_boxes b JOIN tbl_genres g ON g.genre_id=b.genre_id JOIN tbl_sections s ON s.section_id=g.section_id ORDER BY s.section_code,g.genre_no,b.box_no");
$songs=$conn->query("SELECT sg.*,b.box_no,g.genre_no,g.genre_name,s.section_code FROM tbl_songs sg JOIN tbl_boxes b ON b.box_id=sg.box_id JOIN tbl_genres g ON g.genre_id=b.genre_id JOIN tbl_sections s ON s.section_id=g.section_id ORDER BY s.section_code,g.genre_no,b.box_no,sg.song_no");
$copies=$conn->query("SELECT c.*,sg.title,sg.song_id,CONCAT(s.section_code,'-',LPAD(g.genre_no,2,'0'),'-',LPAD(b.box_no,2,'0'),'-',LPAD(sg.song_no,2,'0')) AS song_reference FROM tbl_copies c JOIN tbl_songs sg ON sg.song_id=c.song_id JOIN tbl_boxes b ON b.box_id=sg.box_id JOIN tbl_genres g ON g.genre_id=b.genre_id JOIN tbl_sections s ON s.section_id=g.section_id ORDER BY sg.title,c.copy_no");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Archive Catalog | MUSIKArch</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/sidebar.css"><style>
.catalog-global-search .input-group-text{padding:0 13px;border:1px solid #8f2023;border-radius:10px 0 0 10px;background:#8f2023;color:#fff}
.catalog-global-search .form-control{border-radius:0 10px 10px 0!important}
.catalog-global-search:focus-within .input-group-text{border-color:#681416;background:#681416}
</style></head><body>
<?php include '../../sidebar.php'; ?>
<main class="main-content"><div class="container-fluid">
<div class="page-head"><div><h1>Archive Catalog</h1><p>Sections, genres, boxes, songs and physical copies</p></div></div>
<ul class="nav nav-tabs mb-2"><li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#boxesTab"><i class="fas fa-box-open me-2"></i>Boxes</button></li><li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#genresTab"><i class="fas fa-tags me-2"></i>Genres</button></li><li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#songsTab"><i class="fas fa-music me-2"></i>Songs</button></li><li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#copiesTab"><i class="fas fa-copy me-2"></i>Copies</button></li><li class="nav-item ms-auto"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#sectionsTab"><i class="fas fa-sitemap me-2"></i>Sections</button></li><li class="nav-item"><div class="input-group input-group-sm catalog-global-search"><span class="input-group-text"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span><input id="catalogGlobalSearch" type="search" class="form-control" style="width:220px" placeholder="Search all catalog" aria-label="Search songs, genres, boxes, and copies"></div></li></ul>
<p id="catalogSearchStatus" class="text-muted small mb-3" aria-live="polite">Search by title, composer, reference, genre or box number, description, or copy role/status.</p>
<div class="tab-content">

<div class="tab-pane fade show active" id="songsTab"><div class="card-panel content-pad"><form method="post" class="catalog-form" data-kind="song"><input type="hidden" name="action" value="delete_catalog"><input type="hidden" name="entity" value="song"><div class="crud-toolbar"><span class="selection-count">0 selected</span><button type="button" class="icon-action" data-tooltip="Add Song" data-bs-toggle="modal" data-bs-target="#addSong"><i class="fas fa-plus"></i></button><button type="button" class="icon-action catalog-edit" data-tooltip="Edit Selected" data-modal="addSong" disabled><i class="fas fa-pen"></i></button><button type="button" class="icon-action catalog-delete danger" data-tooltip="Delete Selected" disabled><i class="fas fa-trash"></i></button></div><div class="table-responsive"><table class="table"><thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Reference</th><th>Title</th><th>Composer</th><th>Arranger</th><th>Lyricist</th></tr></thead><tbody>
<?php $n=0;if($songs):while($r=$songs->fetch_assoc()):$n++;?><tr data-id="<?= $r['song_id'] ?>" data-box="<?= $r['box_id'] ?>" data-no="<?= $r['song_no'] ?>" data-title="<?= htmlspecialchars($r['title'],ENT_QUOTES) ?>" data-composer="<?= htmlspecialchars($r['composer'],ENT_QUOTES) ?>" data-arranger="<?= htmlspecialchars($r['arranger'],ENT_QUOTES) ?>" data-lyricist="<?= htmlspecialchars($r['lyricist']??'',ENT_QUOTES) ?>"><td><input type="checkbox" class="row-check" name="selected[]" value="<?= $r['song_id'] ?>"></td><td><?= sprintf('%s-%02d-%02d-%02d', $r['section_code'], $r['genre_no'], $r['box_no'], $r['song_no']) ?></td><td><strong><?= htmlspecialchars($r['title']) ?></strong></td><td><?= htmlspecialchars($r['composer']) ?></td><td><?= htmlspecialchars($r['arranger']) ?></td><td><?= htmlspecialchars($r['lyricist']??'') ?></td></tr><?php endwhile;endif;if(!$n):?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-music"></i></div><h4>No songs yet</h4><p>Add songs to build the archive.</p></div></td></tr><?php endif;?>
</tbody></table></div></form></div></div>

<div class="tab-pane fade" id="copiesTab"><div class="card-panel content-pad"><form method="post" class="catalog-form" data-kind="copy"><input type="hidden" name="action" value="delete_catalog"><input type="hidden" name="entity" value="copy"><div class="crud-toolbar"><span class="selection-count">0 selected</span><button type="button" class="icon-action" data-tooltip="Add Copies" data-copy-mode="create" data-bs-toggle="modal" data-bs-target="#addCopy"><i class="fas fa-plus"></i></button><button type="button" class="icon-action catalog-edit" data-tooltip="Edit Selected" data-modal="addCopy" disabled><i class="fas fa-pen"></i></button><button type="button" class="icon-action catalog-delete danger" data-tooltip="Delete Selected" disabled><i class="fas fa-trash"></i></button></div><div class="table-responsive"><table class="table"><thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Copy</th><th>Title</th><th>Voice / Role</th><th>Condition</th><th>Status</th></tr></thead><tbody>
<?php $n=0;if($copies):while($r=$copies->fetch_assoc()):$n++;?><tr data-id="<?= $r['copy_id'] ?>" data-song="<?= $r['song_id'] ?>" data-title="<?= htmlspecialchars($r['title'],ENT_QUOTES) ?>" data-reference="<?= htmlspecialchars($r['song_reference'],ENT_QUOTES) ?>" data-no="<?= $r['copy_no'] ?>" data-condition="<?= htmlspecialchars($r['condition'],ENT_QUOTES) ?>" data-status="<?= htmlspecialchars($r['status'],ENT_QUOTES) ?>"><td><input type="checkbox" class="row-check" name="selected[]" value="<?= $r['copy_id'] ?>"></td><td>#<?= sprintf('%02d', $r['copy_no']) ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><?= htmlspecialchars($r['voice_part']) ?></td><td><?= htmlspecialchars($r['condition']) ?></td><td><span class="badge text-bg-secondary"><?= htmlspecialchars($r['status']) ?></span></td></tr><?php endwhile;endif;if(!$n):?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-copy"></i></div><h4>No physical copies</h4><p>Add a copy for an existing song.</p></div></td></tr><?php endif;?>
</tbody></table></div></form></div></div>

<div class="tab-pane fade" id="genresTab"><div class="card-panel content-pad"><form method="post" class="catalog-form" data-kind="genre"><input type="hidden" name="action" value="delete_catalog"><input type="hidden" name="entity" value="genre"><div class="crud-toolbar"><span class="selection-count">0 selected</span><button type="button" class="icon-action" data-tooltip="Add Genre" data-bs-toggle="modal" data-bs-target="#addGenre"><i class="fas fa-plus"></i></button><button type="button" class="icon-action catalog-edit" data-tooltip="Edit Selected" data-modal="addGenre" disabled><i class="fas fa-pen"></i></button><button type="button" class="icon-action catalog-delete danger" data-tooltip="Delete Selected" disabled><i class="fas fa-trash"></i></button></div><div class="table-responsive"><table class="table"><thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Section</th><th>Genre No.</th><th>Name</th></tr></thead><tbody>
<?php $n=0;if($genres):while($r=$genres->fetch_assoc()):$n++;?><tr data-id="<?= $r['genre_id'] ?>" data-section="<?= $r['section_id'] ?>" data-no="<?= $r['genre_no'] ?>" data-name="<?= htmlspecialchars($r['genre_name'],ENT_QUOTES) ?>"><td><input type="checkbox" class="row-check" name="selected[]" value="<?= $r['genre_id'] ?>"></td><td><?= htmlspecialchars($r['section_code'].' — '.$r['section_name']) ?></td><td><?= sprintf('%02d', $r['genre_no']) ?></td><td><?= htmlspecialchars($r['genre_name']) ?></td></tr><?php endwhile;endif;if(!$n):?><tr><td colspan="4" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-tags"></i></div><h4>No genres yet</h4><p>Create a genre inside an archive.</p></div></td></tr><?php endif;?>
</tbody></table></div></form></div></div>

<div class="tab-pane fade" id="boxesTab"><div class="card-panel content-pad"><form method="post" class="catalog-form" data-kind="box"><input type="hidden" name="action" value="delete_catalog"><input type="hidden" name="entity" value="box"><div class="crud-toolbar"><span class="selection-count">0 selected</span><button type="button" class="icon-action" data-tooltip="Add Box" data-bs-toggle="modal" data-bs-target="#addBox"><i class="fas fa-plus"></i></button><button type="button" class="icon-action catalog-edit" data-tooltip="Edit Selected" data-modal="addBox" disabled><i class="fas fa-pen"></i></button><button type="button" class="icon-action catalog-delete danger" data-tooltip="Delete Selected" disabled><i class="fas fa-trash"></i></button></div><div class="table-responsive"><table class="table"><thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Reference</th><th>Genre</th><th>Box No.</th><th>Description</th></tr></thead><tbody>
<?php $n=0;if($boxes):while($r=$boxes->fetch_assoc()):$n++;?><tr data-id="<?= $r['box_id'] ?>" data-genre="<?= $r['genre_id'] ?>" data-no="<?= $r['box_no'] ?>" data-description="<?= htmlspecialchars($r['box_description'],ENT_QUOTES) ?>"><td><input type="checkbox" class="row-check" name="selected[]" value="<?= $r['box_id'] ?>"></td><td><?= sprintf('%s-%02d-%02d', $r['section_code'], $r['genre_no'], $r['box_no']) ?></td><td><?= htmlspecialchars($r['genre_name']) ?></td><td><?= sprintf('%02d', $r['box_no']) ?></td><td><?= htmlspecialchars($r['box_description']) ?></td></tr><?php endwhile;endif;if(!$n):?><tr><td colspan="5" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-box-open"></i></div><h4>No boxes yet</h4><p>Add a box to organize songs.</p></div></td></tr><?php endif;?>
</tbody></table></div></form></div></div>

<div class="tab-pane fade" id="sectionsTab"><div class="card-panel content-pad"><form method="post" class="catalog-form" data-kind="section"><input type="hidden" name="action" value="delete_catalog"><input type="hidden" name="entity" value="section"><div class="crud-toolbar"><span class="selection-count">0 selected</span><button type="button" class="icon-action" data-tooltip="Add Section" data-bs-toggle="modal" data-bs-target="#addSection"><i class="fas fa-plus"></i></button><button type="button" class="icon-action catalog-edit" data-tooltip="Edit Selected" data-modal="addSection" disabled><i class="fas fa-pen"></i></button><button type="button" class="icon-action catalog-delete danger" data-tooltip="Delete Selected" disabled><i class="fas fa-trash"></i></button></div><div class="table-responsive"><table class="table"><thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Code</th><th>Name</th></tr></thead><tbody>
<?php $n=0;if($sections):while($r=$sections->fetch_assoc()):$n++;?><tr data-id="<?= $r['section_id'] ?>" data-code="<?= htmlspecialchars($r['section_code'],ENT_QUOTES) ?>" data-name="<?= htmlspecialchars($r['section_name'],ENT_QUOTES) ?>"><td><input type="checkbox" class="row-check" name="selected[]" value="<?= $r['section_id'] ?>"></td><td><strong><?= htmlspecialchars($r['section_code']) ?></strong></td><td><?= htmlspecialchars($r['section_name']) ?></td></tr><?php endwhile;endif;if(!$n):?><tr><td colspan="3" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-sitemap"></i></div><h4>No sections yet</h4><p>Create the first archive section.</p></div></td></tr><?php endif;?>
</tbody></table></div></form></div></div>
</div></div></main>

<?php include 'modal/archives_modals.php'; ?>
<div class="modal fade" id="deleteCatalogModal"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5>Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p class="mb-0">Delete the selected catalog records?</p></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmCatalogDelete">Delete</button></div></div></div></div>
<script src="/MAI_System/legacy/maisys/sidebar.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script><script src="/MAI_System/legacy/maisys/toast.js?v=1"></script>
<script>
<?php if($notification):?>showMaiToast(<?= json_encode($notification['message'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,<?= json_encode($notification['type']) ?>);<?php endif;?>
const copyModalElement=document.querySelector('#addCopy'),copyForm=document.querySelector('#copyForm'),songSearch=document.querySelector('#copySongSearch'),songResults=document.querySelector('#copySongResults'),songSelected=document.querySelector('#copySongSelected');
let songSearchTimer=null,songSearchController=null,songSearchSequence=0;
function chooseCopySong(song){
 copyForm.elements.song_id.value=song.song_id;
 songSearch.value=`${song.reference} — ${song.title}`;
 songSelected.textContent=song.composer?`Selected: ${song.title} · ${song.composer}`:`Selected: ${song.title}`;
 songResults.replaceChildren();songResults.classList.add('d-none');
}
function setCopyModalMode(mode){
 const editing=mode==='edit',recordId=copyForm.querySelector('[name="record_id"]');
 if(recordId&&!editing)recordId.remove();
 copyForm.reset();
 copyForm.elements.action.value=editing?'update_copy':'copy';
 document.querySelector('#copyModalTitle').textContent=editing?'Edit Copy':'Add Copies';
 document.querySelector('#copyQuantityWrap').classList.toggle('d-none',editing);
 document.querySelector('#copyNumberWrap').classList.toggle('d-none',!editing);
 document.querySelector('#copyStatusWrap').classList.toggle('d-none',!editing);
 copyForm.elements.quantity.disabled=editing;
 copyForm.elements.quantity.required=!editing;
 copyForm.elements.copy_no.disabled=!editing;
 copyForm.elements.copy_no.required=editing;
 copyForm.elements.status.disabled=!editing;
 document.querySelector('#copySubmitButton').textContent=editing?'Save Copy':'Create Copies';
 copyForm.elements.quantity.value=1;
 copyForm.elements.song_id.value='';
 songSearch.value='';
 songSelected.textContent='Choose a song from the search results.';
 songResults.replaceChildren();songResults.classList.add('d-none');
 if(songSearchController)songSearchController.abort();
}
copyModalElement.addEventListener('show.bs.modal',event=>{if(event.relatedTarget?.dataset.copyMode==='create')setCopyModalMode('create')});
songSearch.addEventListener('input',()=>{
 copyForm.elements.song_id.value='';songSelected.textContent='Choose a song from the search results.';
 const term=songSearch.value.trim();clearTimeout(songSearchTimer);
 if(term.length<2){songResults.replaceChildren();songResults.classList.add('d-none');return}
 songSearchTimer=setTimeout(async()=>{
  if(songSearchController)songSearchController.abort();
  songSearchController=new AbortController();const request=++songSearchSequence;
  songResults.replaceChildren();const loading=document.createElement('div');loading.className='list-group-item text-muted';loading.textContent='Searching…';songResults.appendChild(loading);songResults.classList.remove('d-none');
  try{
   const response=await fetch(`/MAI_System/legacy/maisys/admin/html/search_songs.php?q=${encodeURIComponent(term)}`,{signal:songSearchController.signal});
   const results=await response.json();if(!response.ok)throw new Error(results.error||'Song search failed.');
   if(request!==songSearchSequence)return;
   songResults.replaceChildren();
   if(!results.length){const empty=document.createElement('div');empty.className='list-group-item text-muted';empty.textContent='No matching songs found.';songResults.appendChild(empty)}
   results.forEach(song=>{const option=document.createElement('button');option.type='button';option.className='list-group-item list-group-item-action';option.setAttribute('role','option');option.textContent=`${song.reference} — ${song.title}${song.composer?` · ${song.composer}`:''}`;option.addEventListener('click',()=>chooseCopySong(song));songResults.appendChild(option)});
  }catch(error){
   if(error.name==='AbortError')return;
   if(request!==songSearchSequence)return;
   songResults.replaceChildren();const failure=document.createElement('div');failure.className='list-group-item text-danger';failure.textContent=error.message||'Song search is temporarily unavailable.';songResults.appendChild(failure);
  }
 },250);
});
const catalogGlobalSearch=document.querySelector('#catalogGlobalSearch');
const catalogSearchStatus=document.querySelector('#catalogSearchStatus');
catalogGlobalSearch.addEventListener('input',()=>{
 const query=catalogGlobalSearch.value.trim().toLocaleLowerCase();
 let matchCount=0;
 document.querySelectorAll('.catalog-form[data-kind="song"],.catalog-form[data-kind="genre"],.catalog-form[data-kind="box"],.catalog-form[data-kind="copy"]').forEach(form=>{
  const table=form.querySelector('table');
  const rows=[...table.tBodies[0].rows].filter(row=>!row.querySelector('.empty-table'));
  const matches=query?rows.filter(row=>row.textContent.toLocaleLowerCase().includes(query)):rows;
  matchCount+=matches.length;
  table.dispatchEvent(new CustomEvent('catalog-search',{detail:{query}}));
 });
 catalogSearchStatus.textContent=query
  ?`${matchCount} matching record${matchCount===1?'':'s'} across songs, genres, boxes, and copies. Open each category tab to review its matches.`
  :'Search by title, composer, reference, genre or box number, description, or copy role/status.';
});
copyForm.addEventListener('submit',event=>{
 if(!copyForm.elements.song_id.value){event.preventDefault();songSelected.textContent='Select a song from the search results before continuing.';songSearch.focus()}
});
document.querySelectorAll('.catalog-form').forEach(form=>{
 const checks=[...form.querySelectorAll('.row-check')],all=form.querySelector('.select-all'),count=form.querySelector('.selection-count'),del=form.querySelector('.catalog-delete'),edit=form.querySelector('.catalog-edit');
 function refresh(){const n=checks.filter(c=>c.checked).length;if(count)count.textContent=`${n} selected`;if(del)del.disabled=n===0;if(edit)edit.disabled=n!==1;if(all)all.checked=checks.length>0&&n===checks.length}
 all?.addEventListener('change',()=>{checks.forEach(c=>c.checked=all.checked);refresh()});checks.forEach(c=>c.addEventListener('change',refresh));
 del?.addEventListener('click',()=>{const modal=new bootstrap.Modal(document.querySelector('#deleteCatalogModal'));document.querySelector('#confirmCatalogDelete').onclick=()=>form.submit();modal.show()});
 edit?.addEventListener('click',()=>{
  const check=checks.find(c=>c.checked),row=check?.closest('tr');if(!row)return;
  const modalId=edit.dataset.modal,modal=document.querySelector('#'+modalId),mform=modal.querySelector('form'),action=mform.querySelector('[name="action"]'),kind=form.dataset.kind;
  action.value={'song':'update_song','copy':'update_copy','genre':'update_genre','box':'update_box','section':'update_section'}[kind];
  let id=mform.querySelector('[name="record_id"]');if(!id){id=document.createElement('input');id.type='hidden';id.name='record_id';mform.appendChild(id)}id.value=row.dataset.id;
  if(kind==='section'){mform.elements.section_code.value=row.dataset.code;mform.elements.section_name.value=row.dataset.name}
  if(kind==='genre'){mform.elements.section_id.value=row.dataset.section;mform.elements.genre_no.value=row.dataset.no;mform.elements.genre_name.value=row.dataset.name}
  if(kind==='box'){mform.elements.genre_id.value=row.dataset.genre;mform.elements.box_no.value=row.dataset.no;mform.elements.box_description.value=row.dataset.description}
  if(kind==='song'){mform.elements.box_id.value=row.dataset.box;mform.elements.song_no.value=row.dataset.no;mform.elements.title.value=row.dataset.title;mform.elements.composer.value=row.dataset.composer;mform.elements.arranger.value=row.dataset.arranger;mform.elements.lyricist.value=row.dataset.lyricist}
  if(kind==='copy'){setCopyModalMode('edit');mform.elements.song_id.value=row.dataset.song;chooseCopySong({song_id:row.dataset.song,reference:row.dataset.reference,title:row.dataset.title});mform.elements.copy_no.value=row.dataset.no;mform.elements.condition.value=row.dataset.condition;mform.elements.status.value=row.dataset.status}
  new bootstrap.Modal(modal).show();
 });
});
</script><script src="/MAI_System/legacy/maisys/table-pagination.js?v=5"></script></body></html>
