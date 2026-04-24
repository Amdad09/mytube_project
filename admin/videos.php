<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_admin();

$conn = getDB();

if (isset($_GET['delete'])) {
    $video_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT * FROM videos WHERE id = ?");
    $stmt->execute([$video_id]);
    $video = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($video) {
        deleteFile($video['video_path'], 'videos');
        deleteFile($video['thumbnail'], 'thumbnails');
        
        $stmt = $conn->prepare("DELETE FROM videos WHERE id = ?");
        $stmt->execute([$video_id]);
    }
    header('Location: videos.php');
    exit;
}

$videos = $conn->query("SELECT v.*, u.name as user_name, c.name as category_name 
                       FROM videos v 
                       LEFT JOIN users u ON v.user_id = u.id 
                       LEFT JOIN categories c ON v.category_id = c.id 
                       ORDER BY v.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videos - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #ff0000; --dark: #0f0f0f; --dark-secondary: #1a1a1a; --dark-tertiary: #2a2a2a; --text: #ffffff; --text-secondary: #aaaaaa; --border: #3a3a3a; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--dark); color: var(--text); }
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--dark-secondary); padding: 20px; border-right: 1px solid var(--border); position: fixed; height: 100%; }
        .sidebar-brand { color: var(--primary); font-size: 24px; font-weight: bold; margin-bottom: 40px; display: block; text-decoration: none; }
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu a { color: var(--text); text-decoration: none; padding: 12px 15px; display: block; border-radius: 8px; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--dark-tertiary); color: var(--primary); }
        .sidebar-menu i { margin-right: 10px; width: 20px; }
        .main-content { margin-left: 250px; padding: 30px; width: 100%; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { font-size: 28px; }
        .data-card { background: var(--dark-secondary); padding: 25px; border-radius: 12px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 15px; text-align: left; border-bottom: 1px solid var(--border); }
        .table th { color: var(--text-secondary); font-weight: 500; }
        .table a { color: var(--primary); text-decoration: none; }
        .btn-danger { background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <a class="sidebar-brand" href="dashboard.php"><i class="fas fa-play-circle"></i> Admin</a>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="videos.php" class="active"><i class="fas fa-video"></i> Videos</a></li>
                <li><a href="comments.php"><i class="fas fa-comments"></i> Comments</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="page-header">
                <h1>Videos</h1>
            </div>
            
            <div class="data-card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>User</th>
                            <th>Category</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($videos as $video): ?>
                        <tr>
                            <td><?php echo $video['id']; ?></td>
                            <td><a href="../pages/watch.php?id=<?php echo $video['id']; ?>"><?php echo sanitize($video['title']); ?></a></td>
                            <td><?php echo sanitize($video['user_name']); ?></td>
                            <td><?php echo sanitize($video['category_name']); ?></td>
                            <td><?php echo number_format($video['views']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($video['created_at'])); ?></td>
                            <td><a href="videos.php?delete=<?php echo $video['id']; ?>" class="btn-danger" onclick="return confirm('Delete this video?')">Delete</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>