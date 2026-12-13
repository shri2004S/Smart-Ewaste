<?php
session_start();
include "cofig.php";



if(!isset($_GET['id'])){
    $_SESSION['error'] = "Invalid request.";
    header("Location: admin.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("UPDATE pickup_requests SET status='Cancelled' WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

$_SESSION['success'] = "Pickup request cancelled.";
header("Location: admin.php");
exit();
?>
