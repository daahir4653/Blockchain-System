<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->connect();

    $id = $_POST['cert_id'];
    $name = $_POST['student_name'];
    $sid = $_POST['student_id'];
    $degree = $_POST['degree'];
    $date = $_POST['graduation_date'];

    try {
        $query = "UPDATE certificates 
                  SET student_name = :name, 
                      student_id = :sid, 
                      degree = :degree, 
                      graduation_date = :date 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':name' => $name,
            ':sid' => $sid,
            ':degree' => $degree,
            ':date' => $date,
            ':id' => $id
        ]);

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>