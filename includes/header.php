<?php
require_once __DIR__ . '/functions.php';
$current_user = isLoggedIn() ? getCurrentUser() : null;
$base = '/newprojects';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - VideoShare' : 'VideoShare'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
        }
        .navbar {
            background: var(--dark-secondary);
            padding: 10px 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border);
        }
        .navbar-brand {
            color: var(--primary) !important;
            font-size: 24px;
            font-weight: bold;
        }
        .navbar-brand i {
            margin-right: 8px;
        }
        .search-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
        }
        .search-input {
            background: var(--dark-tertiary);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 8px 15px;
            border-radius: 20px 0 0 20px;
            width: 100%;
        }
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
        }
        .search-btn {
            background: var(--dark-tertiary);
            border: 1px solid var(--border);
            border-left: none;
            color: var(--text);
            padding: 8px 20px;
            border-radius: 0 20px 20px 0;
            cursor: pointer;
        }
        .search-btn:hover {
            background: var(--border);
        }
        .nav-link {
            color: var(--text) !important;
            padding: 8px 15px !important;
        }
        .nav-link:hover {
            color: var(--primary) !important;
        }
        .btn-upload {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-upload:hover {
            background: #cc0000;
            color: white;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }
        .dropdown-menu {
            background: var(--dark-secondary);
            border: 1px solid var(--border);
        }
        .dropdown-item {
            color: var(--text) !important;
        }
        .dropdown-item:hover {
            background: var(--dark-tertiary);
            color: var(--primary) !important;
        }
        .container.main-content {
            max-width: 1400px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $base; ?>/index.php">
                <i class="fas fa-play-circle"></i> MyTube
            </a>
            
            <form class="search-form" action="<?php echo $base; ?>/index.php" method="GET">
                <input type="text" name="search" class="search-input" placeholder="Search videos..." value="<?php echo isset($_GET['search']) ? sanitize($_GET['search']) : ''; ?>">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            
            <div class="d-flex align-items-center gap-3">
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo $base; ?>/pages/upload.php" class="btn-upload">
                        <i class="fas fa-upload"></i> Upload
                    </a>
                    
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <?php if ($current_user && $current_user['profile_image']): ?>
                                <img src="uploads/thumbnails/<?php echo $current_user['profile_image']; ?>" class="user-avatar" alt="">
                            <?php else: ?>
                                <i class="fas fa-user-circle fa-lg"></i>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/pages/profile.php?id=<?php echo $_SESSION['user_id']; ?>">
                                <i class="fas fa-user"></i> My Profile
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/pages/profile.php">
                                <i class="fas fa-cog"></i> Settings
                            </a></li>
                            <?php if (isAdmin()): ?>
                                <li><a class="dropdown-item" href="<?php echo $base; ?>/admin/dashboard.php">
                                    <i class="fas fa-cogs"></i> Admin Panel
                                </a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?php echo $base; ?>/login.php" class="nav-link">Login</a>
                    <a href="<?php echo $base; ?>/register.php" class="btn-upload">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>