<?php
require_once 'config/config.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';

if ($_POST) {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();
        
        $user = new User($db);
        
        if ($user->login($username, $password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['nama_lengkap'] = $user->nama_lengkap;
            $_SESSION['user_role'] = $user->role;
            $_SESSION['email'] = $user->email;
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error_message = 'Username atau password salah!';
        }
    } else {
        $error_message = 'Username dan password harus diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js"></script>
    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: radial-gradient(circle at top, rgba(198, 166, 75, 0.14), transparent 55%), var(--bg-body);
            position: relative;
        }
        .login-top-action {
            position: absolute;
            top: 20px;
            right: 24px;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
        }
        .login-box {
            padding: 40px 36px;
            border-radius: 16px;
        }
        .login-brand {
            width: 52px;
            height: 52px;
            margin: 0 auto 16px;
            border-radius: 14px;
            background: linear-gradient(135deg, #C6A64B, #8E6F21);
            color: #0B0B0B;
            font-weight: 800;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 0.5px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .login-header h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--text-primary);
        }
        .login-header p {
            font-size: 13.5px;
            color: var(--text-secondary);
        }
        .login-form .form-group {
            margin-bottom: 18px;
        }
        .login-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
        }
        .login-form input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-surface-elevated);
            color: var(--text-primary);
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .login-form input:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px var(--accent-gold-soft);
        }
        .btn-full {
            width: 100%;
            padding: 13px;
            border-radius: 10px;
            font-size: 14.5px;
            margin-top: 6px;
        }
        .login-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--border-color);
            text-align: center;
            font-size: 13px;
        }
        .login-footer a {
            color: var(--accent-gold);
            text-decoration: none;
            font-weight: 500;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-top-action">
        <button type="button" class="theme-toggle-btn" data-theme-toggle onclick="toggleScentoryTheme()">
            ☀️ <span>Light Mode</span>
        </button>
    </div>

    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <div class="login-brand">SE</div>
                <h1><?php echo APP_NAME; ?></h1>
                <p>Silakan masuk untuk mengakses panel operasional</p>
            </div>

            <?php if ($error_message): ?>
                <div class="alert alert-error" style="margin-bottom: 18px; border-radius: 10px;">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Masuk ke Sistem</button>
            </form>

            <div class="login-footer">
                <a href="index.php">← Kembali ke Halaman Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>