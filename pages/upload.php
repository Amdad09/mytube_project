<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$error = '';
$success = '';

$conn = getDB();
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    
    if (empty($title)) {
        $error = 'Title is required';
    } elseif (empty($_FILES['video']) || empty($_FILES['video']['name']) || $_FILES['video']['error'] === UPLOAD_ERR_INI_SIZE) {
        $error = 'Please select a video (file too large)';
    } elseif ($_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error uploading video. Please try again.';
    } else {
        $videoFile = $_FILES['video'];
        $allowedTypes = ['video/mp4', 'video/webm', 'video/ogg', 'video/mov', 'video/avi'];
        
        if (!in_array($videoFile['type'], $allowedTypes)) {
            $error = 'Invalid video format. Use MP4, WebM, OGG, MOV, or AVI';
        } elseif ($videoFile['size'] > 500000000) {
            $error = 'Video file is too large (max 500MB)';
        } else {
            $videoPath = uploadFile($videoFile, 'videos');
            
            $thumbnailPath = '';
            if (!empty($_FILES['thumbnail']) && !empty($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                $thumbFile = $_FILES['thumbnail'];
                $allowedImages = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                
                if (in_array($thumbFile['type'], $allowedImages)) {
                    $thumbnailPath = uploadFile($thumbFile, 'thumbnails');
                }
            }
            
            if ($videoPath) {
                $stmt = $conn->prepare("INSERT INTO videos (user_id, title, description, video_path, thumbnail, category_id) 
                                       VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $title, $description, $videoPath, $thumbnailPath, $category_id]);
                
                header('Location: ../index.php');
                exit;
            } else {
                $error = 'Failed to upload video';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Video - VideoShare</title>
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
        .upload-container { max-width: 800px; margin: 40px auto; padding: 30px; }
        .upload-header { margin-bottom: 30px; }
        .upload-header h1 { font-size: 28px; }
        .upload-header p { color: var(--text-secondary); }
        .upload-form { background: var(--dark-secondary); padding: 30px; border-radius: 12px; }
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
        .file-upload {
            border: 2px dashed var(--border);
            padding: 40px;
            text-align: center;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-upload:hover { border-color: var(--primary); }
        .file-upload i { font-size: 48px; color: var(--primary); margin-bottom: 15px; }
        .file-upload p { color: var(--text-secondary); }
        .btn-upload {
            background: var(--primary);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-upload:hover { background: #cc0000; }
        .alert-error {
            background: #fee;
            color: #c00;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .progress-bar {
            display: none;
            margin-top: 20px;
        }
        .progress-bar progress {
            width: 100%;
            height: 8px;
        }
    </style>
</head>
<body>
    <?php require_once '../includes/header.php'; ?>
    
    <div class="upload-container">
        <div class="upload-header">
            <h1>Upload Video</h1>
            <p>Share your videos with the world</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form class="upload-form" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="form-label">Video File *</label>
                <div class="file-upload" onclick="document.getElementById('videoInput').click()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Click to upload video (MP4, WebM, OGG, MOV, AVI - max 500MB)</p>
                    <input type="file" name="video" id="videoInput" accept="video/*" style="display:none" required>
                </div>
                <div id="videoName" class="mt-2" style="color: var(--text-secondary);"></div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Thumbnail (optional)</label>
                <div class="file-upload" onclick="document.getElementById('thumbInput').click()">
                    <i class="fas fa-image"></i>
                    <p>Click to upload thumbnail image</p>
                    <input type="file" name="thumbnail" id="thumbInput" accept="image/*" style="display:none">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" placeholder="Enter video title" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe your video"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">Select category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo sanitize($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn-upload">
                <i class="fas fa-upload"></i> Upload Video
            </button>
        </form>
    </div>
    
    <script>
        document.getElementById('videoInput').addEventListener('change', function() {
            document.getElementById('videoName').textContent = this.files[0]?.name || '';
        });
    </script>
</body>
</html>