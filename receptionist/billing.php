<?php
require_once '../includes/auth_middleware.php';
check_auth(['receptionist']);
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_bill'])) {
    $bill_id = $_POST['bill_id'];
    $method = $_POST['payment_method'];

    $stmt = $conn->prepare("UPDATE billing SET payment_status = 'paid', payment_method = :method WHERE id = :id");
    $stmt->execute(['method' => $method, 'id' => $bill_id]);
    header("Location: billing.php");
    exit;
}

$bills = $conn->query("
    SELECT b.*, u.first_name, u.last_name 
    FROM billing b
    JOIN patients p ON b.patient_id = p.id
    JOIN users u ON p.user_id = u.id
    ORDER BY b.invoice_date DESC
")->fetchAll();

include '../includes/header.php';
?>
<div class="row">
    <div class="col-12">
        <h3 class="fw-bold mb-3">Billing Management</h3>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice ID</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bills as $b): ?>
                        <tr>
                            <td>#INV-<?php echo str_pad($b['id'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($b['first_name'] . ' ' . $b['last_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($b['invoice_date'])); ?></td>
                            <td>$<?php echo number_format($b['total_amount'], 2); ?></td>
                            <td>
                                <?php if($b['payment_status'] == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Paid (<?php echo ucfirst($b['payment_method']); ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($b['payment_status'] == 'pending'): ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="pay_bill" value="1">
                                        <input type="hidden" name="bill_id" value="<?php echo $b['id']; ?>">
                                        <select name="payment_method" class="form-select form-select-sm d-inline w-auto" required>
                                            <option value="cash">Cash</option>
                                            <option value="card">Card</option>
                                            <option value="insurance">Insurance</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-success">Mark Paid</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">No action needed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
