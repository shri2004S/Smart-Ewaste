<?php
session_start();
include "cofig.php";



$email = $_SESSION['admin_email'];
$result = $conn->query("SELECT * FROM admin_users WHERE email='$email'");
$admin = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
<h2>Admin Profile</h2>
<hr>

<p><strong>Email:</strong> <?php echo $admin['email']; ?></p>
<p><strong>Password (stored encrypted):</strong> <?php echo $admin['password']; ?></p>

<a href="admin.php" class="btn btn-primary">Back to Dashboard</a>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

</body>
</html>
