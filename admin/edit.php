<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { exit(); }
include '../includes/db.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? 0;
$table = ($type === 'cost') ? 'cost_amount' : 'credited_amount';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $conn->query("UPDATE $table SET date='$date', name='$name', amount='$amount' WHERE id=$id");
    header("Location: {$type}_amount.php");
    exit();
}

$result = $conn->query("SELECT * FROM $table WHERE id=$id");
$row = $result->fetch_assoc();
include '../includes/header.php';
?>
<div class="dashboard-header">
    <h2>Edit Record (#<?= $id ?>)</h2>
    <p class="dashboard-subtitle">Update information for the selected transaction</p>
</div>

<form method="POST" style="max-width: 500px; margin: 0 auto;">
    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" value="<?= $row['date'] ?>" required>
    </div>
    <div class="form-group">
        <label>Name / Descriptor</label>
        <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
    </div>
    <div class="form-group">
        <label>Amount (₹)</label>
        <input type="number" step="0.01" name="amount" value="<?= $row['amount'] ?>" required>
    </div>
    
    <div style="display: flex; gap: 10px; margin-top: 1.5rem;">
        <button type="submit" class="btn btn-success" style="flex: 1;"><i class="fas fa-save"></i> UPDATE</button>
        <a href="<?= $type ?>_amount.php" class="btn btn-danger" style="flex: 1; text-align: center;"><i class="fas fa-times"></i> Cancel</a>
    </div>
</form>

<?php include '../includes/footer.php'; ?>