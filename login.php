<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');

// Check if already authenticated
if (isset($_SESSION['user_id'])) {
    $userRole = $_SESSION['user_role'] ?? 'guest';
    
    if ($userRole === 'admin') {
        header('Location: index.php');
        exit();
    } elseif ($userRole === 'student') {
        header('Location: my_certificates.php');
        exit();
    }
}

// Handle login form submission
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Demo authentication
    if ($email === 'admin@demo.edu' && $password === 'admin123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = 'Demo University Admin';
        $_SESSION['user_role'] = 'admin';
        $_SESSION['university_name'] = 'Demo University';
        $success = true;
        
        header('Location: index.php');
        exit();
    } elseif ($email === 'student@demo.edu' && $password === 'student123') {
        $_SESSION['user_id'] = 2;
        $_SESSION['user_name'] = 'Demo Student';
        $_SESSION['user_role'] = 'student';
        $_SESSION['university_name'] = 'Demo University';
        $success = true;
        
        header('Location: my_certificates.php');
        exit();
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Certificate Verification System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
            margin: 20px;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
            font-size: 48px;
            color: #667eea;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.1);
        }
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .login-btn:hover {
            transform: translateY(-2px);
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
        }
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }
        .demo-credentials {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <a href="welcome.php" class="back-link">
        ← Back to Welcome
    </a>
    
    <div class="login-container">
        <div class="logo">
            🎓
        </div>
        
        <h1>University Login</h1>
        
        <?php if ($success): ?>
            <div class="success">
                <strong>Login Successful!</strong><br>
                Redirecting to your dashboard...
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$success): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="login-btn">
                    Login to Dashboard
                </button>
            </form>
            
            <div class="demo-credentials">
                <strong>Demo Credentials:</strong><br>
                Admin: admin@demo.edu / admin123<br>
                Student: student@demo.edu / student123
            </div>
        <?php endif; ?>
    </div>
</body>
</html>