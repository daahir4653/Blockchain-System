<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

// 1. Hel Student ID-ga laga soo diray URL-ka
$student_id = $_GET['student_id'] ?? '';

if (empty($student_id)) {
    echo json_encode(['success' => false, 'message' => 'Student ID is missing']);
    exit;
}

try {
    $database = new Database();
    $db = $database->connect();

    // 2. Ka raadi database-ka ardayga leh ID-gan
    $query = "SELECT student_name, student_id, degree, data_hash FROM certificates WHERE student_id = :id LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $student_id);
    $stmt->execute();

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        // Haddii la helay, soo celi xogta
        echo json_encode([
            'success' => true,
            'data' => $student
        ]);
    } else {
        // Haddii ID-gaas uusan ku jirin database-ka
        echo json_encode([
            'success' => false, 
            'message' => 'Student not found in database'
        ]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}