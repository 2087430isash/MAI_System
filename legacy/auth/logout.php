<?php
    session_start();

    $auditFailed = false;
    if (isset($_SESSION['user_id'])) {
        require_once '../config/db_con.php';
        $userId = (int) $_SESSION['user_id'];
        $position = $_SESSION['position'] ?? null;

        try {
            $auditStmt = $conn->prepare("
                INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
                VALUES ('Authentication', ?, 'LOGOUT', JSON_OBJECT('position', ?), @mai_audit_user_id)
            ");
            $auditStmt->bind_param('is', $userId, $position);
            $auditStmt->execute();
            $auditStmt->close();
        } catch (Throwable $e) {
            error_log('Logout audit failed: ' . $e->getMessage());
            $auditFailed = true;
        }
    }

    session_unset();
    session_destroy();
    header('Location: /MAI_System/legacy/maisys/index.php' . ($auditFailed ? '?logout_audit=failed' : ''));
    exit;
?>