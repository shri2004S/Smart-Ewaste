<?php
session_start();
include "cofig.php";

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Invalid request ID";
    header("Location: admin.php");
    exit();
}

$requestId = intval($_GET['id']);

// Fetch the pickup request details
$stmt = $conn->prepare("SELECT * FROM pickup_requests WHERE id = ?");
$stmt->bind_param("i", $requestId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Pickup request not found";
    header("Location: admin.php");
    exit();
}

$request = $result->fetch_assoc();
$stmt->close();

// Check if already accepted
if (strtolower($request['status']) !== 'pending') {
    $_SESSION['error'] = "This request has already been processed";
    header("Location: admin.php");
    exit();
}

// Update status to 'accepted'
$stmt = $conn->prepare("UPDATE pickup_requests SET status = 'accepted', updated_at = NOW() WHERE id = ?");
$stmt->bind_param("i", $requestId);

if ($stmt->execute()) {
    $_SESSION['success'] = "Pickup request accepted successfully!";
    
    // Prepare WhatsApp message
    $phone = $request['phone'];
    $name = $request['name'];
    $preferredDate = $request['preferred_date'];
    $timeSlot = $request['preferred_time_slot'];
    $address = $request['address'];
    $city = $request['city'];
    $itemType = $request['item_type'] ?? 'E-Waste';
    
    // Clean phone number (remove spaces, dashes, and ensure it has country code)
    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
    
    // Add country code if not present (assuming India +91)
    if (strlen($cleanPhone) == 10) {
        $cleanPhone = '91' . $cleanPhone;
    }
    
    // Create WhatsApp message
    $message = "Hello *{$name}*! 👋\n\n";
    $message .= "✅ *Your E-Waste Pickup Request Has Been Accepted!*\n\n";
    $message .= "📋 *Pickup Details:*\n";
    $message .= "📅 Date: *{$preferredDate}*\n";
    $message .= "⏰ Time Slot: *{$timeSlot}*\n";
    $message .= "📦 Item Type: *{$itemType}*\n";
    $message .= "📍 Address: {$address}, {$city}\n\n";
    $message .= "🚛 Our team will arrive at your location on the scheduled date and time.\n\n";
    $message .= "Thank you for choosing *GreenCycle* for responsible e-waste disposal! 🌱♻️\n\n";
    $message .= "For any queries, feel free to reply to this message.";
    
    // URL encode the message
    $encodedMessage = urlencode($message);
    
    // Create WhatsApp Web URL
    $whatsappUrl = "https://web.whatsapp.com/send?phone={$cleanPhone}&text={$encodedMessage}";
    
    // For mobile detection, you can use WhatsApp mobile URL
    // Uncomment below if you want to detect mobile devices
    // $whatsappUrl = "https://wa.me/{$cleanPhone}?text={$encodedMessage}";
    
    $stmt->close();
    
    // Redirect to admin page and then open WhatsApp in a new tab
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Redirecting...</title>
        <script>
            // Open WhatsApp in a new tab
            window.open('<?php echo $whatsappUrl; ?>', '_blank');
            
            // Redirect back to admin page after a short delay
            setTimeout(function() {
                window.location.href = 'admin.php';
            }, 1000);
        </script>
    </head>
    <body>
        <p>Opening WhatsApp... You will be redirected shortly.</p>
        <p>If WhatsApp doesn't open, <a href="<?php echo $whatsappUrl; ?>" target="_blank">click here</a></p>
    </body>
    </html>
    <?php
    exit();
} else {
    $_SESSION['error'] = "Failed to accept pickup request";
    $stmt->close();
    header("Location: admin.php");
    exit();
}
?>