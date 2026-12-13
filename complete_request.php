<?php
session_start();
include "cofig.php";

// ✅ Validate Request
if(!isset($_GET['id']) || !isset($_POST['weight'])){
    $_SESSION['error'] = "Invalid request.";
    header("Location: admin_pickup_requests.php");
    exit();
}

$id = intval($_GET['id']);
$weight = floatval($_POST['weight']);

// ✅ Fetch request details
$stmt = $conn->prepare("SELECT name, email, phone, item_type FROM pickup_requests WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if(!$data){
    $_SESSION['error'] = "Request not found.";
    header("Location: admin_pickup_requests.php");
    exit();
}

$userName = $data['name'];
$userEmail = $data['email'];
$userPhone = preg_replace('/\D/', '', $data['phone']);
$itemType = $data['item_type'];

// ✅ Calculate Amount (₹50 per kg - adjust as needed)
$ratePerKg = 50;
$totalPrice = $weight * $ratePerKg;
$profitAmount = $totalPrice * 0.20; // 20% profit margin

// ✅ Update status to Completed and store weight & amount
$stmt2 = $conn->prepare("UPDATE pickup_requests SET status='Completed', weight_kg=?, total_price=?, profit_amount=? WHERE id=?");
$stmt2->bind_param("dddi", $weight, $totalPrice, $profitAmount, $id);
$stmt2->execute();
$stmt2->close();

// ✅ Send Email
$subject = "Pickup Completed - Payment Bill";
$message = "Hello $userName,\n\nYour pickup has been completed.\n\n--- BILL DETAILS ---\nItem Type: $itemType\nWeight: $weight KG\nRate: Rs. $ratePerKg per KG\nTotal Amount: Rs. " . number_format($totalPrice, 2) . "\n\nThank You 🌱 GreenCycle Team";

$headers = "From: no-reply@yourdomain.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
@mail($userEmail, $subject, $message, $headers);

// ✅ WhatsApp Message with FULL BILL DETAILS
$whMessage = urlencode(
"*GreenCycle E-Waste Management* 🌿

Hello *$userName*,

Your pickup is *COMPLETED* ✅

━━━━━━━━━━━━━━━━━
📋 *BILL DETAILS*
━━━━━━━━━━━━━━━━━

🆔 Bill ID: #$id
📱 Item Type: $itemType
⚖️ Weight: $weight KG
💰 Rate: Rs. $ratePerKg per KG

━━━━━━━━━━━━━━━━━
💵 *TOTAL AMOUNT*
━━━━━━━━━━━━━━━━━

*Rs. " . number_format($totalPrice, 2) . "*

━━━━━━━━━━━━━━━━━

Thank You for choosing GreenCycle! 🌱

_For any queries, contact us._"
);

$redirectWhatsAppURL = "https://wa.me/$userPhone?text=$whMessage";

// ✅ Set success message and redirect to WhatsApp
$_SESSION['success'] = "Pickup completed! Bill sent via WhatsApp.";
header("Location: $redirectWhatsAppURL");
exit();
?>