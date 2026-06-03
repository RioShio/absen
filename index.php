<?php
// Koneksi Database
$pdo = new PDO("mysql:host=localhost;dbname=absensi_db", "root", "");

// Handle Submit Absensi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['absen'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];
    
    $stmt = $pdo->prepare("INSERT INTO presensi (nama, latitude, longitude) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $lat, $lng]);
    header("Location: index.php?success=1");
    exit;
}

// Ambil Rekap
$rekap = $pdo->query("SELECT * FROM presensi ORDER BY waktu_absen DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiHadir - Modul Presensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body class="bg-gray-50 p-8 text-gray-800">

    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h2 class="text-2xl font-bold mb-6 text-blue-600">Scan QR SiHadir</h2>
            
            <div class="flex justify-center mb-6">
                <div id="qrcode" class="p-4 border-4 border-blue-100 rounded-xl"></div>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 font-bold text-center">Absensi Berhasil Direkam!</div>
            <?php endif; ?>

            <form method="POST" id="absenForm" class="space-y-4">
                <input type="text" name="nama" placeholder="Masukkan Nama Anda" required class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
                
                <input type="hidden" name="latitude" id="lat" required>
                <input type="hidden" name="longitude" id="lng" required>
                
                <button type="button" onclick="getLocation()" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                    📍 Dapatkan Lokasi & Absen
                </button>
                <button type="submit" name="absen" id="submitBtn" class="hidden"></button>
            </form>
            <p id="statusLokasi" class="text-sm text-center mt-3 text-gray-500"></p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Rekap Hari Ini</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <tr class="bg-gray-100 text-sm uppercase">
                        <th class="p-3 border-b">Nama</th>
                        <th class="p-3 border-b">Waktu</th>
                        <th class="p-3 border-b">Lokasi GPS</th>
                    </tr>
                    <?php foreach($rekap as $r): ?>
                    <tr class="hover:bg-gray-50 text-sm">
                        <td class="p-3 border-b font-bold"><?= $r['nama'] ?></td>
                        <td class="p-3 border-b text-gray-500"><?= date('H:i', strtotime($r['waktu_absen'])) ?></td>
                        <td class="p-3 border-b">
                            <a href="https://maps.google.com/?q=<?= $r['latitude'] ?>,<?= $r['longitude'] ?>" target="_blank" class="text-blue-500 hover:underline">
                                Lihat Peta
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

    </div>

    <script>
        // Generate QR Code Statis (Bisa diisi URL sistem)
        new QRCode(document.getElementById("qrcode"), {
            text: "https://sihadir.local/absen",
            width: 150,
            height: 150,
        });

        // Deteksi Geolokasi HTML5
        function getLocation() {
            const status = document.getElementById('statusLokasi');
            const latInput = document.getElementById('lat');
            const lngInput = document.getElementById('lng');
            const submitBtn = document.getElementById('submitBtn');
            const nama = document.querySelector('input[name="nama"]').value;

            if (!nama) {
                status.innerText = "Isi nama terlebih dahulu!";
                status.className = "text-sm text-center mt-3 text-red-500";
                return;
            }

            if (!navigator.geolocation) {
                status.innerText = "Geolokasi tidak didukung oleh browser Anda.";
            } else {
                status.innerText = "Mencari lokasi GPS...";
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        latInput.value = position.coords.latitude;
                        lngInput.value = position.coords.longitude;
                        submitBtn.click(); // Auto submit setelah lokasi didapat
                    },
                    () => {
                        status.innerText = "Gagal mendapatkan lokasi. Izinkan akses GPS!";
                        status.className = "text-sm text-center mt-3 text-red-500";
                    }
                );
            }
        }
    </script>
</body>
</html>