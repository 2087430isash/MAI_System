<?php
session_start();
if(!isset($_SESSION['user_id'])||!in_array($_SESSION['position']??'', ['Administrator','Moderator','Conductor'], true)){$_SESSION['login_required']=true;header("Location:/MAI_System/legacy/maisys/index.php");exit;}
require_once '../../../config/db_con.php';
$inventory=$conn->query("SELECT copy_status,COUNT(*) total FROM vw_copy_inventory GROUP BY copy_status");
$active=$conn->query("SELECT * FROM vw_active_dispensing ORDER BY dispense_date DESC");
$overdue=$conn->query("SELECT * FROM vw_overdue_dispensing");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reports | MUSIKArch</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/sidebar.css"><link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/dashboard.css"></head><body>
<?php include '../../sidebar.php'; ?><main class="main-content"><div class="container-fluid">
<div class="page-head"><div><h1>Reports</h1><p>Inventory and dispensing summaries</p></div></div>
<div class="quick-grid">
<div class="card-panel content-pad"><div class="panel-title">Copy Inventory Status</div><div class="crud-toolbar"><span class="selection-count" id="inventoryCount">0 selected</span><button type="button" class="icon-action" id="printSelected" data-tooltip="Print Report" disabled><i class="fas fa-print"></i></button></div><div class="table-responsive"><table class="table" id="inventoryTable"><thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Status</th><th>Total</th></tr></thead><tbody>
<?php $n=0;$inventoryRows=[];if($inventory):while($r=$inventory->fetch_assoc()):$n++;$inventoryRows[]=$r;?><tr><td><input type="checkbox" class="row-check"></td><td><?= htmlspecialchars($r['copy_status']) ?></td><td><strong><?= $r['total'] ?></strong></td></tr><?php endwhile;endif;if(!$n):?><tr><td colspan="3" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-chart-pie"></i></div><h4>No inventory data</h4><p>Add copies to generate inventory reports.</p></div></td></tr><?php endif;?>
</tbody></table></div></div>
<div class="card-panel content-pad"><div class="panel-title">Overdue Lending</div><p class="display-6"><?= $overdue ? $overdue->num_rows : 0 ?></p><small class="text-danger">Transactions past due date</small></div>
</div>
<div class="card-panel content-pad mt-3"><div class="panel-title">Active Dispensing</div><div class="crud-toolbar"><span class="selection-count" id="dispensingCount">0 selected</span><button type="button" class="icon-action" id="printDispensing" data-tooltip="Print Selected" disabled><i class="fas fa-print"></i></button><button type="button" class="icon-action" id="exportDispensing" data-tooltip="Export CSV" disabled><i class="fas fa-file-csv"></i></button></div><div class="table-responsive"><table class="table" id="dispensingTable"><thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Recipient</th><th>Purpose</th><th>Issued</th><th>Expected Return</th><th>Status</th></tr></thead><tbody>
<?php $n=0;if($active):while($r=$active->fetch_assoc()):$n++;?><tr><td><input type="checkbox" class="row-check"></td><td><?= htmlspecialchars($r['recipient_name']) ?></td><td><?= htmlspecialchars($r['purpose']) ?></td><td><?= date('M j, Y',strtotime($r['dispense_date'])) ?></td><td><?= $r['expected_return']?date('M j, Y',strtotime($r['expected_return'])):'—' ?></td><td><?= $r['dispensing_status'] ?></td></tr><?php endwhile;endif;if(!$n):?><tr><td colspan="6" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-file-lines"></i></div><h4>No active dispensing records</h4><p>Dispensed copies and lending records will appear here.</p></div></td></tr><?php endif;?>
</tbody></table></div></div>
</div></main>
<script src="/MAI_System/legacy/maisys/sidebar.js"></script>
<script>
function setupSelection(tableId,countId,buttonIds){
 const table=document.querySelector(tableId),checks=[...table.querySelectorAll('.row-check')],all=table.querySelector('.select-all'),count=document.querySelector(countId),buttons=buttonIds.map(id=>document.querySelector(id));
 function refresh(){const n=checks.filter(c=>c.checked).length;if(count)count.textContent=`${n} selected`;buttons.forEach(b=>b&&(b.disabled=n===0));if(all)all.checked=checks.length>0&&n===checks.length}
 all?.addEventListener('change',()=>{checks.forEach(c=>c.checked=all.checked);refresh()});checks.forEach(c=>c.addEventListener('change',refresh));
}
setupSelection('#inventoryTable','#inventoryCount',['#printSelected']);setupSelection('#dispensingTable','#dispensingCount',['#printDispensing','#exportDispensing']);
document.querySelector('#printSelected')?.addEventListener('click',()=>window.print());document.querySelector('#printDispensing')?.addEventListener('click',()=>window.print());
document.querySelector('#exportDispensing')?.addEventListener('click',()=>{const table=document.querySelector('#dispensingTable'),rows=[...table.querySelectorAll('tbody tr')].filter(r=>r.querySelector('.row-check')?.checked);const csv=[['Recipient','Purpose','Issued','Expected Return','Status'],...rows.map(r=>[...r.cells].slice(1).map(c=>`"${c.innerText.replaceAll('"','""')}"`)].map(r=>r.join(','))).join('\n');const blob=new Blob([csv],{type:'text/csv'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='dispensing-report.csv';a.click();URL.revokeObjectURL(url)});
</script><script src="/MAI_System/legacy/maisys/table-pagination.js?v=3"></script></body></html>
