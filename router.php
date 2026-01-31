<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. MAAMULKA GET REQUESTS (Navigation)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // Haddii uu qofku rabo inuu baxo
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: router.php');
        exit();
    }

    // Haddii uu login yahay Admin, u gudbi Dashboard-ka
    if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'admin') {
        // Halkan waxaad ku qori kartaa index.html ama dashboard.php
        include 'index.php'; 
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blockchain Certificate Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        .portal-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .portal-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="max-w-5xl w-full">
        <div class="text-center mb-16">
            <div class="inline-block p-4 bg-white rounded-2xl shadow-sm mb-4">
                <i class="fas fa-shield-alt text-5xl text-emerald-600"></i>
            </div>
            <h1 class="text-5xl font-black text-gray-900 mb-3 tracking-tight">Blockchain System</h1>
            <p class="text-gray-500 text-lg font-medium italic">Secure • Immutable • Verified Records</p>
        </div>

        <div class="grid md:grid-cols-2 gap-10">
            
            <div class="portal-card bg-white p-12 rounded-[2.5rem] shadow-xl border-b-8 border-blue-600">
                <div class="w-24 h-24 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-4xl rotate-3">
                    <i class="fas fa-university"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">University</h2>
                <p class="text-gray-500 mb-10 leading-relaxed">Maamul shahaadooyinka, diiwaangeli ardayda cusub, kuna xaqiiji xogta Blockchain-ka.</p>
                <a href="login.php" class="block w-full bg-blue-600 text-white font-bold py-4 rounded-2xl hover:bg-blue-700 transition-all text-lg shadow-lg shadow-blue-200">
                    Admin Login
                </a>
            </div>

            <div class="portal-card bg-white p-12 rounded-[2.5rem] shadow-xl border-b-8 border-emerald-500">
                <div class="w-24 h-24 bg-emerald-50 text-emerald-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-4xl -rotate-3">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Ardayda</h2>
                <p class="text-gray-500 mb-10 leading-relaxed">Ka raadi shahaadadaada, soo degso adoo isticmaalaya ID-gaaga, ama la wadaag loo shaqeeyaha.</p>
                <a href="my_certificates.php" class="block w-full bg-emerald-500 text-white font-bold py-4 rounded-2xl hover:bg-emerald-600 transition-all text-lg shadow-lg shadow-emerald-200">
                    Eeg Shahaadada
                </a>
            </div>

        </div>

        <div class="mt-16 text-center">
            <div class="inline-flex items-center gap-2 bg-white/50 backdrop-blur px-4 py-2 rounded-full border border-gray-200 text-xs font-mono text-gray-500">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                Server Active at: <b>192.168.100.48</b>
            </div>
            <p class="mt-6 text-gray-400 text-sm">
                &copy; 2026 Smart Blockchain Verification. Built for Security.
            </p>
        </div>
    </div>

</body>
</html>
<?php
    exit();
} // End of GET Section


// 3. MAAMULKA POST REQUESTS (Admin Login Processing)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Login-ka tusaalaha ah
        if ($email === 'admin@demo.edu' && $password === 'admin123') {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Admin User';
            $_SESSION['user_role'] = 'admin';
            echo json_encode(['success' => true, 'redirect' => 'router.php']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Email-ka ama Password-ka waa khalad!']);
        }
    }
    exit();
}
?>