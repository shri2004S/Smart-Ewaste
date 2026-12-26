<?php
require_once 'cofig.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "All fields except phone are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username or email already exists
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username or email already exists!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $insert_sql = "INSERT INTO users (username, email, password, full_name, phone) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("sssss", $username, $email, $hashed_password, $full_name, $phone);

            if ($stmt->execute()) {
                $success = "Registration successful! Redirecting to login...";
                header("refresh:2;url=login.php");
            } else {
                $error = "Registration failed. Please try again!";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up - GreenCycle</title>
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
                <a href="login.php" class="gc-nav-link active">Login</a>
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
                <a href="login.php" class="gc-drawer-link">🔑 Sign In</a>
            </div>
        </div>
    </header>

    <main class="gc-auth-wrap">
        <div class="gc-auth-card wide">
            <div class="gc-auth-head">
                <div class="gc-auth-icon" aria-hidden="true">♻</div>
                <h1>Create Account</h1>
                <p>Join your society's e-waste recycling portal.</p>
            </div>

            <div class="gc-auth-switch" aria-label="Switch between sign in and sign up">
                <a href="login.php">Sign In</a>
                <a href="signup.php" class="active">Create Account</a>
            </div>

            <?php if ($error): ?>
                <div class="gc-alert gc-alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="gc-alert gc-alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="gc-field">
                    <label for="full_name">Full Name *</label>
                    <input class="gc-input" type="text" id="full_name" name="full_name"
                           placeholder="Enter your full name"
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                           required autofocus />
                </div>

                <div class="gc-form-row cols-2">
                    <div class="gc-field">
                        <label for="username">Username *</label>
                        <input class="gc-input" type="text" id="username" name="username"
                               placeholder="Choose a username"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                               required />
                    </div>

                    <div class="gc-field">
                        <label for="phone">Phone Number</label>
                        <input class="gc-input" type="tel" id="phone" name="phone"
                               placeholder="Enter phone number"
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" />
                    </div>
                </div>

                <div class="gc-field">
                    <label for="email">Email *</label>
                    <input class="gc-input" type="email" id="email" name="email"
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           required />
                </div>

                <div class="gc-form-row cols-2">
                    <div class="gc-field">
                        <label for="password">Password *</label>
                        <input class="gc-input" type="password" id="password" name="password"
                               placeholder="••••••••" required />
                    </div>

                    <div class="gc-field">
                        <label for="confirm_password">Confirm Password *</label>
                        <input class="gc-input" type="password" id="confirm_password" name="confirm_password"
                               placeholder="••••••••" required />
                    </div>
                </div>

                <button type="submit" class="gc-btn gc-btn-primary gc-btn-block" style="margin-top:6px;">Sign Up</button>
            </form>

            <p class="gc-auth-foot">Already have an account? <a href="login.php">Sign in</a></p>
            <p class="gc-auth-foot" style="margin-top:8px;"><a href="indexx.php">← Back to Home</a></p>
        </div>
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
        <a href="pickup.php" class="gc-bottom-link book"><span class="gc-b-icon">🚛</span>Book</a>
        <a href="track_rider_map.php" class="gc-bottom-link"><span class="gc-b-icon">📍</span>Track</a>
        <a href="contact.php" class="gc-bottom-link"><span class="gc-b-icon">☎</span>Help</a>
    </nav>

</body>
</html>
