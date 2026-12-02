<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
</head>
<style>
    :root {
        --bg: #f8fafc;
        --heading: #4338ca;
        --text: #334155;
        --accent: #0d9488;
        --header-bg: #1e293b;
        --header-text: #f8fafc;
        --footer-bg: #1e293b;
        --footer-text: #e2e8f0;
    }
    header {
        background: linear-gradient(135deg, #130a6e, #7a0707);
        color: var(--header-text);
        margin-top: 3px;
        margin-left: 10px;
        margin-right: 10px;
        padding: 10px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    body {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        color: var(--accent);
        text-align: center;
        margin: 20px;
        padding: 20px;
        background: var(--bg);
    }
    footer {
        background-color: var(--footer-bg);
        color: var(--footer-text);
        text-align: center;
        padding: 10px;
        margin-top: 20px;
    }
    nav, a {
        justify-content: center;
        display: flex;
        gap: 15px;
        color: var(--accent);
    }
    ul {
        text-align: left;
    }
</style>
<header>
    <h1>About Us</h1>
</header>
<body>
    <h2>Learn More About Our Company.</h2>
    <br>
    <h3>Our Mission</h3>
    <p>To provide high-quality products and services that improve the lives of our customers.</p>
    <br>
    <h3>Our Values</h3>
    <p>We are committed to integrity, innovation, and excellence in everything we do.</p>
    <br>
    <h3>Our Team</h3>
    <p>Our team is composed of dedicated professionals who are passionate about what they do.</p>
    <br>
    <h3>Our Products</h3>
    <ul>
        <iframe src="https://www.rolex.com/en-us" width="100%" height="200"></iframe>
        <iframe src="https://www.patek.com/en" width="100%" height="200"></iframe>
        <iframe src="https://www.omega.com/en" width="100%" height="200"></iframe>
        <iframe src="https://www.audemarspiguet.com/en" width="100%" height="200"></iframe>
        <iframe src="https://www.cartier.com/en-us/home" width="100%" height="200"></iframe>
        <iframe src="https://www.richardmille.com/en" width="100%" height="200"></iframe>
    </ul>
    <br>
    <h3>Our Services</h3>
    <ul>
        <li>Customer Support</li>
        <li>Warranty Services</li>
        <li>Repair and Maintenance</li>
        <li>Customization</li>
        <li>Consultation</li>
        <li>Financing Options</li>
    </ul>
    <br>
    <h3>Our Partners</h3>
        <iframe src="https://www.facebook.com/patrick.6nine">Patrick 69</iframe>
        <iframe src="https://www.facebook.com/parenghayb.official">Pareng Hayb</iframe>
        <iframe src="https://www.facebook.com/parengcholloofficial">Pareng Chollo</iframe>
        <iframe src="https://www.facebook.com/photo/?fbid=122095655384612535">Pareng G</iframe>
    <br>
    <nav>
        <a href="{{ route('home') }}"><b>Home</b></a>
        <a href="{{ route('login') }}"><b>Log In</b></a>
        <a href="{{ route('about') }}"><b>About Us</b></a>
        <a href="{{ route('contact') }}"><b>Contact Us</b></a>
    </nav>
</body>
<footer>
    <p>&copy; 2026 Rod Aimon Trinquite. All rights reserved.</p>
</footer>
</html>