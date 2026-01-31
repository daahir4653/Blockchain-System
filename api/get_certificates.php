<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $database = new Database();
    $db = $database->connect();
    
    try {
        // WAXAAN KU DARNAY: c.data_hash iyo c.qr_code_path si Table-ka loogu arko QR-ka
        $query = "SELECT c.id, c.student_name, c.student_id, c.degree, c.graduation_date, 
                         c.created_at, c.data_hash, c.qr_code_path, u.name as university_name 
                  FROM certificates c 
                  JOIN universities u ON c.university_id = u.id 
                  ORDER BY c.created_at DESC 
                  LIMIT 10";
        
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Waxaan u soo saaraynaa xogta sidii caadiga ahayd
        echo json_encode($certificates);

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