<?php
include "cofig.php"; // DB Connection

$rider_id = 1; // ✅ ज्या Rider ला Track करायचं आहे तो ID

$q = $conn->query("SELECT * FROM rider_location WHERE id='$rider_id'");
$d = ($q && $q->num_rows > 0) ? $q->fetch_assoc() : null;

$lat = isset($d['latitude']) ? floatval($d['latitude']) : 21.1280;
$lng = isset($d['longitude']) ? floatval($d['longitude']) : 79.0859;
$last_update = $d['last_update'] ?? 'Waiting for live update';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Track Live Rider - GreenCycle</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="society-ui.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="society-ui.js" defer></script>
    <style>
        .gc-rider-marker {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #1b5e3a;
            color: #fff;
            font-weight: 800;
            font-size: 12px;
            padding: 7px 12px;
            border-radius: 999px;
            white-space: nowrap;
            box-shadow: 0 0 0 8px rgba(27, 94, 58, 0.2), 0 6px 14px rgba(0, 0, 0, 0.22);
        }
    </style>
</head>
<body class="gc-body">

    <header class="gc-header">
        <div class="gc-container gc-header-inner">
            <a href="indexx.php" class="gc-brand" aria-label="GreenCycle Home">
                <span class="gc-brand-icon" aria-hidden="true">♻</span>
                <span class="gc-brand-text">
                    GreenCycle
                    <small>Society E-Waste Care</small>
                </span>
            </a>

            <nav class="gc-nav-desktop" aria-label="Primary navigation">
                <a href="indexx.php" class="gc-nav-link">Home</a>
                <a href="pricing.php" class="gc-nav-link">Rates</a>
                <a href="track_rider_map.php" class="gc-nav-link active">Track Rider</a>
                <a href="contact.php" class="gc-nav-link">Helpdesk</a>
                <a href="login.php" class="gc-nav-link">Login</a>
                <a href="pickup.php" class="gc-nav-cta">Book Pickup</a>
            </nav>

            <button type="button" class="gc-burger" data-gc-menu-toggle aria-expanded="false" aria-label="Toggle navigation menu">☰</button>
        </div>

        <div class="gc-drawer" data-gc-drawer>
            <div class="gc-drawer-links">
                <a href="indexx.php" class="gc-drawer-link">🏠 Home</a>
                <a href="pickup.php" class="gc-drawer-link cta">🚛 Book Doorstep Pickup</a>
                <a href="track_rider_map.php" class="gc-drawer-link">📍 Track Live Rider</a>
                <a href="pricing.php" class="gc-drawer-link">₹ Check Item Rates</a>
                <a href="contact.php" class="gc-drawer-link">☎ Society Helpdesk</a>
                <a href="login.php" class="gc-drawer-link">🔑 Resident Login / Sign Up</a>
            </div>
        </div>
    </header>

    <main class="gc-main">
        <section class="gc-page-banner">
            <div class="gc-container gc-page-banner-row">
                <div>
                    <h1>📍 Live Pickup Rider Location</h1>
                    <p>See where our society collection rider is right now (auto-updates every 4 seconds).</p>
                </div>
                <span class="gc-live-pill" id="live-pill">
                    <span class="gc-live-dot" id="live-dot"></span>
                    <span id="live-text">Live Tracking Active</span>
                </span>
            </div>
        </section>

        <div class="gc-container">
            <div class="gc-track-grid">
                <!-- Map Card -->
                <div class="gc-card" style="padding:14px;">
                    <div class="gc-map-box">
                        <div id="map" class="gc-map" aria-label="Live rider map"></div>
                        <button type="button" class="gc-map-btn" id="recenter-btn">⌖ Center on Rider</button>
                    </div>
                    <div class="gc-map-footer">
                        <span>Map auto-refreshes every 4 seconds using OpenStreetMap.</span>
                        <button type="button" id="refresh-btn" class="gc-btn gc-btn-soft" style="min-height:36px;padding:6px 14px;font-size:0.8rem;">⟳ Refresh Now</button>
                    </div>
                </div>

                <!-- Rider Status Panel -->
                <div class="gc-side-stack">
                    <div class="gc-card">
                        <h2 style="font-size:1.05rem;font-weight:800;margin-bottom:8px;">Rider Status</h2>
                        <div class="gc-stat-row">
                            <span>Connection</span>
                            <strong id="status-conn" style="color:#15803d;">● Live</strong>
                        </div>
                        <div class="gc-stat-row">
                            <span>Assigned Rider</span>
                            <strong>Rider #<?php echo intval($rider_id); ?></strong>
                        </div>
                        <div class="gc-stat-row">
                            <span>Auto-Refresh</span>
                            <strong>Every 4 sec</strong>
                        </div>
                        <div class="gc-stat-row">
                            <span>Last Updated</span>
                            <strong id="status-updated"><?php echo htmlspecialchars($last_update); ?></strong>
                        </div>
                        <div class="gc-stat-row">
                            <span>Latitude</span>
                            <span class="gc-mono" id="status-lat"><?php echo number_format($lat, 5, '.', ''); ?></span>
                        </div>
                        <div class="gc-stat-row">
                            <span>Longitude</span>
                            <span class="gc-mono" id="status-lng"><?php echo number_format($lng, 5, '.', ''); ?></span>
                        </div>
                    </div>

                    <div class="gc-tip">
                        <strong>💡 Helpful Tip for Residents</strong>
                        Please keep your e-waste items ready near your flat door or society security gate during your chosen pickup slot.
                    </div>

                    <div class="gc-card" style="display:grid;gap:10px;">
                        <a href="tel:+919322741210" class="gc-btn gc-btn-amber gc-btn-block">☎ Call Helpdesk (+91 9322741210)</a>
                        <a href="pickup.php" class="gc-btn gc-btn-soft gc-btn-block">🚛 Schedule a Pickup</a>
                        <a href="indexx.php" class="gc-btn gc-btn-outline gc-btn-block">← Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="gc-footer">
        <div class="gc-container gc-footer-inner">
            <span>♻ <strong>GreenCycle</strong> E-Waste Management · Nagpur Society Desk</span>
            <span>Mon–Fri: 9 AM–6 PM · Sat: 9 AM–2 PM · <a href="tel:+919322741210">+91 9322741210</a></span>
        </div>
    </footer>

    <nav class="gc-bottom-nav" aria-label="Mobile quick navigation">
        <a href="indexx.php" class="gc-bottom-link"><span class="gc-b-icon">🏠</span>Home</a>
        <a href="pricing.php" class="gc-bottom-link"><span class="gc-b-icon">₹</span>Rates</a>
        <a href="pickup.php" class="gc-bottom-link book"><span class="gc-b-icon">🚛</span>Book</a>
        <a href="track_rider_map.php" class="gc-bottom-link active"><span class="gc-b-icon">📍</span>Track</a>
        <a href="contact.php" class="gc-bottom-link"><span class="gc-b-icon">☎</span>Help</a>
    </nav>

    <script>
        var currentLat = <?php echo json_encode($lat); ?>;
        var currentLng = <?php echo json_encode($lng); ?>;
        var riderId = <?php echo json_encode(intval($rider_id)); ?>;

        var map = L.map('map').setView([currentLat, currentLng], 15);

        // Free OpenStreetMap Tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var riderIcon = L.divIcon({
            className: '',
            html: '<div class="gc-rider-marker">🛵 Rider #' + riderId + '</div>',
            iconSize: [108, 34],
            iconAnchor: [54, 17]
        });

        var marker = L.marker([currentLat, currentLng], { icon: riderIcon }).addTo(map);

        function setConnectionState(isLive, label) {
            var dot = document.getElementById('live-dot');
            var text = document.getElementById('live-text');
            var conn = document.getElementById('status-conn');
            if (isLive) {
                dot.classList.remove('offline');
                text.textContent = label || 'Live Tracking Active';
                conn.textContent = '● Live';
                conn.style.color = '#15803d';
            } else {
                dot.classList.add('offline');
                text.textContent = label || 'Reconnecting...';
                conn.textContent = '● Delayed';
                conn.style.color = '#b45309';
            }
        }

        // Update marker every 4 seconds
        function refreshLocation() {
            fetch("get_rider_location.php?rider_id=" + riderId, { cache: "no-store" })
                .then(function (res) {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(function (loc) {
                    var lat = parseFloat(loc.lat);
                    var lng = parseFloat(loc.lng);
                    if (isNaN(lat) || isNaN(lng)) {
                        setConnectionState(false, 'Waiting for GPS');
                        return;
                    }
                    currentLat = lat;
                    currentLng = lng;
                    marker.setLatLng([lat, lng]);
                    map.panTo([lat, lng]);
                    document.getElementById('status-lat').textContent = lat.toFixed(5);
                    document.getElementById('status-lng').textContent = lng.toFixed(5);
                    document.getElementById('status-updated').textContent = new Date().toLocaleTimeString();
                    setConnectionState(true, 'Live Tracking Active');
                })
                .catch(function () {
                    setConnectionState(false, 'Connection delayed');
                });
        }

        document.getElementById('recenter-btn').addEventListener('click', function () {
            map.setView([currentLat, currentLng], 15, { animate: true });
        });

        document.getElementById('refresh-btn').addEventListener('click', refreshLocation);

        setInterval(refreshLocation, 4000); // ✅ Auto-refresh every 4s
    </script>

</body>
</html>
