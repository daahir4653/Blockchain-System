<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../config/database.php';

if (isset($_GET['hash'])) {
    $database = new Database();
    $db = $database->connect();
    
    $query = "SELECT student_name, student_id, degree, graduation_date, data_hash, created_at 
              FROM certificates WHERE data_hash = :hash LIMIT 1";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':hash', $_GET['hash']);
    $stmt->execute();
    
    $cert = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($cert) {
        echo json_encode(['success' => true, 'data' => $cert]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Certificate not found']);
    }
}
?>