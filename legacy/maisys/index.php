<?php
session_start();

if(isset($_SESSION['user_id'])){
 $targets=[
  'Administrator'=>'/MAI_System/legacy/maisys/admin/html/dashboard.php',
  'Moderator'=>'/MAI_System/legacy/maisys/admin/html/dashboard.php',
  'Conductor'=>'/MAI_System/legacy/maisys/admin/html/dashboard.php',
  'Member'=>'/MAI_System/legacy/maisys/member/html/dashboard.php',
  'Custodian'=>'/MAI_System/legacy/maisys/custodian/html/dashboard.php'
 ];
 if(isset($targets[$_SESSION['position']])){header("Location: ".$targets[$_SESSION['position']]);exit;}
}

$auto_open_modal=false;
if(isset($_SESSION['login_required'])&&$_SESSION['login_required']){$auto_open_modal=true;unset($_SESSION['login_required']);}
$logoutAuditFailed=isset($_GET['logout_audit'])&&$_GET['logout_audit']==='failed';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CUGC MUSIKArch</title>
  <link rel="icon" href="/MAI_System/legacy/assets/images/maisys-logo.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/sidebar.css">
  <link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/user_login.css?v=4">
</head>
<body>
<main class="landing-hero">
  <div class="hero-shell">
    <section class="hero-copy">
      <h1 class="hero-title">CUGC <span>MUSIKArch</span></h1>
      <p class="hero-subtitle">Preserving choral heritage through careful cataloging, secure lending, and digital stewardship.</p>
      <div class="hero-actions">
        <button type="button" class="btn btn-enter" data-bs-toggle="modal" data-bs-target="#loginModal">
          <span>Enter Archive</span><i class="fas fa-arrow-right"></i>
        </button>
        <div class="hero-index"><strong>01</strong><span>Archive portal</span></div>
      </div>
    </section>
  </div>

  <div class="hero-pills">
    <div class="feature-pill"><i class="fas fa-music"></i><span>10,000+ Scores</span></div>
    <div class="feature-pill"><i class="fas fa-shield-alt"></i><span>Audited Lending</span></div>
    <div class="feature-pill"><i class="fas fa-users"></i><span>Member Access</span></div>
  </div>
</main>

<?php include 'user_login.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="/MAI_System/legacy/maisys/toast.js"></script>
<script src="/MAI_System/legacy/maisys/user_login.js?v=2"></script>
<script>
<?php if($auto_open_modal):?>
document.addEventListener('DOMContentLoaded',()=>{
  showMaiToast('Login Required!', 'error');
  new bootstrap.Modal(document.getElementById('loginModal')).show();
});
<?php endif;?>
<?php if($logoutAuditFailed):?>
document.addEventListener('DOMContentLoaded',()=>showMaiToast('Logout could not be recorded. Please try again.', 'error'));
<?php endif;?>
</script>
</body>
</html>
