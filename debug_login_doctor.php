<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$users = get_users();
foreach ($users as $u) {
    if ($u['role'] === 'doctor' && $u['id'] === 'doctor_69c6aded74aba') {
        login_user($u);
        header("Location: dashboard_doctor.php");
        exit();
    }
}
echo "Doctor not found.";
?>
