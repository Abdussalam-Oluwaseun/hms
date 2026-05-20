<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/header.php';
?>
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border text-center mt-5">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold text-primary mb-3">Welcome to HMS</h1>
        <p class="col-md-8 fs-5 mx-auto text-muted mb-5">Your comprehensive Hospital Management System for seamless scheduling, billing, and patient care.</p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="auth/login.php" class="btn btn-primary btn-lg px-4 me-2 fw-semibold">Login to Portal</a>
            <a href="auth/register.php" class="btn btn-outline-primary btn-lg px-4 fw-semibold">Patient Registration</a>
        <?php else: ?>
            <a href="<?php echo $_SESSION['role_name']; ?>/dashboard.php" class="btn btn-success btn-lg px-4 fw-semibold">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</div>
<div class="row mt-5 text-center">
    <div class="col-md-4">
        <h4 class="fw-bold">Easy Scheduling</h4>
        <p class="text-muted">Book appointments with specialized doctors instantly.</p>
    </div>
    <div class="col-md-4">
        <h4 class="fw-bold">Digital Records</h4>
        <p class="text-muted">Access your medical history and prescriptions anytime.</p>
    </div>
    <div class="col-md-4">
        <h4 class="fw-bold">Seamless Billing</h4>
        <p class="text-muted">Transparent invoicing and quick payment processing.</p>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
