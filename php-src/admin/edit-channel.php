<?php
/**
 * Frendz-Way Live TV - Edit Channel Properties
 */
session_start();
require_once '../db.php';

// Route protection
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: channels.php");
    exit;
}

$message = '';
$err = '';

$categories = ['News', 'Sports', 'Entertainment', 'Kids', 'Islamic'];

try {
    // Fetch current details
    $stmt = $pdo->prepare("SELECT * FROM channels WHERE id = ?");
    $stmt->execute([$id]);
    $channel = $stmt->fetch();

    if (!$channel) {
        die("Channel record not found in the catalog index.");
    }
} catch (Exception $e) {
    die("Database access error.");
}

// Process update request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $logo = isset($_POST['logo']) ? trim($_POST['logo']) : '';
    $stream_url = isset($_POST['stream_url']) ? trim($_POST['stream_url']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $status = isset($_POST['status']) && $_POST['status'] === 'inactive' ? 'inactive' : 'active';

    if (empty($name) || empty($stream_url) || empty($category)) {
        $err = 'Name, Stream URL, and Category are absolute requirements to save changes.';
    } else {
        // Logo file replacement check
        if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['logo_file']['tmp_name'];
            $file_name = $_FILES['logo_file']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

            if (in_array($file_ext, $allowed)) {
                $upload_dir = '../uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $new_file_name = uniqid('logo_updated_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $dest_path)) {
                    $logo = 'uploads/' . $new_file_name;
                } else {
                    $err = 'Could not save incoming image attachment.';
                }
            } else {
                $err = 'Invalid extension for uploaded logo file format.';
            }
        }

        if (empty($err)) {
            try {
                $up_stmt = $pdo->prepare("UPDATE channels SET name = ?, logo = ?, stream_url = ?, category = ?, status = ? WHERE id = ?");
                $up_stmt->execute([$name, $logo, $stream_url, $category, $status, $id]);
                
                $message = 'Channel properties updated successfully.';
                
                // Fetch updated details
                $stmt->execute([$id]);
                $channel = $stmt->fetch();
            } catch (Exception $e) {
                $err = 'Failed to commit updates to database.';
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
    <title>Edit Channel - Frendz-Way Live TV</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f1014;
            --card-bg: #181a20;
            --text-color: #f3f4f6;
            --primary-accent: #e50914; /* Netflix Red */
            --accent-glow: rgba(229, 9, 20, 0.4);
            --border-color: #2a2e3a;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Inter', sans-serif;
        }

        .admin-nav {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
        }
        .admin-brand {
            font-weight: 800;
            color: var(--primary-accent) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2rem;
            max-width: 700px;
            margin: 2rem auto;
        }
        .panel-header {
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }
        .panel-title {
            font-weight: 700;
            font-size: 1.25rem;
            margin: 0;
            color: #fff;
        }

        .form-label {
            color: #a0a5b5;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .form-control, .form-select {
            background-color: #0f1014 !important;
            border: 1px solid var(--border-color) !important;
            color: #fff !important;
            padding: 0.75rem 1rem !important;
            border-radius: 8px !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-accent) !important;
            box-shadow: 0 0 10px var(--accent-glow) !important;
        }

        .ch-preview-thumb {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: contain;
            background-color: #000;
            border: 1px solid var(--border-color);
        }
    </style>
</head>
<body>

    <!-- Header navigation standard -->
    <nav class="navbar navbar-expand-lg navbar-dark admin-nav py-3">
        <div class="container">
            <a class="navbar-brand admin-brand" href="dashboard.php">
                <i class="fa-solid fa-circle-play"></i> Frendz-Way LIVE TV <span class="badge bg-danger fs-6 py-1">ADMIN</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="dashboard.php"><i class="fa-solid fa-chart-pie me-1"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="channels.php"><i class="fa-solid fa-tv me-1"></i> Manage Channels</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="add-channel.php"><i class="fa-solid fa-circle-plus me-1"></i> Add Channel</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary small"><i class="fa-solid fa-user-shield text-danger me-1"></i> <?= s($_SESSION['admin_user']) ?></span>
                </div>
            </div>
        </div>
    </nav>

    <div class="container px-3">
        
        <div class="panel">
            <div class="panel-header d-flex justify-content-between align-items-center">
                <h1 class="panel-title"><i class="fa-solid fa-pen-to-square text-danger me-2"></i> Edit Channel Configuration</h1>
                <img src="<?= s($channel['logo'] ?: 'https://images.unsplash.com/photo-1598257006458-087169a1f08d?w=120&auto=format&fit=crop&q=80') ?>" class="ch-preview-thumb" alt="" onerror="this.src='https://images.unsplash.com/photo-1598257006458-087169a1f08d?w=120&auto=format&fit=crop&q=80'">
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= s($message) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($err)): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-3 mb-4">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= s($err) ?>
                </div>
            <?php endif; ?>

            <form action="edit-channel.php?id=<?= (int)$id ?>" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label for="name" class="form-label">Channel Name *</label>
                    <input type="text" class="form-control" id="name" name="name" required value="<?= s($channel['name']) ?>">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 text-start">
                        <label for="category" class="form-label">Category Filter Group *</label>
                        <select class="form-select" id="category" name="category" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= s($cat) ?>" <?= ($channel['category'] === $cat) ? 'selected' : '' ?>><?= s($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 text-start">
                        <label for="status" class="form-label">Channel Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?= ($channel['status'] === 'active') ? 'selected' : '' ?>>Active (On Broadcast)</option>
                            <option value="inactive" <?= ($channel['status'] === 'inactive') ? 'selected' : '' ?>>Inactive (Muted/Draft)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="stream_url" class="form-label">Direct Streams url (HLS .m3u8 Link) *</label>
                    <input type="url" class="form-control" id="stream_url" name="stream_url" required value="<?= s($channel['stream_url']) ?>">
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="logo" class="form-label">Logo URL</label>
                        <input type="text" class="form-control" id="logo" name="logo" value="<?= s($channel['logo']) ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="logo_file" class="form-label">Replace Image Logo Attachment</label>
                        <input class="form-control" type="file" id="logo_file" name="logo_file" accept="image/*">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-5">
                    <a href="channels.php" class="btn btn-outline-light rounded px-4">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back to Channels
                    </a>
                    <button type="submit" class="btn btn-danger rounded px-5 py-2">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                    </button>
                </div>

            </form>
        </div>

    </div>

    <!-- Bootstrap details JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
