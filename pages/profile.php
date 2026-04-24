<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : (isLoggedIn() ? $_SESSION['user_id'] : 0);

if (!$user_id) {
    header('Location: ../index.php');
    exit;
}

$conn = getDB();

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$profile_user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profile_user) {
    header('Location: ../index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM videos WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$video_count = count($videos);
$total_views = array_sum(array_column($videos, 'views'));

$is_owner = isLoggedIn() && $_SESSION['user_id'] == $user_id;
$page_title = $profile_user['name'];
require_once '../includes/header.php';
?>

<div class="container main-content">
    <?php if ($is_owner): ?>
    <div class="profile-settings">
        <h2>Edit Profile</h2>
        <form method="POST" action="../api/update_profile.php" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Profile Picture</label>
                <div class="profile-image-upload">
                    <?php if ($profile_user['profile_image']): ?>
                        <img src="../uploads/thumbnails/<?php echo $profile_user['profile_image']; ?>" alt="">
                    <?php else: ?>
                        <i class="fas fa-user-circle"></i>
                    <?php endif; ?>
                    <input type="file" name="profile_image" accept="image/*">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo sanitize($profile_user['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="3"><?php echo sanitize($profile_user['bio']); ?></textarea>
            </div>
            <button type="submit" class="btn-save">Save Changes</button>
        </form>
    </div>
    <?php endif; ?>
    
    <div class="profile-header">
        <div class="profile-avatar">
            <?php if ($profile_user['profile_image']): ?>
                <img src="../uploads/thumbnails/<?php echo $profile_user['profile_image']; ?>" alt="">
            <?php else: ?>
                <i class="fas fa-user-circle"></i>
            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h1><?php echo sanitize($profile_user['name']); ?></h1>
            <?php if ($profile_user['bio']): ?>
                <p class="bio"><?php echo sanitize($profile_user['bio']); ?></p>
            <?php endif; ?>
            <div class="profile-stats">
                <span><strong><?php echo $video_count; ?></strong> videos</span>
                <span><strong><?php echo number_format($total_views); ?></strong> views</span>
                <span>Joined <?php echo date('F Y', strtotime($profile_user['created_at'])); ?></span>
            </div>
        </div>
    </div>
    
    <div class="profile-tabs">
        <button class="tab-btn active">Videos</button>
    </div>
    
    <div class="video-grid">
        <?php if ($videos): ?>
            <?php foreach ($videos as $video): ?>
                <div class="video-card">
                    <a href="watch.php?id=<?php echo $video['id']; ?>" class="video-thumbnail">
                        <?php if ($video['thumbnail']): ?>
                            <img src="../uploads/thumbnails/<?php echo $video['thumbnail']; ?>" alt="">
                        <?php else: ?>
                            <div class="no-thumbnail"><i class="fas fa-play-circle"></i></div>
                        <?php endif; ?>
                    </a>
                    <div class="video-info">
                        <h3 class="video-title">
                            <a href="watch.php?id=<?php echo $video['id']; ?>"><?php echo sanitize($video['title']); ?></a>
                        </h3>
                        <p class="video-meta">
                            <span><?php echo number_format($video['views']); ?> views</span>
                            <span><?php echo timeAgo($video['created_at']); ?></span>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-videos">
                <i class="fas fa-video"></i>
                <p>No videos uploaded yet</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .profile-settings {
        background: var(--dark-secondary);
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 40px;
    }
    .profile-settings h2 { margin-bottom: 20px; font-size: 20px; }
    .profile-image-upload {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .profile-image-upload img, .profile-image-upload i {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        font-size: 80px;
        color: var(--text-secondary);
    }
    .profile-image-upload input[type="file"] {
        background: var(--dark-tertiary);
        border: 1px solid var(--border);
        padding: 10px;
        border-radius: 8px;
    }
    .btn-save {
        background: var(--primary);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 20px;
        cursor: pointer;
    }
    .profile-header {
        display: flex;
        gap: 30px;
        margin-bottom: 40px;
        padding-bottom: 30px;
        border-bottom: 1px solid var(--border);
    }
    .profile-avatar img, .profile-avatar i {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        font-size: 120px;
        color: var(--text-secondary);
    }
    .profile-info h1 {
        font-size: 28px;
        margin-bottom: 10px;
    }
    .bio {
        color: var(--text-secondary);
        margin-bottom: 15px;
    }
    .profile-stats {
        display: flex;
        gap: 20px;
        color: var(--text-secondary);
    }
    .profile-stats strong {
        color: var(--text);
    }
    .profile-tabs {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }
    .tab-btn {
        background: none;
        border: none;
        color: var(--text);
        padding: 15px 20px;
        border-bottom: 3px solid transparent;
        cursor: pointer;
    }
    .tab-btn.active {
        border-bottom-color: var(--primary);
    }
    .no-thumbnail {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--dark-tertiary);
    }
    .no-thumbnail i {
        font-size: 48px;
        color: var(--text-secondary);
    }
    .form-control {
        background: var(--dark-tertiary);
        border: 1px solid var(--border);
        color: var(--text);
        padding: 12px 15px;
        border-radius: 8px;
    }
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: none;
    }
    .form-label {
        font-weight: 500;
        margin-bottom: 8px;
    }
</style>

<?php require_once '../includes/footer.php'; ?>