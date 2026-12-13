<?php
include "cofig.php"; // DB Connection

$rider_id = 1; // ✅ ज्या Rider ला Track करायचं आहे तो ID

$q = $conn->query("SELECT * FROM rider_location WHERE id='$rider_id'");
$d = $q->fetch_assoc();

$lat = $d['latitude'];
$lng = $d['longitude'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Live Rider Tracking Map</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 15px;
        }
        #map {
            height: 550px;
            width: 100%;
            border-radius: 10px;
            border: 2px solid #666;
        }
    </style>
</head>
<body>

<h2>📍 Rider Live Location</h2>

<div id="map"></div>

<script>
let map = L.map('map').setView([<?php echo $lat; ?>, <?php echo $lng; ?>], 15);

// Free OpenStreetMap Tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

// Rider marker
let marker = L.marker([<?php echo $lat; ?>, <?php echo $lng; ?>]).addTo(map);

// Update marker every 4 seconds
function refreshLocation(){
    fetch("get_rider_location.php?rider_id=<?php echo $rider_id; ?>")
    .then(res => res.json())
    .then(loc => {
        marker.setLatLng([loc.lat, loc.lng]);
        map.setView([loc.lat, loc.lng]);
    });
}

setInterval(refreshLocation, 4000); // ✅ Auto-refresh every 4s
</script>

</body>
</html>
