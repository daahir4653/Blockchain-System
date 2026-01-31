<?php
session_start();
// Haddii aad rabto inaad xaqiijiso inuu admin yahay, halkan ka furi koodka hoose:
/*
if (!isset($_SESSION['user_id'])) {
    header("Location: /Blockchain/router.php");
    exit();
}
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Verification System - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .qr-thumb:hover { transform: scale(1.5); transition: 0.3s; z-index: 10; }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-900 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-certificate text-2xl text-yellow-400"></i>
                    <h1 class="text-xl font-bold italic">Blockchain Certificate Admin</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="user-info text-sm text-blue-100 font-medium">
                        <i class="fas fa-user-circle mr-1"></i>
                        <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin User'; ?>
                    </span>
                    <button onclick="logout()" class="bg-red-500 hover:bg-red-600 px-4 py-1.5 rounded-lg text-sm transition font-bold shadow-md">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto">
            
            <div class="bg-white rounded-xl shadow-lg p-8 mb-10 border-t-4 border-blue-900">
                <h2 id="formTitle" class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-plus-circle mr-3 text-blue-900"></i>Create New Certificate
                </h2>
                
                <form id="certificateForm" class="space-y-6">
                    <input type="hidden" id="cert_id" name="cert_id"> <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Student Full Name</label>
                            <input type="text" id="student_name" name="student_name" required 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Student ID / Roll No</label>
                            <input type="text" id="student_id" name="student_id" required 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Degree Program</label>
                            <select id="degree" name="degree" required 
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition bg-white cursor-pointer">
                                <option value="">-- Choose Degree --</option>
                                <option value="BSc Information Technology">BSc Information Technology</option>
                                <option value="BSc Computer Science">BSc Computer Science</option>
                                <option value="BBA Business Administration">BBA Business Administration</option>
                                <option value="BSc Nursing">BSc Nursing</option>
                                <option value="Bachelor of Medicine">Bachelor of Medicine</option>
                                <option value="BA Sharia & Law">BA Sharia & Law</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Graduation Date</label>
                            <input type="date" id="graduation_date" name="graduation_date" required 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="cancelEdit()" id="cancelBtn" 
                                class="hidden bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-bold transition">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" 
                                class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-bold shadow-lg transition flex items-center">
                            <i class="fas fa-save mr-2"></i> <span id="btnText">Generate Certificate</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-800 italic">Recently Issued Certificates</h3>
                    <button onclick="loadRecentCertificates()" class="text-blue-900 hover:rotate-180 transition-all duration-500">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-center">
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Student Details</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Degree</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">QR Code</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="certificatesTableBody" class="bg-white divide-y divide-gray-100">
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400 flex flex-col items-center">
                                    <i class="fas fa-spinner animate-spin text-2xl mb-2"></i>
                                    Loading database...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        let allCerts = [];

        // 1. Soo rarista xogta
        async function loadRecentCertificates() {
            try {
                const response = await fetch('api/get_certificates.php');
                allCerts = await response.json();
                const tbody = document.getElementById('certificatesTableBody');
                
                if (!allCerts || allCerts.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">No certificates found in the blockchain.</td></tr>';
                    return;
                }
                
                tbody.innerHTML = allCerts.map(cert => `
                    <tr class="hover:bg-blue-50/30 transition text-center">
                        <td class="px-6 py-4 text-left">
                            <div class="text-sm font-bold text-gray-900">${cert.student_name}</div>
                            <div class="text-[10px] font-mono text-blue-600">${cert.student_id}</div>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 font-medium">${cert.degree}</td>
                        <td class="px-6 py-4">
                            <img src="${cert.qr_code_path}" class="qr-thumb w-10 h-10 mx-auto border rounded shadow-sm bg-white cursor-pointer" 
                                 onclick="window.open('${cert.qr_code_path}', '_blank')">
                        </td>
                        <td class="px-6 py-4 text-sm font-bold">
                            <div class="flex justify-center space-x-3">
                                <button onclick="editCert(${cert.id})" class="text-blue-500 hover:text-blue-700 transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteCert(${cert.id})" class="text-red-400 hover:text-red-600 transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>`).join('');
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // 2. Edit Function
        function editCert(id) {
            const cert = allCerts.find(c => c.id == id);
            if (cert) {
                document.getElementById('cert_id').value = cert.id;
                document.getElementById('student_name').value = cert.student_name;
                document.getElementById('student_id').value = cert.student_id;
                document.getElementById('degree').value = cert.degree;
                document.getElementById('graduation_date').value = cert.graduation_date;
                
                document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit mr-3 text-orange-500"></i>Update Student Record';
                document.getElementById('btnText').innerText = 'Update Changes';
                document.getElementById('cancelBtn').classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function cancelEdit() {
            document.getElementById('certificateForm').reset();
            document.getElementById('cert_id').value = '';
            document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus-circle mr-3 text-blue-900"></i>Create New Certificate';
            document.getElementById('btnText').innerText = 'Generate Certificate';
            document.getElementById('cancelBtn').classList.add('hidden');
        }

        // 3. Delete Function
        async function deleteCert(id) {
            if (!confirm('Ma hubtaa inaad tirtirto xogtan?')) return;
            try {
                const response = await fetch('api/delete_certificate.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${id}`
                });
                const result = await response.json();
                if (result.success) { loadRecentCertificates(); } 
                else { alert('Khalad: ' + result.message); }
            } catch (error) { alert('Server connection failed'); }
        }

        // 4. Submit Form (Create/Update)
        document.getElementById('certificateForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const isEdit = document.getElementById('cert_id').value !== '';
            const apiUrl = isEdit ? 'api/update_certificate.php' : 'api/create_certificate.php';
            
            try {
                const response = await fetch(apiUrl, { method: 'POST', body: formData });
                const result = await response.json();
                if (result.success) {
                    cancelEdit();
                    loadRecentCertificates();
                    alert(isEdit ? 'Xogta waa la cusboonaysiiyay!' : 'Shahaadada waa la soo saaray!');
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) { alert('Error processing request'); }
        });

        // 5. Logout Function
        async function logout() {
            if (!confirm('Ma hubtaa inaad rabto inaad ka baxdo?')) return;
            try {
                const response = await fetch('api/auth.php', { 
                    method: 'POST', 
                    body: new URLSearchParams({'action': 'logout'}) 
                });
                const result = await response.json();
                if (result.success) {
                    window.location.href = '/Blockchain/router.php'; 
                }
            } catch (error) {
                window.location.href = '/Blockchain/router.php';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadRecentCertificates();
        });
    </script>
</body>
</html>