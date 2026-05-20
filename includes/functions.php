<?php
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function display_error($message) {
    return '<div class="alert alert-danger" role="alert">' . $message . '</div>';
}

function display_success($message) {
    return '<div class="alert alert-success" role="alert">' . $message . '</div>';
}

function get_role_name($role_id, $conn) {
    $stmt = $conn->prepare("SELECT name FROM roles WHERE id = :id");
    $stmt->execute(['id' => $role_id]);
    $role = $stmt->fetch();
    return $role ? $role['name'] : 'unknown';
}
?>
