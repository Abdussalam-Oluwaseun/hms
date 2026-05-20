<?php
session_start();
require_once '../config/Database.php';
require_once '../includes/functions.php';

if (isset($_SESSION['user_id'])) {
    redirect('/hms/' . $_SESSION['role_name'] . '/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];

    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = :email AND u.status = 'active'");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['role_name'] = $user['role_name'];
        $_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];
        redirect('/hms/' . $user['role_name'] . '/dashboard.php');
    } else {
        $error = "Invalid email or password or account is inactive.";
    }
}
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 mt-5">
            <div class="card-body p-4">
                <h3 class="text-center mb-4 fw-bold">Login to HMS</h3>
                <?php if ($error) echo display_error($error); ?>
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email address</label>
                        <input type="email" name="email" class="form-control" required placeholder="name@example.com">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Login</button>
                </form>
                <div class="text-center mt-4">
                    <span class="text-muted">Don't have a patient account?</span> <a href="register.php" class="text-decoration-none fw-semibold">Register here</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
