<?php
include "cofig.php";

$id = $_GET['id'];
$lat = $_GET['lat'];
$lng = $_GET['lng'];

$conn->query("REPLACE INTO rider_location (id, latitude, longitude) VALUES ('$id', '$lat', '$lng')");
echo "OK";
?>
