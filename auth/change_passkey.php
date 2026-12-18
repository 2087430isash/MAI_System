<?php
    session_start();
    require_once '../config/db_con.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Invalid Request!'
        ]);
        exit;
    }

    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Unauthorized!'
        ]);
        exit;
    }

    $new_passkey = trim($_POST['new_passkey'] ?? '');
    $confirm_passkey = trim($_POST['confirm_passkey'] ?? '');

    if (empty($new_passkey) || empty($confirm_passkey)) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Passkey field cannot be empty'
        ]);
        exit;
    }

    if ($new_passkey !== $confirm_passkey) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Passkey do not match'
        ]);
        exit;
    }

    if (strlen($new_passkey) < 6) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Must be 6 characters'
        ]);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $hashed = password_hash($new_passkey, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        UPDATE tbl_users 
        SET password_hash = ?, change_passkey = 0 
        WHERE user_id = ?
    ");
    $stmt->bind_param("si", $hashed, $user_id);

    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Passkey Updated!'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Update Failed!'
        ]);
    }

    $stmt->close();
    $conn->close();
?>