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

if (!isset($_GET['app_id'])) {
    header("Location: dashboard.php");
    exit;
}

$app_id = $_GET['app_id'];

$stmt = $conn->prepare("
    SELECT a.*, p.id as patient_id, u.first_name, u.last_name, p.dob, p.blood_group
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN users u ON p.user_id = u.id
    WHERE a.id = :appid AND a.doctor_id = :docid
");
$stmt->execute(['appid' => $app_id, 'docid' => $doctor_id]);
$appointment = $stmt->fetch();

if (!$appointment) {
    die("Invalid appointment.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = htmlspecialchars($_POST['diagnosis']);
    $prescription = htmlspecialchars($_POST['prescription']);
    $notes = htmlspecialchars($_POST['notes']);
    $fee = $_POST['fee'] ?: 0;

    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare("INSERT INTO medical_records (patient_id, doctor_id, appointment_id, diagnosis, prescription, notes) VALUES (:pid, :docid, :appid, :diag, :pres, :notes)");
        $stmt->execute([
            'pid' => $appointment['patient_id'],
            'docid' => $doctor_id,
            'appid' => $app_id,
            'diag' => $diagnosis,
            'pres' => $prescription,
            'notes' => $notes
        ]);

        $stmt = $conn->prepare("UPDATE appointments SET status = 'completed' WHERE id = :appid");
        $stmt->execute(['appid' => $app_id]);

        $stmt = $conn->prepare("INSERT INTO billing (patient_id, appointment_id, total_amount) VALUES (:pid, :appid, :amount)");
        $stmt->execute([
            'pid' => $appointment['patient_id'],
            'appid' => $app_id,
            'amount' => $fee
        ]);

        $conn->commit();
        header("Location: dashboard.php");
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        $error = "Failed to save record: " . $e->getMessage();
    }
}

include '../includes/header.php';
?>
<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Patient Details</div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></p>
                <p><strong>DOB:</strong> <?php echo htmlspecialchars($appointment['dob']); ?></p>
                <p><strong>Blood Group:</strong> <?php echo htmlspecialchars($appointment['blood_group']); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Medical Consultation</div>
            <div class="card-body">
                <?php if(isset($error)) echo display_error($error); ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Diagnosis</label>
                        <textarea name="diagnosis" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Prescription</label>
                        <textarea name="prescription" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Consultation Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Consultation Fee ($)</label>
                        <input type="number" name="fee" class="form-control" step="0.01" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Complete Consultation & Generate Bill</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
