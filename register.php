<?php
session_start();
include 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // Automatically set new registrations as 'user'
    // Check if username already exists
    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    if($check->get_result()->num_rows > 0) {
        $error = "Username already exists! Please try another.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $username, $password, $role);
        if ($stmt->execute()) {
            $success = "Register successfully!";
        } else {
            $error = "Registration failed!";
        }
    }
}
include 'includes/header.php';
?>
<style>
    .auth-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 4rem 2rem;
        min-height: calc(100vh - 80px);
    }
    .auth-header-external {
        text-align: center;
        margin-bottom: 2rem;
    }
    .auth-header-external h1 {
        color: #075e54;
        font-size: 2.8rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 0.5rem;
    }
    .auth-header-external p {
        color: #666;
        font-size: 1.1rem;
    }
    .auth-card-clean {
        background: white;
        border-radius: 12px;
        padding: 2rem 2.5rem;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .form-group-clean {
        margin-bottom: 1.5rem;
    }
    .form-group-clean label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 500;
        font-size: 0.95rem;
    }
    .form-control-clean {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #dcdfe6;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        transition: all 0.3s;
        background: #fff;
    }
    .form-control-clean:focus {
        outline: none;
        border-color: #25d366;
        box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.1);
    }
    .btn-submit-clean {
        width: 100%;
        padding: 12px;
        background: #4361ee;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1.05rem;
        font-weight: 500;
        cursor: pointer;
        margin-top: 1rem;
        transition: 0.3s;
    }
    .btn-submit-clean:hover {
        background: #3651d4;
    }
    .auth-footer-clean {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.95rem;
        color: #666;
    }
    .auth-footer-clean a {
        color: #4361ee;
        text-decoration: none;
        font-weight: 500;
    }
    .auth-footer-clean a:hover {
        text-decoration: underline;
    }
    .error-msg {
        background: #ffebee;
        color: #c62828;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        text-align: center;
        font-size: 0.95rem;
    }
</style>
<div class="auth-wrapper">
    <div class="auth-header-external">
        <h1><i class="fas fa-user-plus"></i> Create Account</h1>
        <p>Start tracking your income and expenses.</p>
    </div>
    <div class="auth-card-clean">
        <?php if(isset($success)): ?>
            <div class="success-msg" style="background: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.95rem;"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group-clean">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control-clean" placeholder="enter your name" required>
            </div>
            <div class="form-group-clean">
                <label>Email Address</label>
                <input type="text" name="username" class="form-control-clean" placeholder="enter your e mail" required>
            </div>
            <div class="form-group-clean">
                <label>Password</label>
                <input type="password" name="password" class="form-control-clean" placeholder="enter your password" required>
            </div>
            <button type="submit" class="btn-submit-clean">Register</button>
        </form>
        <div class="auth-footer-clean">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
