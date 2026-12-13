<?php
include "cofig.php";

$request_id = $_POST['request_id'];
$rider_id = $_POST['rider_id'];

$conn->query("UPDATE pickup_requests SET assigned_rider_id='$rider_id', status='Accepted' WHERE id='$request_id'");

header("Location: admin_pickup_requests.php");
exit();
?>
