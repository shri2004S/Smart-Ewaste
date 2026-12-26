<?php
require_once 'cofig.php';
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // Insert contact message into database
        $sql = "INSERT INTO contact_messages (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

        if ($stmt->execute()) {
            $success = "Thank you! Your message has been sent successfully. We'll get back to you soon.";
            // Clear form
            $_POST = array();
        } else {
            $error = "Failed to send message. Please try again!";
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
    <title>Contact Us - GreenCycle</title>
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
                <a href="contact.php" class="gc-nav-link active">Helpdesk</a>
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
                <h1>☎ Society Helpdesk &amp; Contact</h1>
                <p>Need help scheduling a pickup for your flat or society? We'd love to hear from you.</p>
            </div>
        </section>

        <section class="gc-container" style="padding-top:28px;padding-bottom:44px;">
            <div class="gc-two-col">
                <div class="gc-card">
                    <h2 style="font-size:1.25rem;font-weight:800;color:var(--gc-green);margin-bottom:18px;">Get In Touch</h2>

                    <div class="gc-contact-item">
                        <span class="gc-qicon green" style="margin-bottom:0;flex-shrink:0;" aria-hidden="true">📍</span>
                        <div>
                            <strong style="display:block;font-size:0.92rem;">Address</strong>
                            <p style="font-size:0.86rem;color:var(--gc-muted);">123 Green Street, Eco City<br />Nagpur, Maharashtra 440001</p>
                        </div>
                    </div>

                    <div class="gc-contact-item">
                        <span class="gc-qicon amber" style="margin-bottom:0;flex-shrink:0;" aria-hidden="true">📞</span>
                        <div>
                            <strong style="display:block;font-size:0.92rem;">Phone</strong>
                            <p style="font-size:0.86rem;color:var(--gc-muted);">
                                <a href="tel:+919322741210">+91 9322741210</a><br />
                                <a href="tel:+919175685182">+91 9175685182</a>
                            </p>
                        </div>
                    </div>

                    <div class="gc-contact-item">
                        <span class="gc-qicon blue" style="margin-bottom:0;flex-shrink:0;" aria-hidden="true">✉</span>
                        <div>
                            <strong style="display:block;font-size:0.92rem;">Email</strong>
                            <p style="font-size:0.86rem;color:var(--gc-muted);">
                                <a href="mailto:info@greencycle.com">info@greencycle.com</a><br />
                                <a href="mailto:support@greencycle.com">support@greencycle.com</a>
                            </p>
                        </div>
                    </div>

                    <div class="gc-contact-item">
                        <span class="gc-qicon mint" style="margin-bottom:0;flex-shrink:0;" aria-hidden="true">⏰</span>
                        <div>
                            <strong style="display:block;font-size:0.92rem;">Working Hours</strong>
                            <p style="font-size:0.86rem;color:var(--gc-muted);">Monday - Friday: 9:00 AM - 6:00 PM<br />Saturday: 9:00 AM - 2:00 PM</p>
                        </div>
                    </div>

                    <div class="gc-btn-group stack-mobile" style="margin-top:20px;">
                        <a href="tel:+919322741210" class="gc-btn gc-btn-amber">📞 Call Now</a>
                        <a href="track_rider_map.php" class="gc-btn gc-btn-soft">📍 Track Live Rider</a>
                    </div>
                </div>

                <div class="gc-card">
                    <h2 style="font-size:1.25rem;font-weight:800;color:var(--gc-green);margin-bottom:18px;">Send Message</h2>
                    <?php if ($success) : ?>
                        <div class="gc-alert gc-alert-success" data-autodismiss><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <?php if ($error) : ?>
                        <div class="gc-alert gc-alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="gc-field">
                            <label for="name">Full Name *</label>
                            <input class="gc-input" type="text" id="name" name="name" placeholder="Enter your name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="email">Email Address *</label>
                            <input class="gc-input" type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="phone">Phone Number</label>
                            <input class="gc-input" type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" />
                        </div>
                        <div class="gc-field">
                            <label for="subject">Subject *</label>
                            <input class="gc-input" type="text" id="subject" name="subject" placeholder="Enter subject" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" required />
                        </div>
                        <div class="gc-field">
                            <label for="message">Message *</label>
                            <textarea class="gc-textarea" id="message" name="message" placeholder="Write your message here..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        <button type="submit" class="gc-btn gc-btn-primary gc-btn-block">
                            ✉ Send Message
                        </button>
                    </form>
                </div>
            </div>

            <div class="gc-card gc-map-embed" style="margin-top:20px;padding:16px;">
                <h2 style="font-size:1.15rem;font-weight:800;color:var(--gc-green);margin-bottom:12px;">Our Location</h2>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3721.5087956489234!2d79.08586931493654!3d21.127964885953837!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c0a5a31ffc13%3A0x9e5d5d5e5d5d5d5d!2sKDK%20College%20Rd%2C%20Nagpur%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="GreenCycle Nagpur location map">
                </iframe>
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
        <a href="pickup.php" class="gc-bottom-link book"><span class="gc-b-icon">🚛</span>Book</a>
        <a href="track_rider_map.php" class="gc-bottom-link"><span class="gc-b-icon">📍</span>Track</a>
        <a href="contact.php" class="gc-bottom-link active"><span class="gc-b-icon">☎</span>Help</a>
    </nav>

</body>
</html>
