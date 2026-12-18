<?php
session_start();
if(!isset($_SESSION['user_id'])||!in_array($_SESSION['position']??'', ['Administrator','Moderator','Conductor'], true)){$_SESSION['login_required']=true;header("Location:/MAI_System/maisys/index.php");exit;}
require_once '../../../config/db_con.php';
$logs=$conn->query("SELECT * FROM vw_recent_audit");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Audit Logs | MUSIKArch</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><link rel="stylesheet" href="/MAI_System/assets/stylesheets/sidebar.css"><link rel="stylesheet" href="/MAI_System/assets/stylesheets/dashboard.css"></head><body>
<?php include '../../sidebar.php'; ?><main class="main-content"><div class="container-fluid"><div class="page-head"><div><h1>Audit Logs</h1><p>Last 30 days of system changes</p></div></div><div class="card-panel content-pad"><div class="table-responsive"><table class="table"><thead><tr><th>Date</th><th>Table</th><th>Record</th><th>Action</th><th>Changed By</th></tr></thead><tbody>
<?php $hasLogs=false;if($logs):while($r=$logs->fetch_assoc()):$hasLogs=true?><tr><td><?= date('M j, Y h:i A',strtotime($r['changed_at'])) ?></td><td><?= htmlspecialchars($r['table_name']) ?></td><td>#<?= $r['record_id'] ?></td><td><span class="badge text-bg-dark"><?= $r['action'] ?></span></td><td><?= htmlspecialchars($r['changed_by_name']?:'System') ?></td></tr><?php endwhile;endif;if(!$hasLogs):?><tr><td colspan="5" class="empty-table"><div class="empty-state"><div class="empty-state-icon"><i class="fas fa-clock-rotate-left"></i></div><h4>No audit activity</h4><p>Logs during the last 30 days will appear here.</p></div></td></tr><?php endif;?>
</tbody></table></div></div></div></main><script src="/MAI_System/maisys/sidebar.js"></script><script src="/MAI_System/maisys/table-pagination.js?v=3"></script></body></html>
