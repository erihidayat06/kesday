<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Routing Pakai Nama Tempat</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

    <style>
        #map {
            height: 500px;
            width: 100%;
            z-index: 1;
        }

        .leaflet-routing-container {
            display: none;
        }

        /* Sembunyikan panel teks agar bersih */
    </style>
</head>

<body class="bg-gray-100 p-4">

    <div class="max-w-5xl mx-auto space-y-4">
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
            <h2 class="text-xl font-bold mb-4">Cari Rute Jalan</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Dari (Nama Lokasi)</label>
                    <input type="text" id="startLoc" placeholder="Contoh: Tegal" value="Tegal"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Ke (Nama Lokasi)</label>
                    <input type="text" id="endLoc" placeholder="Contoh: Semarang" value="Semarang"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
                </div>
                <button id="searchBtn"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition">
                    Cari Rute
                </button>
            </div>

            <div id="infoStatus"
                class="mt-4 p-3 bg-blue-50 rounded-lg text-blue-800 font-semibold flex justify-between">
                <span>Jarak: <span id="jarakText">-</span> km</span>
                <span>Waktu: <span id="waktuText">-</span> menit</span>
                <span>Harga: Rp <span id="hargaText">-</span> </span>
            </div>
        </div>

        <div id="map" class="rounded-xl shadow-lg border-2 border-white"></div>
    </div>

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

            // MAP
            const map = L.map('map').setView([-6.8, 109.1], 8);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // ROUTING CONTROL (FIX)
            const control = L.Routing.control({
                waypoints: [],
                routeWhileDragging: false,
                addWaypoints: false,

                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1'
                }),

                fitSelectedRoutes: true, // 🔥 AUTO ZOOM TANPA ERROR

                lineOptions: {
                    styles: [{
                        color: '#2563eb',
                        weight: 5
                    }]
                }
            }).addTo(map);

            // GEOCODING
            async function getCoords(query) {
                if (!query || query.trim() === "") return null;

                const response = await fetch(
                    `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`
                );

                const data = await response.json();

                if (data.length > 0) {
                    return L.latLng(parseFloat(data[0].lat), parseFloat(data[0].lon));
                }

                return null;
            }

            // BUTTON CLICK
            document.getElementById('searchBtn').addEventListener('click', async function() {

                const btn = this;
                const locA = document.getElementById('startLoc').value.trim();
                const locB = document.getElementById('endLoc').value.trim();

                // VALIDASI INPUT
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

                    // SET ROUTE
                    control.setWaypoints([coordsA, coordsB]);

                } catch (err) {
                    console.error(err);
                    alert("Terjadi error saat mencari lokasi");
                } finally {
                    btn.innerText = "Cari Rute";
                    btn.disabled = false;
                }
            });

            // HASIL
            control.on('routesfound', function(e) {
                if (!e.routes || e.routes.length === 0) return;

                const summary = e.routes[0].summary;

                document.getElementById('jarakText').innerText =
                    (summary.totalDistance / 1000).toFixed(2);

                document.getElementById('waktuText').innerText =
                    Math.round(summary.totalTime / 60);

                const harga = (summary.totalDistance / 1000) * 7000;

                document.getElementById('hargaText').innerText =
                    new Intl.NumberFormat('id-ID').format(Math.round(harga));
            });

            // ERROR HANDLER
            control.on('routingerror', function(e) {
                console.error("Routing error:", e);
                alert("Rute tidak ditemukan / server sibuk");
            });

        });
    </script>
</body>

</html>
