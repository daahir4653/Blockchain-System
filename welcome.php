<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');
require_once 'config/database.php';

// Check if user is already authenticated
if (isset($_SESSION['user_id'])) {
    $userRole = $_SESSION['user_role'] ?? 'guest';
    
    if ($userRole === 'admin') {
        header('Location: index.html');
        exit();
    } elseif ($userRole === 'student') {
        header('Location: my_certificates.html');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Verification System - Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .welcome-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        
        .logo {
            font-size: 64px;
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin: 0 0 30px;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 40px;
            font-size: 18px;
            line-height: 1.5;
        }
        
        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }
        
        .option-card {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 30px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 200px;
        }
        
        .option-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }
        
        .option-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .option-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin: 0;
            text-align: center;
        }
        
        .option-description {
            font-size: 16px;
            color: #666;
            text-align: center;
            margin-top: 10px;
            line-height: 1.5;
        }
        
        .feature-list {
            text-align: center;
            margin-top: 20px;
        }
        
        .feature-item {
            display: inline-block;
            background: rgba(102, 126, 234, 0.1);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            margin: 5px;
            font-size: 14px;
        }
        
        .demo-info {
            background: #e3f2fd;
            border: 1px solid #c0392b;
            border-radius: 10px;
            padding: 15px;
            margin-top: 30px;
            font-size: 14px;
            color: #1565c0;
        }
        
        .demo-credentials {
            background: #f1f5f5;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
            margin: 5px 0;
        }
        
        @media (max-width: 768px) {
            .options-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="logo">
            🎓
        </div>
        
        <h1>Certificate Verification System</h1>
        <p class="subtitle">Choose your access method</p>
        
        <div class="options-grid">
            <a href="login.php" class="option-card">
                <div class="option-icon">🏫</div>
                <div class="option-title">University Admin</div>
                <div class="option-description">Manage certificates<br>System administration<br>Full control</div>
                <div class="feature-list">
                    <span class="feature-item">✓ Create certificates</span>
                    <span class="feature-item">✓ View all certificates</span>
                    <span class="feature-item">✓ Blockchain verification</span>
                    <span class="feature-item">✓ Authentication</span>
                </div>
            </a>
            
            <a href="my_certificates.php" class="option-card">
                <div class="option-icon">🎓</div>
                <div class="option-title">Student Portal</div>
                <div class="option-description">View my certificates<br>Search & filter<br>Mobile verification<br>QR code access</div>
                <div class="feature-list">
                    <span class="feature-item">📱 View certificates</span>
                    <span class="feature-item">🔍 Search certificates</span>
                    <span class="feature-item">📲 Verify certificates</span>
                    <span class="feature-item">📱 Mobile scanning</span>
                </div>
            </a>
        </div>
        
        <div class="demo-info">
            <strong>Demo Access:</strong><br>
            <div class="demo-credentials">
                Admin: admin@demo.edu / admin123<br>
                Student: student@demo.edu / student123
            </div>
            <p>Choose your access method above or use demo credentials to explore the system.</p>
        </div>
    </div>

    <script>
        // Clear any existing session and redirect based on user type
        fetch('api/auth.php', {
            method: 'POST',
            body: new URLSearchParams({ 'action': 'logout' })
        }).then(response => response.json()).then(result => {
            if (result.success) {
                // Session cleared, stay on landing page
                console.log('Logged out successfully');
            }
        }).catch(error => {
            console.error('Logout error:', error);
        });
    </script>
</body>
</html>