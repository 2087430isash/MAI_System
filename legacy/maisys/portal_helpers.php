<?php
function portalRequireRole(array $allowedPositions)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user_id'])) {
        $_SESSION['login_required'] = true;
        header('Location: /MAI_System/legacy/maisys/index.php');
        exit;
    }

    if (!in_array($_SESSION['position'] ?? '', $allowedPositions, true)) {
        header('Location: /MAI_System/legacy/maisys/index.php');
        exit;
    }

    require __DIR__ . '/../config/db_con.php';
    return $conn;
}

function portalEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function portalStringInput($value)
{
    return is_string($value) ? trim($value) : '';
}

function portalIntegerInput($value)
{
    $integer = filter_var($value, FILTER_VALIDATE_INT);
    return $integer === false ? 0 : $integer;
}

function portalCsrfToken()
{
    if (empty($_SESSION['portal_csrf_token'])) {
        $_SESSION['portal_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['portal_csrf_token'];
}

function portalVerifyCsrf($token)
{
    return isset($_SESSION['portal_csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['portal_csrf_token'], $token);
}

function portalSetFlash($message, $type = 'success')
{
    $_SESSION['portal_notification'] = [
        'message' => $message,
        'type' => $type
    ];
}

function portalPageStart($title, $description)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <title><?= portalEscape($title) ?> | MUSIKArch</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
      <link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/sidebar.css">
      <link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/dashboard.css">
    </head>
    <body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="main-content"><div class="container-fluid">
      <div class="page-head"><div><h1><?= portalEscape($title) ?></h1><p><?= portalEscape($description) ?></p></div></div>
    <?php
}

function portalPageEnd()
{
    $notification = $_SESSION['portal_notification'] ?? null;
    unset($_SESSION['portal_notification']);
    ?>
    </div></main>
    <script src="/MAI_System/legacy/maisys/sidebar.js"></script>
    <script src="/MAI_System/legacy/maisys/table-pagination.js?v=5"></script>
    <script src="/MAI_System/legacy/maisys/toast.js?v=1"></script>
    <?php if ($notification): ?>
    <script>showMaiToast(<?= json_encode($notification['message'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, <?= json_encode($notification['type']) ?>);</script>
    <?php endif; ?>
    </body></html>
    <?php
}
