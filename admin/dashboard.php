<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_admin();

$conn = getDB();

$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_videos = $conn->query("SELECT COUNT(*) FROM videos")->fetchColumn();
$total_comments = $conn->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$total_likes = $conn->query("SELECT COUNT(*) FROM likes")->fetchColumn();

$recent_users = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
$recent_videos = $conn->query("SELECT v.*, u.name as user_name FROM videos v JOIN users u ON v.user_id = u.id ORDER BY v.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VideoShare</title>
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
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 28px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: var(--dark-secondary); padding: 25px; border-radius: 12px; }
        .stat-card h3 { color: var(--text-secondary); font-size: 14px; margin-bottom: 10px; }
        .stat-card .number { font-size: 32px; font-weight: bold; }
        .stat-card i { float: right; font-size: 32px; color: var(--primary); }
        .data-card { background: var(--dark-secondary); padding: 25px; border-radius: 12px; margin-bottom: 30px; }
        .data-card h2 { font-size: 20px; margin-bottom: 20px; }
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
                <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="videos.php"><i class="fas fa-video"></i> Videos</a></li>
                <li><a href="comments.php"><i class="fas fa-comments"></i> Comments</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                <li><hr style="border-color: var(--border); margin: 20px 0;"></li>
                <li><a href="../index.php"><i class="fas fa-external-link-alt"></i> View Site</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="page-header">
                <h1>Dashboard</h1>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <div class="number"><?php echo number_format($total_users); ?></div>
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-card">
                    <h3>Total Videos</h3>
                    <div class="number"><?php echo number_format($total_videos); ?></div>
                    <i class="fas fa-video"></i>
                </div>
                <div class="stat-card">
                    <h3>Total Comments</h3>
                    <div class="number"><?php echo number_format($total_comments); ?></div>
                    <i class="fas fa-comments"></i>
                </div>
                <div class="stat-card">
                    <h3>Total Likes</h3>
                    <div class="number"><?php echo number_format($total_likes); ?></div>
                    <i class="fas fa-thumbs-up"></i>
                </div>
            </div>
            
            <div class="data-card">
                <h2>Recent Users</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_users as $user): ?>
                        <tr>
                            <td><?php echo sanitize($user['name']); ?></td>
                            <td><?php echo sanitize($user['email']); ?></td>
                            <td><?php echo $user['role']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="data-card">
                <h2>Recent Videos</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>User</th>
                            <th>Views</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_videos as $video): ?>
                        <tr>
                            <td><a href="../pages/watch.php?id=<?php echo $video['id']; ?>"><?php echo sanitize($video['title']); ?></a></td>
                            <td><?php echo sanitize($video['user_name']); ?></td>
                            <td><?php echo number_format($video['views']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($video['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>