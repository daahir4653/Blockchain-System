<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Demo: check against hardcoded credentials
            if ($email === 'admin@demo.edu' && $password === 'admin123') {
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = 'Demo University Admin';
                $_SESSION['university_name'] = 'Demo University';
                
                echo json_encode([
                    'success' => true,
                    'user' => [
                        'id' => 1,
                        'name' => 'Demo University Admin',
                        'university' => 'Demo University'
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid email or password'
                ]);
            }
            break;
            
        case 'logout':
            session_destroy();
            echo json_encode([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);
            break;
            
        case 'check':
            echo json_encode([
                'success' => isset($_SESSION['user_id']),
                'user' => isset($_SESSION['user_id']) ? [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'university' => $_SESSION['university_name']
                ] : null
            ]);
            break;
            
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
            break;
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}
?>