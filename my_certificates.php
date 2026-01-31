<?php
// Blockchain Certificate System - Student Portal
// Hubi in IP-gaagu uu yahay midka saxda ah
$serverIP = "192.168.100.48"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Certificates</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-5 font-sans">

    <div class="max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded-2xl shadow-lg mb-8 text-center">
            <h1 class="text-2xl font-bold mb-4 text-emerald-600">🎓 Student Portal</h1>
            <p class="text-gray-500 mb-4 text-sm">Geli ID-gaaga si aad u aragto shahaadooyinkaaga</p>
            <div class="flex flex-col md:flex-row gap-3">
                <input type="text" id="studentIdInput" placeholder="Student ID (001, 002...)" 
                       class="flex-grow p-4 border-2 border-gray-100 rounded-xl outline-none focus:border-emerald-500">
                <button onclick="fetchCertificates()" class="bg-emerald-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-emerald-700 transition">
                    RAADI
                </button>
            </div>
        </div>

        <div id="displayArea" class="grid grid-cols-1 md:grid-cols-2 gap-6">
             </div>
    </div>

    <script>
        // HALKAN WAA MEESHA SIRTU KU JIRTO:
        const currentIP = "192.168.100.48";

        async function fetchCertificates() {
            const idInput = document.getElementById('studentIdInput').value.trim();
            const displayArea = document.getElementById('displayArea');

            if(!idInput) return alert("Fadlan geli ID-ga");

            displayArea.innerHTML = "<p class='col-span-full text-center'>Raadinaya...</p>";

            try {
                // Isticmaalka IP-ga si loo helo xogta API-ga
                const response = await fetch(`http://${currentIP}/Blockchain/api/get_student.php?id=${idInput}`);
                const data = await response.json();

                if (data.success && data.certificates.length > 0) {
                    displayArea.innerHTML = data.certificates.map(cert => {
                        
                        // HALKAN WAA SIDII UU TALEEFANKU U AQRIYI LAHAA:
                        // Waxaan dhisaynaa URL-ka verification-ka ee dhabta ah
                        const verifyURL = `http://${currentIP}/Blockchain/verify.html?hash=${cert.data_hash}&student_id=${cert.student_id}`;
                        
                        // Waxaan ka codsanaynaa API dibadda ah inuu inoo sameeyo QR Code LIVE ah
                        const qrCodeImage = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(verifyURL)}`;

                        return `
                        <div class="bg-white p-6 rounded-2xl shadow-md border-t-8 border-emerald-500 hover:shadow-xl transition">
                            <div class="flex justify-between items-start mb-4">
                                <span class="text-xs font-bold text-gray-400">ID: ${cert.student_id}</span>
                                <span class="bg-blue-100 text-blue-700 text-[10px] px-2 py-1 rounded font-bold uppercase italic">Verified</span>
                            </div>
                            <h2 class="font-black text-xl text-gray-800 mb-2 leading-tight">${cert.degree}</h2>
                            <p class="text-sm text-gray-500 mb-4 italic leading-tight">${cert.university_name}</p>
                            
                            <div class="bg-gray-50 p-4 rounded-2xl text-center border-2 border-dashed border-gray-100">
                                <img src="${qrCodeImage}" class="mx-auto w-40 h-40 mb-3 rounded-lg shadow-sm border-2 border-white">
                                
                                <p class="text-[9px] text-gray-400 font-mono break-all mb-4">${cert.data_hash}</p>
                                
                                <button onclick="window.open('${verifyURL}', '_blank')" 
                                        class="w-full bg-emerald-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-emerald-700 transition shadow-md">
                                    <i class="fas fa-shield-alt mr-2"></i> VERIFY ON BLOCKCHAIN
                                </button>
                            </div>
                        </div>`;
                    }).join('');
                } else {
                    displayArea.innerHTML = `<div class="col-span-full text-center p-10 bg-white rounded-2xl shadow">Lama helin wax shahaado ah oo leh ID: ${idInput}</div>`;
                }
            } catch (err) {
                console.error(err);
                displayArea.innerHTML = `<div class="col-span-full text-center p-10 bg-red-50 text-red-500 rounded-2xl">Cillad xiriir! Hubi in talefanka iyo kombuyuutarku ku wada jiraan hal Wi-Fi.</div>`;
            }
        }
    </script>
</body>
</html>