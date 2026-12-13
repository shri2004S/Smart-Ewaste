<?php
session_start();
if(!isset($_SESSION['rider_id'])){
    header("Location: driver_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Driver Dashboard</title></head>
<body>

<h2>Welcome <?php echo $_SESSION['rider_name']; ?> 👋</h2>

<a href="rider_share_location.html">Start Live Location Sharing</a>
<br><br>
<a href="logout.php">Logout</a>

</body>
</html>
