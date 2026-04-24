<?php 
define('BASE_URL', '');
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$conn = getDB();
$sql = "SELECT v.*, u.name as user_name FROM videos v 
        JOIN users u ON v.user_id = u.id 
        WHERE 1=1";

$params = [];

if ($search) {
    $sql .= " AND (v.title LIKE ? OR v.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category > 0) {
    $sql .= " AND v.category_id = ?";
    $params[] = $category;
}

$sql .= " ORDER BY v.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container main-content">
    <div class="categories-bar">
        <a href="index.php" class="category-btn <?php echo !$category ? 'active' : ''; ?>">All</a>
        <?php foreach ($categories as $cat): ?>
            <a href="index.php?category=<?php echo $cat['id']; ?>" 
               class="category-btn <?php echo $category == $cat['id'] ? 'active' : ''; ?>">
                <?php echo sanitize($cat['name']); ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <?php if ($search): ?>
        <h2 class="mb-4">Search results for "<?php echo $search; ?>"</h2>
    <?php endif; ?>
    
    <div class="video-grid">
        <?php if (count($videos) > 0): ?>
            <?php foreach ($videos as $video): ?>
                <div class="video-card">
                    <a href="<?php echo $base; ?>/pages/watch.php?id=<?php echo $video['id']; ?>" class="video-thumbnail">
                        <?php if ($video['thumbnail']): ?>
                            <img src="uploads/thumbnails/<?php echo $video['thumbnail']; ?>" alt="<?php echo sanitize($video['title']); ?>">
                        <?php else: ?>
                            <div class="no-thumbnail">
                                <i class="fas fa-play-circle"></i>
                            </div>
                        <?php endif; ?>
                    </a>
                    <div class="video-info">
                        <h3 class="video-title">
                            <a href="<?php echo $base; ?>/pages/watch.php?id=<?php echo $video['id']; ?>">
                                <?php echo sanitize($video['title']); ?>
                            </a>
                        </h3>
                        <p class="video-meta">
                            <a href="<?php echo $base; ?>/pages/profile.php?id=<?php echo $video['user_id']; ?>"><?php echo sanitize($video['user_name']); ?></a>
                            <span><?php echo number_format($video['views']); ?> views</span>
                            <span><?php echo timeAgo($video['created_at']); ?></span>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-videos">
                <i class="fas fa-video"></i>
                <p>No videos found</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .categories-bar {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding: 10px 0;
        margin-bottom: 20px;
    }
    .category-btn {
        background: var(--dark-tertiary);
        color: var(--text);
        padding: 8px 16px;
        border-radius: 20px;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.3s;
    }
    .category-btn:hover, .category-btn.active {
        background: var(--text);
        color: var(--dark);
    }
    .no-thumbnail {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--dark-tertiary);
        color: var(--text-secondary);
    }
    .no-thumbnail i {
        font-size: 48px;
    }
    .no-videos {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px;
        color: var(--text-secondary);
    }
    .no-videos i {
        font-size: 64px;
        margin-bottom: 20px;
    }
</style>

<?php require_once 'includes/footer.php'; ?>