<?php
$qrCodePath = '../qrcodes/002_1769784343.png';
$webPath = str_replace('../', '/', $qrCodePath);
echo "Local path: $qrCodePath\n";
echo "Web path: $webPath\n";
echo "Full URL: http://localhost/Blockchain$webPath\n";
?>