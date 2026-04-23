<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Geofencing - Satpol PP</title>
    <!-- Menggunakan Tailwind CSS untuk UI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0ea5e9">
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-6 rounded-2xl shadow-xl w-full max-w-md text-center">
        <!-- PWA / Offline indicator -->
        <div id="offline-badge" class="hidden bg-yellow-500 text-white text-xs font-bold px-3 py-1 rounded-full w-max mx-auto mb-3">
            MODE OFFLINE
        </div>

        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </div>
        
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Absensi Petugas</h2>
        <p class="text-sm text-slate-500 mb-6">Sistem Absensi Geofencing Satpol PP</p>

        <div id="status-box" class="bg-slate-50 text-slate-700 p-4 rounded-lg mb-6 border border-slate-200">
            <div class="animate-pulse flex space-x-2 justify-center items-center">
                <div class="w-2 h-2 bg-slate-400 rounded-full"></div>
                <div class="w-2 h-2 bg-slate-400 rounded-full"></div>
                <div class="w-2 h-2 bg-slate-400 rounded-full"></div>
                <span class="ml-2">Mencari lokasi akurat Anda...</span>
            </div>
        </div>

        <button id="btn-absen" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl opacity-50 cursor-not-allowed transition-all duration-300 pointer-events-none flex justify-center items-center" disabled>
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Absen Masuk
        </button>

        <p class="text-xs text-slate-400 mt-4" id="koordinat-text">Lat: -, Lng: -</p>
    </div>

    <!-- JavaScript Geolocation & Haversine -->
    <script>
        // Registrasi Service Worker untuk PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(reg => console.log('Service Worker Terdaftar', reg))
                    .catch(err => console.error('Service Worker Error', err));
            });
        }

        // Monitoring Offline State
        window.addEventListener('offline', () => document.getElementById('offline-badge').classList.remove('hidden'));
        window.addEventListener('online', () => document.getElementById('offline-badge').classList.add('hidden'));
        if (!navigator.onLine) document.getElementById('offline-badge').classList.remove('hidden');

        // Geofencing Target (Kantor Satpol PP)
        const KANTOR_LAT = -0.8876;
        const KANTOR_LNG = 131.2697;
        const MAX_RADIUS_METER = 50; 

        const btnAbsen = document.getElementById('btn-absen');
        const statusBox = document.getElementById('status-box');
        const koordinatText = document.getElementById('koordinat-text');

        // Rumus Haversine Murni
        function hitungJarakHaversine(lat1, lon1, lat2, lon2) {
            const R = 6371e3; // Radius bumi dalam unit Meter
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const radLat1 = lat1 * Math.PI / 180;
            const radLat2 = lat2 * Math.PI / 180;

            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(radLat1) * Math.cos(radLat2) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c; // Kembalikan jarak dalam satuan Meter
        }

        // Terapkan GPS Tracking secara Real-Time dengan watchPosition
        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(
                (posisi) => {
                    const userLat = posisi.coords.latitude;
                    const userLng = posisi.coords.longitude;
                    
                    koordinatText.innerText = `Posisi Anda: Lat ${userLat.toFixed(5)}, Lng ${userLng.toFixed(5)}`;

                    // Menghitung Jarak dengan Haversine
                    const jarakData = hitungJarakHaversine(userLat, userLng, KANTOR_LAT, KANTOR_LNG);
                    const jarakTampil = Math.round(jarakData);
                    
                    if (jarakData <= MAX_RADIUS_METER) {
                        // Di Dalam Jangkauan Kantor (<= 50 meter)
                        statusBox.className = "bg-emerald-50 text-emerald-700 p-4 rounded-lg mb-6 border border-emerald-200";
                        statusBox.innerHTML = `✅ <strong>Sempurna!</strong> Anda terdeteksi berada di area Kantor.<br><span class="text-xs text-emerald-600 block mt-1">Jarak: ${jarakTampil} meter dari titik pusat</span>`;
                        
                        btnAbsen.disabled = false;
                        btnAbsen.className = "w-full flex justify-center items-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-emerald-200 transition-all duration-300 transform hover:scale-105 active:scale-95";
                    } else {
                        // Di Luar Jangkauan Kantor (> 50 meter)
                        statusBox.className = "bg-rose-50 text-rose-700 p-4 rounded-lg mb-6 border border-rose-200";
                        statusBox.innerHTML = `⚠️ <strong>Akses Ditolak:</strong> Anda berada di luar jangkauan kantor!<br><span class="text-xs text-rose-600 block mt-1">Jarak saat ini: ${jarakTampil} meter (Maksimal ${MAX_RADIUS_METER}m). Silakan mendekat.</span>`;
                        
                        btnAbsen.disabled = true;
                        btnAbsen.className = "w-full flex justify-center items-center bg-slate-300 text-slate-500 font-bold py-3 px-4 rounded-xl cursor-not-allowed pointer-events-none transition-all duration-300";
                    }
                },
                (error) => {
                    statusBox.className = "bg-amber-50 text-amber-700 p-4 rounded-lg mb-6 border border-amber-200";
                    statusBox.innerHTML = "❌ <strong>Error GPS:</strong> Tolong aktifkan layanan Izin Lokasi (GPS) pada pengaturan HP dan Browser Anda.";
                },
                {
                    enableHighAccuracy: true, // Paksa untuk pakai mode GPS Akurasi Tinggi
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            statusBox.innerHTML = "Browser Anda tidak memiliki modul GPS Geolocation.";
        }

        // Dummy Aksi Absen
        btnAbsen.addEventListener('click', () => {
            alert('Absensi Berhasil ditangkap! (Nantinya akan di-submit bersama Foto Selfie ke ' + KANTOR_LAT + ',' + KANTOR_LNG + ')');
        });
    </script>
</body>
</html>
