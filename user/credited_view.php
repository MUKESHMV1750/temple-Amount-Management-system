<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';
$result = $conn->query("SELECT * FROM credited_amount ORDER BY display_order ASC, id ASC");

include '../includes/header.php';
?>
<div class="dashboard-header" style="margin-bottom: 2rem;">
    <h2>சிவன் கோவில் கணக்கு பதிவேடு</h2>
    <p class="dashboard-subtitle">ம.மேலவன்னியூர்  </p>
</div>

<style>
    .view-tabs {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 2rem;
    }
    .view-tabs .btn {
        padding: 1rem 2rem;
        font-size: 1rem;
        flex: 1;
        min-width: 200px;
        text-align: center;
    }
</style>

<div class="view-tabs">
    <a href="credited_view.php" class="btn btn-success"><i class="fas fa-rupee-sign"></i> வரவு தொகை</a>
    <a href="cost_view.php" class="btn" style="background: var(--secondary-color);"><i class="fas fa-wallet"></i> செலவு தொகை</a>
</div>

<h3 style="color: var(--success-color); border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">Credited Transactions List</h3>

<table>
    <thead>
        <tr><th>S.No</th><th>Date</th><th>Name</th><th>Amount</th></tr>
    </thead>
    <tbody>
    <?php 
    $sno = 1;
    $total_amount = 0;
    while($row = $result->fetch_assoc()): 
        $total_amount += $row['amount'];
    ?>
    <tr>
        <td><?= $sno++ ?></td>
        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td style="color: var(--success-color); font-weight: 600;">₹<?= number_format($row['amount']) ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align: right; font-weight: bold;">வரவு தொகை மொத்தம் / Total Amount:</td>
            <td style="color: var(--success-color); font-weight: 900; font-size: 1.1em; border-top: 2px solid #ddd;">₹<?= number_format($total_amount) ?></td>
        </tr>
    </tfoot>
</table>

<div class="mt-4 text-center">
    <a href="../admin/excel_download.php?type=credited" class="btn btn-success"><i class="fas fa-file-excel"></i> Download as Excel</a>
</div>
<?php include '../includes/footer.php'; ?>