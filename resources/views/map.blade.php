<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Leaflet di Laravel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #map {
            height: 600px;
            width: 100%;
        }
    </style>
</head>

<body>
    <h1>Peta Wisata (Contoh)</h1>

    <div id="map"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 1. Ambil token dari localStorage
            const token = localStorage.getItem('api_token');

            // 2. Cek jika token tidak ada, paksa kembali ke halaman login
            if (!token) {
                console.error('Tidak ada token! Mengarahkan ke login...');
                window.location.href = '/login';
                return; // Hentikan eksekusi script
            }

            // Inisialisasi peta (jika token ada)
            var map = L.map('map').setView([-8.65, 115.22], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            // --- Ambil data dari API LOKASI menggunakan Token ---

            fetch('http://localhost:8080/api/lokasi', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        // 3. KIRIM TOKEN DI HEADER AUTHORIZATION
                        'Authorization': 'Bearer ' + token
                    }
                })
                .then(response => {
                    // 4. Tangani jika token ditolak (401 Unauthorized)
                    if (response.status === 401) {
                        console.error('Token tidak valid atau kedaluwarsa.');
                        localStorage.removeItem('api_token'); // Hapus token yg salah
                        window.location.href = '/login'; // Kembalikan ke login
                        return;
                    }
                    if (!response.ok) {
                        throw new Error('Gagal mengambil data lokasi');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data) return; // Hentikan jika data kosong (setelah redirect 401)

                    // Loop data dan buat marker
                    data.forEach(function(lokasi) {
                        L.marker([lokasi.lat, lokasi.lng])
                            .addTo(map)
                            .bindPopup("<b>" + lokasi.nama + "</b>");
                    });
                })
                .catch(error => {
                    console.error('Error mengambil data lokasi:', error);
                });
        });
    </script>

</body>

</html>
