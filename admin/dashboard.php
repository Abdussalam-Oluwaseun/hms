<?php
require_once '../includes/auth_middleware.php';
check_auth(['admin']);
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

$stats = [
    'patients' => $conn->query("SELECT COUNT(*) FROM patients")->fetchColumn(),
    'doctors' => $conn->query("SELECT COUNT(*) FROM doctors")->fetchColumn(),
    'appointments' => $conn->query("SELECT COUNT(*) FROM appointments")->fetchColumn(),
    'revenue' => $conn->query("SELECT SUM(total_amount) FROM billing WHERE payment_status = 'paid'")->fetchColumn() ?: 0
];

include '../includes/header.php';
?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Admin Dashboard</h2>
        <p class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></p>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Total Patients</h5>
                <h2 class="mb-0 fw-bold"><?php echo $stats['patients']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Total Doctors</h5>
                <h2 class="mb-0 fw-bold"><?php echo $stats['doctors']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Appointments</h5>
                <h2 class="mb-0 fw-bold"><?php echo $stats['appointments']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Total Revenue</h5>
                <h2 class="mb-0 fw-bold">$<?php echo number_format($stats['revenue'], 2); ?></h2>
            </div>
        </div>
    </div>
</div>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Quick Actions</div>
            <div class="card-body">
                <a href="manage_users.php" class="btn btn-outline-primary mb-2 w-100 fw-semibold">Manage Users</a>
                <a href="manage_departments.php" class="btn btn-outline-secondary w-100 fw-semibold">Manage Departments</a>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
