<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'patient';

    $username = $_POST['username'] ?? '';
    
    if (find_user_by_email($email)) {
        $error = "Email already registered.";
    } else {
        $users = get_users();
        $new_user = [
            "id" => uniqid($role . "_"),
            "username" => $username,
            "fullname" => $fullname,
            "email" => $email,
            "password" => $password,
            "role" => $role,
            "status" => ($role === 'doctor') ? 'pending' : 'approved',
            "available" => ($role === 'doctor') ? true : null,
            "specialization" => ($role === 'doctor') ? ($_POST['specialization'] ?? 'Not specified') : null
        ];
        $users[] = $new_user;
        if (save_users($users)) {
            $msg = ($role === 'doctor') ? "Registration successful! Wait for admin approval." : "Registration successful! You can now login.";
            header("Location: index.php?success=" . urlencode($msg));
            exit();
        } else {
            $error = "Failed to save user data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Telemed Pro</title>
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
        <i class="fas fa-notes-medical main-icon"></i>
        <h2>Join Telemed</h2>
        <p>Your journey to better health begins here</p>
        <div style="display: flex; gap: 20px; margin-top: 20px; font-size: 24px; opacity: 0.8;">
            <i class="fas fa-user-md"></i>
            <i class="fas fa-file-medical-alt"></i>
            <i class="fas fa-heartbeat"></i>
        </div>
    </div>
    <div class="auth-container">
        <div class="auth-card">
            <h1><i class="fas fa-receipt auth-heading-icon"></i> Create Account</h1>
            <p>Join our telemedicine network</p>

            <div class="divider-heartbeat"><i class="fas fa-heartbeat"></i></div>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <div class="input-with-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" name="fullname" required placeholder="John Doe">
                </div>
            </div>
            <div class="form-group">
                <label>Username</label>
                <div class="input-with-icon">
                    <i class="fas fa-user-circle"></i>
                    <input type="text" name="username" required placeholder="drjohn">
                </div>
            </div>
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
            <div class="form-group">
                <label>I am a...</label>
                <div class="input-with-icon">
                    <i class="fas fa-stethoscope"></i>
                    <select name="role" id="role-select" required>
                        <option value="patient">Patient</option>
                        <option value="doctor">Doctor</option>
                    </select>
                </div>
            </div>

            <div class="form-group" id="specialization-group" style="display: none;">
                <label>Specialization <span style="color: red;">*</span></label>
                <div class="input-with-icon">
                    <i class="fas fa-dna"></i>
                    <input type="text" name="specialization" id="specialization-input" placeholder="Enter specialization (e.g., Cardiologist, ENT, Dermatologist)">
                </div>
            </div>
            <button type="submit" name="action" value="register" class="btn btn-primary">
                Create Account <i class="fas fa-plus" style="margin-left: 5px;"></i>
            </button>
        </form>

        <div style="margin-top: 20px; text-align: center; font-size: 14px;">
            Already have an account? <a href="index.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Login here</a>
        </div>
    </div>
</div>
</div>
<script>
    document.getElementById('role-select').addEventListener('change', function() {
        var specGroup = document.getElementById('specialization-group');
        var specInput = document.getElementById('specialization-input');
        if (this.value === 'doctor') {
            specGroup.style.display = 'block';
            specInput.required = true;
        } else {
            specGroup.style.display = 'none';
            specInput.required = false;
        }
    });

    // Trigger on load if form preserves 'doctor'
    if (document.getElementById('role-select').value === 'doctor') {
        document.getElementById('specialization-group').style.display = 'block';
        document.getElementById('specialization-input').required = true;
    }
</script>
</body>
</html>
