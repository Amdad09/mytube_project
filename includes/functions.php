<?php
session_start();

require_once 'db.php';

function basePath() {
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    return $scriptPath === '/' ? '' : $scriptPath;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    $conn = getDB();
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function login($user_id, $role) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role'] = $role;
}

function logout() {
    session_destroy();
    header('Location: /newprojects/index.php');
    exit;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /newprojects/login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /newprojects/index.php');
        exit;
    }
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function uploadFile($file, $folder) {
    $target_dir = __DIR__ . '/../uploads/' . $folder . '/';
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $newFileName = uniqid() . '.' . $fileExt;
    $target_file = $target_dir . $newFileName;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $newFileName;
    }
    return false;
}

function deleteFile($filename, $folder) {
    $file_path = __DIR__ . '/../uploads/' . $folder . '/' . $filename;
    if (file_exists($file_path)) {
        unlink($file_path);
    }
}

function getVideoCount($user_id) {
    $conn = getDB();
    $stmt = $conn->prepare("SELECT COUNT(*) FROM videos WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn();
}

function getSubscriberCount($video_id) {
    $conn = getDB();
    $stmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE video_id = ?");
    $stmt->execute([$video_id]);
    return $stmt->fetchColumn();
}

function isVideoLiked($user_id, $video_id) {
    $conn = getDB();
    $stmt = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND video_id = ?");
    $stmt->execute([$user_id, $video_id]);
    return $stmt->rowCount() > 0;
}

function getTotalLikes($video_id) {
    $conn = getDB();
    $stmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE video_id = ?");
    $stmt->execute([$video_id]);
    return $stmt->fetchColumn();
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return $diff . ' seconds ago';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    if ($diff < 31536000) return floor($diff / 2592000) . ' months ago';
    return floor($diff / 31536000) . ' years ago';
}