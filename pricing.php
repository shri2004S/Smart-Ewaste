<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Item Pricing - GreenCycle</title>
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
                <a href="pricing.php" class="gc-nav-link active">Rates</a>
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
                <h1>📦 Society E-Waste Item Rates</h1>
                <p>Transparent estimated prices before you schedule your doorstep pickup.</p>
            </div>
        </section>

        <section class="gc-container" style="padding-top:28px;padding-bottom:44px;">
            <div class="gc-price-list-card">
                <div class="gc-price-row">
                    <div>
                        <strong>📱 Smartphones &amp; Tablets</strong>
                        <small>Working or damaged mobile phones and tablets</small>
                    </div>
                    <span class="gc-price-badge">₹ 1200</span>
                </div>

                <div class="gc-price-row">
                    <div>
                        <strong>💻 Laptops &amp; Computers</strong>
                        <small>Laptops, desktops, and CPU units</small>
                    </div>
                    <span class="gc-price-badge">₹ 2500</span>
                </div>

                <div class="gc-price-row">
                    <div>
                        <strong>📺 TVs &amp; Monitors</strong>
                        <small>LED, LCD, and CRT displays</small>
                    </div>
                    <span class="gc-price-badge">₹ 1800</span>
                </div>

                <div class="gc-price-row">
                    <div>
                        <strong>🧺 Small Appliances (Microwave, etc.)</strong>
                        <small>Mixers, microwaves, irons, and kitchen gadgets</small>
                    </div>
                    <span class="gc-price-badge">₹ 700</span>
                </div>

                <div class="gc-price-row">
                    <div>
                        <strong>🔌 Cables, Chargers, &amp; Accessories</strong>
                        <small>Adapters, wires, keyboards, and power banks</small>
                    </div>
                    <span class="gc-price-badge">₹ 150</span>
                </div>

                <div class="gc-price-row">
                    <div>
                        <strong>📦 Other</strong>
                        <small>Routers, speakers, and miscellaneous electronics</small>
                    </div>
                    <span class="gc-price-badge">₹ 300</span>
                </div>

                <div class="gc-price-note">
                    * Prices may vary depending on the condition and quality of the item.
                </div>
            </div>

            <div class="gc-btn-group stack-mobile" style="justify-content:center;margin-top:22px;">
                <a href="pickup.php" class="gc-btn gc-btn-amber">🚛 Schedule a Pickup</a>
                <a href="track_rider_map.php" class="gc-btn gc-btn-soft">📍 Track Live Rider</a>
                <a href="indexx.php" class="gc-btn gc-btn-outline">← Back to Home</a>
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
        <a href="pricing.php" class="gc-bottom-link active"><span class="gc-b-icon">₹</span>Rates</a>
        <a href="pickup.php" class="gc-bottom-link book"><span class="gc-b-icon">🚛</span>Book</a>
        <a href="track_rider_map.php" class="gc-bottom-link"><span class="gc-b-icon">📍</span>Track</a>
        <a href="contact.php" class="gc-bottom-link"><span class="gc-b-icon">☎</span>Help</a>
    </nav>

</body>
</html>
