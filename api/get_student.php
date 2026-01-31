<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/database.php';


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $database = new Database();
    $db = $database->connect();
    
    $studentId = isset($_GET['id']) ? $_GET['id'] : '';
    
    if (empty($studentId)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Student ID parameter is required'
        ]);
        exit;
    }
    
    try {
        $query = "SELECT c.*, u.name as university_name FROM certificates c 
                  JOIN universities u ON c.university_id = u.id 
                  WHERE c.student_id = :student_id 
                  ORDER BY c.created_at DESC";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->execute();
        
        $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($certificates)) {
            $formattedCertificates = array_map(function($cert) {
                return [
                    'id' => $cert['id'],
                    'student_name' => $cert['student_name'],
                    'student_id' => $cert['student_id'],
                    'degree' => $cert['degree'],
                    'graduation_date' => $cert['graduation_date'],
                    'university_name' => $cert['university_name'],
                    'data_hash' => $cert['data_hash'],
                    'blockchain_transaction_id' => $cert['blockchain_transaction_id'],
                    'created_at' => $cert['created_at']
                ];
            }, $certificates);
            
            echo json_encode([
                'success' => true,
                'student' => [
                    'id' => $studentId,
                    'name' => $certificates[0]['student_name'],
                    'total_certificates' => count($certificates)
                ],
                'certificates' => $formattedCertificates
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'message' => 'No certificates found for this student ID',
                'certificates' => []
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