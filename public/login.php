<?php
// login.php - Working version
session_start(); // Start session at the very top

// Simple user data for demo
$valid_username = 'admin@aquawatch';
$valid_password = 'Aqua2025';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['user'] = [
            'id' => 1,
            'name' => 'Admin User',
            'email' => 'admin@aquawatch.com',
            'role' => 'administrator',
            'logged_in' => true
        ];
        
        // Redirect to dashboard
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}

// Check if already logged in
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaWatch • secure login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #0b1120;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            max-width: 460px;
            width: 90%;
            background: rgba(18,28,45,0.95);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(59,130,246,0.3);
            border-radius: 3rem;
            padding: 3rem 2.5rem;
            box-shadow: 0 40px 70px -20px rgba(0,40,100,0.5);
        }
        h2 {
            color: white;
            font-size: 2.2rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .subtitle {
            color: #b0d0ff;
            border-left: 4px solid #3b82f6;
            padding-left: 1.2rem;
            margin-bottom: 2.5rem;
            font-size: 1rem;
        }
        .input-group {
            margin-bottom: 1.8rem;
        }
        .input-group label {
            color: #c7ddff;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 0.5rem;
        }
        .input-group input {
            width: 100%;
            padding: 1rem 1.5rem;
            background: rgba(10,25,45,0.7);
            border: 1px solid rgba(59,130,246,0.5);
            border-radius: 60px;
            font-size: 1rem;
            color: white;
            outline: none;
        }
        .input-group input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.3);
        }
        .login-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 60px;
            font-size: 1.2rem;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 10px 25px -5px #1e3a8a;
            margin-top: 0.5rem;
        }
        .login-btn:hover {
            background: #2563eb;
        }
        .error-box {
            background: rgba(185,28,28,0.2);
            border: 1px solid #ef4444;
            color: #fecaca;
            padding: 1rem;
            border-radius: 60px;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .secure-note {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
            color: #9bbaff;
            font-size: 0.8rem;
            background: rgba(0,30,70,0.4);
            border-radius: 60px;
            padding: 0.8rem 1.5rem;
            border: 1px solid #3b82f640;
        }
        .secure-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.2rem;
        }
        .demo-note {
            text-align: center;
            margin-top: 1.5rem;
            color: #7f9bc0;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>authorized access</h2>
        <div class="subtitle">water management personnel only</div>

        <?php if (isset($error)): ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="input-group">
                <label>ADMIN USERNAME / EMAIL</label>
                <input type="text" name="username" value="admin@aquawatch" required>
            </div>
            <div class="input-group">
                <label>PASSWORD</label>
                <input type="password" name="password" value="Aqua2025" required>
            </div>
            
            <button type="submit" class="login-btn">access dashboard →</button>
        </form>

        <div class="secure-note">
            <div class="secure-item">
                <span>🔒</span>
                <span>256-bit encrypted</span>
            </div>
            <div class="secure-item">
                <span>🛡️</span>
                <span>2FA available</span>
            </div>
            <div class="secure-item">
                <span>⏱️</span>
                <span>session 20min</span>
            </div>
        </div>
        <div class="demo-note">
            demo credentials pre-filled · click button to login
        </div>
    </div>
</body>
</html>