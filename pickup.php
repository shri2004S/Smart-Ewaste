<?php
// --- BACKEND PHP LOGIC ---
require_once 'cofig.php'; // CORRECTED: The filename is 'config.php'
$success = '';
$error = '';

// Check if the database connection is valid
if (!$conn) {
    $error = "FATAL ERROR: Database connection failed. Please check your cofig.php file.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
    // Collect all the form data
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

    // Simple validation
    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($city) || empty($pincode) || empty($item_type) || empty($item_quantity) || empty($preferred_date) || empty($preferred_time_slot)) {
        $error = "Please fill in all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif ($item_quantity <= 0) {
        $error = "Item quantity must be at least 1.";
    } else {
        // Prepare to insert the data into the database
        $sql = "INSERT INTO pickup_requests (name, email, phone, address, city, pincode, item_type, item_quantity, preferred_date, preferred_time_slot) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("ssssssisss", $name, $email, $phone, $address, $city, $pincode, $item_type, $item_quantity, $preferred_date, $preferred_time_slot);

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                $success = "Pickup scheduled successfully! We will contact you soon to confirm the details.";
                $_POST = array(); // Clear form data on success
            } else {
                // This new line will tell us the EXACT database error
                $error = "Oops! Something went wrong. Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            // This new line will also tell us the EXACT database error
            $error = "Database error: Could not prepare the statement. Error: " . $conn->error;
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
                    <div class="gc-alert gc-alert-success" data-autodismiss><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="gc-alert gc-alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="schedule.php">
                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="name">Full Name *</label>
                            <input class="gc-input" type="text" id="name" name="name" placeholder="Enter your full name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="email">Email Address *</label>
                            <input class="gc-input" type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required />
                        </div>
                    </div>

                    <div class="gc-field">
                        <label for="phone">Phone Number *</label>
                        <input class="gc-input" type="tel" id="phone" name="phone" placeholder="Enter your phone for rider coordination" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required />
                    </div>

                    <div class="gc-field">
                        <label for="address">Flat / Wing / Society Address *</label>
                        <textarea class="gc-textarea" id="address" name="address" placeholder="e.g., Flat 304, B-Wing, Green Park Society, Near Landmark" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    </div>

                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="city">City *</label>
                            <input class="gc-input" type="text" id="city" name="city" placeholder="e.g., Nagpur" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="pincode">Pincode *</label>
                            <input class="gc-input" type="text" id="pincode" name="pincode" placeholder="e.g., 440001" value="<?php echo isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : ''; ?>" required />
                        </div>
                    </div>

                    <hr class="gc-divider" />

                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="item_type">Type of E-Waste *</label>
                            <select class="gc-select" id="item_type" name="item_type" required>
                                <option value="" disabled <?php echo !isset($_POST['item_type']) ? 'selected' : ''; ?>>Select an item type</option>
                                <option value="Smartphones" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Smartphones') ? 'selected' : ''; ?>>Smartphones &amp; Tablets</option>
                                <option value="Laptops" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Laptops') ? 'selected' : ''; ?>>Laptops &amp; Computers</option>
                                <option value="TVs" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'TVs') ? 'selected' : ''; ?>>TVs &amp; Monitors</option>
                                <option value="Appliances" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Appliances') ? 'selected' : ''; ?>>Small Appliances (Microwave, etc.)</option>
                                <option value="Accessories" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Accessories') ? 'selected' : ''; ?>>Cables, Chargers, &amp; Accessories</option>
                                <option value="Other" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="gc-field">
                            <label for="item_quantity">Approx. Quantity *</label>
                            <input class="gc-input" type="number" id="item_quantity" name="item_quantity" min="1" placeholder="e.g., 3" value="<?php echo isset($_POST['item_quantity']) ? htmlspecialchars($_POST['item_quantity']) : ''; ?>" required />
                        </div>
                    </div>

                    <div class="gc-form-row cols-2">
                        <div class="gc-field">
                            <label for="preferred_date">Preferred Pickup Date *</label>
                            <input class="gc-input" type="date" id="preferred_date" name="preferred_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_POST['preferred_date']) ? htmlspecialchars($_POST['preferred_date']) : ''; ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="preferred_time_slot">Preferred Time Slot *</label>
                            <select class="gc-select" id="preferred_time_slot" name="preferred_time_slot" required>
                                <option value="" disabled <?php echo !isset($_POST['preferred_time_slot']) ? 'selected' : ''; ?>>Select a time slot</option>
                                <option value="09AM-12PM" <?php echo (isset($_POST['preferred_time_slot']) && $_POST['preferred_time_slot'] == '09AM-12PM') ? 'selected' : ''; ?>>Morning (9 AM - 12 PM)</option>
                                <option value="12PM-03PM" <?php echo (isset($_POST['preferred_time_slot']) && $_POST['preferred_time_slot'] == '12PM-03PM') ? 'selected' : ''; ?>>Afternoon (12 PM - 3 PM)</option>
                                <option value="03PM-06PM" <?php echo (isset($_POST['preferred_time_slot']) && $_POST['preferred_time_slot'] == '03PM-06PM') ? 'selected' : ''; ?>>Evening (3 PM - 6 PM)</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="gc-btn gc-btn-primary gc-btn-block" style="margin-top:8px;">
                        🚛 Request Pickup
                    </button>
                </form>

                <div class="gc-tip" style="margin-top:18px;">
                    <strong>Need help booking?</strong>
                    Call our Nagpur society desk at <a href="tel:+919322741210" style="color:#78350f;font-weight:700;">+91 9322741210</a> or <a href="pricing.php" style="color:#78350f;font-weight:700;">check item rates first</a>.
                </div>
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
