<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_admin();

$conn = getDB();
$error = '';
$success = '';

if (isset($_GET['delete'])) {
    $category_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    header('Location: categories.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $category_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if (empty($name)) {
        $error = 'Category name is required';
    } else {
        if ($category_id > 0) {
            $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt->execute([$name, $category_id]);
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
        }
        header('Location: categories.php');
        exit;
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$edit_category = null;

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Admin</title>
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
        .data-card { background: var(--dark-secondary); padding: 25px; border-radius: 12px; margin-bottom: 30px; }
        .form-row { display: flex; gap: 10px; }
        .form-control {
            background: var(--dark-tertiary);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 12px 15px;
            border-radius: 8px;
            flex: 1;
        }
        .form-control:focus { border-color: var(--primary); outline: none; }
        .btn-primary { background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; }
        .btn-primary:hover { background: #cc0000; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 15px; text-align: left; border-bottom: 1px solid var(--border); }
        .table th { color: var(--text-secondary); font-weight: 500; }
        .btn-danger { background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; margin-left: 5px; }
        .btn-edit { background: var(--dark-tertiary); color: var(--text); border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <a class="sidebar-brand" href="dashboard.php"><i class="fas fa-play-circle"></i> Admin</a>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="videos.php"><i class="fas fa-video"></i> Videos</a></li>
                <li><a href="comments.php"><i class="fas fa-comments"></i> Comments</a></li>
                <li><a href="categories.php" class="active"><i class="fas fa-tags"></i> Categories</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="page-header">
                <h1>Categories</h1>
            </div>
            
            <div class="data-card">
                <form class="form-row" method="POST">
                    <?php if ($edit_category): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
                    <?php endif; ?>
                    <input type="text" name="name" class="form-control" placeholder="Category name" value="<?php echo $edit_category ? sanitize($edit_category['name']) : ''; ?>" required>
                    <button type="submit" class="btn-primary"><?php echo $edit_category ? 'Update' : 'Add'; ?></button>
                    <?php if ($edit_category): ?>
                        <a href="categories.php" class="btn-edit">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="data-card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo $category['id']; ?></td>
                            <td><?php echo sanitize($category['name']); ?></td>
                            <td>
                                <a href="categories.php?edit=<?php echo $category['id']; ?>" class="btn-edit">Edit</a>
                                <a href="categories.php?delete=<?php echo $category['id']; ?>" class="btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>