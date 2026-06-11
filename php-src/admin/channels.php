<?php
/**
 * Frendz-Way Live TV - Manage Channels List (Disable, Delete, Search)
 */
session_start();
require_once '../db.php';

// Route protection
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$err = '';

// Handle actions (Delete & Toggle activation status)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $ch_id = (int)$_GET['id'];

    if ($ch_id > 0) {
        try {
            if ($action === 'delete') {
                $stmt = $pdo->prepare("DELETE FROM channels WHERE id = ?");
                $stmt->execute([$ch_id]);
                $message = 'Channel has been securely removed from the system.';
            } elseif ($action === 'toggle') {
                // Fetch current status
                $stmt = $pdo->prepare("SELECT status FROM channels WHERE id = ?");
                $stmt->execute([$ch_id]);
                $current = $stmt->fetchColumn();

                if ($current) {
                    $new_status = ($current === 'active') ? 'inactive' : 'active';
                    $stmt_up = $pdo->prepare("UPDATE channels SET status = ? WHERE id = ?");
                    $stmt_up->execute([$new_status, $ch_id]);
                    $message = "Channel status has been toggled to {$new_status} successfully.";
                }
            }
        } catch (Exception $e) {
            $err = 'Database alteration error occurred.';
        }
    }
}

// Fetch channels filtered by Search query
$search_q = isset($_GET['q']) ? trim($_GET['q']) : '';

try {
    if (!empty($search_q)) {
        $stmt_ch = $pdo->prepare("SELECT * FROM channels WHERE name LIKE ? OR category LIKE ? ORDER BY name ASC");
        $stmt_ch->execute(["%$search_q%", "%$search_q%"]);
    } else {
        $stmt_ch = $pdo->query("SELECT * FROM channels ORDER BY name ASC");
    }
    $channels = $stmt_ch->fetchAll();
} catch (Exception $e) {
    $channels = [];
    $err = 'Could not fetch catalog lists.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Channels - Frendz-Way Live TV</title>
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
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }
        .panel-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
            color: #fff;
        }

        /* Custom search bar inside panel */
        .admin-search-bar {
            background-color: #0f1014 !important;
            border: 1px solid var(--border-color) !important;
            color: #fff !important;
            border-radius: 8px !important;
        }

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
            width: 44px;
            height: 44px;
            border-radius: 6px;
            object-fit: contain;
            background-color: #000;
            border: 1px solid var(--border-color);
        }

        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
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
                        <a class="nav-link active fw-semibold" href="channels.php"><i class="fa-solid fa-tv me-1"></i> Manage Channels</a>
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

    <div class="container mt-4">
        <!-- Message and error alerts -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= s($message) ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($err)): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 bg-danger bg-opacity-10 text-danger rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= s($err) ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Management Panel -->
        <div class="panel">
            <div class="panel-header flex-column flex-md-row gap-3">
                <h2 class="panel-title fs-5 m-0 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-tv text-danger animate-pulse"></i> Registered Streaming Channels Linker (<?= count($channels) ?> entries)
                </h2>
                
                <div class="d-flex align-items-center gap-2 w-100 w-md-auto mt-2 mt-md-0">
                    <form action="channels.php" method="GET" class="d-flex gap-2">
                        <input type="text" class="form-control form-control-sm admin-search-bar px-3" name="q" placeholder="Filter channels..." value="<?= s($search_q) ?>">
                        <button class="btn btn-sm btn-danger px-3 rounded" type="submit"><i class="fa-solid fa-filter"></i></button>
                    </form>
                    <a href="add-channel.php" class="btn btn-sm btn-danger rounded flex-shrink-0"><i class="fa-solid fa-plus me-1"></i> New Channel</a>
                </div>
            </div>

            <!-- Channels Listing Grid and table format -->
            <?php if (empty($channels)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
                    <h3 class="h5 text-white">No Stream Entries Formulated</h3>
                    <p class="text-secondary small">Matches couldn't be loaded or list is completely empty.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table tbl-custom">
                        <thead>
                            <tr>
                                <th>Logo</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Direct Stream Link</th>
                                <th>Status</th>
                                <th class="text-end">Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($channels as $ch): ?>
                                <tr>
                                    <td>
                                        <img src="<?= s($ch['logo'] ?: 'https://images.unsplash.com/photo-1598257006458-087169a1f08d?w=120&auto=format&fit=crop&q=80') ?>" class="tbl-logo" alt="" onerror="this.src='https://images.unsplash.com/photo-1598257006458-087169a1f08d?w=120&auto=format&fit=crop&q=80'">
                                    </td>
                                    <td class="fw-bold text-white"><?= s($ch['name']) ?></td>
                                    <td>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 rounded">
                                            <?= s($ch['category']) ?>
                                        </span>
                                    </td>
                                    <td style="max-width: 250px;" class="small text-secondary text-truncate" title="<?= s($ch['stream_url']) ?>">
                                        <?= s($ch['stream_url']) ?>
                                    </td>
                                    <td>
                                        <?php if ($ch['status'] === 'active'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 rounded">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-muted border border-secondary border-opacity-20 rounded">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end align-items-center gap-2">
                                            <!-- Toggle Toggle -->
                                            <a href="channels.php?action=toggle&id=<?= (int)$ch['id'] ?>" class="btn btn-sm btn-outline-warning rounded" title="Toggle Active Status">
                                                <i class="fa-solid <?= $ch['status'] === 'active' ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                                            </a>
                                            <!-- Edit Settings -->
                                            <a href="edit-channel.php?id=<?= (int)$ch['id'] ?>" class="btn btn-sm btn-outline-light rounded" title="Edit Parameters">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <!-- Safe Delete -->
                                            <a href="channels.php?action=delete&id=<?= (int)$ch['id'] ?>" class="btn btn-sm btn-outline-danger rounded" onclick="return confirm('Secure Warning: Are you sure you want to permanently remove this IPTV channel? This is irreversible.')" title="Permanently Delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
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

    <!-- Bootstrap details JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
