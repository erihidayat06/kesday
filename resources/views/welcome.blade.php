<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0B8A5A">
    <title>Driver – Rute & Tarif</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css">
    <style>
        :root {
            --brand: #0B8A5A;
            --brand-soft: #E6F5EE;
            --ink: #1C2430;
            --muted: #6B7583;
            --line: #E8EBEF;
            --bg: #F4F6F8;
            --red: #E0412F
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html,
        body {
            height: 100%
        }

        body {
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            color: var(--ink);
            background: var(--bg);
            overflow: hidden;
            -webkit-tap-highlight-color: transparent
        }

        button,
        input {
            font-family: inherit
        }

        #map {
            position: absolute;
            inset: 0;
            z-index: 1
        }

        .leaflet-routing-container {
            display: none
        }

        /* Top bar */
        .topbar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
            padding: calc(10px + env(safe-area-inset-top, 0px)) 14px 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            pointer-events: none
        }

        .topbar>* {
            pointer-events: auto
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--brand);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .15)
        }

        .status {
            flex: 1;
            background: #fff;
            border-radius: 24px;
            padding: 8px 8px 8px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .12)
        }

        .status small {
            display: block;
            font-size: 11px;
            color: var(--muted)
        }

        .status b {
            font-size: 14px
        }

        .toggle {
            width: 50px;
            height: 28px;
            border-radius: 20px;
            background: #CBD2DA;
            border: 0;
            position: relative;
            cursor: pointer;
            transition: background .2s
        }

        .toggle::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #fff;
            transition: left .2s
        }

        .toggle.on {
            background: var(--brand)
        }

        .toggle.on::after {
            left: 25px
        }

        .locate {
            position: absolute;
            right: 14px;
            z-index: 9;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #fff;
            border: 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .15);
            font-size: 20px;
            cursor: pointer
        }

        /* Bottom sheet */
        .sheet {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 10;
            background: #fff;
            border-radius: 24px 24px 0 0;
            box-shadow: 0 -6px 28px rgba(0, 0, 0, .14);
            padding: 8px 18px calc(18px + env(safe-area-inset-bottom, 0px));
            max-height: 78%;
            overflow-y: auto
        }

        .grip {
            display: none
        }

        .locate {
            transition: bottom .25s
        }

        .sheet-head {
            position: sticky;
            top: -8px;
            z-index: 5;
            background: #fff;
            margin: -8px -18px 12px;
            padding: 12px 18px 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--line)
        }

        .sheet-head small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            font-weight: 600
        }

        .sheet-head b {
            font-size: 16px;
            font-weight: 800
        }

        .toggle-btn {
            border: 0;
            background: var(--brand-soft);
            color: var(--brand);
            font-weight: 700;
            font-size: 13px;
            padding: 9px 14px;
            border-radius: 12px;
            cursor: pointer
        }

        .peek {
            display: none;
            margin-bottom: 12px
        }

        .sheet.collapsed .peek {
            display: block
        }

        .sheet.collapsed .full {
            display: none
        }

        .peek-route {
            display: grid;
            grid-template-columns: 14px 1fr;
            gap: 6px 10px;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px
        }

        .peek-route b {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 600
        }

        .peek-route .dot {
            width: 12px;
            height: 12px;
            border-width: 3px
        }

        .peek-stats {
            display: grid;
            grid-template-columns: 1fr 1fr 1.3fr;
            background: var(--bg);
            border-radius: 14px;
            padding: 10px 12px;
            gap: 8px
        }

        .peek-stats div {
            font-size: 11px;
            color: var(--muted);
            font-weight: 600
        }

        .peek-stats b {
            display: block;
            font-size: 15px;
            color: var(--ink);
            margin-top: 2px
        }

        .peek-stats .tot b {
            color: var(--brand);
            font-size: 17px
        }

        .tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 16px
        }

        .tabs button {
            flex: 1;
            border: 1.5px solid var(--line);
            background: #fff;
            border-radius: 14px;
            padding: 10px 8px;
            font-weight: 700;
            font-size: 13px;
            color: var(--muted);
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px
        }

        .tabs button span {
            font-size: 20px
        }

        .tabs button.active {
            border-color: var(--brand);
            background: var(--brand-soft);
            color: var(--brand)
        }

        /* Route inputs */
        .route {
            position: relative;
            border: 1.5px solid var(--line);
            border-radius: 16px;
            margin-bottom: 14px
        }

        .route::before {
            content: "";
            position: absolute;
            left: 21px;
            top: 30px;
            bottom: 30px;
            border-left: 2px dashed #C5CCD5
        }

        .row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px
        }

        .row+.row {
            border-top: 1px solid var(--line)
        }

        .dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            flex: none;
            border: 3px solid var(--brand);
            background: #fff;
            position: relative;
            z-index: 1
        }

        .dot.end {
            border-color: var(--red)
        }

        .row div {
            flex: 1;
            min-width: 0
        }

        .row label {
            display: block;
            font-size: 11px;
            color: var(--muted);
            font-weight: 600
        }

        .row input {
            width: 100%;
            border: 0;
            outline: none;
            font-size: 15px;
            font-weight: 600;
            color: var(--ink);
            background: none;
            padding: 2px 0
        }

        .row .chip {
            border: 0;
            background: var(--brand-soft);
            color: var(--brand);
            font-weight: 700;
            font-size: 12px;
            padding: 7px 10px;
            border-radius: 10px;
            cursor: pointer;
            white-space: nowrap
        }

        .trip-steps .val {
            font-size: 15px;
            font-weight: 700
        }

        .trip-steps .val.wait {
            color: #A9B1BC;
            font-weight: 600
        }

        /* Tarif */
        .sec-title {
            font-size: 13px;
            font-weight: 700;
            margin: 4px 0 8px;
            display: flex;
            justify-content: space-between
        }

        .sec-title em {
            font-style: normal;
            color: var(--muted);
            font-weight: 500
        }

        .tarif {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 14px
        }

        .money {
            border: 1.5px solid var(--line);
            border-radius: 14px;
            padding: 8px 12px
        }

        .money:focus-within {
            border-color: var(--brand)
        }

        .money label {
            font-size: 11px;
            color: var(--muted);
            font-weight: 600
        }

        .money div {
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 700
        }

        .money input {
            width: 100%;
            border: 0;
            outline: none;
            font-size: 16px;
            font-weight: 700;
            color: var(--ink)
        }

        /* Rincian */
        .bill {
            background: var(--bg);
            border-radius: 16px;
            padding: 14px;
            margin-bottom: 14px
        }

        .stats {
            display: flex;
            gap: 16px;
            margin-bottom: 10px;
            font-size: 13px;
            color: var(--muted)
        }

        .stats b {
            color: var(--ink);
            font-size: 15px
        }

        .line {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            padding: 4px 0;
            color: var(--muted)
        }

        .line span:last-child {
            color: var(--ink);
            font-weight: 600
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px dashed #C5CCD5;
            margin-top: 8px;
            padding-top: 10px
        }

        .total span {
            font-weight: 700
        }

        .total strong {
            font-size: 24px;
            font-weight: 800;
            color: var(--brand)
        }

        .btn {
            width: 100%;
            border: 0;
            border-radius: 16px;
            padding: 16px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: transform .1s
        }

        .btn:active {
            transform: scale(.98)
        }

        .btn:disabled {
            opacity: .5
        }

        .btn-brand {
            background: var(--brand);
            color: #fff
        }

        .btn-red {
            background: var(--red);
            color: #fff
        }

        .suggest {
            border: 1.5px solid var(--line);
            border-radius: 14px;
            margin: -6px 0 14px;
            overflow: hidden
        }

        .suggest button {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            width: 100%;
            text-align: left;
            border: 0;
            background: #fff;
            padding: 10px 12px;
            cursor: pointer;
            color: var(--ink)
        }

        .suggest button+button {
            border-top: 1px solid var(--line)
        }

        .suggest button:active,
        .suggest button:hover {
            background: var(--bg)
        }

        .suggest .ic {
            flex: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--bg);
            display: grid;
            place-items: center;
            font-size: 14px
        }

        .suggest b {
            display: block;
            font-size: 14px;
            font-weight: 600
        }

        .suggest small {
            display: block;
            font-size: 12px;
            color: var(--muted);
            margin-top: 1px
        }

        .suggest .note {
            padding: 12px;
            font-size: 13px;
            color: var(--muted)
        }

        .head-btns {
            display: flex;
            gap: 6px;
            align-items: center
        }

        .icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 0;
            background: var(--bg);
            font-size: 17px;
            cursor: pointer;
            position: relative;
            color: var(--ink)
        }

        .badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--red);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            min-width: 17px;
            height: 17px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            padding: 0 4px
        }

        .history {
            position: absolute;
            inset: 0;
            z-index: 40;
            background: rgba(28, 36, 48, .45);
            display: flex;
            align-items: flex-end
        }

        .history-box {
            background: #fff;
            width: 100%;
            max-height: 85%;
            border-radius: 24px 24px 0 0;
            display: flex;
            flex-direction: column;
            padding-bottom: env(safe-area-inset-bottom, 0px)
        }

        .history-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 18px;
            border-bottom: 1px solid var(--line)
        }

        .history-list {
            overflow-y: auto;
            padding: 4px 18px 18px
        }

        .h-item {
            border: 1.5px solid var(--line);
            border-radius: 14px;
            padding: 12px;
            margin-top: 10px
        }

        .h-top {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 6px
        }

        .h-route {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.6
        }

        .h-route div {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis
        }

        .h-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
            gap: 8px
        }

        .h-foot strong {
            color: var(--brand);
            font-size: 16px
        }

        .h-actions {
            display: flex;
            gap: 6px
        }

        .h-actions button {
            border: 0;
            background: var(--bg);
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            color: var(--ink)
        }

        .h-empty {
            text-align: center;
            color: var(--muted);
            padding: 40px 0;
            font-size: 14px
        }

        .link-btn {
            border: 0;
            background: none;
            color: var(--red);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer
        }

        @media(min-width:900px) {
            .history {
                align-items: center;
                justify-content: center
            }

            .history-box {
                width: 460px;
                border-radius: 22px;
                max-height: 80%
            }
        }

        .act-row {
            display: flex;
            gap: 8px
        }

        .act-row .btn {
            flex: 1
        }

        .btn-maps {
            flex: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            width: 76px;
            border-radius: 16px;
            border: 1.5px solid var(--line);
            background: #fff;
            color: var(--ink);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none
        }

        .btn-maps svg {
            width: 22px;
            height: 22px
        }

        .btn-maps.disabled {
            opacity: .4;
            pointer-events: none
        }

        .btn-light {
            background: #fff;
            color: var(--ink);
            border: 1.5px solid var(--line);
            margin-top: 8px
        }

        .toast {
            position: absolute;
            top: calc(70px + env(safe-area-inset-top, 0px));
            left: 50%;
            transform: translate(-50%, -20px);
            opacity: 0;
            z-index: 30;
            background: var(--ink);
            color: #fff;
            padding: 11px 16px;
            border-radius: 12px;
            font-size: 14px;
            max-width: 90%;
            transition: .25s;
            pointer-events: none
        }

        .toast.show {
            opacity: 1;
            transform: translate(-50%, 0)
        }

        .hidden {
            display: none !important
        }

        @media(min-width:900px) {
            .sheet {
                top: 80px;
                bottom: 20px;
                left: 20px;
                right: auto;
                width: 400px;
                max-height: none;
                border-radius: 22px;
                padding: 20px
            }

            .grip {
                display: none
            }

            .topbar {
                max-width: 440px
            }
        }
    </style>
</head>

<body>
    <div id="map"></div>

    <header class="topbar">
        <div class="avatar">D</div>
        <div class="status">
            <div><small>Status driver</small><b id="statusText">Offline</b></div>
            <button id="onlineToggle" class="toggle" aria-label="Online/Offline"></button>
        </div>
    </header>
    <button id="locateBtn" class="locate" aria-label="Lokasi saya">◎</button>
    <div id="toast" class="toast"></div>

    <section class="sheet" id="sheet">
        <div class="sheet-head">
            <div><small id="modeLabel">Cari lokasi</small><b>Detail order</b></div>
            <div class="head-btns">
                <button id="histBtn" class="icon-btn" aria-label="Riwayat order" title="Riwayat order">🕘<span
                        id="histCount" class="badge hidden">0</span></button>
                <button id="newBtn" class="icon-btn" aria-label="Order baru" title="Order baru">＋</button>
                <button id="sheetToggle" class="toggle-btn" aria-expanded="true">Sembunyikan ▾</button>
            </div>
        </div>

        <!-- Ringkasan saat panel ditutup -->
        <div class="peek">
            <div class="peek-route">
                <span class="dot"></span><b id="peekFrom">–</b>
                <span class="dot end"></span><b id="peekTo">–</b>
            </div>
            <div class="peek-stats">
                <div>Jarak<b id="peekKm">–</b></div>
                <div>Waktu<b id="peekTime">–</b></div>
                <div class="tot">Total bayar<b id="peekTotal">Rp0</b></div>
            </div>
        </div>

        <div class="full">
            <div class="tabs">
                <button id="tabSearch" class="active"><span>🔍</span>Cari lokasi</button>
                <button id="tabGps"><span>🛵</span>Antar langsung</button>
            </div>

            <!-- Metode 1 -->
            <div id="modeSearch">
                <div class="route">
                    <div class="row"><span class="dot"></span>
                        <div><label for="startLoc">Jemput di</label><input id="startLoc" value="Tegal"
                                placeholder="Nama lokasi jemput"></div>
                        <button class="chip" id="useMyLoc">Lokasi saya</button>
                    </div>
                    <div class="row"><span class="dot end"></span>
                        <div><label for="endLoc">Tujuan</label><input id="endLoc" value="Semarang"
                                placeholder="Mau ke mana?"></div>
                    </div>
                </div>
                <div id="suggest" class="suggest hidden" role="listbox"></div>
                <p style="font-size:12px;color:var(--muted);margin:-6px 0 14px;line-height:1.5">Geser titik jemput atau
                    tujuan di peta untuk memindahkannya. Tarik garis rute untuk lewat jalan lain.</p>
            </div>

            <!-- Metode 2 -->
            <div id="modeGps" class="hidden">
                <div class="route trip-steps">
                    <div class="row"><span class="dot"></span>
                        <div><label>Jemput</label>
                            <div id="pickVal" class="val wait">Belum dijemput</div>
                        </div>
                    </div>
                    <div class="row"><span class="dot end"></span>
                        <div><label>Sampai</label>
                            <div id="dropVal" class="val wait">Belum sampai</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sec-title">Tarif <em>berlaku untuk semua metode</em></div>
            <div class="tarif">
                <div class="money"><label for="perKm">Per kilometer</label>
                    <div>Rp<input id="perKm" type="text" inputmode="numeric" value="7.000"></div>
                </div>
                <div class="money"><label for="extra">Biaya tambahan</label>
                    <div>Rp<input id="extra" type="text" inputmode="numeric" value="0"></div>
                </div>
            </div>

            <div class="bill">
                <div class="stats">
                    <div>Jarak <b id="jarakText">–</b> km</div>
                    <div>Waktu <b id="waktuText">–</b> mnt</div>
                </div>
                <div class="line"><span id="kmLabel">Jarak × tarif</span><span id="baseText">Rp0</span></div>
                <div class="line"><span>Biaya tambahan</span><span id="extraText">Rp0</span></div>
                <div class="total"><span>Total bayar</span><strong id="totalText">Rp0</strong></div>
            </div>

        </div><!-- /.full -->

        <div id="actSearch" class="act-row">
            <button id="searchBtn" class="btn btn-brand">Cari rute</button>
            <a id="gmapsBtn" class="btn-maps disabled" target="_blank" rel="noopener" aria-disabled="true"
                title="Mulai navigasi di Google Maps">
                <svg viewBox="0 0 24 24">
                    <path fill="#EA4335" d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7z" />
                    <circle cx="12" cy="9" r="2.6" fill="#fff" />
                </svg>
                Navigasi
            </a>
        </div>
        <div id="actGps" class="hidden">
            <button id="pickBtn" class="btn btn-brand">Jemput di sini</button>
            <button id="dropBtn" class="btn btn-red hidden">Sampai di sini</button>
            <button id="resetBtn" class="btn btn-light hidden">Order baru</button>
        </div>
    </section>

    <!-- Riwayat order -->
    <div id="history" class="history hidden">
        <div class="history-box">
            <div class="history-head">
                <b style="font-size:17px">Riwayat order</b>
                <div class="head-btns"><button id="histClear" class="link-btn">Hapus semua</button><button
                        id="histClose" class="icon-btn" aria-label="Tutup">✕</button></div>
            </div>
            <div id="histList" class="history-list"></div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const $ = id => document.getElementById(id);
            const rupiah = n => 'Rp' + new Intl.NumberFormat('id-ID').format(Math.round(n));
            const num = el => +el.value.replace(/\D/g, '') || 0;
            const jam = d => d.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });

            // ---------- Peta ----------
            delete L.Icon.Default.prototype._getIconUrl;
            L.Icon.Default.mergeOptions({
                iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png'
            });
            const map = L.map('map', {
                zoomControl: false
            }).setView([-6.89, 109.38], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            const pin = c => L.divIcon({
                className: '',
                iconSize: [22, 22],
                iconAnchor: [11, 11],
                html: `<div style="width:22px;height:22px;border-radius:50%;background:#fff;border:6px solid ${c};box-shadow:0 2px 6px rgba(0,0,0,.3)"></div>`
            });

            let fitNext = false; // zoom ke rute hanya sekali, saat rute baru dicari
            let editable = true; // rute hasil pencarian bisa digeser, rute GPS dikunci
            const control = L.Routing.control({
                waypoints: [],
                addWaypoints: true,
                draggableWaypoints: true,
                fitSelectedRoutes: false, // peta tidak ikut bergeser setiap titik diubah routeWhileDragging:false,
                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1'
                }),
                createMarker: (i, wp, n) => L.marker(wp.latLng, {
                    draggable: editable,
                    icon: i === 0 ? pin('#0B8A5A') : i === n - 1 ? pin('#E0412F') : L.divIcon({
                        className: '',
                        iconSize: [14, 14],
                        iconAnchor: [7, 7],
                        html: '<div style="width:14px;height:14px;border-radius:50%;background:#fff;border:4px solid #1C2430"></div>'
                    })
                }),
                lineOptions: {
                    styles: [{
                        color: '#fff',
                        weight: 9
                    }, {
                        color: '#0B8A5A',
                        weight: 5
                    }]
                }
            }).addTo(map);

            function setEditable(on) {
                editable = on;
                control.options.addWaypoints = on; // tarik garis rute = tambah titik lewat
                control.getPlan().options.draggableWaypoints = on; // geser titik jemput/tujuan
            }

            // posisikan tombol "lokasi saya" di atas bottom sheet
            // ---------- Panel: tombol tampilkan/sembunyikan ----------
            const sheet = $('sheet');
            const placeLocate = () => $('locateBtn').style.bottom =
                (innerWidth >= 900 ? 20 : sheet.offsetHeight + 14) + 'px';

            function setSheet(c) {
                sheet.classList.toggle('collapsed', c);
                $('sheetToggle').textContent = c ? 'Tampilkan ▴' : 'Sembunyikan ▾';
                $('sheetToggle').setAttribute('aria-expanded', !c);
                updatePeek();
                placeLocate();
            }
            $('sheetToggle').onclick = () => setSheet(!sheet.classList.contains('collapsed'));
            new ResizeObserver(placeLocate).observe(sheet);
            addEventListener('resize', placeLocate);

            let saveState = () => {}; // diisi di bagian Simpan & riwayat
            // isi ringkasan sesuai metode yang aktif
            function updatePeek() {
                const gps = !$('modeGps').classList.contains('hidden');
                $('modeLabel').textContent = gps ? 'Antar langsung' : 'Cari lokasi';
                $('peekFrom').textContent = gps ? $('pickVal').textContent : ($('startLoc').value ||
                    'Lokasi jemput belum diisi');
                $('peekTo').textContent = gps ? $('dropVal').textContent : ($('endLoc').value ||
                    'Tujuan belum diisi');
                $('peekKm').textContent = lastKm ? lastKm.toFixed(1) + ' km' : '–';
                const w = $('waktuText').textContent;
                $('peekTime').textContent = w === '–' ? '–' : w + ' mnt';
                saveState();
            }

            let toastT;

            function toast(m) {
                const t = $('toast');
                t.textContent = m;
                t.classList.add('show');
                clearTimeout(toastT);
                toastT = setTimeout(() => t.classList.remove('show'), 3000);
            }

            // ---------- Tarif (dipakai semua metode) ----------
            let lastKm = 0;
            ['perKm', 'extra'].forEach(id => {
                const el = $(id);
                try {
                    const s = localStorage.getItem('tarif_' + id);
                    if (s) el.value = s;
                } catch {}
                el.addEventListener('input', () => {
                    el.value = num(el) ? new Intl.NumberFormat('id-ID').format(num(el)) : '';
                    try {
                        localStorage.setItem('tarif_' + id, el.value);
                    } catch {}
                    renderBill();
                });
            });

            function renderBill() {
                const perKm = num($('perKm')),
                    extra = num($('extra')),
                    base = lastKm * perKm;
                $('kmLabel').textContent = `${lastKm.toFixed(1)} km × ${rupiah(perKm)}`;
                $('baseText').textContent = rupiah(base);
                $('extraText').textContent = rupiah(extra);
                $('totalText').textContent = $('peekTotal').textContent = rupiah(base + extra);
                updatePeek();
            }

            function setResult(km, menit) {
                lastKm = km;
                $('jarakText').textContent = km.toFixed(2);
                $('waktuText').textContent = Math.round(menit);
                renderBill();
            }

            function clearResult() {
                lastKm = 0;
                $('jarakText').textContent = $('waktuText').textContent = '–';
                renderBill();
            }
            renderBill();

            // ---------- Status online & GPS ----------
            let watchId = null,
                current = null,
                me = null;
            let trip = {
                pick: null,
                pickAt: null,
                dropAt: null,
                last: null,
                gpsKm: 0
            };

            function startWatch() {
                if (watchId !== null) return;
                if (!navigator.geolocation) return toast('Perangkat tidak mendukung GPS.');
                watchId = navigator.geolocation.watchPosition(p => {
                    current = L.latLng(p.coords.latitude, p.coords.longitude);
                    if (!me) {
                        me = L.circleMarker(current, {
                            radius: 8,
                            color: '#fff',
                            weight: 3,
                            fillColor: '#2563EB',
                            fillOpacity: 1
                        }).addTo(map);
                        map.setView(current, 15);
                    } else me.setLatLng(current);
                    if (trip.pickAt && !trip.dropAt && p.coords.accuracy < 50) {
                        const d = trip.last ? trip.last.distanceTo(current) : 0;
                        if (!trip.last || (d > 5 && d < 200)) {
                            trip.gpsKm += d / 1000;
                            trip.last = current;
                            saveState();
                        }
                    }
                }, e => toast(e.code === 1 ? 'Izin lokasi ditolak. Aktifkan di pengaturan browser.' :
                    'Sinyal GPS lemah. Coba di tempat terbuka.'), {
                    enableHighAccuracy: true,
                    maximumAge: 3000,
                    timeout: 15000
                });
            }
            $('onlineToggle').onclick = function() {
                const on = this.classList.toggle('on');
                $('statusText').textContent = on ? 'Online' : 'Offline';
                if (on) startWatch();
                toast(on ? 'Kamu online. Siap terima order.' : 'Kamu offline.');
            };
            $('locateBtn').onclick = () => {
                startWatch();
                current ? map.setView(current, 16) : toast('Mencari lokasi kamu…');
            };

            // ---------- Tab ----------
            function switchMode(gps) {
                $('tabSearch').classList.toggle('active', !gps);
                $('tabGps').classList.toggle('active', gps);
                ['modeSearch', 'actSearch'].forEach(id => $(id).classList.toggle('hidden', gps));
                ['modeGps', 'actGps'].forEach(id => $(id).classList.toggle('hidden', !gps));
                if (gps) startWatch();
                updatePeek();
            }
            $('tabSearch').onclick = () => switchMode(false);
            $('tabGps').onclick = () => switchMode(true);

            // ---------- Metode 1: cari nama lokasi ----------
            let myLocPick = false;
            $('useMyLoc').onclick = () => {
                startWatch();
                if (!current) return toast('Menunggu sinyal GPS…');
                myLocPick = true;
                picked.startLoc = current;
                $('startLoc').value = 'Lokasi saya saat ini';
                updatePeek();
            };
            $('startLoc').addEventListener('input', () => {
                myLocPick = false;
                updatePeek();
            });
            $('endLoc').addEventListener('input', updatePeek);
            // ---------- Saran alamat saat mengetik (Photon, gratis tanpa API key) ----------
            const picked = {
                startLoc: null,
                endLoc: null
            }; // koordinat dari saran yang dipilih
            const sugBox = $('suggest');
            let sugTimer, sugCtrl;
            const hideSug = () => {
                sugBox.classList.add('hidden');
                sugBox.innerHTML = '';
            };

            function showNote(t) {
                sugBox.innerHTML = `<div class="note">${t}</div>`;
                sugBox.classList.remove('hidden');
            }
            async function fetchSug(id, q) {
                    sugCtrl?.abort();
                    sugCtrl = new AbortController();
                    const c = current || map.getCenter(); // utamakan tempat di sekitar driver / peta
                    try {
                        const r = await fetch(
                            `https://photon.komoot.io/api/?q=${encodeURIComponent(q)}&limit=6&lat=${c.lat}&lon=${c.lng}&bbox=94.9,-11.1,141.1,6.1`, {
                                signal: sugCtrl.signal
                            });
                        const feats = (await r.json()).features || [];
                        if (document.activeElement !== $(id)) return;
                        if (!feats.length) return showNote('Tidak ada saran. Coba kata lain atau tekan Cari rute.');
                        sugBox.innerHTML = '';
                        feats.forEach(f => {
                            const p = f.properties,
                                [lon, lat] = f.geometry.coordinates;
                            const title = p.name || [p.street, p.housenumber].filter(Boolean).join(' ') || p
                                .city || 'Tanpa nama';
                            const sub = [p.name && p.street, p.district || p.locality, p.city, p.county, p
                                    .state
                                ].filter(Boolean)
                                .filter((v, i, a) => a.indexOf(v) === i && v !== title).join(', ');
                            const b = document.createElement('button');
                            b.type = 'button';
                            b.innerHTML = '<span class="ic">📍</span><span><b></b><small></small></span>';
                            b.querySelector('b').textContent = title;
                            b.querySelector('small').textContent = sub;
                            b.addEventListener('pointerdown', e => {
                                e.preventDefault();
                                $(id).value = sub ? `${title}, ${sub.split(', ')[0]}` : title;
                                picked[id] = L.latLng(lat, lon);
                                if (id === 'startLoc') myLocPick = false;
                                hideSug();
                                updatePeek();
                                if (id === 'startLoc') $('endLoc').focus();
                            });
                            sugBox.appendChild(b);
                        });
                        sugBox.classList.remove('hidden');
                    } catch (e) {
                        if (e.name !== 'AbortError') showNote('Saran tidak bisa dimuat. Periksa koneksi internet.');
                    }
                }
                ['startLoc', 'endLoc'].forEach(id => {
                    const el = $(id);
                    el.setAttribute('autocomplete', 'off');
                    el.addEventListener('input', () => {
                        picked[id] = null;
                        clearTimeout(sugTimer);
                        const q = el.value.trim();
                        if (q.length < 3) return hideSug();
                        showNote('Mencari…');
                        sugTimer = setTimeout(() => fetchSug(id, q), 350);
                    });
                    el.addEventListener('blur', () => setTimeout(hideSug, 150));
                });

            async function getCoords(q) {
                const r = await fetch(
                    `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=${encodeURIComponent(q)}`
                );
                const d = await r.json();
                return d.length ? L.latLng(+d[0].lat, +d[0].lon) : null;
            }
            $('searchBtn').onclick = async function() {
                const a = $('startLoc').value.trim(),
                    b = $('endLoc').value.trim();
                if (!a || !b) return toast('Isi lokasi jemput dan tujuan dulu.');
                this.textContent = 'Mencari rute…';
                this.disabled = true;
                setGmaps(null);
                try {
                    const [ca, cb] = await Promise.all([myLocPick ? current : (picked.startLoc || getCoords(
                        a)), picked.endLoc || getCoords(b)]);
                    if (!ca || !cb) return toast('Lokasi tidak ditemukan. Tulis nama yang lebih lengkap.');
                    trip.dropAt = null;
                    setEditable(true);
                    setSheet(true); // tutup panel supaya rute terlihat
                    fitNext = true;
                    control.setWaypoints([ca, cb]);
                } catch {
                    toast('Gagal mencari lokasi. Periksa koneksi internet.');
                } finally {
                    this.textContent = 'Cari rute';
                    this.disabled = false;
                }
            };

            async function placeName(ll) {
                try {
                    const r = await fetch(
                        `https://nominatim.openstreetmap.org/reverse?format=json&zoom=17&lat=${ll.lat}&lon=${ll.lng}`
                    );
                    const d = await r.json();
                    return d.display_name ? d.display_name.split(',').slice(0, 3).join(',').trim() : null;
                } catch {
                    return null;
                }
            }
            control.getPlan().on('waypointdragend', async e => {
                if (!editable) return;
                const wps = control.getWaypoints(),
                    last = wps.length - 1;
                if (e.index !== 0 && e.index !== last) return; // titik lewat tidak punya kolom
                const input = e.index === 0 ? $('startLoc') : $('endLoc');
                if (e.index === 0) myLocPick = false;
                picked[e.index === 0 ? 'startLoc' : 'endLoc'] = wps[e.index].latLng;
                input.value = 'Mencari nama lokasi…';
                updatePeek();
                input.value = (await placeName(wps[e.index].latLng)) ||
                    `${wps[e.index].latLng.lat.toFixed(5)}, ${wps[e.index].latLng.lng.toFixed(5)}`;
                updatePeek();
            });

            // ---------- Metode 2: antar langsung (GPS) ----------
            const need = () => {
                if (current) return true;
                startWatch();
                toast('Menunggu sinyal GPS…');
                return false;
            };
            $('pickBtn').onclick = () => {
                if (!need()) return;
                control.setWaypoints([]);
                clearResult();
                trip = {
                    pick: current,
                    pickAt: new Date(),
                    dropAt: null,
                    last: current,
                    gpsKm: 0
                };
                trip.pickMarker = L.marker(current, {
                    icon: pin('#0B8A5A')
                }).addTo(map);
                $('pickVal').textContent = 'Dijemput ' + jam(trip.pickAt);
                $('pickVal').classList.remove('wait');
                $('pickBtn').classList.add('hidden');
                $('dropBtn').classList.remove('hidden');
                toast('Penumpang dijemput. Hati-hati di jalan!');
                setSheet(true); // tutup panel supaya peta terlihat saat mengantar
            };
            $('dropBtn').onclick = () => {
                if (!need()) return;
                trip.dropAt = new Date();
                if (trip.pickMarker) map.removeLayer(trip.pickMarker);
                $('dropVal').textContent = 'Sampai ' + jam(trip.dropAt);
                $('dropVal').classList.remove('wait');
                $('dropBtn').classList.add('hidden');
                $('resetBtn').classList.remove('hidden');
                setEditable(false);
                setSheet(true);
                fitNext = true;
                control.setWaypoints([trip.pick, current]);
            };
            $('resetBtn').onclick = () => {
                control.setWaypoints([]);
                clearResult();
                trip = {
                    pick: null,
                    pickAt: null,
                    dropAt: null,
                    last: null,
                    gpsKm: 0
                };
                $('pickVal').textContent = 'Belum dijemput';
                $('dropVal').textContent = 'Belum sampai';
                $('pickVal').classList.add('wait');
                $('dropVal').classList.add('wait');
                $('resetBtn').classList.add('hidden');
                $('pickBtn').classList.remove('hidden');
                updatePeek();
            };

            // ---------- Hasil rute ----------
            // tombol Navigasi: buka rute yang sama di Google Maps (titik lewat hasil geser ikut terbawa)
            const gmaps = $('gmapsBtn');

            function setGmaps(wps) {
                if (!wps) {
                    gmaps.classList.add('disabled');
                    gmaps.removeAttribute('href');
                    gmaps.setAttribute('aria-disabled', 'true');
                    return;
                }
                const ll = w => `${w.latLng.lat.toFixed(6)},${w.latLng.lng.toFixed(6)}`;
                const via = wps.slice(1, -1).slice(0, 9).map(ll).join('|');
                gmaps.href = 'https://www.google.com/maps/dir/?api=1&travelmode=two-wheeler&dir_action=navigate' +
                    `&origin=${ll(wps[0])}&destination=${ll(wps[wps.length - 1])}` + (via ?
                        `&waypoints=${encodeURIComponent(via)}` : '');
                gmaps.classList.remove('disabled');
                gmaps.removeAttribute('aria-disabled');
            }

            control.on('routesfound', e => {
                if (fitNext) {
                    fitNext = false;
                    map.fitBounds(L.latLngBounds(e.routes[0].coordinates), {
                        paddingTopLeft: (innerWidth >= 900 ? [440, 30] : [30, 80]),
                        paddingBottomRight: [30, (innerWidth >= 900 ? 30 : $('sheet').offsetHeight +
                            30)]
                    });
                }
                setGmaps(!editable ? null : control.getWaypoints().filter(w => w.latLng));
                const s = e.routes[0].summary;
                let km = s.totalDistance / 1000,
                    menit = s.totalTime / 60;
                if (trip.dropAt) {
                    menit = (trip.dropAt - trip.pickAt) / 60000;
                    km = Math.max(km, trip.gpsKm);
                }
                setResult(km, menit);
            });
            control.on('routingerror', () => toast('Rute tidak ditemukan atau server sedang sibuk.'));

            // ---------- Simpan & riwayat (tetap ada walau halaman di-refresh) ----------
            const STATE_KEY = 'ojol_state',
                HIST_KEY = 'ojol_history';
            let restoring = false;
            const load = (k, d) => {
                try {
                    return JSON.parse(localStorage.getItem(k)) ?? d;
                } catch {
                    return d;
                }
            };
            const store = (k, v) => {
                try {
                    localStorage.setItem(k, JSON.stringify(v));
                } catch {}
            };
            const toLL = a => a ? L.latLng(a[0], a[1]) : null;
            const fromLL = ll => ll ? [ll.lat, ll.lng] : null;
            const isGps = () => !$('modeGps').classList.contains('hidden');
            const routeWps = () => control.getWaypoints().filter(w => w.latLng).map(w => fromLL(w.latLng));

            saveState = () => {
                if (restoring) return;
                store(STATE_KEY, {
                    mode: isGps() ? 'gps' : 'search',
                    start: $('startLoc').value,
                    end: $('endLoc').value,
                    picked: {
                        startLoc: fromLL(picked.startLoc),
                        endLoc: fromLL(picked.endLoc)
                    },
                    wps: routeWps(),
                    editable,
                    trip: trip.pickAt ? {
                        pick: fromLL(trip.pick),
                        pickAt: +trip.pickAt,
                        dropAt: trip.dropAt ? +trip.dropAt : null,
                        last: fromLL(trip.last),
                        gpsKm: trip.gpsKm
                    } : null
                });
            };

            function clearGps() {
                if (trip.pickMarker) map.removeLayer(trip.pickMarker);
                trip = {
                    pick: null,
                    pickAt: null,
                    dropAt: null,
                    last: null,
                    gpsKm: 0
                };
                $('pickVal').textContent = 'Belum dijemput';
                $('dropVal').textContent = 'Belum sampai';
                $('pickVal').classList.add('wait');
                $('dropVal').classList.add('wait');
                $('resetBtn').classList.add('hidden');
                $('dropBtn').classList.add('hidden');
                $('pickBtn').classList.remove('hidden');
            }

            // Order baru: order lama yang sudah ada hasilnya masuk riwayat, lalu semua dikosongkan
            function newOrder() {
                if (trip.pickAt && !trip.dropAt) return toast(
                    'Selesaikan perjalanan dulu dengan menekan "Sampai di sini".');
                if (lastKm > 0) {
                    const h = load(HIST_KEY, []);
                    h.unshift({
                        ts: Date.now(),
                        mode: isGps() ? 'gps' : 'search',
                        from: $('peekFrom').textContent,
                        to: $('peekTo').textContent,
                        km: lastKm,
                        menit: +$('waktuText').textContent || 0,
                        total: lastKm * num($('perKm')) + num($('extra')),
                        wps: routeWps()
                    });
                    store(HIST_KEY, h.slice(0, 100));
                    renderHistCount();
                    toast('Order lama disimpan ke riwayat.');
                }
                clearGps();
                control.setWaypoints([]);
                setGmaps(null);
                $('startLoc').value = '';
                $('endLoc').value = '';
                picked.startLoc = picked.endLoc = null;
                myLocPick = false;
                setEditable(true);
                clearResult();
                setSheet(false);
            }
            $('newBtn').onclick = newOrder;
            $('resetBtn').onclick = newOrder;

            function renderHistCount() {
                const n = load(HIST_KEY, []).length;
                $('histCount').textContent = n > 99 ? '99+' : n;
                $('histCount').classList.toggle('hidden', !n);
            }

            function viewOrder(o) {
                if (trip.pickAt && !trip.dropAt) return toast('Selesaikan perjalanan dulu.');
                closeHist();
                clearGps();
                switchMode(false);
                $('startLoc').value = o.mode === 'gps' ? 'Titik jemput (riwayat)' : o.from;
                $('endLoc').value = o.mode === 'gps' ? 'Titik sampai (riwayat)' : o.to;
                picked.startLoc = toLL(o.wps[0]);
                picked.endLoc = toLL(o.wps[o.wps.length - 1]);
                myLocPick = false;
                setEditable(true);
                fitNext = true;
                setSheet(true);
                control.setWaypoints(o.wps.map(toLL));
            }

            function renderHist() {
                const h = load(HIST_KEY, []),
                    list = $('histList');
                list.innerHTML = '';
                $('histClear').classList.toggle('hidden', !h.length);
                if (!h.length) {
                    list.innerHTML = '<div class="h-empty">Belum ada riwayat order.</div>';
                    return;
                }
                h.forEach((o, i) => {
                    const el = document.createElement('div');
                    el.className = 'h-item';
                    el.innerHTML =
                        '<div class="h-top"><span></span><span></span></div><div class="h-route"><div></div><div></div></div>' +
                        '<div class="h-foot"><div><strong></strong><small style="display:block;font-size:12px;color:var(--muted)"></small></div><div class="h-actions"></div></div>';
                    const [d, m] = el.querySelectorAll('.h-top span');
                    d.textContent = new Date(o.ts).toLocaleString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    m.textContent = o.mode === 'gps' ? '🛵 Antar langsung' : '🔍 Cari lokasi';
                    const [f, t] = el.querySelectorAll('.h-route div');
                    f.textContent = '🟢 ' + o.from;
                    t.textContent = '🔴 ' + o.to;
                    el.querySelector('strong').textContent = rupiah(o.total);
                    el.querySelector('small').textContent =
                        `${o.km.toFixed(1)} km, ${Math.round(o.menit)} menit`;
                    const acts = el.querySelector('.h-actions');
                    if (o.wps?.length >= 2) {
                        const b = document.createElement('button');
                        b.textContent = 'Lihat rute';
                        b.onclick = () => viewOrder(o);
                        acts.appendChild(b);
                    }
                    const del = document.createElement('button');
                    del.textContent = 'Hapus';
                    del.style.color = 'var(--red)';
                    del.onclick = () => {
                        const a = load(HIST_KEY, []);
                        a.splice(i, 1);
                        store(HIST_KEY, a);
                        renderHist();
                        renderHistCount();
                    };
                    acts.appendChild(del);
                    list.appendChild(el);
                });
            }
            const closeHist = () => $('history').classList.add('hidden');
            $('histBtn').onclick = () => {
                renderHist();
                $('history').classList.remove('hidden');
            };
            $('histClose').onclick = closeHist;
            $('history').onclick = e => {
                if (e.target.id === 'history') closeHist();
            };
            $('histClear').onclick = function() {
                if (this.dataset.sure) {
                    store(HIST_KEY, []);
                    renderHist();
                    renderHistCount();
                } else {
                    this.dataset.sure = '1';
                    this.textContent = 'Yakin hapus semua?';
                    setTimeout(() => {
                        delete this.dataset.sure;
                        this.textContent = 'Hapus semua';
                    }, 3000);
                    return;
                }
                delete this.dataset.sure;
                this.textContent = 'Hapus semua';
            };

            // Pulihkan order terakhir setelah refresh
            (function restore() {
                renderHistCount();
                const st = load(STATE_KEY, null);
                if (!st) return;
                restoring = true;
                $('startLoc').value = st.start ?? '';
                $('endLoc').value = st.end ?? '';
                picked.startLoc = toLL(st.picked?.startLoc);
                picked.endLoc = toLL(st.picked?.endLoc);
                if (st.mode === 'gps') switchMode(true);
                if (st.trip) {
                    trip = {
                        pick: toLL(st.trip.pick),
                        pickAt: new Date(st.trip.pickAt),
                        dropAt: st.trip.dropAt ? new Date(st.trip.dropAt) : null,
                        last: toLL(st.trip.last),
                        gpsKm: st.trip.gpsKm || 0
                    };
                    $('pickVal').textContent = 'Dijemput ' + jam(trip.pickAt);
                    $('pickVal').classList.remove('wait');
                    $('pickBtn').classList.add('hidden');
                    if (trip.dropAt) {
                        $('dropVal').textContent = 'Sampai ' + jam(trip.dropAt);
                        $('dropVal').classList.remove('wait');
                        $('resetBtn').classList.remove('hidden');
                    } else {
                        $('dropBtn').classList.remove('hidden');
                        trip.pickMarker = L.marker(trip.pick, {
                            icon: pin('#0B8A5A')
                        }).addTo(map);
                        map.setView(trip.pick, 15);
                    }
                }
                setEditable(st.editable !== false);
                restoring = false;
                if (st.wps?.length >= 2) {
                    fitNext = true;
                    control.setWaypoints(st.wps.map(toLL));
                }
                updatePeek();
            })();
        });
    </script>
</body>

</html>
