<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$users = get_users();
foreach ($users as $u) {
    if ($u['id'] === 'patient_69c6ad951e654') {
        login_user($u);
        header("Location: dashboard_patient.php?page=reports");
        exit();
    }
}
echo "Patient not found.";
?>
