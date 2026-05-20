<?php
require_once '../includes/auth_middleware.php';
check_auth(['patient']);
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();
$patient_user_id = $_SESSION['user_id'];

// Get patient ID
$stmt = $conn->prepare("SELECT id FROM patients WHERE user_id = :uid");
$stmt->execute(['uid' => $patient_user_id]);
$patient = $stmt->fetch();
$patient_id = $patient['id'];

// Get appointments
$stmt = $conn->prepare("
    SELECT a.*, d.name as dept_name, u.first_name as doc_fname, u.last_name as doc_lname 
    FROM appointments a
    JOIN departments d ON a.department_id = d.id
    JOIN doctors doc ON a.doctor_id = doc.id
    JOIN users u ON doc.user_id = u.id
    WHERE a.patient_id = :pid
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute(['pid' => $patient_id]);
$appointments = $stmt->fetchAll();

include '../includes/header.php';
?>
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold">Patient Dashboard</h2>
        <p class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></p>
    </div>
    <div class="col-md-4 text-end">
        <a href="book_appointment.php" class="btn btn-primary fw-bold shadow-sm">Book New Appointment</a>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">My Appointments</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date & Time</th>
                            <th>Department</th>
                            <th>Doctor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($appointments)): ?>
                            <tr><td colspan="4" class="text-center py-4">No appointments found.</td></tr>
                        <?php else: ?>
                            <?php foreach($appointments as $app): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($app['appointment_date'] . ' ' . $app['appointment_time']); ?></td>
                                <td><?php echo htmlspecialchars($app['dept_name']); ?></td>
                                <td>Dr. <?php echo htmlspecialchars($app['doc_fname'] . ' ' . $app['doc_lname']); ?></td>
                                <td>
                                    <?php if($app['status'] == 'scheduled'): ?>
                                        <span class="badge bg-warning text-dark">Scheduled</span>
                                    <?php elseif($app['status'] == 'completed'): ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
