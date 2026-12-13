<?php
// --- BACKEND PHP LOGIC ---
require_once 'cofig.php'; // ✅ Correct DB connection file

$success = '';
$error = '';

// ✅ Make sure connection is valid
if (!$conn) {
    $error = "FATAL ERROR: Database connection failed.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $pincode = trim($_POST['pincode']);
    $item_type = trim($_POST['item_type']);
    $item_quantity = trim($_POST['item_quantity']);
    $preferred_date = trim($_POST['preferred_date']);
    $preferred_time_slot = trim($_POST['preferred_time_slot']);

    // ✅ Validation
    if (
        empty($name) || empty($email) || empty($phone) || empty($address) ||
        empty($city) || empty($pincode) || empty($item_type) ||
        empty($item_quantity) || empty($preferred_date) || empty($preferred_time_slot)
    ) {
        $error = "Please fill in all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif ($item_quantity <= 0) {
        $error = "Item quantity must be at least 1.";
    } else {

        // ✅ Correct Insert Query
        $sql = "INSERT INTO pickup_requests 
        (name, email, phone, address, city, pincode, item_type, item_quantity, preferred_date, preferred_time_slot) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {

            // ✅ Correct bind_param sequence
            $stmt->bind_param("sssssssiss",
                $name, $email, $phone, $address, $city, $pincode,
                $item_type, $item_quantity, $preferred_date, $preferred_time_slot
            );

            if ($stmt->execute()) {
                $success = "✅ Pickup scheduled successfully! We will contact you soon.";
                $_POST = array(); // Clear form after submit
            } else {
                $error = "Database execution error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error = "Database prepare error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule a Pickup - GreenCycle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ✅ All your original UI - unchanged */
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f8f9fa; }

header { background: #4a7c59; color: white; padding: 1rem 5%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
.logo { font-size: 1.8rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
nav ul { list-style: none; display: flex; gap: 30px; }
nav a { color: white; text-decoration: none; font-weight: 500; transition: all 0.3s; }
nav a:hover { color: #b2dfb5; }

.page-header { background: #4a7c59; color: white; padding: 60px 5%; text-align: center; }
.page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
.page-header p { font-size: 1.2rem; }

.form-section { padding: 60px 5%; max-width: 800px; margin: 0 auto; }
.pickup-form { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
.pickup-form h2 { color: #4a7c59; margin-bottom: 30px; font-size: 2rem; text-align: center; }

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; }
.form-group input, .form-group textarea, .form-group select {
    width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px;
}
.alert { padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
.alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
.alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
.submit-btn { width: 100%; padding: 14px; background: #4a7c59; color: white; border: none; border-radius: 30px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: 0.3s; }
.submit-btn:hover { background: #3d6a4b; transform: translateY(-2px); }
footer { background: #2c3e50; color: white; padding: 30px 5%; text-align: center; margin-top: 60px; }
@media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<header>
    <div class="header-content">
        <div class="logo"><i class="fas fa-recycle"></i> GreenCycle</div>
        <nav>
            <ul>
                <li><a href="indexx.php">Home</a></li>
                <li><a href="schedule.php">Schedule Pickup</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="page-header">
    <h1>Schedule an E-Waste Pickup</h1>
    <p>It's easy, free, and great for the planet. Thank you!</p>
</section>

<section class="form-section">
    <div class="pickup-form">
        <h2>Your Pickup Details</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-row">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" value="<?= $_POST['name'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="<?= $_POST['email'] ?? '' ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Phone *</label>
                <input type="tel" name="phone" value="<?= $_POST['phone'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <label>Pickup Address *</label>
                <textarea name="address" required><?= $_POST['address'] ?? '' ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>City *</label>
                    <input type="text" name="city" value="<?= $_POST['city'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Pincode *</label>
                    <input type="text" name="pincode" value="<?= $_POST['pincode'] ?? '' ?>" required>
                </div>
            </div>

            <hr>

            <div class="form-row">
                <div class="form-group">
                    <label>E-Waste Type *</label>
                    <select name="item_type" required>
                        <option value="">Select</option>
                        <?php
                        $types = ["Smartphones", "Laptops", "TVs", "Appliances", "Accessories", "Other"];
                        foreach ($types as $type) {
                            $sel = (($_POST['item_type'] ?? '') == $type) ? "selected" : "";
                            echo "<option value=\"$type\" $sel>$type</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity *</label>
                    <input type="number" name="item_quantity" min="1" value="<?= $_POST['item_quantity'] ?? '' ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Preferred Date *</label>
                    <input type="date" name="preferred_date" min="<?= date('Y-m-d') ?>" value="<?= $_POST['preferred_date'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Preferred Time *</label>
                    <select name="preferred_time_slot" required>
                        <option value="">Select</option>
                        <?php
                        $slots = ["09AM-12PM", "12PM-03PM", "03PM-06PM"];
                        foreach ($slots as $slot) {
                            $sel = (($_POST['preferred_time_slot'] ?? '') == $slot) ? "selected" : "";
                            echo "<option value=\"$slot\" $sel>$slot</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-truck"></i> Request Pickup
            </button>

        </form>
    </div>
</section>

<footer>
    <p>&copy; 2025 GreenCycle. All rights reserved.</p>
</footer>

</body>
</html>
