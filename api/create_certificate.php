<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/database.php';

// 1. HALKAN KU QOR IP-GAAGA (Ka hel CMD -> ipconfig -> IPv4 Address)
$serverIP = "192.168.100.48"; // Tusaale: 192.168.1.15

function generateCertificateHash($studentName, $studentId, $degree, $graduationDate) {
    $data = $studentName . '|' . $studentId . '|' . $degree . '|' . $graduationDate;
    return hash('sha256', $data);
}

function sendToBlockchain($hash) {
    // Tani waa simulation (mock data)
    return [
        'success' => true,
        'transaction_id' => '0x' . substr(bin2hex(random_bytes(32)), 0, 64),
        'block_number' => rand(15000000, 16000000),
        'timestamp' => time()
    ];
}

function generateQRCode($data, $filename) {
    $qrCodeDir = __DIR__ . '/../qrcodes/';
    if (!file_exists($qrCodeDir)) {
        mkdir($qrCodeDir, 0777, true);
    }
    
    $qrCodeFileName = $filename . '.png';
    $qrCodeFullPath = $qrCodeDir . $qrCodeFileName;
    
    $url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($data);
    $imageData = @file_get_contents($url);
    
    if ($imageData !== false) {
        if (@file_put_contents($qrCodeFullPath, $imageData)) {
            // Waxaan ka saarnay / si uu Dashboard-ka ugu muuqdo
            return 'qrcodes/' . $qrCodeFileName;
        }
    }
    
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requiredFields = ['student_name', 'student_id', 'degree', 'graduation_date'];
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Missing field: $field"]);
            exit;
        }
    }
    
    $database = new Database();
    $db = $database->connect();
    
    if (!$db) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }
    
    $studentName = $_POST['student_name'];
    $studentId = $_POST['student_id'];
    $degree = $_POST['degree'];
    $graduationDate = $_POST['graduation_date'];
    $universityId = 1;
    
    $hash = generateCertificateHash($studentName, $studentId, $degree, $graduationDate);
    $blockchainResponse = sendToBlockchain($hash);
    
    // Halkan waxaan u isticmaalaynaa IP-ga si taleefanku u furo
    $qrCodeData = "http://$serverIP/Blockchain/verify.html?hash=" . urlencode($hash) . "&student_id=" . urlencode($studentId);
    
    $qrCodePath = generateQRCode($qrCodeData, $studentId . '_' . time());
    
    if (!$qrCodePath) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to generate QR code']);
        exit;
    }
    
    try {
        $query = "INSERT INTO certificates (university_id, student_name, student_id, degree, graduation_date, data_hash, blockchain_transaction_id, qr_code_path) 
                  VALUES (:university_id, :student_name, :student_id, :degree, :graduation_date, :data_hash, :blockchain_transaction_id, :qr_code_path)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':university_id', $universityId);
        $stmt->bindParam(':student_name', $studentName);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':degree', $degree);
        $stmt->bindParam(':graduation_date', $graduationDate);
        $stmt->bindParam(':data_hash', $hash);
        $stmt->bindParam(':blockchain_transaction_id', $blockchainResponse['transaction_id']);
        $stmt->bindParam(':qr_code_path', $qrCodePath);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Certificate created successfully',
                'certificate_id' => $db->lastInsertId(),
                'hash' => $hash,
                'transaction_id' => $blockchainResponse['transaction_id'],
                'qr_code_path' => $qrCodePath
            ]);
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>