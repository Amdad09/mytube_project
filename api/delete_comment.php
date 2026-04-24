<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$comment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$video_id = isset($_GET['video']) ? (int)$_GET['video'] : 0;

if (!$comment_id) {
    header('Location: ../index.php');
    exit;
}

$conn = getDB();
$stmt = $conn->prepare("SELECT * FROM comments WHERE id = ? AND user_id = ?");
$stmt->execute([$comment_id, $_SESSION['user_id']]);
$comment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$comment && !isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
$stmt->execute([$comment_id]);

if ($video_id) {
    header('Location: ../pages/watch.php?id=' . $video_id);
} else {
    header('Location: ../index.php');
}