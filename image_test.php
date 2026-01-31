<!DOCTYPE html>
<html>
<head>
    <title>Image Test</title>
</head>
<body>
    <h2>Image Loading Test</h2>
    
    <h3>Test 1: Direct Path</h3>
    <img src="/qrcodes/default.png" alt="Default QR" style="border: 2px solid red;">
    
    <h3>Test 2: Full URL</h3>
    <img src="http://localhost/Blockchain/qrcodes/default.png" alt="Default QR Full" style="border: 2px solid blue;">
    
    <h3>Test 3: Relative Path</h3>
    <img src="qrcodes/default.png" alt="Default QR Relative" style="border: 2px solid green;">
    
    <h3>Test 4: API Generated QR</h3>
    <img src="/qrcodes/ID1769787128081_1769787128.png" alt="Generated QR" style="border: 2px solid orange;">
    
    <h3>File List</h3>
    <?php
    $files = glob('qrcodes/*.png');
    foreach ($files as $file) {
        echo '<p>' . basename($file) . '</p>';
        echo '<img src="/' . $file . '" alt="' . basename($file) . '" style="width: 100px; border: 1px solid black;"><br>';
    }
    ?>
    
</body>
</html>