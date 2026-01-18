<?php
// config/functions.php
session_start();
require_once 'database.php';

// Base URL definition - Adjust based on your setup 
// p
define('BASE_URL', 'http://localhost/manajemen_siswa/');

function base_url($path = '') {
    return BASE_URL . $path;
}

function redirect($path) {
    header("Location: " . base_url($path));
    exit;
}

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function check_admin() {
    check_login();
    if ($_SESSION['role'] !== 'admin') {
        echo "Akses ditolak!";
        exit;
    }
}

function flash_message($name, $message = '', $type = 'success') {
    if (!empty($message)) {
        $_SESSION[$name] = [
            'message' => $message,
            'type' => $type
        ];
    } else {
        if (isset($_SESSION[$name])) {
            $msg = $_SESSION[$name];
            unset($_SESSION[$name]);
            return '<div class="alert alert-' . $msg['type'] . '">' . $msg['message'] . '</div>';
        }
    }
    return '';
}

// Simple query helper
function query($sql) {
    global $conn;
    $result = $conn->query($sql);
    $rows = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
    return $rows;
}

// Get single row
function query_single($sql) {
    global $conn;
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Log Activity
function log_activity($user_id, $activity) {
    global $conn;
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, aktivitas, ip_address) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $activity, $ip);
    $stmt->execute();
}
?>
