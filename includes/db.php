<?php
/**
 * Database Helper Functions for JSON Storage
 */

define('USERS_DB', __DIR__ . '/../data/users.json');
define('APPOINTMENTS_DB', __DIR__ . '/../data/appointments.json');
define('PRESCRIPTIONS_DB', __DIR__ . '/../data/prescriptions.json');
define('REPORTS_DB', __DIR__ . '/../data/reports.json');
define('FAVORITES_DB', __DIR__ . '/../data/favorites.json');
define('EMERGENCY_DB', __DIR__ . '/../data/emergency.json');
define('LOGS_DB', __DIR__ . '/../data/logs.json');

// Auto-create files if they don't exist
function init_db() {
    $files = [USERS_DB, APPOINTMENTS_DB, PRESCRIPTIONS_DB, REPORTS_DB, FAVORITES_DB, EMERGENCY_DB, LOGS_DB];
    foreach ($files as $file) {
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }
    }
}

init_db();

function get_data($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    return json_decode($content, true) ?: [];
}

function save_data($file, $data) {
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

// User Helpers
function get_users() { return get_data(USERS_DB); }
function save_users($users) { return save_data(USERS_DB, $users); }

function find_user_by_email($email) {
    $users = get_users();
    foreach ($users as $user) {
        if ($user['email'] === $email) return $user;
    }
    return null;
}

// Appointment Helpers
function get_appointments() { return get_data(APPOINTMENTS_DB); }
function save_appointments($data) { return save_data(APPOINTMENTS_DB, $data); }

// Prescription Helpers
function get_prescriptions() { return get_data(PRESCRIPTIONS_DB); }
function save_prescriptions($data) { return save_data(PRESCRIPTIONS_DB, $data); }

// Report Helpers
function get_reports() { return get_data(REPORTS_DB); }
function save_reports($data) { return save_data(REPORTS_DB, $data); }

// Favorites Helpers
function get_favorites() { return get_data(FAVORITES_DB); }
function save_favorites($data) { return save_data(FAVORITES_DB, $data); }

// Emergency Helpers
function get_emergency() { return get_data(EMERGENCY_DB); }
function save_emergency($data) { return save_data(EMERGENCY_DB, $data); }

// Logs Helpers
function get_logs() { return get_data(LOGS_DB); }
function save_logs($data) { return save_data(LOGS_DB, $data); }
?>
