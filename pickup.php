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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule a Pickup - GreenCycle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* This CSS is designed to be consistent with your contact page! */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f8f9fa; }
        
        /* Header */
        header { background: #4a7c59; color: white; padding: 1rem 5%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.8rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        nav ul { list-style: none; display: flex; gap: 30px; }
        nav a { color: white; text-decoration: none; font-weight: 500; transition: all 0.3s; }
        nav a:hover { color: #b2dfb5; }

        /* Page Header */
        .page-header { background: #4a7c59; color: white; padding: 60px 5%; text-align: center; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .page-header p { font-size: 1.2rem; }

        /* Form Section */
        .form-section { padding: 60px 5%; max-width: 800px; margin: 0 auto; }
        .pickup-form { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .pickup-form h2 { color: #4a7c59; margin-bottom: 30px; font-size: 2rem; text-align: center; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .full-width { grid-column: 1 / -1; }

        .form-group label { display: block; margin-bottom: 8px; color: #333; font-weight: 500; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: inherit; transition: all 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none; border-color: #4a7c59; box-shadow: 0 0 0 3px rgba(74, 124, 89, 0.1);
        }
        .form-group textarea { resize: vertical; min-height: 100px; }
        
        .alert { padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        
        .submit-btn { width: 100%; padding: 14px; background: #4a7c59; color: white; border: none; border-radius: 30px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .submit-btn:hover { background: #3d6a4b; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(74, 124, 89, 0.3); }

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
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="schedule.php">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone for coordination" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                </div>

                <div class="form-group full-width">
                    <label for="address">Pickup Address *</label>
                    <textarea id="address" name="address" placeholder="Enter your full street address and landmark" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" placeholder="e.g., Nagpur" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pincode">Pincode *</label>
                        <input type="text" id="pincode" name="pincode" placeholder="e.g., 440001" value="<?php echo isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : ''; ?>" required>
                    </div>
                </div>

                <hr style="margin: 25px 0; border: 1px solid #eee;">

                <div class="form-row">
                    <div class="form-group">
                        <label for="item_type">Type of E-Waste *</label>
                        <select id="item_type" name="item_type" required>
                            <option value="" disabled selected>Select an item type</option>
                            <option value="Smartphones" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Smartphones') ? 'selected' : ''; ?>>Smartphones & Tablets</option>
                            <option value="Laptops" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Laptops') ? 'selected' : ''; ?>>Laptops & Computers</option>
                            <option value="TVs" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'TVs') ? 'selected' : ''; ?>>TVs & Monitors</option>
                            <option value="Appliances" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Appliances') ? 'selected' : ''; ?>>Small Appliances (Microwave, etc.)</option>
                            <option value="Accessories" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Accessories') ? 'selected' : ''; ?>>Cables, Chargers, & Accessories</option>
                            <option value="Other" <?php echo (isset($_POST['item_type']) && $_POST['item_type'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="item_quantity">Approx. Quantity *</label>
                        <input type="number" id="item_quantity" name="item_quantity" min="1" placeholder="e.g., 3" value="<?php echo isset($_POST['item_quantity']) ? htmlspecialchars($_POST['item_quantity']) : ''; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="preferred_date">Preferred Pickup Date *</label>
                        <input type="date" id="preferred_date" name="preferred_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_POST['preferred_date']) ? htmlspecialchars($_POST['preferred_date']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="preferred_time_slot">Preferred Time Slot *</label>
                        <select id="preferred_time_slot" name="preferred_time_slot" required>
                            <option value="" disabled selected>Select a time slot</option>
                            <option value="09AM-12PM" <?php echo (isset($_POST['preferred_time_slot']) && $_POST['preferred_time_slot'] == '09AM-12PM') ? 'selected' : ''; ?>>Morning (9 AM - 12 PM)</option>
                            <option value="12PM-03PM" <?php echo (isset($_POST['preferred_time_slot']) && $_POST['preferred_time_slot'] == '12PM-03PM') ? 'selected' : ''; ?>>Afternoon (12 PM - 3 PM)</option>
                            <option value="03PM-06PM" <?php echo (isset($_POST['preferred_time_slot']) && $_POST['preferred_time_slot'] == '03PM-06PM') ? 'selected' : ''; ?>>Evening (3 PM - 6 PM)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-truck"></i> Request Pickup
                    </button>
                </div>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 GreenCycle. All rights reserved.</p>
    </footer>

</body>
</html>