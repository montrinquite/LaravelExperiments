<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
</head>
<style>
    :root {
        --text: white;
        --accent: #1b910b;
    }
    .card {
        background-color: #1e293b;
        color: var(--text);
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        max-width: 400px;
        margin: 20px auto;
    }
    button {
        background-color: var(--accent);
        color: var(--text);
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    button:hover {
        background-color: #0d6e0a;
    }
    label {
        display: block;
        margin-bottom: 5px;
    }
    input[type="email"], input[type="password"] {
        width: 100%;
        border-radius: 5px;}
    header {
        background: linear-gradient(90deg, green, black);
        text-align: center;
        color: var(--text);
        padding: 10px;
        border-radius: 13px;
    }
    body {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        color: var(--accent);
        text-align: center;
        margin: 20px;
        padding: 20px;
    }
    a, a:visited {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
    }
    nav {
        justify-content: center;
        display: flex;
        gap: 15px;
    }
</style>
<header>
    <h1>Log In</h1>
</header>
<body>
    <p>Please enter your credentials to log in.</p>
    <section class="card">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br><br>
            <button type="submit">Log In</button>
        </form>
    </section>
    <nav>
        <a href="{{ route('home') }}"><u>Home</u></a>
        <a href="{{ route('login') }}"><u>Log In</u></a>
        <a href="{{ route('about') }}"><u>About Us</u></a>
        <a href="{{ route('contact') }}"><u>Contact Us</u></a>
    </nav>
    
</body>
</html>