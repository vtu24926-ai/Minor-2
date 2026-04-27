<?php
/**
 * Authentication and Session Management
 */
session_start();

function login_user($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['user'] = $user;
}

function logout_user() {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_logged_in_user() {
    if (!is_logged_in()) return null;
    if (!isset($_SESSION['user'])) {
        $_SESSION['user'] = [
            'id' => $_SESSION['user_id'],
            'fullname' => $_SESSION['fullname'],
            'role' => $_SESSION['role'],
            'email' => $_SESSION['email'],
            'username' => $_SESSION['fullname'] // fallback username if missing
        ];
    }
    return $_SESSION['user'];
}

function restrict_access($allowed_roles) {
    if (!is_logged_in()) {
        header("Location: index.php");
        exit();
    }
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: index.php?error=Unauthorized access");
        exit();
    }
}
?>
