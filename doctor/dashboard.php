<?php
require_once '../includes/auth_middleware.php';
check_auth(['doctor']);
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();
$doctor_user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id FROM doctors WHERE user_id = :uid");
$stmt->execute(['uid' => $doctor_user_id]);
$doc = $stmt->fetch();
$doctor_id = $doc['id'];

$stmt = $conn->prepare("
    SELECT a.*, u.first_name, u.last_name, p.gender, p.blood_group
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN users u ON p.user_id = u.id
    WHERE a.doctor_id = :docid AND a.appointment_date = CURDATE()
    ORDER BY a.appointment_time ASC
");
$stmt->execute(['docid' => $doctor_id]);
$todays_appointments = $stmt->fetchAll();

include '../includes/header.php';
?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Doctor Dashboard</h2>
        <p class="text-muted">Welcome, Dr. <?php echo htmlspecialchars($_SESSION['name']); ?></p>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>Today's Appointments (<?php echo date('M d, Y'); ?>)</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Time</th>
                            <th>Patient Name</th>
                            <th>Gender</th>
                            <th>Blood Group</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($todays_appointments)): ?>
                            <tr><td colspan="6" class="text-center py-4">No appointments for today.</td></tr>
                        <?php else: ?>
                            <?php foreach($todays_appointments as $app): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($app['appointment_time']); ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($app['gender'] ?? '')); ?></td>
                                <td><?php echo htmlspecialchars($app['blood_group']); ?></td>
                                <td>
                                    <?php if($app['status'] == 'scheduled'): ?>
                                        <span class="badge bg-warning text-dark">Scheduled</span>
                                    <?php elseif($app['status'] == 'completed'): ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($app['status'] == 'scheduled'): ?>
                                        <a href="consultation.php?app_id=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary">Consult</a>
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
