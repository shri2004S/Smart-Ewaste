<?php
// Start session at the very beginning
session_start();

require_once 'cofig.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password!";
    } else {
        // Check user credentials
        $sql = "SELECT id, username, email, password, full_name FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // Password is correct, start session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];

                // Update last login
                $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();

                // Redirect to dashboard
                header("Location: indexx.php");
                exit();
            } else {
                $error = "Invalid username or password!";
            }
        } else {
            $error = "Invalid username or password!";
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
    <title>Login - GreenCycle</title>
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
                <a href="signup.php" class="gc-drawer-link">📝 Create Account</a>
            </div>
        </div>
    </header>

    <main class="gc-auth-wrap">
        <div class="gc-auth-card">
            <div class="gc-auth-head">
                <div class="gc-auth-icon" aria-hidden="true">♻</div>
                <h1>Welcome Back!</h1>
                <p>Sign in to your GreenCycle resident account.</p>
            </div>

            <div class="gc-auth-switch" aria-label="Switch between sign in and sign up">
                <a href="login.php" class="active">Sign In</a>
                <a href="signup.php">Create Account</a>
            </div>

            <?php if ($error): ?>
                <div class="gc-alert gc-alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="gc-field">
                    <label for="username">Email or Username</label>
                    <input class="gc-input" type="text" id="username" name="username"
                           placeholder="Enter your email or username"
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                           required autofocus />
                </div>

                <div class="gc-field">
                    <label for="password">Password</label>
                    <input class="gc-input" type="password" id="password" name="password"
                           placeholder="••••••••" required />
                </div>

                <div class="gc-auth-meta">
                    <label>
                        <input type="checkbox" name="remember" /> Remember me
                    </label>
                    <a href="contact.php" title="Contact the helpdesk to reset your password">Forgot password?</a>
                </div>

                <button type="submit" class="gc-btn gc-btn-primary gc-btn-block">Sign In</button>
            </form>

            <p class="gc-auth-foot">Don't have an account? <a href="signup.php">Sign up</a></p>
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
