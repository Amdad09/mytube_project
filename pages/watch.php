<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$video_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$video_id) {
    header('Location: ../index.php');
    exit;
}

$conn = getDB();

$stmt = $conn->prepare("SELECT v.*, u.name as user_name, u.profile_image as user_image 
                        FROM videos v JOIN users u ON v.user_id = u.id 
                        WHERE v.id = ?");
$stmt->execute([$video_id]);
$video = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$video) {
    header('Location: ../index.php');
    exit;
}

$conn->exec("UPDATE videos SET views = views + 1 WHERE id = $video_id");

$stmt = $conn->prepare("SELECT c.*, u.name as user_name, u.profile_image as user_image 
                       FROM comments c JOIN users u ON c.user_id = u.id 
                       WHERE c.video_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$video_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$is_liked = isLoggedIn() ? isVideoLiked($_SESSION['user_id'], $video_id) : false;
$total_likes = getTotalLikes($video_id);

$page_title = $video['title'];
require_once '../includes/header.php';
?>

<div class="container main-content">
    <div class="row">
        <div class="col-lg-8">
            <div class="video-player">
                <video controls poster="../uploads/thumbnails/<?php echo $video['thumbnail']; ?>" controlsList="nodownload">
                    <source src="../uploads/videos/<?php echo $video['video_path']; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            
            <h1 class="video-page-title"><?php echo sanitize($video['title']); ?></h1>
            
            <div class="video-actions">
                <div class="video-stats">
                    <span><?php echo number_format($video['views']); ?> views</span>
                    <span><?php echo timeAgo($video['created_at']); ?></span>
                </div>
                <div class="action-buttons">
                    <button class="action-btn <?php echo $is_liked ? 'liked' : ''; ?>" id="likeBtn" data-video="<?php echo $video_id; ?>">
                        <i class="fas fa-thumbs-up"></i> <span><?php echo $total_likes; ?></span>
                    </button>
                    <button class="action-btn" onclick="window.scrollTo(0, document.getElementById('comments').offsetTop)">
                        <i class="fas fa-comment"></i> <span><?php echo count($comments); ?></span>
                    </button>
                </div>
            </div>
            
            <div class="channel-info">
                <div class="channel-details">
                    <a href="profile.php?id=<?php echo $video['user_id']; ?>">
                        <?php if ($video['user_image']): ?>
                            <img src="../uploads/thumbnails/<?php echo $video['user_image']; ?>" alt="">
                        <?php else: ?>
                            <i class="fas fa-user-circle"></i>
                        <?php endif; ?>
                        <div>
                            <h4><?php echo sanitize($video['user_name']); ?></h4>
                        </div>
                    </a>
                </div>
                <?php if (isLoggedIn() && $_SESSION['user_id'] == $video['user_id']): ?>
                    <div class="owner-actions">
                        <a href="edit-video.php?id=<?php echo $video_id; ?>" class="btn-action">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button class="btn-action delete-video" data-id="<?php echo $video_id; ?>">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="video-description">
                <p><?php echo nl2br(sanitize($video['description'])); ?></p>
            </div>
            
            <div class="comments-section" id="comments">
                <h3>Comments (<?php echo count($comments); ?>)</h3>
                
                <?php if (isLoggedIn()): ?>
                    <form class="comment-form" method="POST" action="../api/add_comment.php">
                        <input type="hidden" name="video_id" value="<?php echo $video_id; ?>">
                        <textarea name="comment" placeholder="Add a comment..." required></textarea>
                        <button type="submit">Comment</button>
                    </form>
                <?php endif; ?>
                
                <div class="comments-list">
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment">
                            <div class="comment-avatar">
                                <?php if ($comment['user_image']): ?>
                                    <img src="../uploads/thumbnails/<?php echo $comment['user_image']; ?>" alt="">
                                <?php else: ?>
                                    <i class="fas fa-user-circle"></i>
                                <?php endif; ?>
                            </div>
                            <div class="comment-content">
                                <div class="comment-header">
                                    <a href="profile.php?id=<?php echo $comment['user_id']; ?>"><?php echo sanitize($comment['user_name']); ?></a>
                                    <span><?php echo timeAgo($comment['created_at']); ?></span>
                                </div>
                                <p><?php echo sanitize($comment['comment']); ?></p>
                                <?php if (isLoggedIn() && ($_SESSION['user_id'] == $comment['user_id'] || isAdmin())): ?>
                                    <div class="comment-actions">
                                        <button class="edit-comment" data-id="<?php echo $comment['id']; ?>" data-text="<?php echo sanitize($comment['comment']); ?>">Edit</button>
                                        <button class="delete-comment" data-id="<?php echo $comment['id']; ?>">Delete</button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="related-videos">
                <h3>Related Videos</h3>
                <?php
                $stmt = $conn->prepare("SELECT v.*, u.name as user_name FROM videos v 
                                     JOIN users u ON v.user_id = u.id 
                                     WHERE v.category_id = ? AND v.id != ? ORDER BY v.views DESC LIMIT 10");
                $stmt->execute([$video['category_id'], $video_id]);
                $related = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($related as $rel): ?>
                    <a href="watch.php?id=<?php echo $rel['id']; ?>" class="related-video">
                        <div class="related-thumbnail">
                            <?php if ($rel['thumbnail']): ?>
                                <img src="../uploads/thumbnails/<?php echo $rel['thumbnail']; ?>" alt="">
                            <?php else: ?>
                                <i class="fas fa-play"></i>
                            <?php endif; ?>
                        </div>
                        <div class="related-info">
                            <h4><?php echo sanitize($rel['title']); ?></h4>
                            <p><?php echo sanitize($rel['user_name']); ?></p>
                            <span><?php echo number_format($rel['views']); ?> views</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .video-player {
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        aspect-ratio: 16/9;
    }
    .video-player video {
        width: 100%;
        height: 100%;
    }
    .video-page-title {
        font-size: 20px;
        margin: 20px 0;
    }
    .video-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
        margin-bottom: 20px;
    }
    .video-stats {
        color: var(--text-secondary);
    }
    .video-stats span {
        margin-right: 15px;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    .action-btn {
        background: var(--dark-tertiary);
        border: none;
        color: var(--text);
        padding: 10px 20px;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .action-btn.liked {
        background: var(--primary);
    }
    .action-btn:hover {
        background: var(--border);
    }
    .channel-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid var(--border);
        margin-bottom: 20px;
    }
    .channel-details a {
        display: flex;
        align-items: center;
        gap: 15px;
        color: var(--text);
        text-decoration: none;
    }
    .channel-details img, .channel-details i {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        font-size: 48px;
        color: var(--text-secondary);
    }
    .channel-details h4 {
        font-size: 16px;
        margin: 0;
    }
    .owner-actions {
        display: flex;
        gap: 10px;
    }
    .btn-action {
        background: var(--dark-tertiary);
        border: none;
        color: var(--text);
        padding: 10px 20px;
        border-radius: 20px;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-action:hover {
        background: var(--border);
        color: var(--text);
    }
    .video-description {
        background: var(--dark-tertiary);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
    }
    .comments-section h3 {
        margin-bottom: 20px;
    }
    .comment-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 30px;
    }
    .comment-form textarea {
        background: var(--dark-tertiary);
        border: 1px solid var(--border);
        color: var(--text);
        padding: 15px;
        border-radius: 8px;
        resize: vertical;
        min-height: 80px;
    }
    .comment-form button {
        background: var(--primary);
        border: none;
        color: white;
        padding: 10px 30px;
        border-radius: 20px;
        cursor: pointer;
        align-self: flex-end;
    }
    .comments-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .comment {
        display: flex;
        gap: 15px;
    }
    .comment-avatar img, .comment-avatar i {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        font-size: 40px;
        color: var(--text-secondary);
    }
    .comment-header a {
        color: var(--text);
        font-weight: 600;
        text-decoration: none;
        margin-right: 10px;
    }
    .comment-header span {
        color: var(--text-secondary);
        font-size: 12px;
    }
    .comment-content p {
        margin-top: 5px;
    }
    .comment-actions {
        margin-top: 10px;
        display: flex;
        gap: 15px;
    }
    .comment-actions button {
        background: none;
        border: none;
        color: var(--text-secondary);
        cursor: pointer;
        font-size: 12px;
    }
    .comment-actions button:hover {
        color: var(--primary);
    }
    .related-videos h3 {
        margin-bottom: 20px;
    }
    .related-video {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
        text-decoration: none;
    }
    .related-thumbnail {
        width: 160px;
        height: 90px;
        border-radius: 8px;
        overflow: hidden;
        background: var(--dark-tertiary);
        flex-shrink: 0;
    }
    .related-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .related-thumbnail i {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
    }
    .related-info {
        color: var(--text);
    }
    .related-info h4 {
        font-size: 14px;
        margin-bottom: 5px;
    }
    .related-info p, .related-info span {
        font-size: 12px;
        color: var(--text-secondary);
    }
</style>

<script>
document.getElementById('likeBtn').addEventListener('click', function() {
    const videoId = this.dataset.video;
    fetch('../api/like.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'video_id=' + videoId
    }).then(res => res.json()).then(data => {
        if (data.success) {
            this.classList.toggle('liked');
            this.querySelector('span').textContent = data.likes;
        }
    });
});

document.querySelectorAll('.delete-video').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Are you sure you want to delete this video?')) {
            window.location.href = 'delete-video.php?id=' + this.dataset.id;
        }
    });
});

document.querySelectorAll('.delete-comment').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Delete this comment?')) {
            window.location.href = '../api/delete_comment.php?id=' + this.dataset.id + '&video=<?php echo $video_id; ?>';
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>