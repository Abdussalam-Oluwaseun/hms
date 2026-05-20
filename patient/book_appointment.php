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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $department_id = $_POST['department_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];

    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, department_id, appointment_date, appointment_time) VALUES (:pid, :docid, :deptid, :adate, :atime)");
    if ($stmt->execute(['pid' => $patient_id, 'docid' => $doctor_id, 'deptid' => $department_id, 'adate' => $date, 'atime' => $time])) {
        header("Location: dashboard.php");
        exit;
    }
}

$departments = $conn->query("SELECT * FROM departments")->fetchAll();
$doctors = $conn->query("SELECT d.id, u.first_name, u.last_name, d.department_id FROM doctors d JOIN users u ON d.user_id = u.id")->fetchAll();

include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Book an Appointment</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Department</label>
                        <select name="department_id" id="department_id" class="form-select" required>
                            <option value="">Select Department</option>
                            <?php foreach($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Doctor</label>
                        <select name="doctor_id" id="doctor_id" class="form-select" required>
                            <option value="">Select Doctor</option>
                            <?php foreach($doctors as $doc): ?>
                                <option value="<?php echo $doc['id']; ?>" data-dept="<?php echo $doc['department_id']; ?>">Dr. <?php echo htmlspecialchars($doc['first_name'] . ' ' . $doc['last_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" name="appointment_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Time</label>
                            <input type="time" name="appointment_time" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deptSelect = document.getElementById('department_id');
    const docSelect = document.getElementById('doctor_id');
    const docOptions = Array.from(docSelect.options).slice(1); // skip default

    deptSelect.addEventListener('change', function() {
        const deptId = this.value;
        docSelect.innerHTML = '<option value="">Select Doctor</option>';
        docOptions.forEach(opt => {
            if (opt.getAttribute('data-dept') === deptId) {
                docSelect.appendChild(opt.cloneNode(true));
            }
        });
    });
});
</script>
<?php include '../includes/footer.php'; ?>
