<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --neon-red: #ff0000;
            --dark-red: #330000;
            --bg-black: #020202;
            --glass: rgba(20, 20, 20, 0.8);
        }

        body {
            margin: 0;
            font-family: 'Rajdhani', sans-serif; /* Cleaner gaming font */
            background-color: var(--bg-black);
            color: #fff;
        }

        /* Animation for Glow */
        @keyframes neonPulse {
            0% { box-shadow: 0 0 5px var(--neon-red), inset 0 0 5px var(--neon-red); }
            50% { box-shadow: 0 0 20px var(--neon-red), inset 0 0 10px var(--neon-red); }
            100% { box-shadow: 0 0 5px var(--neon-red), inset 0 0 5px var(--neon-red); }
        }

        /* Main Nav Styling */
        nav {
            background: var(--glass);
            backdrop-filter: blur(15px); /* Glass effect */
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            border-bottom: 1px solid rgba(255, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Logo with Glitch Effect */
        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.2rem;
            font-weight: 900;
            color: #fff;
            text-decoration: none;
            letter-spacing: 4px;
            position: relative;
            text-transform: uppercase;
        }

        .logo span {
            color: var(--neon-red);
            text-shadow: 0 0 15px var(--neon-red);
        }

        /* Nav Links with Underline Animation */
        .nav-links {
            list-style: none;
            display: flex;
            gap: 40px;
        }

        .nav-links li a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 1.1rem;
            letter-spacing: 1px;
            position: relative;
            padding: 5px 0;
            transition: 0.3s;
        }

        .nav-links li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--neon-red);
            box-shadow: 0 0 10px var(--neon-red);
            transition: 0.3s ease-in-out;
        }

        .nav-links li a:hover::after {
            width: 100%;
        }

        .nav-links li a:hover {
            color: var(--neon-red);
            text-shadow: 0 0 10px var(--neon-red);
        }

        /* Nav Icons with Neo-Buttons */
        .nav-icons {
            display: flex;
            gap: 15px;
        }

        .icon-btn {
            width: 45px;
            height: 45px;
            background: #111;
            border: 1px solid #333;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            font-size: 1.1rem;
            transition: 0.4s;
            position: relative;
        }

        .icon-btn:hover {
            border-color: var(--neon-red);
            color: var(--neon-red);
            background: rgba(255, 0, 0, 0.1);
            animation: neonPulse 1.5s infinite;
            transform: translateY(-3px);
        }

        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--neon-red);
            color: #fff;
            font-size: 0.7rem;
            padding: 2px 7px;
            border-radius: 4px;
            font-weight: 900;
            box-shadow: 0 0 10px var(--neon-red);
        }

        /* Scroll Progress Bar (Top) */
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: var(--neon-red);
            box-shadow: 0 0 15px var(--neon-red);
            z-index: 1001;
            width: 0%;
        }
    </style>
</head>
<body>

<div class="progress-bar" id="scrollBar"></div>

<nav>
    <a href="index.php" class="logo">RED<span>CORE</span></a>
    
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="shop.php">Components</a></li>
        <li><a href="about.php">Support</a></li>
    </ul>

    <div class="nav-icons">
        <a href="search.php" class="icon-btn"><i class="fas fa-search"></i></a>
        <a href="cart.php" class="icon-btn">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count">0</span>
        </a>
        <a href="login.php" class="icon-btn"><i class="fas fa-user-astronaut"></i></a>
    </div>
</nav>

<script>
    // Scroll progress bar animation
    window.onscroll = function() {
        var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        var scrolled = (winScroll / height) * 100;
        document.getElementById("scrollBar").style.width = scrolled + "%";
    };
</script>