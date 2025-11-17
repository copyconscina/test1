<?php
// src/core/auth.php
if (session_status() == PHP_SESSION_NONE) session_start();

/**
 * Cek apakah user sudah login
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Set session user ketika login
 */
function login_user($id, $username, $role) {
    $_SESSION['user_id']  = $id;
    $_SESSION['username'] = $username;
    $_SESSION['role']     = $role;
    session_regenerate_id(true);
}

/**
 * Logout user
 */
function logout_user() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: /organize-app-ocean-blue/src/views/auth/login.php");
    exit;
}
