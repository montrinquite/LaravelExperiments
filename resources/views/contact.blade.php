<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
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
    header{
        background: linear-gradient(135deg, #130a6e, #7a0707);
        color: var(--header-text);
        margin-top: 3px;
        margin-left: 10px;
        margin-right: 10px;
        padding: 10px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        text-align: center;
    }
    body {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        margin: 20px;
        padding: 20px;
        background: var(--bg);

    }
    .card {
        background-color: var(--header-bg);
        color: var(--header-text);
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        max-width: 400px;
        margin: 20px auto;
    }
    h2 {
        color: var(--heading);
        letter-spacing: 0.5px;
        text-align: center;
    }
    p {
        color: var(--text);
    }
    nav, a {
        justify-content: center;
        display: flex;
        gap: 15px;
        color: var(--accent);
    }
    footer, p{
        background-color: var(--footer-bg);
        color: var(--footer-text);
        text-align: center;
        padding: 10px;
        margin-top: 20px;
    }
</style>
<header>
    <h1>Contact Us</h1>
</header>
<body>
    <h2>Get in touch with us!</h2>
    <br>
    <section class="card">
        <h3>Call:</h3>
        <h4> (123) 456-7890</h4>
        <br>
        <h3>Email:</h3>
        <h4>kite_up@kitelinks.com</h4>
    </section>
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