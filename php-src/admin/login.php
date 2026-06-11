<?php
/**
 * Frendz-Way Live TV - Admin Login portal
 */
session_start();
require_once '../db.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Password matches, log in session!
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_user'] = $admin['username'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Exception $e) {
            $error = 'An internal authentication error occurred.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Frendz-Way Live TV</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0c0d10;
            --card-bg: #15171e;
            --text-color: #f3f4f6;
            --primary-accent: #e50914; /* Netflix Red */
            --accent-glow: rgba(229, 9, 20, 0.4);
            --border-color: #1f222b;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }

        .brand-title {
            text-align: center;
            font-weight: 800;
            font-size: 1.75rem;
            letter-spacing: -0.5px;
            color: var(--primary-accent);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .form-control {
            background-color: #0f1014 !important;
            border: 1px solid var(--border-color) !important;
            color: #fff !important;
            padding: 0.75rem 1rem !important;
            border-radius: 8px !important;
        }
        .form-control:focus {
            border-color: var(--primary-accent) !important;
            box-shadow: 0 0 10px var(--accent-glow) !important;
        }

        .btn-submit {
            background-color: var(--primary-accent);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            width: 100%;
            transition: all 0.2s ease;
        }
        .btn-submit:hover {
            background-color: #cf0812;
            box-shadow: 0 6px 20px var(--accent-glow);
        }

        .alert-custom {
            background-color: rgba(229, 9, 20, 0.1);
            border: 1px solid rgba(229, 9, 20, 0.2);
            color: #ff4a5a;
            border-radius: 8px;
            font-size: 0.9rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <a href="../index.php" class="text-decoration-none">
            <h1 class="brand-title">
                <i class="fa-solid fa-circle-play"></i> Frendz-Way LIVE TV
            </h1>
        </a>
        <h2 class="h5 fw-bold text-white mb-3 text-center">Administrator Sign In</h2>
        <p class="text-secondary small text-center mb-4">Provide security credentials to manage IPTV streams</p>

        <?php if (!empty($error)): ?>
            <div class="alert-custom d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> <?= s($error) ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label text-secondary small fw-medium">Admin Username</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required autocomplete="off">
                </div>
            </div>
            
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label text-secondary small fw-medium m-0">Admin Password</label>
                </div>
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-lock-open me-2"></i> Authenticate Account
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="../index.php" class="text-secondary small text-decoration-none hover-white">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Public Catalog
            </a>
        </div>
    </div>

</body>
</html>
