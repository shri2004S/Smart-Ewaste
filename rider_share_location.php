<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Rider Live Location Sharing - GreenCycle</title>
    <link rel="stylesheet" href="society-ui.css" />
    <script src="society-ui.js" defer></script>
</head>
<body class="gc-body" style="padding-bottom:0;">

    <header class="gc-header">
        <div class="gc-container gc-header-inner">
            <a href="indexx.php" class="gc-brand">
                <span class="gc-brand-icon" aria-hidden="true">♻</span>
                <span class="gc-brand-text">
                    GreenCycle
                    <small>Rider GPS Panel</small>
                </span>
            </a>
            <a href="track_rider_map.php" class="gc-nav-cta">View Live Map</a>
        </div>
    </header>

    <main class="gc-auth-wrap">
        <div class="gc-auth-card" style="text-align:center;">
            <div class="gc-auth-icon" aria-hidden="true">🛵</div>
            <h1 style="font-size:1.4rem;font-weight:800;margin-bottom:6px;">Sharing Live Location</h1>
            <p style="font-size:0.88rem;color:var(--gc-muted);margin-bottom:18px;">Keep this page open while traveling to the society so residents can track your arrival.</p>

            <div style="margin-bottom:18px;">
                <span class="gc-live-pill" style="background:var(--gc-green-soft);color:var(--gc-green);">
                    <span class="gc-live-dot" id="gps-dot"></span>
                    <span id="gps-status">Requesting GPS access…</span>
                </span>
            </div>

            <div class="gc-card" style="text-align:left;margin-bottom:16px;">
                <div class="gc-stat-row"><span>Rider ID</span><strong>#1</strong></div>
                <div class="gc-stat-row"><span>Update Interval</span><strong>Every 5 sec</strong></div>
                <div class="gc-stat-row"><span>Latitude</span><span class="gc-mono" id="gps-lat">—</span></div>
                <div class="gc-stat-row"><span>Longitude</span><span class="gc-mono" id="gps-lng">—</span></div>
                <div class="gc-stat-row"><span>Last Sent</span><strong id="gps-time">—</strong></div>
            </div>

            <div style="display:grid;gap:10px;">
                <button type="button" class="gc-btn gc-btn-primary gc-btn-block" onclick="sendLocation()">⟳ Send Location Now</button>
                <a href="track_rider_map.php" class="gc-btn gc-btn-outline gc-btn-block">📍 Open Resident Tracking Map</a>
            </div>
        </div>
    </main>

    <script>
        let rider_id = 1; // ज्या pickup boy ला assign केलं तो ID

        function sendLocation() {
            var dot = document.getElementById("gps-dot");
            var statusEl = document.getElementById("gps-status");

            if (!navigator.geolocation) {
                dot.classList.add("offline");
                statusEl.textContent = "GPS not supported on this device";
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    let lat = position.coords.latitude;
                    let lng = position.coords.longitude;

                    document.getElementById("gps-lat").textContent = lat.toFixed(5);
                    document.getElementById("gps-lng").textContent = lng.toFixed(5);

                    fetch("update_location.php?id=" + rider_id + "&lat=" + lat + "&lng=" + lng)
                        .then(function () {
                            dot.classList.remove("offline");
                            statusEl.textContent = "Sharing Live GPS";
                            document.getElementById("gps-time").textContent = new Date().toLocaleTimeString();
                        })
                        .catch(function () {
                            dot.classList.add("offline");
                            statusEl.textContent = "Upload failed — retrying…";
                        });
                },
                function () {
                    dot.classList.add("offline");
                    statusEl.textContent = "Please allow location permission";
                }
            );
        }

        sendLocation();
        setInterval(sendLocation, 5000); // प्रत्येक 5 सेकंदांनी भेजो
    </script>

</body>
</html>
