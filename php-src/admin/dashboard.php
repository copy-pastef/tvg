<?php
/**
 * Frendz-Way Live TV - Administrator Dashboard Overview
 */
session_start();
require_once '../db.php';

// Route protection
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

try {
    // Total Channels
    $total_stmt = $pdo->query("SELECT COUNT(*) FROM channels");
    $total_channels = $total_stmt->fetchColumn();

    // Active Channels
    $active_stmt = $pdo->query("SELECT COUNT(*) FROM channels WHERE status = 'active'");
    $active_channels = $active_stmt->fetchColumn();

    // Inactive Channels
    $inactive_channels = $total_channels - $active_channels;

    // Categories statistics
    $cat_stmt = $pdo->query("SELECT category, COUNT(*) as count FROM channels GROUP BY category");
    $categories_stats = $cat_stmt->fetchAll();

    // Recent Channels List
    $recent_ch_stmt = $pdo->query("SELECT * FROM channels ORDER BY id DESC LIMIT 5");
    $recent_channels = $recent_ch_stmt->fetchAll();

} catch (Exception $e) {
    die("An error occurred while loading dashboard analytics.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Frendz-Way Live TV</title>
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

        /* Sidebar Navigation styling */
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

        /* Metric Widgets */
        .metric-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
        }
        .metric-card:hover {
            border-color: var(--primary-accent);
            transform: translateY(-2px);
        }
        .metric-value {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            margin: 0;
        }
        .metric-label {
            color: #a0a5b5;
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 600;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .metric-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Lists styling */
        .panel {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }
        .panel-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Custom tables */
        .tbl-custom {
            margin: 0;
        }
        .tbl-custom th {
            color: #a0a5b5 !important;
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 600;
            background-color: transparent !important;
            border-color: var(--border-color) !important;
            padding: 12px 8px;
        }
        .tbl-custom td {
            color: var(--text-color) !important;
            background-color: transparent !important;
            border-color: var(--border-color) !important;
            vertical-align: middle;
            padding: 12px 8px;
        }
        .tbl-logo {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            object-fit: contain;
            background-color: #000;
            border: 1px solid var(--border-color);
        }
    </style>
</head>
<body>

    <!-- Admin header layout -->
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
                        <a class="nav-link active fw-semibold" href="dashboard.php"><i class="fa-solid fa-chart-pie me-1"></i> Dashboard</a>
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
                    <a href="logout.php" id="logout-btn" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-power-off me-1"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Container Content area -->
    <div class="container mt-4">
        <!-- Overview analytics grid -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="metric-card">
                    <div>
                        <p class="metric-label">Total Channels</p>
                        <h3 class="metric-value"><?= (int)$total_channels ?></h3>
                    </div>
                    <div class="metric-icon-box bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20">
                        <i class="fa-solid fa-tv"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="metric-card">
                    <div>
                        <p class="metric-label">Active Broadcasts</p>
                        <h3 class="metric-value text-success"><?= (int)$active_channels ?></h3>
                    </div>
                    <div class="metric-icon-box bg-success bg-opacity-10 text-success border border-success border-opacity-20">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="metric-card">
                    <div>
                        <p class="metric-label">Offline Broadcasts</p>
                        <h3 class="metric-value text-secondary"><?= (int)$inactive_channels ?></h3>
                    </div>
                    <div class="metric-icon-box bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-20">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <!-- Left panel: Recently added channels -->
            <div class="col-lg-8">
                <div class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title"><i class="fa-solid fa-clock-rotate-left text-danger"></i> Recently Listed Streams</h2>
                        <a href="channels.php" class="btn btn-sm btn-outline-light rounded-pill px-3">View All Channels</a>
                    </div>

                    <?php if (empty($recent_channels)): ?>
                        <div class="text-center py-4 text-secondary small">
                            No channels entered yet. Click "Add Channel" to seed database.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table tbl-custom">
                                <thead>
                                    <tr>
                                        <th>Logo</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_channels as $ch): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= s($ch['logo'] ?: 'https://images.unsplash.com/photo-1598257006458-087169a1f08d?w=120&auto=format&fit=crop&q=80') ?>" class="tbl-logo" alt="" onerror="this.src='https://images.unsplash.com/photo-1598257006458-087169a1f08d?w=120&auto=format&fit=crop&q=80'">
                                            </td>
                                            <td class="fw-semibold text-white"><?= s($ch['name']) ?></td>
                                            <td>
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 rounded">
                                                    <?= s($ch['category']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($ch['status'] === 'active'): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 rounded py-1 px-2">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary bg-opacity-10 text-muted border border-secondary border-opacity-20 rounded py-1 px-2">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group gap-2">
                                                    <a href="edit-channel.php?id=<?= (int)$ch['id'] ?>" class="btn btn-outline-light btn-sm rounded-pill px-3" title="Edit Parameters"><i class="fa-solid fa-pen-to-square"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right panel: Categories details list -->
            <div class="col-lg-4">
                <div class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title"><i class="fa-solid fa-tags text-danger"></i> Distribution Ratio</h2>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table tbl-custom">
                            <thead>
                                <tr>
                                    <th>Category Group</th>
                                    <th class="text-end">Counts</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($categories_stats)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-secondary py-3 small">No category ratios registered</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($categories_stats as $stat): ?>
                                        <tr>
                                            <td class="text-white-50"><i class="fa-solid fa-circle text-danger me-2" style="font-size:7px;"></i><?= s($stat['category']) ?></td>
                                            <td class="text-end fw-bold text-white"><?= (int)$stat['count'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
