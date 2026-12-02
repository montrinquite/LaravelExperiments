<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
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
        header h1 {
            letter-spacing: 2px;
        }
        body {
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            color: var(--accent);
            text-align: center;
            margin: 20px, 20px, 20px, 20px;
            padding: 20px;
            background: var(--bg);
        }
        h2 {
            color: var(--heading);
            letter-spacing: 0.5px;
            text-align: justify;
        }
        li, .item {
            color: var(--text);
            font-weight: 600;
            transition: color 0.2s;
            text-align: justify;
        }
        li:hover, .item:hover {
            color: var(--accent);
        }
        a, a:visited {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        ul {
            text-align: center;
        }
        nav {
            justify-content: center;
            display: flex;
            gap: 15px;
        }
        footer {
            background-color: lightslategray;
            color: white;
            padding: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<header>
    <h1>HOME</h1>
</header>
<body>
    <h1>Welcome to Gentry 101!</h1>
    <br>
    <h2>Submariner List</h2>
    <ul>
        <li>Batgirl</li>
        <li>Bruce Wayne</li>
        <li>Starbucks</li>
    </ul>
    <br>
    <h2>Date Just List</h2>
    <ul>
        <li>Crimson Dial</li>
        <li>Red Arrow</li>
        <li>Jubilee Links</li>
    </ul>
    <br>
    <h2>GMT-Master II</h2>
    <ul>
        <li>Pepsi</li>
        <li>Hulk</li>
        <li>Sprite</li>
    </ul>
    <br>
    <nav>
        <a href="{{ route('home') }}"><b><u>Home</u></b></a>
        <a href="{{ route('login') }}"><b><u>Log In</u></b></a>
        <a href="{{ route('about') }}"><b><u>About Us</u></b></a>
        <a href="{{ route('contact') }}"><b><u>Contact Us</u></b></a>
    </nav>
</body>
<footer>
    <p>&copy; 2026 Rod Aimon Trinquite. All rights reserved.</p>
</footer>
</html>