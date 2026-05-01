<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Routing Responsif</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

    <style>
        #map {
            /* Tinggi dinamis: 400px di HP, 550px di layar besar */
            height: 400px;
            width: 100%;
            z-index: 1;
        }

        @media (min-width: 768px) {
            #map {
                height: 550px;
            }
        }

        .leaflet-routing-container {
            display: none;
        }
    </style>
</head>

<body class="bg-gray-100 p-2 md:p-6"> <!-- Padding lebih kecil di mobile -->

    <div class="max-w-5xl mx-auto space-y-4">
        <!-- Card Input -->
        <div class="bg-white p-4 md:p-6 rounded-xl shadow-md border border-gray-200">
            <h2 class="text-lg md:text-xl font-bold mb-4 text-gray-800 text-center md:text-left">Cari Rute Jalan</h2>

            <!-- Grid Responsif: 1 kolom di HP, 3 kolom di Desktop -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div class="w-full">
                    <label class="block text-sm font-medium text-gray-700">Dari (Nama Lokasi)</label>
                    <input type="text" id="startLoc" placeholder="Contoh: Tegal" value="Tegal"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-3 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div class="w-full">
                    <label class="block text-sm font-medium text-gray-700">Ke (Nama Lokasi)</label>
                    <input type="text" id="endLoc" placeholder="Contoh: Semarang" value="Semarang"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-3 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <button id="searchBtn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-colors shadow-lg shadow-blue-200 active:scale-95">
                    Cari Rute
                </button>
            </div>

            <!-- Info Status Responsif: Stacked di HP, Row di Desktop -->
            <div id="infoStatus"
                class="mt-6 p-4 bg-blue-50 rounded-xl text-blue-800 font-semibold flex flex-col md:flex-row justify-between gap-3 text-sm md:text-base border border-blue-100">
                <div class="flex justify-between md:block">
                    <span class="text-blue-600 font-normal">Jarak:</span>
                    <span id="jarakText">-</span> km
                </div>
                <div class="flex justify-between md:block border-t border-blue-200 pt-2 md:border-none md:pt-0">
                    <span class="text-blue-600 font-normal">Waktu:</span>
                    <span id="waktuText">-</span> menit
                </div>
                <div class="flex justify-between md:block border-t border-blue-200 pt-2 md:border-none md:pt-0">
                    <span class="text-blue-600 font-normal">Harga:</span>
                    <span class="text-green-700">Rp <span id="hargaText">-</span></span>
                </div>
            </div>
        </div>

        <!-- Peta dengan rounded-xl -->
        <div id="map" class="rounded-xl shadow-lg border-2 border-white overflow-hidden"></div>
    </div>

    <!-- SCRIPT TETAP SAMA (Logika Tidak Berubah) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // FIX ICON
            delete L.Icon.Default.prototype._getIconUrl;
            L.Icon.Default.mergeOptions({
                iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            });

            const map = L.map('map').setView([-6.8, 109.1], 8);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const control = L.Routing.control({
                waypoints: [],
                routeWhileDragging: false,
                addWaypoints: false,
                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1'
                }),
                fitSelectedRoutes: true,
                lineOptions: {
                    styles: [{
                        color: '#2563eb',
                        weight: 5
                    }]
                }
            }).addTo(map);

            async function getCoords(query) {
                if (!query || query.trim() === "") return null;
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`);
                const data = await response.json();
                if (data.length > 0) return L.latLng(parseFloat(data[0].lat), parseFloat(data[0].lon));
                return null;
            }

            document.getElementById('searchBtn').addEventListener('click', async function() {
                const btn = this;
                const locA = document.getElementById('startLoc').value.trim();
                const locB = document.getElementById('endLoc').value.trim();
                if (!locA || !locB) {
                    alert("Isi kedua lokasi dulu!");
                    return;
                }
                btn.innerText = "Mencari...";
                btn.disabled = true;
                try {
                    const coordsA = await getCoords(locA);
                    const coordsB = await getCoords(locB);
                    if (!coordsA || !coordsB) {
                        alert("Lokasi tidak ditemukan!");
                        return;
                    }
                    control.setWaypoints([coordsA, coordsB]);
                } catch (err) {
                    alert("Terjadi error saat mencari lokasi");
                } finally {
                    btn.innerText = "Cari Rute";
                    btn.disabled = false;
                }
            });

            control.on('routesfound', function(e) {
                if (!e.routes || e.routes.length === 0) return;
                const summary = e.routes[0].summary;
                document.getElementById('jarakText').innerText = (summary.totalDistance / 1000).toFixed(2);
                document.getElementById('waktuText').innerText = Math.round(summary.totalTime / 60);
                const harga = (summary.totalDistance / 1000) * 7000;
                document.getElementById('hargaText').innerText = new Intl.NumberFormat('id-ID').format(Math
                    .round(harga));
            });

            control.on('routingerror', function(e) {
                alert("Rute tidak ditemukan / server sibuk");
            });
        });
    </script>
</body>

</html>
