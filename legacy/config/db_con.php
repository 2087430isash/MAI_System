<?php
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "db_maisys"; 

  // Create connection
  $conn = mysqli_connect($servername, $username, $password, $dbname);

  // Check connection
  if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
  }

  $auditUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
  if ($auditUserId > 0) {
    $auditActorResult = mysqli_query($conn, "SELECT user_id FROM tbl_users WHERE user_id = $auditUserId LIMIT 1");
    if (!$auditActorResult) {
      die("Failed to validate audit actor: " . mysqli_error($conn));
    }
    if (mysqli_num_rows($auditActorResult) === 0) {
      $auditUserId = 0;
    }
  }
  $auditActor = $auditUserId > 0 ? (string) $auditUserId : 'NULL';
  if (!mysqli_query($conn, "SET @mai_audit_user_id = $auditActor")) {
    die("Failed to initialize audit actor: " . mysqli_error($conn));
  }
?>