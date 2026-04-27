<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) {
    $user = get_logged_in_user();
    header("Location: dashboard_" . $user['role'] . ".php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = find_user_by_email($email);
    if ($user && $user['password'] === $password) {
        if ($user['role'] === 'doctor' && $user['status'] !== 'approved') {
            $error = "Your account is pending admin approval.";
        } else {
            login_user($user);
            header("Location: dashboard_" . $user['role'] . ".php");
            exit();
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Telemed Pro</title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="auth-page">
<div class="auth-bg-pattern"></div>
<div class="floating-icon top-right"><i class="fas fa-pills"></i></div>
<div class="floating-icon bottom-left"><i class="fas fa-stethoscope"></i></div>
<div class="floating-icon top-left"><i class="fas fa-heartbeat"></i></div>
<div class="floating-icon bottom-right"><i class="fas fa-dna"></i></div>

<div class="auth-wrapper">
    <div class="auth-side-panel">
        <i class="fas fa-user-md main-icon"></i>
        <h2>Telemed Pro</h2>
        <p>Your Secure Healthcare Portal</p>
        <div style="display: flex; gap: 20px; margin-top: 20px; font-size: 24px; opacity: 0.8;">
            <i class="fas fa-hospital"></i>
            <i class="fas fa-flask"></i>
            <i class="fas fa-heart"></i>
        </div>
    </div>
    <div class="auth-container">
        <div class="auth-card">
            <h1><i class="fas fa-hospital auth-heading-icon"></i> Login</h1>
            <p>Welcome back to your healthcare portal</p>
            
            <div class="divider-heartbeat"><i class="fas fa-heartbeat"></i></div>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-with-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" required placeholder="name@example.com">
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
            </div>
            <button type="submit" name="action" value="login" class="btn btn-primary">
                Sign In <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
            </button>
        </form>

        <div style="margin-top: 20px; text-align: center; font-size: 14px;">
            Don't have an account? <a href="register.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Register here</a>
        </div>
    </div>
</div>
</div>
</body>
</html>
