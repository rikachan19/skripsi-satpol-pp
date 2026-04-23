<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Satpol PP</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map { height: 450px; width: 100%; border-radius: 0.5rem; z-index: 10; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <nav class="bg-blue-800 text-white p-4 shadow-md flex justify-between items-center">
        <h1 class="text-xl font-bold tracking-wider hover:opacity-90 cursor-pointer">👮 Command Center Satpol PP</h1>
        <div class="text-sm font-semibold">Welcome, Administrator</div>
    </nav>

    <div class="container mx-auto px-4 py-8 max-w-7xl">
        
        @if(session('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 px-4 py-3 rounded relative mb-6 shadow-sm" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        <!-- Card Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center transition hover:shadow-md">
                <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <p class="mb-1 text-sm font-bold text-slate-400 uppercase tracking-wide">Petugas Hadir Hari Ini</p>
                    <p class="text-4xl font-bold text-slate-800">{{ $jumlahHadir }} <span class="text-base font-normal text-slate-500">orang</span></p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center transition hover:shadow-md">
                <div class="p-4 rounded-full bg-rose-100 text-rose-600 mr-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <p class="mb-1 text-sm font-bold text-slate-400 uppercase tracking-wide">Laporan Masuk (Keseluruhan)</p>
                    <p class="text-4xl font-bold text-slate-800">{{ $totalLaporan }} <span class="text-base font-normal text-slate-500">insiden</span></p>
                </div>
            </div>
        </div>

        <!-- Peta Interaktif Leaflet -->
        <h2 class="text-xl font-bold text-slate-800 mb-4 border-l-4 border-blue-500 pl-3">Peta Sebaran Laporan Terbaru</h2>
        <div class="bg-white p-3 rounded-xl shadow-sm border border-slate-200 mb-8">
            <div id="map"></div>
        </div>

        <!-- Tabel Laporan -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-4 space-y-4 sm:space-y-0">
            <h2 class="text-xl font-bold text-slate-800 border-l-4 border-blue-500 pl-3">Daftar Manajemen Laporan</h2>
            <div class="space-x-2 flex">
                <button onclick="exportExcel()" class="flex items-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded shadow transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg> Excel
                </button>
                <button onclick="exportPDF()" class="flex items-center bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 px-4 rounded shadow transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> PDF
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-12">
            <div class="overflow-x-auto text-sm">
                <table id="laporanTable" class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left font-bold text-slate-600 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-4 text-left font-bold text-slate-600 uppercase tracking-wider">Pelapor (User ID)</th>
                            <th scope="col" class="px-6 py-4 text-left font-bold text-slate-600 uppercase tracking-wider">Kategori</th>
                            <th scope="col" class="px-6 py-4 text-left font-bold text-slate-600 uppercase tracking-wider max-w-xs">Deskripsi</th>
                            <th scope="col" class="px-6 py-4 text-center font-bold text-slate-600 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-center font-bold text-slate-600 uppercase tracking-wider" data-exclude="true">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @foreach($laporans as $laporan)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-slate-700">{{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-blue-800">Petugas ID: {{ $laporan->user_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-slate-700">
                                <span class="bg-slate-200 text-slate-800 border border-slate-300 px-3 py-1 rounded-full text-xs font-bold">{{ $laporan->kategori_pelanggaran }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs truncate" title="{{ $laporan->deskripsi }}">{{ $laporan->deskripsi }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($laporan->status_laporan === 'pending')
                                    <span class="px-4 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full bg-amber-100 text-amber-800 border border-amber-200 shadow-sm">⏳ Pending</span>
                                @elseif($laporan->status_laporan === 'processed')
                                    <span class="px-4 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full bg-sky-100 text-sky-800 border border-sky-200 shadow-sm">⚙️ Proses</span>
                                @else
                                    <span class="px-4 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 shadow-sm">✅ Selesai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center" data-exclude="true">
                                <form action="{{ route('admin.laporan.status', $laporan->id) }}" method="POST" class="flex justify-center space-x-2">
                                    @csrf
                                    <select name="status_laporan" class="border border-slate-300 bg-slate-50 rounded-lg text-sm py-1.5 px-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                                        <option value="pending" {{ $laporan->status_laporan == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processed" {{ $laporan->status_laporan == 'processed' ? 'selected' : '' }}>Diproses</option>
                                        <option value="finished" {{ $laporan->status_laporan == 'finished' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1.5 px-4 rounded-lg shadow transition-colors">Ubah</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($laporans->isEmpty())
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500 bg-slate-50">Belum ada data laporan satupun.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Scripts Leaflet -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    
    <!-- Script HTML2PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <!-- Script SheetJS (Excel) -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script>
        // Init Map Leaflet
        const map = L.map('map').setView([-0.8876, 131.2697], 15); // Fokus Kantor Pusat

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap - Satpol PP System'
        }).addTo(map);

        const laporans = @json($laporans);

        // Render Marker
        laporans.forEach(item => {
            if (item.latitude && item.longitude) {
                // Tentukan warna berdasarkan status laporan
                let statusEmoji = item.status_laporan === 'pending' ? '⏳' : (item.status_laporan === 'processed' ? '⚙️' : '✅');
                
                L.marker([item.latitude, item.longitude]).addTo(map)
                .bindPopup(`
                    <div style="font-family: inherit;">
                        <span style="font-weight:bold; color:#1e293b; font-size:14px; display:block; margin-bottom:5px;">🚨 ${item.kategori_pelanggaran}</span>
                        <div style="background:#f1f5f9; padding:5px 8px; border-radius:4px; font-size:12px; margin-bottom:8px;">
                            ${statusEmoji} <strong>STATUS: ${item.status_laporan.toUpperCase()}</strong>
                        </div>
                        <p style="font-size:12px; line-height:1.4; color:#475569; margin:0;">${item.deskripsi}</p>
                        <i style="font-size:10px; color:#94a3b8; display:block; margin-top:8px;">Terlapor di: [${item.latitude}, ${item.longitude}]</i>
                    </div>
                `);
            }
        });

        // ==========================
        // Fitur Export (Client-Side)
        // ==========================
        function exportPDF() {
            // Kita bungkus tabel dalam div container khusus cetak agar lebih rapi 
            // Dan kita hilangkan kolom 'Aksi' saat disalin
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = "<h2 style='text-align:center; font-family:sans-serif; margin-bottom: 20px;'>Rekap Laporan Satpol PP</h2>";
            
            const tableClone = document.getElementById('laporanTable').cloneNode(true);
            
            // Hapus semua kolom yang bertanda opsi exclude dari kloningan
            const actionCols = tableClone.querySelectorAll('[data-exclude="true"]');
            actionCols.forEach(col => col.remove());

            // Tweak ukuran lebar biar muat di PDF
            tableClone.classList.remove('min-w-full');
            tableClone.style.width = '100%';
            tableClone.style.fontFamily = 'Arial, sans-serif';
            tableClone.style.fontSize = '12px';
            tableClone.border = '1';

            tempDiv.appendChild(tableClone);

            // Trigger convert PDF
            html2pdf().set({
                margin: 0.5,
                filename: 'Laporan_Satpol_PP.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'legal', orientation: 'landscape' }
            }).from(tempDiv).save();
        }

        function exportExcel() {
            // Ambil tabel asli
            const table = document.getElementById('laporanTable');
            
            // Konversi ke format wb (workbook) SheetJS
            const wb = XLSX.utils.table_to_book(table, { raw: true });
            
            // Ekspor dan Download langsung
            XLSX.writeFile(wb, 'Ekspor_Data_Satpol_PP.xlsx');
        }
    </script>
</body>
</html>
