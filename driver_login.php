<?php
session_start();
include "cofig.php";

if(isset($_POST['login'])){
    $phone = $_POST['phone'];

    $q = $conn->query("SELECT * FROM riders WHERE rider_phone='$phone'");
    
    if($q->num_rows == 1){
        $r = $q->fetch_assoc();
        
        // ✅ SESSION SET (Driver login झाल्यावर admin.php access करू शकतो)
        $_SESSION['admin_email'] = $r['rider_phone']; 
        $_SESSION['admin_name'] = $r['rider_name'];
        
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid Phone Number!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Driver Login</title></head>
<body>

<h2>Driver Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="phone" placeholder="Enter Phone Number" required>
    <button type="submit" name="login">Login</button>
</form>

</body>
</html>
