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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Schedule a Pickup - GreenCycle</title>
    <link rel="stylesheet" href="society-ui.css" />
    <script src="society-ui.js" defer></script>
</head>
<body class="gc-body">

    <header class="gc-header">
        <div class="gc-container gc-header-inner">
            <a href="indexx.php" class="gc-brand" aria-label="GreenCycle Home">
                <span class="gc-brand-icon" aria-hidden="true">♻</span>
                <span class="gc-brand-text">
                    GreenCycle
                    <small>Society E-Waste Care</small>
                </span>
            </a>

            <nav class="gc-nav-desktop" aria-label="Primary navigation">
                <a href="indexx.php" class="gc-nav-link">Home</a>
                <a href="pricing.php" class="gc-nav-link">Rates</a>
                <a href="track_rider_map.php" class="gc-nav-link">Track Rider</a>
                <a href="contact.php" class="gc-nav-link">Helpdesk</a>
                <a href="login.php" class="gc-nav-link">Login</a>
                <a href="pickup.php" class="gc-nav-cta">Book Pickup</a>
            </nav>

            <button type="button" class="gc-burger" data-gc-menu-toggle aria-expanded="false" aria-label="Toggle navigation menu">☰</button>
        </div>

        <div class="gc-drawer" data-gc-drawer>
            <div class="gc-drawer-links">
                <a href="indexx.php" class="gc-drawer-link">🏠 Home</a>
                <a href="pickup.php" class="gc-drawer-link cta">🚛 Book Doorstep Pickup</a>
                <a href="track_rider_map.php" class="gc-drawer-link">📍 Track Live Rider</a>
                <a href="pricing.php" class="gc-drawer-link">₹ Check Item Rates</a>
                <a href="contact.php" class="gc-drawer-link">☎ Society Helpdesk</a>
                <a href="login.php" class="gc-drawer-link">🔑 Resident Login / Sign Up</a>
            </div>
        </div>
    </header>

    <main class="gc-main">
        <section class="gc-page-banner center">
            <div class="gc-container">
                <h1>🚛 Schedule an E-Waste Pickup</h1>
                <p>It's easy, free, and great for your society and the planet.</p>
            </div>
        </section>

        <section class="gc-form-wrap">
            <div class="gc-form-card">
                <h2 style="font-size:1.35rem;font-weight:800;color:var(--gc-green);text-align:center;margin-bottom:22px;">Your Pickup Details</h2>

                <?php if ($success): ?>
                    <div class="gc-alert gc-alert-success" data-autodismiss><?= htmlspecialchars($success) ?></div>
                    <div class="gc-btn-group stack-mobile" style="margin-bottom:18px;">
                        <a href="track_rider_map.php" class="gc-btn gc-btn-amber" style="flex:1;">📍 Track Rider Location</a>
                        <a href="indexx.php" class="gc-btn gc-btn-outline" style="flex:1;">← Back to Home</a>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="gc-alert gc-alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="s-name">Full Name *</label>
                            <input class="gc-input" id="s-name" type="text" name="name" placeholder="Enter your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="s-email">Email *</label>
                            <input class="gc-input" id="s-email" type="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required />
                        </div>
                    </div>

                    <div class="gc-field">
                        <label for="s-phone">Phone *</label>
                        <input class="gc-input" id="s-phone" type="tel" name="phone" placeholder="Enter your phone for rider coordination" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required />
                    </div>

                    <div class="gc-field">
                        <label for="s-address">Flat / Wing / Society Address *</label>
                        <textarea class="gc-textarea" id="s-address" name="address" placeholder="e.g., Flat 304, B-Wing, Green Park Society, Near Landmark" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>

                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="s-city">City *</label>
                            <input class="gc-input" id="s-city" type="text" name="city" placeholder="e.g., Nagpur" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="s-pincode">Pincode *</label>
                            <input class="gc-input" id="s-pincode" type="text" name="pincode" placeholder="e.g., 440001" value="<?= htmlspecialchars($_POST['pincode'] ?? '') ?>" required />
                        </div>
                    </div>

                    <hr class="gc-divider" />

                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="s-item-type">E-Waste Type *</label>
                            <select class="gc-select" id="s-item-type" name="item_type" required>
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
                        <div class="gc-field">
                            <label for="s-qty">Quantity *</label>
                            <input class="gc-input" id="s-qty" type="number" name="item_quantity" min="1" placeholder="e.g., 3" value="<?= htmlspecialchars($_POST['item_quantity'] ?? '') ?>" required />
                        </div>
                    </div>

                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="s-date">Preferred Date *</label>
                            <input class="gc-input" id="s-date" type="date" name="preferred_date" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['preferred_date'] ?? '') ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="s-slot">Preferred Time *</label>
                            <select class="gc-select" id="s-slot" name="preferred_time_slot" required>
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

                    <button type="submit" class="gc-btn gc-btn-primary gc-btn-block" style="margin-top:8px;">
                        🚛 Request Pickup
                    </button>
                </form>
            </div>
        </section>
    </main>

    <footer class="gc-footer">
        <div class="gc-container gc-footer-inner">
            <span>♻ <strong>GreenCycle</strong> E-Waste Management · Nagpur Society Desk</span>
            <span>Mon–Fri: 9 AM–6 PM · Sat: 9 AM–2 PM · <a href="tel:+919322741210">+91 9322741210</a></span>
        </div>
    </footer>

    <nav class="gc-bottom-nav" aria-label="Mobile quick navigation">
        <a href="indexx.php" class="gc-bottom-link"><span class="gc-b-icon">🏠</span>Home</a>
        <a href="pricing.php" class="gc-bottom-link"><span class="gc-b-icon">₹</span>Rates</a>
        <a href="pickup.php" class="gc-bottom-link book active"><span class="gc-b-icon">🚛</span>Book</a>
        <a href="track_rider_map.php" class="gc-bottom-link"><span class="gc-b-icon">📍</span>Track</a>
        <a href="contact.php" class="gc-bottom-link"><span class="gc-b-icon">☎</span>Help</a>
    </nav>

</body>
</html>
