<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

restrict_access(['doctor']);
$user = get_logged_in_user();
$error = '';
$success = '';

// Routing
$page = $_GET['page'] ?? 'dashboard';

// Ensure upload directory exists
if (!is_dir('uploads/prescriptions')) {
    mkdir('uploads/prescriptions', 0777, true);
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $appointments = get_appointments();
    $updated = false;

    if ($_POST['action'] == 'join_call') {

        $room = preg_replace("/[^a-zA-Z0-9_\-]/", "", $_POST['room']);

        header("Location: https://meet.jit.si/" . $room);
        exit();
    }

    if ($action === 'upload_prescription') {
        $allowed = ['pdf', 'jpg', 'png', 'jpeg'];
        $file = $_FILES['prescription'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "Invalid file type. Only PDF, JPG, and PNG are allowed.";
        } else {
            $fileName = time() . "_" . basename($file['name']);
            $path = "uploads/prescriptions/" . $fileName;

            if (move_uploaded_file($file['tmp_name'], $path)) {
                $prescriptions_list = get_prescriptions();
                $prescriptions_list[] = [
                    "id" => uniqid('rx_'),
                    "doctor" => $user['fullname'],
                    "doctor_id" => $user['id'],
                    "patient" => $_POST['patient_name'] ?? 'Unknown',
                    "patient_id" => $_POST['patient_id'] ?? '',
                    "file" => $path,
                    "original_name" => $file['name'],
                    "time" => date("Y-m-d H:i:s")
                ];
                save_prescriptions($prescriptions_list);
                $success = "Prescription uploaded successfully.";
            } else {
                $error = "Failed to upload file.";
            }
        }
    }

    if ($action === 'upload_report') {
        $file = $_FILES['report'];
        $filename = time() . "_" . basename($file['name']);
        $tmp = $file['tmp_name'];
        $path = "uploads/reports/" . $filename;

        if (move_uploaded_file($tmp, $path)) {
            $reports_list = get_reports();
            $reports_list[] = [
                "id" => time(),
                "doctor" => $user['fullname'],
                "patient" => $_POST['patient_name'] ?? 'Unknown',
                "patient_id" => $_POST['patient_id'] ?? '',
                "file" => $filename,
                "date" => date("Y-m-d")
            ];
            save_reports($reports_list);
            $success = "Medical report uploaded successfully.";
        } else {
            $error = "Failed to upload report.";
        }
    }

    if ($action === 'update_profile') {
        $newName = $_POST['name'] ?? '';
        if ($newName) {
            $users = get_users();
            foreach ($users as &$u) {
                if ($u['id'] === $user['id']) {
                    $u['fullname'] = $newName;
                    $_SESSION['fullname'] = $newName; // Update session
                    $user['fullname'] = $newName;
                    save_users($users);
                    $success = "Profile updated successfully.";
                    break;
                }
            }
        }
    }

    if (in_array($action, ['mark_completed', 'cancel_appointment', 'set_priority', 'save_diagnosis', 'reschedule', 'toggle_follow_up'])) {
        $id = $_POST['appointment_id'];
        foreach ($appointments as &$a) {
            if ($a['id'] === $id) {
                if ($action === 'mark_completed') $a['status'] = 'completed';
                if ($action === 'cancel_appointment') $a['status'] = 'cancelled';
                if ($action === 'set_priority') $a['priority'] = $_POST['priority'];
                if ($action === 'save_diagnosis') $a['diagnosis'] = $_POST['diagnosis'];
                if ($action === 'reschedule') $a['datetime'] = $_POST['datetime'];
                if ($action === 'toggle_follow_up') $a['follow_up'] = !($a['follow_up'] ?? false);
                $updated = true;
                $success = "Appointment updated successfully.";
                break;
            }
        }
        if ($updated) save_appointments($appointments);
    }

    if ($action === 'toggle_favorite') {
        $patient_id = $_POST['patient_id'];
        $users = get_users();
        foreach ($users as &$u) {
            if ($u['id'] === $user['id']) {
                $favorites = $u['favorites'] ?? [];
                if (($key = array_search($patient_id, $favorites)) !== false) {
                    unset($favorites[$key]);
                    $success = "Patient removed from favorites.";
                } else {
                    $favorites[] = $patient_id;
                    $success = "Patient added to favorites.";
                }
                $u['favorites'] = array_values($favorites);
                save_users($users);
                break;
            }
        }
    }

    if ($action === 'toggle_availability') {
        $users = get_users();
        foreach ($users as &$u) {
            if ($u['id'] === $user['id']) {
                $u['available'] = !($u['available'] ?? false);
                save_users($users);
                $success = "Availability status updated.";
                break;
            }
        }
    }
}

// Fetch Data
$all_appointments = get_appointments();
$users_list = get_users();
$prescriptions = get_prescriptions();

// Find logged in doctor entry
$doctor_data = null;
foreach ($users_list as $u) {
    if ($u['id'] === $user['id']) {
        $doctor_data = $u;
        break;
    }
}
$is_available = $doctor_data['available'] ?? false;
$favorites = $doctor_data['favorites'] ?? [];

// Filter Appointments for this Doctor
$my_appointments = array_filter($all_appointments, function($a) use ($user) {
    return $a['doctor_id'] === $user['id'];
});

// Stats calculation
$unique_patient_ids = array_unique(array_column($my_appointments, 'patient_id'));
$completed_count = count(array_filter($my_appointments, function($a) { return ($a['status'] ?? '') === 'completed'; }));
$active_count = count(array_filter($my_appointments, function($a) { return ($a['status'] ?? 'scheduled') === 'scheduled'; }));

// Search Logic (for dashboard and patients list)
$search_query = $_POST['search'] ?? '';
if ($search_query) {
    $my_appointments = array_filter($my_appointments, function($a) use ($search_query) {
        return stripos($a['patient_name'], $search_query) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - <?php echo ucfirst($page); ?></title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .priority-critical { border-left: 5px solid var(--danger) !important; }
        .priority-urgent { border-left: 5px solid var(--warning) !important; }
        .priority-normal { border-left: 5px solid var(--success) !important; }
        .fav-active { color: #f1c40f !important; }
        .next-alert { background: linear-gradient(135deg, #1E3A8A, #14B8A6); color: white; padding: 15px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .action-form { display: inline-block; }
        .reschedule-input { padding: 5px; border-radius: 5px; border: 1px solid #ddd; font-size: 12px; }
        .diagnosis-area { width: 100%; min-height: 80px; margin-top: 10px; border-radius: 8px; border: 1px solid #ddd; padding: 10px; font-size: 13px; font-family: inherit; }
        .details-row { background-color: #f9fafb !important; }
        .details-container { padding: 20px; display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px; }
        /* Active link style */
        .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.2); border-left: 4px solid var(--accent); }
    </style>
</head>
<body class="dashboard dashboard-page theme-doctor">
    <input type="checkbox" id="mobile-menu-toggle">
    <aside class="sidebar">
        <h2 style="display: flex; align-items: center; gap: 10px;"><i class="fas fa-stethoscope"></i> Telemed</h2>
        <a href="?page=dashboard" class="nav-link <?php echo $page === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> &nbsp; Dashboard</a>
        <a href="?page=patients" class="nav-link <?php echo $page === 'patients' ? 'active' : ''; ?>"><i class="fas fa-user-friends"></i> &nbsp; Patients</a>
        <a href="?page=schedule" class="nav-link <?php echo $page === 'schedule' ? 'active' : ''; ?>"><i class="fas fa-calendar-check"></i> &nbsp; Schedule</a>
        <a href="?page=settings" class="nav-link <?php echo $page === 'settings' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> &nbsp; Settings</a>
        <a href="logout.php" class="nav-link" style="margin-top: auto;"><i class="fas fa-sign-out-alt"></i> &nbsp; Logout</a>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div style="display: flex; align-items: center; gap: 15px;">
                <label for="mobile-menu-toggle" class="mobile-menu-btn"><i class="fas fa-bars"></i></label>
                <h1><?php echo ucfirst($page); ?></h1>
            </div>
            
            <div class="welcome-box">
                <form method="POST" style="margin-right: 15px; margin-bottom: 0;">
                    <button type="submit" name="action" value="toggle_availability" class="btn <?php echo $is_available ? 'btn-success' : 'btn-danger'; ?>" style="font-size: 11px; padding: 6px 12px; width: auto; border-radius: 20px; box-shadow: none;">
                        <i class="fas fa-circle" style="font-size: 8px; margin-right: 5px;"></i>
                        <?php echo $is_available ? 'Available' : 'Offline'; ?>
                    </button>
                </form>
                <span class="greeting">Welcome, <strong><?php echo htmlspecialchars($user['fullname']); ?></strong></span>
                <div class="avatar-circle"><?php echo strtoupper(substr($user['fullname'], 0, 1)); ?></div>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($page === 'dashboard'): ?>
            <!-- Dashboard Overview -->
            <?php 
            // Sort for dashboard: Today's first
            usort($my_appointments, function($a, $b) {
                $today = date('Y-m-d');
                $a_date = date('Y-m-d', strtotime($a['datetime']));
                $b_date = date('Y-m-d', strtotime($b['datetime']));
                if ($a_date === $today && $b_date !== $today) return -1;
                if ($a_date !== $today && $b_date === $today) return 1;
                return strtotime($a['datetime']) - strtotime($b['datetime']);
            });
            $next_app = null;
            $now = time();
            foreach ($my_appointments as $a) {
                if (($a['status'] ?? 'scheduled') === 'scheduled' && strtotime($a['datetime']) > $now) {
                    $next_app = $a; break;
                }
            }
            ?>
            <?php if ($next_app): ?>
                <div class="next-alert">
                    <div>
                        <strong style="display: block; font-size: 14px; opacity: 0.9;">Coming up next:</strong>
                        <span style="font-size: 18px; font-weight: 600;">
                            <i class="fas fa-clock"></i> <?php echo htmlspecialchars($next_app['patient_name']); ?> at <?php echo date('h:i A', strtotime($next_app['datetime'])); ?>
                        </span>
                    </div>
                    <form method="POST" class="action-form">
                        <input type="hidden" name="room" value="<?php echo $next_app['room']; ?>">
                        <button type="submit" name="action" value="join_call" class="btn join-btn" style="padding: 10px 25px; font-weight: 700;">Join Video Call</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="grid" style="margin-bottom: 30px;">
                <div class="card card-stats">
                    <div class="icon bg-primary-soft"><i class="fas fa-users"></i></div>
                    <div class="info">
                        <h4>Total Patients</h4>
                        <span><?php echo count($unique_patient_ids); ?></span>
                    </div>
                </div>
                <div class="card card-stats">
                    <div class="icon bg-success-soft"><i class="fas fa-check-double"></i></div>
                    <div class="info">
                        <h4>Completed</h4>
                        <span><?php echo $completed_count; ?></span>
                    </div>
                </div>
                <div class="card card-stats">
                    <div class="icon bg-accent-soft"><i class="fas fa-video"></i></div>
                    <div class="info">
                        <h4>Active Consults</h4>
                        <span><?php echo $active_count; ?></span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h3 style="margin-bottom: 0;">Today's Appointments</h3>
                </div>
                <!-- Reuse appointment table logic here -->
                <div class="table-responsive"><div class="table-card">
                    <?php $display_apps = $my_appointments; include 'includes/appointment_table.php'; ?>
                </div></div>
            </div>

        <?php elseif ($page === 'patients'): ?>
            <!-- Patients Section -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h3>My Patients</h3>
                    <form method="POST" style="display: flex; gap: 10px;">
                        <input type="text" name="search" placeholder="Search patients..." value="<?php echo htmlspecialchars($search_query); ?>" style="padding: 10px 15px; border-radius: 8px; border: 1px solid #ddd; width: 250px;">
                        <button type="submit" class="btn btn-primary" style="padding: 10px 20px; width: auto;"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="grid">
                    <?php 
                    $unique_patients = [];
                    foreach ($my_appointments as $a) {
                        if (!isset($unique_patients[$a['patient_id']])) {
                            $unique_patients[$a['patient_id']] = [
                                'name' => $a['patient_name'],
                                'id' => $a['patient_id'],
                                'last_visit' => $a['datetime']
                            ];
                        }
                    }
                    if (empty($unique_patients)): ?>
                        <p style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);">No patients found.</p>
                    <?php else: ?>
                        <?php foreach ($unique_patients as $p): 
                             $is_fav = in_array($p['id'], $favorites);
                        ?>
                            <div class="card" style="display: flex; flex-direction: column; gap: 10px; border: 1px solid #eee; box-shadow: none;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <h4 style="margin: 0;"><?php echo htmlspecialchars($p['name']); ?></h4>
                                    <form method="POST">
                                        <input type="hidden" name="patient_id" value="<?php echo $p['id']; ?>">
                                        <button type="submit" name="action" value="toggle_favorite" style="background:none; border:none; cursor:pointer;">
                                            <i class="fas fa-star <?php echo $is_fav ? 'fav-active' : ''; ?>" style="color: #ddd;"></i>
                                        </button>
                                    </form>
                                </div>
                                <div style="font-size: 13px; color: var(--text-muted);">Patient ID: <?php echo $p['id']; ?></div>
                                <div style="font-size: 13px; color: var(--text-muted);">Last Visit: <?php echo date('M d, Y', strtotime($p['last_visit'])); ?></div>
                                <a href="?page=schedule&search=<?php echo urlencode($p['name']); ?>" class="btn btn-accent" style="margin-top: 10px; padding: 8px; font-size: 12px; width: auto;">View History</a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        <?php elseif ($page === 'schedule'): ?>
            <!-- Schedule Section -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h3>Full Schedule</h3>
                    <form method="POST" style="display: flex; gap: 10px;">
                        <input type="text" name="search" placeholder="Search schedule..." value="<?php echo htmlspecialchars($search_query); ?>" style="padding: 10px 15px; border-radius: 8px; border: 1px solid #ddd; width: 250px;">
                        <button type="submit" class="btn btn-primary" style="padding: 10px 20px; width: auto;"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <?php 
                // Sort for schedule: newest first
                usort($my_appointments, function($a, $b) { return strtotime($b['datetime']) - strtotime($a['datetime']); });
                ?>
                <div class="table-responsive"><div class="table-card">
                    <?php $display_apps = $my_appointments; include 'includes/appointment_table.php'; ?>
                </div></div>
            </div>

        <?php elseif ($page === 'settings'): ?>
            <!-- Settings Section -->
            <div class="card" style="max-width: 600px; margin: 0 auto;">
                <h3>Profile Settings</h3>
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background: #f3f4f6;">
                        <small style="color: var(--text-muted);">Email cannot be changed.</small>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" value="Doctor" disabled style="background: #f3f4f6;">
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['specialization'] ?? 'Not specified'); ?>" disabled style="background: #f3f4f6;">
                    </div>
                    <button type="submit" name="action" value="update_profile" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        <?php endif; ?>
    </main>
    <script src="assets/app.js?v=<?php echo time(); ?>"></script>
</body>
</html>
