<?php
require_once '../includes/auth_middleware.php';
check_auth(['receptionist']);
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

$stats = [
    'pending_bills' => $conn->query("SELECT COUNT(*) FROM billing WHERE payment_status = 'pending'")->fetchColumn(),
    'todays_appointments' => $conn->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()")->fetchColumn()
];

include '../includes/header.php';
?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Receptionist Dashboard</h2>
        <p class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></p>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-warning mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-semibold text-dark">Pending Bills</h5>
                <h2 class="mb-0 fw-bold text-dark"><?php echo $stats['pending_bills']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-info mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Today's Appointments</h5>
                <h2 class="mb-0 fw-bold"><?php echo $stats['todays_appointments']; ?></h2>
            </div>
        </div>
    </div>
</div>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Quick Actions</div>
            <div class="card-body">
                <a href="billing.php" class="btn btn-outline-primary mb-2 w-100 fw-semibold">Manage Billing</a>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
