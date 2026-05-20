<?php
session_start();
require_once '../config/Database.php';
require_once '../includes/functions.php';

if (isset($_SESSION['user_id'])) {
    redirect('/hms/' . $_SESSION['role_name'] . '/dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $phone = sanitize_input($_POST['phone']);

    $db = new Database();
    $conn = $db->getConnection();

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        $error = "Email already registered.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Get patient role id
        $stmt = $conn->query("SELECT id FROM roles WHERE name = 'patient'");
        $role = $stmt->fetch();
        $role_id = $role['id'];

        try {
            $conn->beginTransaction();
            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (role_id, first_name, last_name, email, password_hash, phone) VALUES (:role_id, :first_name, :last_name, :email, :password_hash, :phone)");
            $stmt->execute([
                'role_id' => $role_id,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'password_hash' => $password_hash,
                'phone' => $phone
            ]);
            $user_id = $conn->lastInsertId();

            // Insert patient profile
            $stmt = $conn->prepare("INSERT INTO patients (user_id) VALUES (:user_id)");
            $stmt->execute(['user_id' => $user_id]);

            $conn->commit();
            $success = "Registration successful. You can now login.";
        } catch (Exception $e) {
            $conn->rollBack();
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 mt-5">
            <div class="card-body p-4">
                <h3 class="text-center mb-4 fw-bold">Patient Registration</h3>
                <?php 
                if ($error) echo display_error($error);
                if ($success) echo display_success($success);
                ?>
                <form method="POST" action="register.php">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Create Account</button>
                </form>
                <div class="text-center mt-4">
                    <span class="text-muted">Already have an account?</span> <a href="login.php" class="text-decoration-none fw-semibold">Login here</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
