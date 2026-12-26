<?php
require_once 'cofig.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="GreenCycle E-Waste Management - Easy doorstep electronic waste pickup and responsible recycling for local housing societies in Nagpur." />
    <meta name="keywords" content="e-waste recycling, society e-waste pickup, Nagpur recycling, secure data destruction, GreenCycle" />
    <meta name="author" content="GreenCycle" />
    <title>GreenCycle — Society E-Waste Care</title>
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
                <a href="indexx.php" class="gc-nav-link active">Home</a>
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
        <!-- Hero -->
        <section class="gc-hero" aria-label="Welcome to GreenCycle">
            <div class="gc-container gc-hero-grid">
                <div>
                    <span class="gc-eyebrow">🏘 Trusted by Local Housing Societies · Nagpur</span>
                    <h1>Easy Doorstep E-Waste Pickup for Your Society</h1>
                    <p>Recycle or sell old smartphones, laptops, TVs, and home appliances safely right from your flat—with verified society riders, fair rates, and live arrival tracking.</p>
                    <div class="gc-btn-group stack-mobile">
                        <a href="pickup.php" class="gc-btn gc-btn-amber" aria-label="Schedule a pickup">🚛 Schedule a Pickup</a>
                        <a href="track_rider_map.php" class="gc-btn gc-btn-ghost" aria-label="Track live rider location">📍 Track Live Rider</a>
                    </div>
                </div>

                <aside class="gc-snapshot" aria-label="Society pickup snapshot">
                    <div class="gc-snapshot-top">
                        <span>Society Pickup Snapshot</span>
                        <span class="gc-live-pill" style="padding:3px 9px;font-size:0.7rem;">
                            <span class="gc-live-dot"></span> Active
                        </span>
                    </div>
                    <div class="gc-snapshot-grid">
                        <div class="gc-snap-item">
                            <span>Next Slot</span>
                            <strong>9 AM – 12 PM</strong>
                        </div>
                        <div class="gc-snap-item">
                            <span>Pickup Fee</span>
                            <strong>Free Doorstep</strong>
                        </div>
                        <div class="gc-snap-item">
                            <span>Laptop Value</span>
                            <strong>Up to ₹2,500</strong>
                        </div>
                        <div class="gc-snap-item">
                            <span>Helpdesk</span>
                            <strong>Mon – Sat</strong>
                        </div>
                    </div>
                    <p class="gc-snapshot-note">Serving apartment wings, gated communities, and senior residents across Nagpur.</p>
                </aside>
            </div>
        </section>

        <div class="gc-container">
            <!-- 4 Quick Action Cards -->
            <section class="gc-quick-grid" aria-label="Quick actions">
                <a href="pickup.php" class="gc-quick-card">
                    <div class="gc-qicon green" aria-hidden="true">🚛</div>
                    <h3>Book Pickup</h3>
                    <p>Choose flat date &amp; time slot</p>
                </a>
                <a href="pricing.php" class="gc-quick-card">
                    <div class="gc-qicon amber" aria-hidden="true"><strong>₹</strong></div>
                    <h3>Check Rates</h3>
                    <p>Upfront item price estimates</p>
                </a>
                <a href="track_rider_map.php" class="gc-quick-card">
                    <div class="gc-qicon blue" aria-hidden="true">📍</div>
                    <h3>Track Rider</h3>
                    <p>Live map updates every 4s</p>
                </a>
                <a href="contact.php" class="gc-quick-card">
                    <div class="gc-qicon mint" aria-hidden="true">☎</div>
                    <h3>Helpdesk</h3>
                    <p>Call or message our team</p>
                </a>
            </section>

            <!-- Upfront Rates -->
            <section class="gc-section" id="rates" aria-labelledby="rates-title">
                <div class="gc-section-head">
                    <div>
                        <h2 id="rates-title">Estimated Society Pickup Rates</h2>
                        <p>Quick reference before you book a doorstep collection.</p>
                    </div>
                    <a href="pricing.php" class="gc-btn gc-btn-soft" style="min-height:40px;padding:8px 16px;font-size:0.84rem;">See full list →</a>
                </div>
                <div class="gc-rates-grid">
                    <div class="gc-rate-card">
                        <div><strong>📱 Smartphones &amp; Tablets</strong><small>Working or damaged handsets</small></div>
                        <span class="gc-price-badge">₹1,200</span>
                    </div>
                    <div class="gc-rate-card">
                        <div><strong>💻 Laptops &amp; Computers</strong><small>Laptops, desktops &amp; CPUs</small></div>
                        <span class="gc-price-badge">₹2,500</span>
                    </div>
                    <div class="gc-rate-card">
                        <div><strong>📺 TVs &amp; Monitors</strong><small>LED, LCD &amp; CRT units</small></div>
                        <span class="gc-price-badge">₹1,800</span>
                    </div>
                    <div class="gc-rate-card">
                        <div><strong>🧺 Small Appliances</strong><small>Microwave, mixer, iron</small></div>
                        <span class="gc-price-badge">₹700</span>
                    </div>
                    <div class="gc-rate-card">
                        <div><strong>🔌 Cables &amp; Chargers</strong><small>Adapters &amp; accessories</small></div>
                        <span class="gc-price-badge">₹150</span>
                    </div>
                    <div class="gc-rate-card">
                        <div><strong>📦 Other Electronics</strong><small>Routers, speakers &amp; misc</small></div>
                        <span class="gc-price-badge">₹300</span>
                    </div>
                </div>
            </section>

            <!-- 3 Simple Steps -->
            <section class="gc-section" aria-labelledby="steps-title">
                <div class="gc-section-head">
                    <div>
                        <h2 id="steps-title">How Society Pickup Works</h2>
                        <p>Simple 3-step doorstep recycling made for every resident.</p>
                    </div>
                </div>
                <div class="gc-steps-grid">
                    <article class="gc-step-card">
                        <span class="gc-step-num">1</span>
                        <h3>Book Your Flat Slot</h3>
                        <p>Share your flat/wing, e-waste type, and pick morning (9–12), afternoon (12–3), or evening (3–6).</p>
                    </article>
                    <article class="gc-step-card amber">
                        <span class="gc-step-num">2</span>
                        <h3>Track Our Rider Live</h3>
                        <p>Watch our verified pickup rider approach your society gate on the real-time tracking map.</p>
                    </article>
                    <article class="gc-step-card leaf">
                        <span class="gc-step-num">3</span>
                        <h3>Safe Pickup &amp; Bill</h3>
                        <p>Items are collected safely at your door, recycled responsibly, and confirmed with a bill.</p>
                    </article>
                </div>
            </section>

            <!-- Services & Helpdesk -->
            <section class="gc-section" id="services" aria-labelledby="services-title">
                <div class="gc-two-col">
                    <div class="gc-card">
                        <h2 id="services-title" style="font-size:1.2rem;font-weight:800;color:var(--gc-green);margin-bottom:14px;">Our Services</h2>
                        <ul class="gc-list">
                            <li><span aria-hidden="true">🚛</span><span><strong>E-Waste Collection:</strong> Convenient doorstep pickup for flats, wings, and societies.</span></li>
                            <li><span aria-hidden="true">♻</span><span><strong>Certified Recycling:</strong> Valuable metals recovered safely while hazardous parts are isolated.</span></li>
                            <li><span aria-hidden="true">🛡</span><span><strong>Data Destruction:</strong> Secure wiping and destruction to protect your privacy.</span></li>
                            <li><span aria-hidden="true">🔧</span><span><strong>Device Refurbishment:</strong> Extending the life of working devices through reuse.</span></li>
                            <li><span aria-hidden="true">🏢</span><span><strong>Bulk Society Drives:</strong> Weekend e-waste collection programs for housing committees.</span></li>
                        </ul>
                    </div>

                    <div class="gc-help-callout">
                        <div>
                            <h2 style="font-size:1.2rem;font-weight:800;margin-bottom:8px;">Need Help Booking Over Phone?</h2>
                            <p style="font-size:0.9rem;color:#345441;">Senior residents and first-time users can call our Nagpur society helpdesk directly—we'll happily schedule your pickup for you.</p>
                            <p style="font-size:0.84rem;color:#345441;margin-top:10px;"><strong>Hours:</strong> Mon–Fri: 9 AM–6 PM · Sat: 9 AM–2 PM</p>
                        </div>
                        <div class="gc-btn-group stack-mobile">
                            <a href="tel:+919322741210" class="gc-btn gc-btn-primary">📞 Call +91 9322741210</a>
                            <a href="contact.php" class="gc-btn gc-btn-outline">Open Helpdesk</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Education -->
            <section class="gc-section" id="education" aria-labelledby="education-title" style="padding-bottom:44px;">
                <div class="gc-section-head">
                    <div>
                        <h2 id="education-title">Educational Resources</h2>
                        <p>Simple tips to help your society recycle electronics responsibly.</p>
                    </div>
                </div>
                <div class="gc-edu-grid">
                    <article class="gc-card gc-edu-card">
                        <h3>What is E-Waste?</h3>
                        <p>Electronic waste includes discarded smartphones, computers, TVs, and household appliances. These items contain hazardous substances along with valuable metals that can be recovered through proper recycling.</p>
                    </article>
                    <article class="gc-card gc-edu-card">
                        <h3>Our Recycling Process</h3>
                        <ol>
                            <li><strong>Collection &amp; Sorting:</strong> Picked up and sorted by device type.</li>
                            <li><strong>Dismantling:</strong> Components separated safely.</li>
                            <li><strong>Material Recovery:</strong> Metals, plastics, and glass recovered.</li>
                            <li><strong>Safe Disposal:</strong> Hazardous parts handled per regulations.</li>
                        </ol>
                    </article>
                    <article class="gc-card gc-edu-card">
                        <h3>How You Can Reduce E-Waste</h3>
                        <ul>
                            <li>Donate or sell working electronics instead of discarding them.</li>
                            <li>Choose long-lasting, repairable devices.</li>
                            <li>Join local society e-waste collection drives.</li>
                            <li>Recycle old devices through certified services like GreenCycle.</li>
                        </ul>
                    </article>
                </div>
            </section>
        </div>
    </main>

    <footer class="gc-footer">
        <div class="gc-container gc-footer-inner">
            <span>♻ <strong>GreenCycle</strong> E-Waste Management · Nagpur Society Desk</span>
            <span>Mon–Fri: 9 AM–6 PM · Sat: 9 AM–2 PM · <a href="tel:+919322741210">+91 9322741210</a></span>
        </div>
    </footer>

    <nav class="gc-bottom-nav" aria-label="Mobile quick navigation">
        <a href="indexx.php" class="gc-bottom-link active"><span class="gc-b-icon">🏠</span>Home</a>
        <a href="pricing.php" class="gc-bottom-link"><span class="gc-b-icon">₹</span>Rates</a>
        <a href="pickup.php" class="gc-bottom-link book"><span class="gc-b-icon">🚛</span>Book</a>
        <a href="track_rider_map.php" class="gc-bottom-link"><span class="gc-b-icon">📍</span>Track</a>
        <a href="contact.php" class="gc-bottom-link"><span class="gc-b-icon">☎</span>Help</a>
    </nav>

</body>
</html>
