<?php
session_start();
include "cofig.php"; // Database Connection

// ✅ Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $item_type = $_POST['item_type'];
    $preferred_date = $_POST['preferred_date'];
    $preferred_time_slot = $_POST['preferred_time_slot'];

    // ✅ Insert request into database with status "pending"
    $stmt = $conn->prepare("INSERT INTO pickup_requests 
        (name, phone, email, city, address, state, pincode, item_type, preferred_date, preferred_time_slot, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("ssssssssss", $name, $phone, $email, $city, $address, $state, $pincode, $item_type, $preferred_date, $preferred_time_slot);

    if ($stmt->execute()) {

        // ✅ Send "Request Received" Email
        $subject = "✅ Pickup Request Received - GreenCycle";

        $message = "
Hello $name,

🌱 Thank you for submitting your pickup request at GreenCycle!

We have received your details and our team will review your request shortly.

📅 Requested Pickup Date: $preferred_date
⏰ Time Slot: $preferred_time_slot
📍 City: $city

Once your request is accepted by admin, we will notify you with the confirmation email.

Thank you for helping keep the environment clean! ♻

Regards,  
GreenCycle Team
";

        $headers = "From: greencyclecare@gmail.com";

        mail($email, $subject, $message, $headers);

        $_SESSION['success'] = "Your pickup request was submitted successfully ✅";
        header("Location: thank_you.php");
        exit();
    } 
    else {
        $_SESSION['error'] = "Something went wrong. Please try again.";
        header("Location: pickup_form.php");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
