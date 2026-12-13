<?php
include "cofig.php";
$rider_id = 1;
$q = $conn->query("SELECT * FROM rider_location WHERE id='$rider_id'");
$d = $q->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<body>

<h2>Rider Live Location</h2>

<p><b>Latitude:</b> <?php echo $d['latitude']; ?></p>
<p><b>Longitude:</b> <?php echo $d['longitude']; ?></p>
<p><b>Last Updated:</b> <?php echo $d['last_update']; ?></p>

<meta http-equiv="refresh" content="4">
<!-- हा page दर 4 सेकंदांनी auto refresh होईल -->

</body>
</html>
