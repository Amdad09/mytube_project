<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin();

$conn = getDB();

$name = sanitize($_POST['name']);
$bio = sanitize($_POST['bio']);

if (empty($name)) {
    header('Location: ../pages/profile.php?error=Name required');
    exit;
}

$profile_image = $_SESSION['profile_image'];

if (!empty($_FILES['profile_image']['name'])) {
    $file = $_FILES['profile_image'];
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (in_array($file['type'], $allowed)) {
        if ($profile_image) {
            deleteFile($profile_image, 'thumbnails');
        }
        $profile_image = uploadFile($file, 'thumbnails');
    }
}

$stmt = $conn->prepare("UPDATE users SET name = ?, bio = ?, profile_image = ? WHERE id = ?");
$stmt->execute([$name, $bio, $profile_image, $_SESSION['user_id']]);

$_SESSION['name'] = $name;

header('Location: ../pages/profile.php?id=' . $_SESSION['user_id']);