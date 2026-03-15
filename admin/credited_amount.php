<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

// Add display_order column if it doesn't exist
$check_col = $conn->query("SHOW COLUMNS FROM credited_amount LIKE 'display_order'");
if ($check_col->num_rows == 0) {
    $conn->query("ALTER TABLE credited_amount ADD COLUMN display_order INT DEFAULT 0");
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['date'])) {
    $date = $_POST['date'];
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    // Get max display_order
    $max_res = $conn->query("SELECT MAX(display_order) as max_order FROM credited_amount");
    $max_row = $max_res->fetch_assoc();
    $next_order = intval($max_row['max_order']) + 1;
    $conn->query("INSERT INTO credited_amount (date, name, amount, display_order) VALUES ('$date', '$name', '$amount', $next_order)");
}

$result = $conn->query("SELECT * FROM credited_amount ORDER BY display_order ASC, id ASC");

include '../includes/header.php';
?>
<a href="admin.php" class="btn btn-back mb-4"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
<div class="dashboard-header">
    <h2> வரவு தொகை</h2>
    <p class="dashboard-subtitle">Record and strictly manage all your income.</p>
</div>

<form method="POST" class="inline-form">
    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="form-group">
        <label>Credit Source / Name</label>
        <input type="text" name="name" required placeholder="e.g. Salary, Client...">
    </div>
    <div class="form-group">
        <label>Amount (₹)</label>
        <input type="number" step="0.01" name="amount" required placeholder="0.00">
    </div>
    <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> SAVE</button>
</form>

<table id="sortable-table">
    <thead>
        <tr><th><i class="fas fa-arrows-alt-v"></i> S.No</th><th>Date</th><th>Name</th><th>Amount</th><th>Action</th></tr>
    </thead>
    <tbody id="sortable-body">
    <?php 
    $sno = 1;
    $total_amount = 0;
    while($row = $result->fetch_assoc()): 
        $total_amount += $row['amount'];
    ?>
    <tr data-id="<?= $row['id'] ?>">
        <td class="drag-handle" style="cursor: grab;"><i class="fas fa-grip-vertical" style="color: #aaa; margin-right: 8px;"></i><span class="sno"><?= $sno++ ?></span></td>
        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td style="color: var(--success-color); font-weight: 600;">₹<?= number_format($row['amount']) ?></td>
        <td class="action-buttons">
            <a href="edit.php?type=credited&id=<?= $row['id'] ?>" class="btn"><i class="fas fa-edit"></i> Edit</a>
            <a href="delete.php?type=credited&id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this record?');"><i class="fas fa-trash"></i> Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align: right; font-weight: bold;">வரவு தொகை மொத்தம் / Total Amount:</td>
            <td colspan="2" style="color: var(--success-color); font-weight: 900; font-size: 1.1em; border-top: 2px solid #ddd;">₹<?= number_format($total_amount) ?></td>
        </tr>
    </tfoot>
</table>
<div class="mt-4 text-center">
    <a href="excel_download.php?type=credited" class="btn btn-success"><i class="fas fa-file-excel"></i> Download as Excel</a>
</div>

<!-- Add SortableJS for drag and drop -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('sortable-body');
        var sortable = Sortable.create(el, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function () {
                updateOrder();
            }
        });

        function updateOrder() {
            var orderData = [];
            var rows = document.querySelectorAll('#sortable-body tr');
            rows.forEach(function(row, index) {
                var sno = index + 1;
                row.querySelector('.sno').innerText = sno; // Update Serial Number visually
                orderData.push({
                    id: row.getAttribute('data-id'),
                    order: sno
                });
            });

            // Send ajax request to save order
            var formData = new FormData();
            formData.append('action', 'update_order');
            formData.append('type', 'credited');
            formData.append('orderData', JSON.stringify(orderData));

            fetch('update_order.php', {
                method: 'POST',
                body: formData
            }).then(response => response.text())
              .then(data => console.log('Order updated:', data))
              .catch(error => console.error('Error:', error));
        }
    });
</script>

<?php include '../includes/footer.php'; ?>