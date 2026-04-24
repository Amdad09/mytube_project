<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit;
}

$video_id = isset($_POST['video_id']) ? (int)$_POST['video_id'] : 0;

if (!$video_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid video']);
    exit;
}

$conn = getDB();

$stmt = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND video_id = ?");
$stmt->execute([$_SESSION['user_id'], $video_id]);

if ($stmt->rowCount() > 0) {
    $stmt = $conn->prepare("DELETE FROM likes WHERE user_id = ? AND video_id = ?");
    $stmt->execute([$_SESSION['user_id'], $video_id]);
    $liked = false;
} else {
    $stmt = $conn->prepare("INSERT INTO likes (user_id, video_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $video_id]);
    $liked = true;
}

$likes = getTotalLikes($video_id);

echo json_encode(['success' => true, 'liked' => $liked, 'likes' => $likes]);