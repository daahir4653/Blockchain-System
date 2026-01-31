<?php
// Test QR code generation
$hash = "bf3d5dce9b68eb7a6209ad65c998850e982dcfa04a1a2155dbae2054a0141634";
$studentId = "001";
$qrCodeData = 'http://localhost/Blockchain/verify.html?hash=' . urlencode($hash) . '&student_id=' . urlencode($studentId);

echo "QR Code Data: " . $qrCodeData . "\n";

// Generate QR code
$url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrCodeData);
echo "QR Code URL: " . $url . "\n";
?>