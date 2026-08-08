<?php
require_once 'cofig.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description"
        content="GreenCycle E-Waste Management - Responsible electronic waste disposal and recycling services." />
    <meta name="keywords"
        content="e-waste recycling, electronic waste disposal, secure data destruction, eco-friendly e-waste management, electronics recycling services" />
    <meta name="author" content="GreenCycle" />
    <title>GreenCycle E-Waste Management</title>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        crossorigin="anonymous" />

    <style>
        /* Reset and base */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background-color: #f0f7f4;
            color: #333;
            scroll-behavior: smooth;
        }

        a {
            color: #2e7d32;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            background-color: #2e7d32;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        header .logo {
            font-size: 1.8rem;
            font-weight: bold;
            letter-spacing: 2px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
        }

        nav ul li {
            font-weight: 600;
        }

        nav ul li a {
            color: white;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        nav ul li a:hover {
            color: #a5d6a7;
        }

        /* Hero Section */
        .hero {
            background: url('https://images.unsplash.com/photo-1581093588401-0a3a7a3a7a3a?auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
            height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 0 20px;
            position: relative;
        }

        .hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background-color: rgba(46, 125, 50, 0.7);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: 900;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            font-weight: 500;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
        }

        .hero .btn-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            background-color: #a5d6a7;
            color: #2e7d32;
            padding: 15px 30px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn:hover {
            background-color: #81c784;
            color: #1b5e20;
        }

        /* Main container */
        main {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px 60px;
        }

        /* Section Titles */
        section h2 {
            color: #2e7d32;
            font-size: 2.2rem;
            margin-bottom: 20px;
            border-bottom: 3px solid #a5d6a7;
            padding-bottom: 8px;
            font-weight: 800;
        }

        /* Services */
        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .service-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .service-card i {
            font-size: 3rem;
            color: #2e7d32;
            margin-bottom: 15px;
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .service-card p {
            font-size: 1rem;
            color: #555;
        }

        /* Educational Resources */
        .education article {
            background: white;
            border-radius: 12px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .education article h3 {
            color: #2e7d32;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .education article p,
        .education article ol,
        .education article ul {
            font-size: 1rem;
            color: #444;
            line-height: 1.5;
        }

        .education article ol {
            padding-left: 20px;
            margin-bottom: 10px;
        }

        .education article ul {
            padding-left: 20px;
            margin-bottom: 10px;
        }

        /* FAQs */
        .faqs dl {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .faqs dt {
            font-weight: 700;
            margin-top: 15px;
            cursor: pointer;
            position: relative;
            padding-right: 20px;
            color: #2e7d32;
        }

        .faqs dt::after {
            content: '\f107';
            /* FontAwesome chevron down */
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            right: 0;
            top: 0;
            font-size: 1rem;
            transition: transform 0.3s ease;
        }

        .faqs dd {
            margin-left: 15px;
            margin-bottom: 15px;
            display: none;
            color: #555;
            font-size: 1rem;
            line-height: 1.4;
        }

        .faqs dt.active::after {
            transform: rotate(180deg);
        }

        .faqs dt.active+dd {
            display: block;
        }

        /* Call to Action */
        .call-to-action {
            background-color: #2e7d32;
            color: white;
            text-align: center;
            padding: 40px 20px;
            border-radius: 12px;
            margin-bottom: 60px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .call-to-action h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 900;
        }

        .call-to-action p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .call-to-action .btn {
            background-color: #a5d6a7;
            color: #2e7d32;
            padding: 15px 40px;
            font-size: 1.2rem;
            border-radius: 30px;
            font-weight: 700;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease;
        }

        .call-to-action .btn:hover {
            background-color: #81c784;
            color: #1b5e20;
        }

        /* Contact */
        .contact {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }

        .contact-info {
            background: white;
            border-radius: 12px;
            padding: 30px 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .contact-info h3 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .contact-info ul {
            list-style: none;
            font-size: 1rem;
            color: #444;
        }

        .contact-info ul li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .contact-info ul li i {
            color: #2e7d32;
            font-size: 1.3rem;
            min-width: 25px;
            text-align: center;
        }

        form.contact-form {
            background: white;
            border-radius: 12px;
            padding: 30px 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        form.contact-form h3 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-weight: 700;
        }

        form.contact-form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        form.contact-form input,
        form.contact-form textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            resize: vertical;
            transition: border-color 0.3s ease;
        }

        form.contact-form input:focus,
        form.contact-form textarea:focus {
            border-color: #2e7d32;
            outline: none;
        }

        form.contact-form button {
            background-color: #2e7d32;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 700;
            transition: background-color 0.3s ease;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.2);
        }

        form.contact-form button:hover {
            background-color: #1b5e20;
        }

        /* Sustainability */
        .sustainability {
            background: white;
            border-radius: 12px;
            padding: 30px 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 60px;
        }

        .sustainability ul {
            list-style: disc inside;
            color: #444;
            font-size: 1rem;
            line-height: 1.5;
            margin-top: 15px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px 10px;
            background-color: #2e7d32;
            color: white;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .contact {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1.1rem;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo" aria-label="GreenCycle Logo">GreenCycle</div>
        <nav aria-label="Primary navigation">
            <ul>
                <li><a href="indexx.php">Services</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="pricing.php">Pricing</a></li>
                <li><a href="contact.php" target="_parent">Contact</a></li>
                <li><a href="track_rider_map.php">Track</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero" role="banner" aria-label="Hero section with call to action">
        <div class="hero-content">
            <h1>Responsible E-Waste Management for a Greener Future</h1>
            <p>Protect the environment by recycling your electronic waste safely and securely with GreenCycle.</p>
            <div class="btn-group">
                <a href="pickup.php" class="btn" aria-label="Schedule a pickup">
                    <i class="fas fa-truck"></i> Schedule a Pickup
                </a>
                <a href="#services" class="btn" aria-label="Explore our services">
                    <i class="fas fa-recycle"></i> Our Services
                </a>
            </div>
        </div>
    </section>

    <main>

        <section id="services" aria-labelledby="services-title">
            <h2 id="services-title">Our Services</h2>
            <div class="services">
                <article class="service-card" aria-label="E-Waste Collection service">
                    <i class="fas fa-truck"></i>
                    <h3>E-Waste Collection</h3>
                    <p>Convenient pickup services for residential and commercial clients, ensuring safe handling from
                        doorstep to recycling facility.</p>
                </article>
                <article class="service-card" aria-label="Certified Recycling service">
                    <i class="fas fa-recycle"></i>
                    <h3>Certified Recycling</h3>
                    <p>Environmentally sound recycling processes recovering valuable materials while preventing
                        hazardous substances from polluting.</p>
                </article>
                <article class="service-card" aria-label="Data Destruction service">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Data Destruction</h3>
                    <p>Secure data wiping and physical destruction services to protect your privacy and comply with
                        regulations.</p>
                </article>
                <article class="service-card" aria-label="Device Refurbishment service">
                    <i class="fas fa-tools"></i>
                    <h3>Device Refurbishment</h3>
                    <p>Extending the life of electronics by refurbishing functional devices for resale or donation,
                        reducing waste.</p>
                </article>
                <article class="service-card" aria-label="Corporate Solutions service">
                    <i class="fas fa-building"></i>
                    <h3>Corporate Solutions</h3>
                    <p>Customized e-waste programs for businesses including asset tracking, reporting, and compliance
                        support.</p>
                </article>
            </div>
        </section>

        <section id="education" aria-labelledby="education-title">
            <h2 id="education-title">Educational Resources</h2>
            <div class="education">
                <article>
                    <h3>What is E-Waste?</h3>
                    <p>Electronic waste, or e-waste, includes discarded electronic devices such as smartphones,
                        computers, televisions, and household appliances. These items often contain hazardous materials
                        but also valuable metals and components that can be recovered through recycling.</p>
                </article>
                <article>
                    <h3>The Recycling Process for Electronics</h3>
                    <p>Our recycling process involves:</p>
                    <ol>
                        <li><strong>Collection and Sorting:</strong> Devices are collected and sorted by type.</li>
                        <li><strong>Dismantling:</strong> Components are separated manually or mechanically.</li>
                        <li><strong>Material Recovery:</strong> Metals, plastics, and glass are extracted and sent to
                            manufacturers for reuse.</li>
                        <li><strong>Safe Disposal:</strong> Non-recyclable hazardous materials are disposed of following
                            environmental regulations.</li>
                    </ol>
                </article>
                <article>
                    <h3>How You Can Reduce E-Waste</h3>
                    <ul>
                        <li>Donate or sell working electronics instead of discarding them.</li>
                        <li>Choose products designed for longevity and easy repair.</li>
                        <li>Participate in local e-waste collection drives.</li>
                        <li>Properly recycle devices at certified facilities like GreenCycle.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section