<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

restrict_access(['admin']);
$user = get_logged_in_user();
$error = '';
$success = '';

// Routing
$page = $_GET['page'] ?? 'dashboard';

// Global POST Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // Action: Delete User
    if ($action === 'delete') {
        $username = $_POST['user'] ?? '';
        $users = get_users();
        
        $initial_count = count($users);
        $users = array_filter($users, fn($u) => ($u['username'] ?? '') !== $username || $u['id'] === $user['id']);
        
        if (count($users) < $initial_count) {
            save_users(array_values($users)); // Re-index array
            $success = "User '$username' deleted successfully.";
        } else {
            $error = "User not found or cannot be deleted.";
        }
    }

    // Action: Approve Doctor
    if ($action === 'approve') {
        $username = $_POST['username'] ?? $_POST['doctor'] ?? '';
        $users = get_users();
        foreach ($users as &$user) {
            $check_user = $user['username'] ?? $user['email'] ?? $user['id'];
            if ($check_user === $username && ($user['role'] ?? '') === 'doctor') {
                $user['status'] = 'approved';
                $success = "Doctor '{$user['fullname']}' approved.";
                break;
            }
        }
        save_users($users);
    }

    // Action: Reject Doctor
    if ($action === 'reject') {
        $username = $_POST['username'] ?? $_POST['doctor'] ?? '';
        $users = get_users();
        foreach ($users as &$user) {
            $check_user = $user['username'] ?? $user['email'] ?? $user['id'];
            if ($check_user === $username && ($user['role'] ?? '') === 'doctor') {
                $user['status'] = 'rejected';
                $success = "Doctor '{$user['fullname']}' rejected.";
                break;
            }
        }
        save_users($users);
    }

    // Action: Cancel Appointment
    if ($action === 'cancel') {
        $id = $_POST['id'] ?? '';
        $appointments = get_appointments();
        foreach ($appointments as &$app) {
            if ($app['id'] === $id) {
                $app['status'] = 'cancelled';
                $success = "Appointment cancelled.";
                break;
            }
        }
        save_appointments($appointments);
    }

    // Action: Resolve Emergency
    if ($action === 'resolve') {
        $id = $_POST['id'] ?? '';
        $emergencies = get_emergency();
        foreach ($emergencies as &$e) {
            if ($e['id'] === $id) {
                $e['status'] = 'resolved';
                $success = "Emergency marked as resolved.";
                break;
            }
        }
        save_emergency($emergencies);
    }
}

// Data Fetching
$users = get_users();
$appointments = get_appointments();
$emergencies = get_emergency();
$logs = get_logs();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo ucfirst($page); ?></title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-sidebar {
            background-color: #1E3A8A;
        }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active {
            background-color: #14B8A6;
            color: white;
            border-left-color: #f1f5f9;
        }
        .admin-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .admin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .admin-btn {
            background: #1E3A8A;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s ease;
            font-size: 13px;
        }
        .admin-btn:hover { background: #1e40af; }
        .admin-btn.danger { background: #EF4444; }
        .admin-btn.danger:hover { background: #DC2626; }
        .admin-btn.success { background: #14B8A6; }
        .admin-btn.success:hover { background: #0D9488; }
        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .search-form input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            flex-grow: 1;
            max-width: 400px;
        }
    </style>
</head>
<body class="dashboard dashboard-page theme-admin">
    <input type="checkbox" id="mobile-menu-toggle">
    <aside class="sidebar admin-sidebar">
        <h2 style="display: flex; align-items: center; gap: 10px; padding: 0 20px 20px 20px;"><i class="fas fa-shield-alt"></i> Telemed Admin</h2>
        <a href="?page=dashboard" class="nav-link <?php echo $page === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-chart-pie"></i> &nbsp; Dashboard</a>
        <a href="?page=users" class="nav-link <?php echo $page === 'users' ? 'active' : ''; ?>"><i class="fas fa-users"></i> &nbsp; Users</a>
        <a href="?page=doctors" class="nav-link <?php echo $page === 'doctors' ? 'active' : ''; ?>"><i class="fas fa-user-md"></i> &nbsp; Doctor Approvals</a>
        <a href="?page=appointments" class="nav-link <?php echo $page === 'appointments' ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> &nbsp; Appointments</a>
        <a href="?page=emergency" class="nav-link <?php echo $page === 'emergency' ? 'active' : ''; ?>"><i class="fas fa-ambulance"></i> &nbsp; Emergency</a>
        <a href="?page=logs" class="nav-link <?php echo $page === 'logs' ? 'active' : ''; ?>"><i class="fas fa-clipboard-list"></i> &nbsp; Activity Logs</a>
        <a href="logout.php" class="nav-link" style="margin-top: auto;"><i class="fas fa-sign-out-alt"></i> &nbsp; Logout</a>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div style="display: flex; align-items: center; gap: 15px;">
                <label for="mobile-menu-toggle" class="mobile-menu-btn"><i class="fas fa-bars"></i></label>
                <h1><?php 
                $titles = [
                    'dashboard' => 'Analytics Dashboard',
                    'users' => 'User Management',
                    'doctors' => 'Doctor Approvals',
                    'appointments' => 'Appointment Monitoring',
                    'emergency' => 'Emergency Panel',
                    'logs' => 'Activity Logs'
                ];
                echo $titles[$page] ?? ucfirst($page); 
            ?></h1>
            </div>
            
            <div class="welcome-box">
                <span class="greeting">Welcome, <strong><?php echo htmlspecialchars($user['fullname']); ?></strong></span>
                <div class="avatar-circle"><?php echo strtoupper(substr($user['fullname'], 0, 1)); ?></div>
            </div>
        </header>

        <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

        <?php if ($page === 'dashboard'): ?>
            <!-- Analytics Dashboard -->
            <?php 
                $totalUsers = count($users);
                $doctorsCount = count(array_filter($users, fn($u) => ($u['role'] ?? '') === 'doctor'));
                $patientsCount = count(array_filter($users, fn($u) => ($u['role'] ?? '') === 'patient'));
                $apptsCount = count($appointments);
            ?>
            <div class="grid">
                <div class="admin-card">
                    <div style="font-size: 32px; color: #1E3A8A; margin-bottom: 10px;"><i class="fas fa-users"></i></div>
                    <h3 style="margin:0; font-size:28px;"><?php echo $totalUsers; ?></h3>
                    <p style="margin:5px 0 0; color:var(--text-muted);">Total Users</p>
                </div>
                <div class="admin-card">
                    <div style="font-size: 32px; color: #14B8A6; margin-bottom: 10px;"><i class="fas fa-user-md"></i></div>
                    <h3 style="margin:0; font-size:28px;"><?php echo $doctorsCount; ?></h3>
                    <p style="margin:5px 0 0; color:var(--text-muted);">Total Doctors</p>
                </div>
                <div class="admin-card">
                    <div style="font-size: 32px; color: #3B82F6; margin-bottom: 10px;"><i class="fas fa-procedures"></i></div>
                    <h3 style="margin:0; font-size:28px;"><?php echo $patientsCount; ?></h3>
                    <p style="margin:5px 0 0; color:var(--text-muted);">Total Patients</p>
                </div>
                <div class="admin-card">
                    <div style="font-size: 32px; color: #8B5CF6; margin-bottom: 10px;"><i class="fas fa-calendar-check"></i></div>
                    <h3 style="margin:0; font-size:28px;"><?php echo $apptsCount; ?></h3>
                    <p style="margin:5px 0 0; color:var(--text-muted);">Total Appointments</p>
                </div>
            </div>

        <?php elseif ($page === 'users'): ?>
            <!-- User Management -->
            <form method="GET" class="search-form">
                <input type="hidden" name="page" value="users">
                <input type="text" name="search" placeholder="Search user by username or name..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                <button type="submit" class="admin-btn">Search</button>
            </form>

            <div class="grid">
            <?php 
                $search = $_GET['search'] ?? '';
                $found = false;
                foreach ($users as $u) {
                    if (!isset($u['username'])) continue;
                    $username = $u['username'] ?? 'Unknown';
                    $role = $u['role'] ?? 'Unknown Role';
                    $fullname = $u['fullname'] ?? 'Unknown User';

                    if ($search === '' || stripos($username, $search) !== false || stripos($fullname, $search) !== false) {
                        $found = true;
                        
                        $bg = '#E5E7EB'; $col = '#374151';
                        if ($role === 'admin') { $bg = '#DBEAFE'; $col = '#1E40AF'; } // Blue
                        if ($role === 'doctor') { $bg = '#DCFCE7'; $col = '#166534'; } // Green
                        if ($role === 'patient') { $bg = '#CCFBF1'; $col = '#0F766E'; } // Teal

                        echo "<div class='admin-card' style='display: flex; justify-content: space-between; align-items: center;'>";
                        echo "<div>";
                        echo "<h3 style='margin: 0 0 5px; font-size: 18px;'>" . htmlspecialchars($fullname) . "</h3>";
                        if ($role === 'doctor') {
                            echo "<p style='margin: 0 0 5px; font-size: 13px; color: var(--primary); font-weight: 500;'>" . htmlspecialchars($u['specialization'] ?? 'Not specified') . "</p>";
                        }
                        echo "<p style='margin: 0 0 8px; font-size: 13px; color: var(--text-muted);'>(@" . htmlspecialchars($username) . ")</p>";
                        echo "<span class='badge' style='background: $bg; color: $col;'>" . ucfirst($role) . "</span>";
                        echo "</div>";
                        if ($u['id'] !== $user['id']) {
                            echo "<form method='POST' onsubmit='return confirm(\"Delete user?\");'>";
                            echo "<input type='hidden' name='user' value='" . htmlspecialchars($username) . "'>";
                            echo "<button type='submit' name='action' value='delete' class='admin-btn danger' style='padding: 8px 15px;'><i class='fas fa-trash'></i> Delete</button>";
                            echo "</form>";
                        }
                        echo "</div>";
                    }
                }
                if (!$found) echo "<p style='color: var(--text-muted); padding: 20px;'>No users found.</p>";
            ?>
            </div>

        <?php elseif ($page === 'doctors'): ?>
            <!-- Doctor Approvals -->
            <?php 
                // Temporary debug safety check
                echo "<div style='background: #fff; padding: 10px; margin-bottom: 20px; text-align: center; border-radius: 8px;'>";
                echo "<a href='#' onclick='document.getElementById(\"debug-users\").style.display=\"block\"; return false;' style='color: var(--primary); font-size: 13px; font-weight: 500;'>👉 View Users JSON Debug Data</a>";
                echo "<pre id='debug-users' style='display: none; text-align: left; background: #fdfdfd; padding: 15px; font-size: 12px; max-height: 250px; overflow: auto; border: 1px solid #eee; margin-top: 10px;'>" . htmlspecialchars(print_r($users, true)) . "</pre>";
                echo "</div>";
            ?>
            <div class="grid">
            <?php 
                $pendingFound = false;
                foreach ($users as $u) {
                    $status = $u['status'] ?? 'approved'; // ✅ 4. HANDLE MISSING STATUS
                    
                    // Filter matching pending status explicitly
                    if (($u['role'] ?? '') === 'doctor' && $status === 'pending') {
                        $pendingFound = true;
                        
                        $identifier = $u['username'] ?? $u['email'] ?? $u['id'];
                        $display_user = $u['username'] ?? 'Unknown';
                        $fullname = $u['fullname'] ?? 'Unknown User';
                        $spec = $u['specialization'] ?? 'Not specified';
                        
                        echo "<div class='admin-card' style='border-top: 4px solid #F59E0B;'>";
                        echo "<div style='display: flex; align-items: center; gap: 15px; margin-bottom: 15px;'>";
                        echo "<div style='width: 50px; height: 50px; background: #FEF3C7; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #D97706;'>👨‍⚕️</div>";
                        echo "<div>";
                        echo "<h3 style='margin: 0 0 5px; font-size: 18px;'>Dr. " . htmlspecialchars($fullname) . "</h3>";
                        echo "<p style='margin: 0 0 5px; font-size: 13px; color: var(--primary); font-weight: 500;'>" . htmlspecialchars($spec) . "</p>";
                        echo "<p style='margin: 0; font-size: 13px; color: var(--text-muted);'>@" . htmlspecialchars($display_user) . "</p>";
                        echo "</div>";
                        echo "</div>";
                        echo "<form method='POST' style='display: flex; gap: 10px;'>";
                        echo "<input type='hidden' name='username' value='" . htmlspecialchars($identifier) . "'>";
                        echo "<button type='submit' name='action' value='approve' class='admin-btn success' style='flex: 1;'>Approve</button>";
                        echo "<button type='submit' name='action' value='reject' class='admin-btn danger' style='flex: 1;'>Reject</button>";
                        echo "</form>";
                        echo "</div>";
                    }
                }
                if (!$pendingFound) echo "<p style='color: var(--text-muted); padding: 20px; text-align: center; grid-column: 1/-1;'>No pending doctor approvals.</p>";
            ?>
            </div>

        <?php elseif ($page === 'appointments'): ?>
            <!-- Appointment Monitoring -->
            <form method="GET" class="search-form">
                <input type="hidden" name="page" value="appointments">
                <input type="text" name="filter" placeholder="Filter by Doctor or Patient name..." value="<?php echo htmlspecialchars($_GET['filter'] ?? ''); ?>">
                <button type="submit" class="admin-btn">Filter</button>
            </form>

            <div class="grid">
            <?php 
                $filter = $_GET['filter'] ?? '';
                $appFound = false;
                foreach (array_reverse($appointments) as $app) {
                    $docName = $app['doctor_name'] ?? $app['doctor'] ?? 'Unknown';
                    $patName = $app['patient_name'] ?? $app['patient'] ?? 'Unknown';
                    
                    if ($filter === '' || stripos($docName, $filter) !== false || stripos($patName, $filter) !== false) {
                        $appFound = true;
                        $raw_status = $app['status'] ?? 'pending';
                        $statusClass = ($raw_status === 'scheduled') ? 'upcoming' : $raw_status;
                        
                        echo "<div class='admin-card'>";
                        echo "<div style='display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;'>";
                        echo "<p style='margin: 0; font-weight: 500;'><i class='fas fa-user-md' style='color:#14B8A6; width:20px;'></i> " . htmlspecialchars($docName) . "</p>";
                        echo "<span class='badge badge-$statusClass'>" . ucfirst($raw_status) . "</span>";
                        echo "</div>";
                        echo "<p style='margin: 0 0 10px; font-weight: 500;'><i class='fas fa-user' style='color:#1E3A8A; width:20px;'></i> " . htmlspecialchars($patName) . "</p>";
                        echo "<p style='margin: 0 0 15px; font-size: 13px; color: var(--text-muted);'><i class='fas fa-calendar-alt' style='width:20px;'></i> " . date('M d, Y | h:i A', strtotime($app['datetime'] ?? $app['date'])) . "</p>";
                        
                        if (($app['status'] ?? '') !== 'cancelled' && ($app['status'] ?? '') !== 'completed') {
                            echo "<form method='POST' onsubmit='return confirm(\"Cancel this appointment from Admin?\");'>";
                            echo "<input type='hidden' name='id' value='" . htmlspecialchars($app['id']) . "'>";
                            echo "<button type='submit' name='action' value='cancel' class='admin-btn danger' style='width: 100%;'>Cancel Appointment</button>";
                            echo "</form>";
                        }
                        echo "</div>";
                    }
                }
                if (!$appFound) echo "<p style='color: var(--text-muted); padding: 20px;'>No appointments found.</p>";
            ?>
            </div>

        <?php elseif ($page === 'emergency'): ?>
            <!-- Emergency Panel -->
            <div class="grid">
            <?php 
                $emergencyFound = false;
                foreach (array_reverse($emergencies) as $e) {
                    $emergencyFound = true;
                    $isResolved = ($e['status'] ?? '') === 'resolved';
                    echo "<div class='admin-card' style='border-left: 4px solid " . ($isResolved ? "#22C55E" : "#EF4444") . ";'>";
                    echo "<p style='margin: 0 0 5px;'><strong style='color: #EF4444;'>Patient:</strong> " . htmlspecialchars($e['patient']) . "</p>";
                    echo "<p style='margin: 0 0 15px; font-size: 13px; color: var(--text-muted);'><strong>Status:</strong> " . ucfirst($e['status']) . "</p>";
                    
                    if (!$isResolved) {
                        echo "<form method='POST'>";
                        echo "<input type='hidden' name='id' value='" . htmlspecialchars($e['id']) . "'>";
                        echo "<button type='submit' name='action' value='resolve' class='admin-btn success'><i class='fas fa-check'></i> Mark Resolved</button>";
                        echo "</form>";
                    } else {
                        echo "<span class='badge' style='background: #DCFCE7; color: #166534;'><i class='fas fa-check-circle'></i> Resolved</span>";
                    }
                    echo "</div>";
                }
                if (!$emergencyFound) echo "<p style='color: var(--text-muted); padding: 20px;'>No emergency requests.</p>";
            ?>
            </div>

        <?php elseif ($page === 'logs'): ?>
            <!-- Activity Logs -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 20px; display: flex; flex-direction: column; gap: 15px;">
            <?php 
                if (empty($logs)) {
                    echo "<p style='color: var(--text-muted); text-align: center; padding: 20px;'>No recent activity logs.</p>";
                } else {
                    foreach (array_reverse($logs) as $log) {
                        echo "<div style='padding-bottom: 15px; border-bottom: 1px solid #f3f4f6;'>";
                        echo "<p style='margin: 0 0 5px; color: #1f2937;'>" . htmlspecialchars($log['message']) . "</p>";
                        echo "<small style='color: var(--text-muted);'><i class='fas fa-clock'></i> " . htmlspecialchars($log['time']) . "</small>";
                        echo "</div>";
                    }
                }
            ?>
            </div>
        <?php endif; ?>
    </main>
    <script src="assets/app.js?v=<?php echo time(); ?>"></script>
</body>
</html>
