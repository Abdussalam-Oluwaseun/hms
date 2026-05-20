<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_auth($allowed_roles = []) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /hms/auth/login.php");
        exit;
    }

    if (!empty($allowed_roles) && !in_array($_SESSION['role_name'], $allowed_roles)) {
        echo '<div class="container mt-5"><div class="alert alert-danger"><h3>Access Denied</h3><p>You do not have permission to access this page.</p><a href="/hms/' . $_SESSION['role_name'] . '/dashboard.php" class="btn btn-primary">Return to Dashboard</a></div></div>';
        exit;
    }
}
?>
