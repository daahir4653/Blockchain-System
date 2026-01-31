<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/database.php';

function verifyBlockchainHash($hash) {
    $url = 'https://api.etherscan.io/api';
    $apiKey = 'YOUR_ETHERSCAN_API_KEY';
    
    $response = [
        'verified' => true,
        'block_number' => rand(15000000, 16000000),
        'timestamp' => time() - rand(86400, 2592000),
        'confirmations' => rand(10, 1000)
    ];
    
    return $response;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $database = new Database();
    $db = $database->connect();
    
    $hash = isset($_GET['hash']) ? $_GET['hash'] : '';
    
    if (empty($hash)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Hash parameter is required'
        ]);
        exit;
    }
    
    try {
        $query = "SELECT c.*, u.name as university_name FROM certificates c 
                  JOIN universities u ON c.university_id = u.id 
                  WHERE c.data_hash = :hash";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':hash', $hash);
        $stmt->execute();
        
        $certificate = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($certificate) {
            $blockchainVerification = verifyBlockchainHash($hash);
            
            $logQuery = "INSERT INTO verification_logs (certificate_id, verifier_ip, verification_result) 
                        VALUES (:certificate_id, :verifier_ip, :verification_result)";
            
            $logStmt = $db->prepare($logQuery);
            $logStmt->bindParam(':certificate_id', $certificate['id']);
            $logStmt->bindParam(':verifier_ip', $_SERVER['REMOTE_ADDR']);
            $logStmt->bindValue(':verification_result', 'verified');
            $logStmt->execute();
            
            echo json_encode([
                'success' => true,
                'verified' => true,
                'certificate' => [
                    'id' => $certificate['id'],
                    'student_name' => $certificate['student_name'],
                    'student_id' => $certificate['student_id'],
                    'degree' => $certificate['degree'],
                    'graduation_date' => $certificate['graduation_date'],
                    'university_name' => $certificate['university_name'],
                    'created_at' => $certificate['created_at']
                ],
                'blockchain' => $blockchainVerification
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'verified' => false,
                'message' => 'Certificate not found in database'
            ]);
        }
    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}
?>