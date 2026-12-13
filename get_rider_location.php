<?php
include "cofig.php";
$id = $_GET['rider_id'];

$q = $conn->query("SELECT * FROM rider_location WHERE id='$id'");
$d = $q->fetch_assoc();

echo json_encode(["lat"=>$d['latitude'], "lng"=>$d['longitude']]);
?>
