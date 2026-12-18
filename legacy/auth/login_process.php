<?php
    session_start();
    require_once '../config/db_con.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
        exit;
    }

    // Retrieve input
    $user_id = trim($_POST['user_id'] ?? '');
    $passkey = trim($_POST['passkey'] ?? '');

    if (empty($user_id) || empty($passkey)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Credentials']);
        exit;
    }

    // Fetch user
    $stmt = $conn->prepare("
        SELECT user_id, full_name, password_hash, position, status, change_passkey
        FROM tbl_users
        WHERE user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        echo json_encode(['status' => 'error', 'message' => 'User ID not found']);
        exit;
    }

    $user = $result->fetch_assoc();

    // Check account status
    if ($user['status'] !== 'Active') {
        echo json_encode(['status' => 'error', 'message' => 'Account Inactive']);
        exit;
    }

    // Verify passkey
    if (!password_verify($passkey, $user['password_hash'])) {
        echo json_encode(['status' => 'error', 'message' => 'Incorrect Passkey']);
        exit;
    }

    // Role-based redirect
    $redirects = [
        'Administrator' => '/MAI_System/legacy/maisys/admin/html/dashboard.php',
        'Moderator' => '/MAI_System/legacy/maisys/admin/html/dashboard.php',
        'Conductor' => '/MAI_System/legacy/maisys/admin/html/dashboard.php',
        'Member' => '/MAI_System/legacy/maisys/member/html/dashboard.php',
        'Custodian' => '/MAI_System/legacy/maisys/custodian/html/dashboard.php'
    ];
    if (!isset($redirects[$user['position']])) {
        echo json_encode(['status' => 'error', 'message' => 'Unknown user role']);
        exit;
    }
    $redirect = $redirects[$user['position']];

    $authenticatedUserId = (int) $user['user_id'];
    $authenticatedPosition = $user['position'];
    $authenticatedName = $user['full_name'];
    try {
        $auditStmt = $conn->prepare("
            INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
            VALUES ('Authentication', ?, 'LOGIN', JSON_OBJECT('full_name', ?, 'position', ?), ?)
        ");
        $auditStmt->bind_param('issi', $authenticatedUserId, $authenticatedName, $authenticatedPosition, $authenticatedUserId);
        $auditStmt->execute();
        $auditStmt->close();
    } catch (Throwable $e) {
        error_log('Login audit failed: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Unable to record login. Please try again.']);
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $authenticatedUserId;
    $_SESSION['fullname'] = $authenticatedName;
    $_SESSION['position'] = $authenticatedPosition;

    // Force password change
    if ($user['change_passkey'] == 1) {
        echo json_encode([
            'status' => 'change_password',
            'message' => 'You must change your password first.',
            'redirect' => $redirect
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Login Successful',
        'redirect' => $redirect
    ]);

    $stmt->close();
    $conn->close();
?>