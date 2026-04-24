<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$video_id = isset($_POST['video_id']) ? (int)$_POST['video_id'] : 0;
$comment = sanitize($_POST['comment']);

if (!$video_id || empty($comment)) {
    header('Location: ../pages/watch.php?id=' . $_POST['video_id']);
    exit;
}

$conn = getDB();
$stmt = $conn->prepare("INSERT INTO comments (user_id, video_id, comment) VALUES (?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $video_id, $comment]);

header('Location: ../pages/watch.php?id=' . $video_id);