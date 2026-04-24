<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_login();

$video_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$video_id) {
    header('Location: ../index.php');
    exit;
}

$conn = getDB();

$stmt = $conn->prepare("SELECT * FROM videos WHERE id = ? AND user_id = ?");
$stmt->execute([$video_id, $_SESSION['user_id']]);
$video = $stmt->fetch(PDO::FETCH_ASSOC);

if ($video) {
    deleteFile($video['video_path'], 'videos');
    deleteFile($video['thumbnail'], 'thumbnails');
    
    $stmt = $conn->prepare("DELETE FROM videos WHERE id = ?");
    $stmt->execute([$video_id]);
}

header('Location: ../index.php');