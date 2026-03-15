<?php
session_start();
include 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        if ($user['role'] == 'admin') {
            header("Location: admin/admin.php");
        } else {
            header("Location: user/credited_view.php");
        }
        exit();
    } else {
        $error = "Invalid username or password";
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
        <h1><i class="fas fa-sign-in-alt"></i> Login</h1>
        <p>Sign in to manage your income and expenses.</p>
    </div>
    <div class="auth-card-clean">
        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group-clean">
                <label>Email or Username</label>
                <input type="text" name="username" class="form-control-clean" placeholder="enter your e mail" required>
            </div>
            <div class="form-group-clean">
                <label>Password</label>
                <input type="password" name="password" class="form-control-clean" placeholder="enter your password" required>
            </div>
            <button type="submit" class="btn-submit-clean">Login</button>
        </form>
        <div class="auth-footer-clean">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
