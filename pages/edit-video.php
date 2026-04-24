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

if (!$video) {
    header('Location: ../index.php');
    exit;
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $category_id = (int)$_POST['category_id'];
    
    if (empty($title)) {
        $error = 'Title is required';
    } else {
        $thumbnail_path = $video['thumbnail'];
        
        if (!empty($_FILES['thumbnail']['name'])) {
            $thumbFile = $_FILES['thumbnail'];
            $allowedImages = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if (in_array($thumbFile['type'], $allowedImages)) {
                deleteFile($video['thumbnail'], 'thumbnails');
                $thumbnail_path = uploadFile($thumbFile, 'thumbnails');
            }
        }
        
        $stmt = $conn->prepare("UPDATE videos SET title = ?, description = ?, thumbnail = ?, category_id = ? WHERE id = ?");
        $stmt->execute([$title, $description, $thumbnail_path, $category_id, $video_id]);
        
        header('Location: watch.php?id=' . $video_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video - VideoShare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff0000;
            --dark: #0f0f0f;
            --dark-secondary: #1a1a1a;
            --dark-tertiary: #2a2a2a;
            --text: #ffffff;
            --text-secondary: #aaaaaa;
            --border: #3a3a3a;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--dark); color: var(--text); }
        .edit-container { max-width: 800px; margin: 40px auto; padding: 30px; }
        .edit-header { margin-bottom: 30px; }
        .edit-header h1 { font-size: 28px; }
        .edit-form { background: var(--dark-secondary); padding: 30px; border-radius: 12px; }
        .form-label { font-weight: 500; margin-bottom: 8px; }
        .form-control, .form-select {
            background: var(--dark-tertiary);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 12px 15px;
            border-radius: 8px;
        }
        .form-control:focus, .form-select:focus {
            background: var(--dark-tertiary);
            border-color: var(--primary);
            color: var(--text);
            box-shadow: 0 0 0 2px rgba(255,0,0,0.2);
        }
        .current-thumbnail {
            margin-bottom: 20px;
        }
        .current-thumbnail img {
            width: 200px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }
        .file-upload {
            border: 2px dashed var(--border);
            padding: 20px;
            text-align: center;
            border-radius: 12px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        .file-upload:hover { border-color: var(--primary); }
        .btn-update {
            background: var(--primary);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-cancel {
            background: var(--dark-tertiary);
            color: var(--text);
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            text-decoration: none;
            margin-right: 10px;
        }
        .alert-error {
            background: #fee;
            color: #c00;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php require_once '../includes/header.php'; ?>
    
    <div class="edit-container">
        <div class="edit-header">
            <h1>Edit Video</h1>
        </div>
        
        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form class="edit-form" method="POST" enctype="multipart/form-data">
            <?php if ($video['thumbnail']): ?>
                <div class="current-thumbnail">
                    <label class="form-label">Current Thumbnail</label>
                    <img src="../uploads/thumbnails/<?php echo $video['thumbnail']; ?>" alt="">
                </div>
            <?php endif; ?>
            
            <div class="mb-3">
                <label class="form-label">Change Thumbnail</label>
                <div class="file-upload" onclick="document.getElementById('thumbInput').click()">
                    <i class="fas fa-image"></i>
                    <p>Click to upload new thumbnail</p>
                    <input type="file" name="thumbnail" id="thumbInput" accept="image/*" style="display:none">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" value="<?php echo sanitize($video['title']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"><?php echo sanitize($video['description']); ?></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">Select category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $video['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <a href="watch.php?id=<?php echo $video_id; ?>" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn-update">Save Changes</button>
        </form>
    </div>
</body>
</html>