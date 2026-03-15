<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

// Handle Role Change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['new_role'];
    
    // Ensure we don't accidentally update everyone or bad data
    if ($new_role === 'admin' || $new_role === 'user') {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $user_id);
        $stmt->execute();
    }
}

$result = $conn->query("SELECT id, name, username, role FROM users ORDER BY id ASC");

include '../includes/header.php';
?>
<a href="admin.php" class="btn btn-back mb-4"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
<div class="dashboard-header">
    <h2>Manage Users</h2>
    <p class="dashboard-subtitle">Promote users to Administrator or Demote to User.</p>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Current Role</th>
        <th>Change Role</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td>
            <span class="badge" style="margin-top: 0; <?php echo $row['role'] == 'admin' ? 'background:rgba(241,70,104,0.1); color:#f14668;' : ''; ?>">
                <?= ucfirst(htmlspecialchars($row['role'])) ?>
            </span>
        </td>
        <td>
            <form method="POST" action="" style="display:inline-flex; align-items:center; margin-bottom: 0; box-shadow: none; padding: 0;">
                <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                <select name="new_role" style="padding: 0.4rem; font-size: 0.9rem; margin-right: 10px; width: auto; display: inline-block;">
                    <option value="user" <?= $row['role'] == 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <button type="submit" class="btn btn-success" style="padding: 0.4rem 0.8rem; font-size: 0.9rem; margin: 0;"><i class="fas fa-save"></i> Update</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>