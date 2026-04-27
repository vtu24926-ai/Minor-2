<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/lang.php';

restrict_access(['patient']);
$user = get_logged_in_user();
$error = '';
$success = '';

// Routing
$page = $_GET['page'] ?? 'dashboard';

// Global Action Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $appointments = get_appointments();

    if ($action === 'book') {
        $doctor_id = $_POST['doctor_id'] ?? '';
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';

        // Fetch doctor name from backend instead of hidden field
        $doctor_name = "Unknown Doctor";
        $users = get_users();
        foreach ($users as $u) {
            if ($u['id'] === $doctor_id) {
                $doctor_name = $u['fullname'];
                break;
            }
        }

        if ($doctor_id && $date && $time) {
            $datetime = $date . " " . $time;
            $appointments[] = [
                'id' => uniqid('appt_'),
                'patient_id' => $user['id'],
                'patient_name' => $user['fullname'],
                'doctor_id' => $doctor_id,
                'doctor_name' => $doctor_name,
                'datetime' => $datetime,
                'status' => 'pending',
                'room' => "telemed_" . uniqid()
            ];
            save_appointments($appointments);
            $success = __('Appointment request sent to Dr.') . " $doctor_name.";
        } else {
            $error = "Please fill in all booking details.";
        }
    }

    if ($action === 'cancel') {
        $id = $_POST['id'];
        foreach ($appointments as &$a) {
            if ($a['id'] === $id) {
                $a['status'] = 'cancelled';
                break;
            }
        }
        save_appointments($appointments);
        $success = __('Appointment cancelled.');
    }

    if ($_POST['action'] == 'join_call') {

        $room = preg_replace("/[^a-zA-Z0-9_\-]/", "", $_POST['room']);

        header("Location: https://meet.jit.si/" . $room);
        exit();
    }

    if ($action === 'favorite') {
        $doctor_id = $_POST['doctor_id'];
        $doctor_name = $_POST['doctor_name'];
        $favorites = get_favorites();
        
        $exists = false;
        foreach ($favorites as $key => $f) {
            if ($f['user_id'] === $user['id'] && $f['doctor_id'] === $doctor_id) {
                unset($favorites[$key]);
                $exists = true;
                $success = "Dr. $doctor_name " . __('removed from favorites.');
                break;
            }
        }
        
        if (!$exists) {
            $favorites[] = [
                'user_id' => $user['id'],
                'doctor_id' => $doctor_id,
                'doctor_name' => $doctor_name
            ];
            $success = "Dr. $doctor_name " . __('added to favorites.');
        }
        save_favorites(array_values($favorites));
    }

    if ($action === 'search_hospital') {
        if ($_SESSION['user']['role'] != 'patient') {
            die("Unauthorized access");
        }

        if (empty($_POST['location'])) {
            die("Enter location");
        }

        $location = urlencode($_POST['location']);

        $url = "https://www.google.com/maps/search/hospitals+near+" . $location;

        header("Location: " . $url);
        exit();
    }
}

// Data Fetching
$all_appointments = get_appointments();
$my_appointments = array_filter($all_appointments, fn($a) => $a['patient_id'] === $user['id']);
$all_users = get_users();
$doctors = array_filter($all_users, fn($u) => $u['role'] === 'doctor' && ($u['status'] ?? '') === 'approved');
$favorites = array_filter(get_favorites(), fn($f) => $f['user_id'] === $user['id']);
$my_prescriptions = array_filter(get_prescriptions(), fn($p) => $p['patient_id'] === $user['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - <?php echo ucfirst($page); ?></title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard dashboard-page theme-patient">
    <input type="checkbox" id="mobile-menu-toggle">
    <aside class="sidebar">
        <h2 style="display: flex; align-items: center; gap: 10px; padding: 0 20px 20px 20px;"><i class="fas fa-heartbeat"></i> <?php echo __('Telemed'); ?></h2>
        <a href="?page=dashboard" class="nav-link <?php echo $page === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> &nbsp; <?php echo __('Dashboard'); ?></a>
        <a href="?page=appointments" class="nav-link <?php echo $page === 'appointments' ? 'active' : ''; ?>"><i class="fas fa-calendar-check"></i> &nbsp; <?php echo __('Appointments'); ?></a>
        <a href="?page=book" class="nav-link <?php echo $page === 'book' ? 'active' : ''; ?>"><i class="fas fa-plus-circle"></i> &nbsp; <?php echo __('Book Slot'); ?></a>
        <a href="?page=doctors" class="nav-link <?php echo $page === 'doctors' ? 'active' : ''; ?>"><i class="fas fa-user-md"></i> &nbsp; <?php echo __('Doctors'); ?></a>
        <a href="?page=prescriptions" class="nav-link <?php echo $page === 'prescriptions' ? 'active' : ''; ?>"><i class="fas fa-file-prescription"></i> &nbsp; <?php echo __('Prescriptions'); ?></a>
        <a href="?page=favorites" class="nav-link <?php echo $page === 'favorites' ? 'active' : ''; ?>"><i class="fas fa-star"></i> &nbsp; <?php echo __('Favorites'); ?></a>
        <a href="?page=history" class="nav-link <?php echo $page === 'history' ? 'active' : ''; ?>"><i class="fas fa-history"></i> &nbsp; <?php echo __('History'); ?></a>
        <a href="?page=reports" class="nav-link <?php echo $page === 'reports' ? 'active' : ''; ?>"><i class="fas fa-download"></i> &nbsp; <?php echo __('Reports'); ?></a>
        <a href="logout.php" class="nav-link" style="margin-top: auto;"><i class="fas fa-sign-out-alt"></i> &nbsp; <?php echo __('Logout'); ?></a>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div style="display: flex; align-items: center; gap: 15px;">
                <label for="mobile-menu-toggle" class="mobile-menu-btn"><i class="fas fa-bars"></i></label>
                <h1><?php echo __((ucfirst($page) == 'Book' ? 'Book Slot' : ucfirst($page))); ?></h1>
            </div>
            
            <div style="margin-left:auto; display:flex; align-items:center; gap: 15px;">
                <form method="GET" style="display:flex; align-items:center; gap:5px; margin:0;">
                    <?php 
                    foreach($_GET as $k => $v) {
                        if($k !== 'lang') echo "<input type='hidden' name='".htmlspecialchars($k)."' value='".htmlspecialchars($v)."'>";
                    }
                    ?>
                    <i class="fas fa-language" style="color:var(--text-muted); font-size:18px;"></i>
                    <select name="lang" onchange="this.form.submit()" style="padding:6px; border-radius:5px; border:1px solid #e5e7eb; font-size:14px; outline:none; cursor:pointer; background: #f9fafb;">
                        <option value="en" <?php echo $current_lang === 'en' ? 'selected' : ''; ?>>English</option>
                        <option value="te" <?php echo $current_lang === 'te' ? 'selected' : ''; ?>>తెలుగు</option>
                        <option value="ta" <?php echo $current_lang === 'ta' ? 'selected' : ''; ?>>தமிழ்</option>
                        <option value="kn" <?php echo $current_lang === 'kn' ? 'selected' : ''; ?>>ಕನ್ನಡ</option>
                    </select>
                </form>

                <div class="welcome-box">
                    <span class="greeting"><?php echo __('Welcome'); ?>, <strong><?php echo htmlspecialchars($user['fullname']); ?></strong></span>
                    <div class="avatar-circle"><?php echo strtoupper(substr($user['fullname'], 0, 1)); ?></div>
                </div>
            </div>
        </header>

        <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

        <?php if ($page === 'dashboard'): ?>
            <!-- Dashboard Summary -->
            <?php 
            $total = count($my_appointments);
            $completed = count(array_filter($my_appointments, fn($a) => ($a['status'] ?? '') === 'completed'));
            $pending = count(array_filter($my_appointments, fn($a) => ($a['status'] ?? '') === 'pending' || ($a['status'] ?? '') === 'scheduled'));
            ?>
            <div class="grid">
                <div class="card card-stats">
                    <div class="icon bg-primary-soft"><i class="fas fa-calendar-alt"></i></div>
                    <div class="info">
                        <h4><?php echo __('Total Appointments'); ?></h4>
                        <span><?php echo $total; ?></span>
                    </div>
                </div>
                <div class="card card-stats">
                    <div class="icon bg-success-soft"><i class="fas fa-check-double"></i></div>
                    <div class="info">
                        <h4><?php echo __('Completed'); ?></h4>
                        <span><?php echo $completed; ?></span>
                    </div>
                </div>
                <div class="card card-stats">
                    <div class="icon bg-accent-soft"><i class="fas fa-clock"></i></div>
                    <div class="info">
                        <h4><?php echo __('Active / Upcoming'); ?></h4>
                        <span><?php echo $pending; ?></span>
                    </div>
                </div>
            </div>
            
            <div class="card" style="margin-top: 30px;">
                <h3><?php echo __('Upcoming Appointment'); ?></h3>
                <?php 
                $upcoming = array_filter($my_appointments, fn($a) => strtotime($a['datetime']) > time() && ($a['status'] ?? '') !== 'cancelled');
                usort($upcoming, fn($a, $b) => strtotime($a['datetime']) - strtotime($b['datetime']));
                $next = !empty($upcoming) ? $upcoming[0] : null;
                ?>
                <?php if ($next): ?>
                    <p style="font-size: 18px; margin: 15px 0;">
                        <?php echo __('Scheduled with Dr.'); ?> <strong><?php echo htmlspecialchars($next['doctor_name']); ?></strong> <?php echo __('on'); ?> 
                        <strong><?php echo date('M d, Y at h:i A', strtotime($next['datetime'])); ?></strong>
                    </p>
                    <div style="display: flex; gap: 15px;">
                        <form method="POST">
                            <input type="hidden" name="room" value="<?php echo $next['room']; ?>">
                            <button name="action" value="join_call" class="btn join-btn">🎥 <?php echo __('Join Video Call'); ?></button>
                        </form>
                    </div>
                <?php else: ?>
                    <p style="color: var(--text-muted); padding: 20px 0;"><?php echo __('No upcoming appointments.'); ?> <a href="?page=book" style="color: var(--primary);"><?php echo __('Book one now!'); ?></a></p>
                <?php endif; ?>
            </div>

            <div class="card" style="margin-top: 30px;">
                <h3><?php echo __('Find Nearby Hospitals'); ?></h3>
                <form method="POST">
                    <input type="text" name="location" placeholder="<?php echo __('Enter city or area'); ?>" required style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #e5e7eb; border-radius: 6px;">
                    
                    <button name="action" value="search_hospital" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 5px;">
                        <i class="fas fa-hospital"></i> <?php echo __('Search Hospitals'); ?>
                    </button>
                </form>
            </div>

        <?php elseif ($page === 'appointments'): ?>
            <!-- Full Appointments List -->
            <div class="grid">
                <?php if (empty($my_appointments)): ?>
                    <p style="padding: 40px; text-align: center; grid-column: 1/-1; color: var(--text-muted);"><?php echo __('You have no appointments yet.'); ?></p>
                <?php else: ?>
                    <?php foreach (array_reverse($my_appointments) as $a): ?>
                        <div class="card">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <h4 style="margin: 0;">Dr. <?php echo htmlspecialchars($a['doctor_name'] ?? __('Doctor')); ?></h4>
                                    <p style="color: var(--text-muted); font-size: 13px; margin: 5px 0;"><?php echo date('M d, Y | h:i A', strtotime($a['datetime'])); ?></p>
                                </div>
                                <?php 
                                    $raw_status = $a['status'] ?? 'pending'; 
                                    $badge_class = ($raw_status === 'scheduled') ? 'upcoming' : $raw_status;
                                ?>
                                <span class="badge badge-<?php echo $badge_class; ?>">
                                    <?php echo __(ucfirst($raw_status)); ?>
                                </span>
                            </div>
                            <div class="actions" style="margin-top: 20px; display: flex; gap: 10px;">
                                <?php if (($a['status'] ?? 'pending') !== 'cancelled' && ($a['status'] ?? 'pending') !== 'completed'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="room" value="<?php echo $a['room']; ?>">
                                        <button name="action" value="join_call" class="btn join-btn" style="padding: 8px 15px; font-size: 12px;">🎥 <?php echo __('Call'); ?></button>
                                    </form>
                                    <form method="POST" onsubmit="return confirm('<?php echo __('Cancel'); ?>?');">
                                        <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                        <button name="action" value="cancel" class="btn btn-danger" style="padding: 8px 15px; font-size: 12px; background: #fee2e2; color: #991b1b; width: auto;"><?php echo __('Cancel'); ?></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        <?php elseif ($page === 'book'): ?>
            <!-- Book Appointment -->
            <div class="card" style="max-width: 600px; margin: 0 auto;">
                <h3><?php echo __('Choose Slot'); ?></h3>
                <form method="POST" style="margin-top: 20px;">
                    <div class="form-group">
                        <label><?php echo __('Select Doctor'); ?></label>
                        <select name="doctor_id" required>
                            <option value=""><?php echo __('Choose Doctor'); ?></option>
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?php echo $doc['id']; ?>">Dr. <?php echo htmlspecialchars($doc['fullname']); ?> — <?php echo htmlspecialchars($doc['specialization'] ?? __('Not specified')); ?> (<?php echo ($doc['available'] ?? false) ? __('Online') : __('Offline'); ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><?php echo __('Select Date'); ?></label>
                        <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label><?php echo __('Select Time'); ?></label>
                        <input type="time" name="time" required>
                    </div>
                    <button type="submit" name="action" value="book" class="btn btn-primary" style="width: 100%;"><?php echo __('Book Appointment Now'); ?></button>
                </form>
            </div>

        <?php elseif ($page === 'doctors'): ?>
            <!-- Doctor Discovery -->
            <div class="grid">
                <?php foreach ($doctors as $doc): 
                    $is_fav = false;
                    foreach ($favorites as $f) { if ($f['doctor_id'] === $doc['id']) { $is_fav = true; break; } }
                ?>
                    <div class="card">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div style="width: 60px; height: 60px; background: #EFF6FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; color: var(--primary);">👨‍⚕️</div>
                            <div>
                                <h4 style="margin: 0;">Dr. <?php echo htmlspecialchars($doc['fullname']); ?></h4>
                                <p style="margin: 5px 0 10px; font-size: 13px; color: var(--primary); font-weight: 500;"><i class="fas fa-stethoscope"></i> <?php echo htmlspecialchars($doc['specialization'] ?? __('Not specified')); ?></p>
                                <span class="badge <?php echo ($doc['available'] ?? false) ? 'badge-approved' : 'badge-pending'; ?>">
                                    <?php echo ($doc['available'] ?? false) ? __('Available Now') : __('Currently Offline'); ?>
                                </span>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <a href="?page=book&doctor_id=<?php echo $doc['id']; ?>" class="btn btn-primary" style="flex: 1; text-align: center; text-decoration: none; font-size: 12px; padding: 10px;"><?php echo __('Book Appt'); ?></a>
                            <form method="POST">
                                <input type="hidden" name="doctor_id" value="<?php echo $doc['id']; ?>">
                                <input type="hidden" name="doctor_name" value="<?php echo $doc['fullname']; ?>">
                                <button name="action" value="favorite" class="btn" style="background: <?php echo $is_fav ? '#fee2e2' : '#F3F4F6'; ?>; color: <?php echo $is_fav ? '#ef4444' : '#6B7280'; ?>;">
                                    <i class="<?php echo $is_fav ? 'fas' : 'far'; ?> fa-heart"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php elseif ($page === 'prescriptions'): ?>
            <!-- Prescriptions -->
            <div class="grid">
                <?php if (empty($my_prescriptions)): ?>
                    <p style="padding: 40px; text-align: center; grid-column: 1/-1; color: var(--text-muted);"><?php echo __('No prescriptions found.'); ?></p>
                <?php else: ?>
                    <?php foreach (array_reverse($my_prescriptions) as $p): ?>
                        <div class="card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <h4 style="margin: 0;"><i class="fas fa-file-medical"></i> Dr. <?php echo htmlspecialchars($p['doctor'] ?? __('Doctor')); ?></h4>
                                <span style="font-size: 12px; color: var(--text-muted);"><?php echo date('M d, Y', strtotime($p['time'])); ?></span>
                            </div>
                            <p style="font-size: 14px; color: #374151; margin-bottom: 15px; font-weight: 500;">
                                <?php echo __('For'); ?> <?php echo htmlspecialchars($p['patient'] ?? $user['fullname']); ?>
                            </p>
                            <a href="<?php echo htmlspecialchars($p['file']); ?>" target="_blank" class="btn btn-accent" style="display: block; text-align: center; text-decoration: none; font-size: 13px;"><?php echo __('View Prescription'); ?></a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        <?php elseif ($page === 'favorites'): ?>
            <!-- Favorites List -->
            <div class="grid">
                <?php if (empty($favorites)): ?>
                    <p style="padding: 40px; text-align: center; grid-column: 1/-1; color: var(--text-muted);"><?php echo __('No favorite doctors added.'); ?></p>
                <?php else: ?>
                    <?php foreach ($favorites as $f): ?>
                        <div class="card" style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h4 style="margin: 0;">Dr. <?php echo htmlspecialchars($f['doctor_name']); ?></h4>
                                <a href="?page=book&doctor_id=<?php echo $f['doctor_id']; ?>" style="font-size: 12px; color: var(--primary);"><?php echo __('Book Slot'); ?></a>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="doctor_id" value="<?php echo $f['doctor_id']; ?>">
                                <input type="hidden" name="doctor_name" value="<?php echo $f['doctor_name']; ?>">
                                <button name="action" value="favorite" class="btn" style="background: #fee2e2; color: #ef4444;">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        <?php elseif ($page === 'history'): ?>
            <!-- Medical History -->
            <?php $history = array_filter($my_appointments, fn($a) => ($a['status'] ?? '') === 'completed'); ?>
            <div class="grid">
                <?php if (empty($history)): ?>
                    <p style="padding: 40px; text-align: center; grid-column: 1/-1; color: var(--text-muted);"><?php echo __('No completed appointments in history.'); ?></p>
                <?php else: ?>
                    <?php foreach (array_reverse($history) as $a): ?>
                        <div class="card">
                            <h4 style="margin: 0;">Dr. <?php echo htmlspecialchars($a['doctor_name'] ?? __('Doctor')); ?></h4>
                            <p style="color: var(--text-muted); font-size: 13px; margin: 10px 0;"><?php echo date('M d, Y', strtotime($a['datetime'])); ?></p>
                            <?php if (!empty($a['diagnosis'])): ?>
                                <div style="background: #F9FAFB; padding: 15px; border-radius: 8px; margin-top: 15px; border-left: 4px solid var(--accent);">
                                    <strong style="font-size: 12px; display: block; margin-bottom: 5px; color: var(--accent);"><?php echo __('DIAGNOSIS'); ?></strong>
                                    <p style="font-size: 14px; margin: 0; line-height: 1.4;"><?php echo nl2br(htmlspecialchars($a['diagnosis'])); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        <?php elseif ($page === 'reports'): ?>
            <!-- Report Download -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h3><?php echo __('My Medical Reports'); ?></h3>
            </div>
            
            <?php $my_reports = array_filter(get_reports(), fn($r) => $r['patient_id'] === $user['id'] || $r['patient'] === $user['fullname']); ?>
            <div class="grid">
                <?php if (empty($my_reports)): ?>
                    <p style="padding: 40px; text-align: center; grid-column: 1/-1; color: var(--text-muted);"><?php echo __('No medical reports available.'); ?></p>
                <?php else: ?>
                    <?php foreach (array_reverse($my_reports) as $r): 
                        if (!file_exists("uploads/reports/" . $r['file'])) continue;
                    ?>
                        <div class="card">
                            <p style="margin: 0 0 10px 0;"><strong style="color: var(--primary);"><?php echo __('Doctor'); ?>:</strong> Dr. <?php echo htmlspecialchars($r['doctor']); ?></p>
                            <p style="margin: 0 0 15px 0; font-size: 13px; color: var(--text-muted);"><i class="fas fa-calendar-alt"></i> <strong><?php echo __('Date'); ?>:</strong> <?php echo date('M d, Y', strtotime($r['date'])); ?></p>
                            
                            <a href="uploads/reports/<?php echo htmlspecialchars($r['file']); ?>" download class="btn report-download-btn">
                                📥 <?php echo __('Download Report'); ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
    <script src="assets/app.js?v=<?php echo time(); ?>"></script>
</body>
</html>
