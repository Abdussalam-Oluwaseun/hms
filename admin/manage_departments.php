<?php
require_once '../includes/auth_middleware.php';
check_auth(['admin']);
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_dept'])) {
    $name = htmlspecialchars($_POST['name']);
    $desc = htmlspecialchars($_POST['description']);
    $stmt = $conn->prepare("INSERT INTO departments (name, description) VALUES (:name, :desc)");
    $stmt->execute(['name' => $name, 'desc' => $desc]);
    header("Location: manage_departments.php");
    exit;
}

$departments = $conn->query("SELECT * FROM departments ORDER BY name")->fetchAll();

include '../includes/header.php';
?>
<div class="row">
    <div class="col-md-8">
        <h3 class="fw-bold mb-3">Departments</h3>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Name</th><th>Description</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($departments as $d): ?>
                        <tr>
                            <td><?php echo $d['id']; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($d['name']); ?></td>
                            <td><?php echo htmlspecialchars($d['description']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Add Department</div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="add_dept" value="1">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Add Department</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
