<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../includes/header.php';
?>



<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
<div class="container">
    <div class="dashboard-header">
        <h2 lang="ta">சிவன் கோவில் கணக்கு பதிவேடு</h2>
        <h2 lang="ta">நிர்வாகி கட்டுப்பாடு</h2>
        <p class="dashboard-subtitle">Welcome back, Administrator</p>
    </div>
    
    <div class="card-container">
        <!-- Credited Amount Card -->
        <a href="credited_amount.php" class="admin-card card-credited">
            <div class="card-icon">
                <i class="fas fa-rupee-sign"></i>
            </div>
            <div class="card-content">
                <h3 lang="ta">வரவு தொகை</h3>
                <p>Manage incoming payments</p>
                <span class="badge">View Details →</span>
            </div>
        </a>
        
        <!-- Cost Amount Card -->
        <a href="cost_amount.php" class="admin-card card-cost">
            <div class="card-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="card-content">
                <h3 lang="ta">செலவு தொகை</h3>
                <p>Track expenses</p>
                <span class="badge">View Details →</span>
            </div>
        </a>
        
        <!-- Manage Users Card -->
        <a href="users.php" class="admin-card card-users">
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-content">
                <h3 lang="ta">பயனர்களை நிர்வகிக்கவும்</h3>
                <p>Manage user accounts</p>
                <span class="badge">View Details →</span>
            </div>
        </a>
    </div>
    
    <!-- Range Calculation matching the design -->
    <div class="stats-counter-grid" style="display: flex; gap: 30px; justify-content: center; flex-wrap: wrap; margin-top: 2rem; margin-bottom: 3rem; max-width: 1000px; margin-left: auto; margin-right: auto;">
        
        <div style="background: white; border-radius: 12px; padding: 40px 20px; width: 300px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div style="color: #008f82; font-size: 2.8rem; font-weight: 800; font-family: 'Poppins', sans-serif; margin-bottom: 15px;" id="totalCredited">₹0</div>
            <div style="color: #6a6473; font-size: 1.1rem; font-weight: 500;" lang="ta">மொத்த வரவு</div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 40px 20px; width: 300px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div style="color: #008f82; font-size: 2.8rem; font-weight: 800; font-family: 'Poppins', sans-serif; margin-bottom: 15px;" id="totalCost">₹0</div>
            <div style="color: #6a6473; font-size: 1.1rem; font-weight: 500;" lang="ta">மொத்த செலவு</div>
        </div>

        <div style="background: white; border-radius: 12px; padding: 40px 20px; width: 300px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div style="color: #008f82; font-size: 2.8rem; font-weight: 800; font-family: 'Poppins', sans-serif; margin-bottom: 15px;" id="totalUsers">0</div>
            <div style="color: #6a6473; font-size: 1.1rem; font-weight: 500;" lang="ta">மொத்த பயனர்கள்</div>
        </div>

    </div>
    
    <div class="logout-section" style="background: transparent; box-shadow: none;">
        <a href="../logout.php" class="logout-btn" style="background: #ff5263; color: white;">
            <i class="fas fa-sign-out-alt"></i>
            <span lang="ta">வெளியேறு</span>
        </a>
    </div>
</div>

<?php
// Fetch actual statistics inside here so they can be injected into the JS properly
include '../includes/db.php';
$tCredited = 0; $tCost = 0; $tUsers = 0;

$rc = $conn->query("SELECT SUM(amount) AS total FROM credited_amount");
if($rc && $row = $rc->fetch_assoc()) $tCredited = $row['total'] ?? 0;

$rCost = $conn->query("SELECT SUM(amount) AS total FROM cost_amount");
if($rCost && $row = $rCost->fetch_assoc()) $tCost = $row['total'] ?? 0;

$ru = $conn->query("SELECT COUNT(*) AS total FROM users");
if($ru && $row = $ru->fetch_assoc()) $tUsers = $row['total'] ?? 0;
?>

<!-- JavaScript to fetch and display stats -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    function animateValue(elementId, start, end, duration) {
        if(end == 0) {
            document.getElementById(elementId).textContent = elementId.includes('Users') ? '0' : '₹0';
            return;
        }
        
        const element = document.getElementById(elementId);
        const range = end - start;
        const increment = range / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= end) {
                current = end;
                clearInterval(timer);
            }
            if (elementId.includes('Users')) {
                element.textContent = Math.floor(current);
            } else {
                element.textContent = '₹' + Math.floor(current).toLocaleString('en-IN');
            }
        }, 16);
    }
    
    // Inject the real PHP values directly from the database here
    const realTotalCredited = <?php echo $tCredited; ?>;
    const realTotalCost = <?php echo $tCost; ?>;
    const realTotalUsers = <?php echo $tUsers; ?>;
    
    // Run exactly with the design from the image (fast 2 seconds counting)
    animateValue('totalCredited', 0, realTotalCredited, 2000);
    animateValue('totalCost', 0, realTotalCost, 2000);
    animateValue('totalUsers', 0, realTotalUsers, 2000);
});
</script>

<style>
/* Correct the Background */    
body { background-color: #e4ddd3 !important; }
</style>

<?php include '../includes/footer.php'; ?>
