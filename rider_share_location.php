<!DOCTYPE html>
<html>
<body>
<h3>📍 Sharing Live Location...</h3>

<script>
let rider_id = 1; // ज्या pickup boy ला assign केलं तो ID

function sendLocation() {
  if(navigator.geolocation){
    navigator.geolocation.getCurrentPosition(position => {
      let lat = position.coords.latitude;
      let lng = position.coords.longitude;

      fetch("update_location.php?id="+rider_id+"&lat="+lat+"&lng="+lng);
    });
  }
}

setInterval(sendLocation, 5000); // प्रत्येक 5 सेकंदांनी भेजो
</script>

</body>
</html>
