<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

<style>
    /* Global Variables (In case header ones don't load) */
    :root {
        --neon-red: #ff0000;
        --glass: rgba(10, 10, 10, 0.9);
    }

    /* Footer Main Container */
    footer {
        background: var(--glass);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        padding: 80px 5% 30px;
        border-top: 1px solid rgba(255, 0, 0, 0.3);
        position: relative;
        margin-top: 50px;
        color: #fff;
        font-family: 'Rajdhani', sans-serif;
    }

    .footer-wrapper {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Logo Styling */
    .f-logo .logo-text {
        font-family: 'Orbitron', sans-serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        letter-spacing: 2px;
        margin-bottom: 20px;
        display: block;
    }

    .f-logo .logo-text span {
        color: var(--neon-red);
        text-shadow: 0 0 15px var(--neon-red);
    }

    .f-logo p {
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* Column Headings */
    .f-box h3 {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.1rem;
        text-transform: uppercase;
        margin-bottom: 25px;
        color: #fff;
        letter-spacing: 1px;
        border-left: 3px solid var(--neon-red);
        padding-left: 10px;
    }

    /* Navigation Links */
    .f-links {
        list-style: none;
        padding: 0;
    }

    .f-links li {
        margin-bottom: 12px;
    }

    .f-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
        font-size: 1rem;
    }

    .f-links a:hover {
        color: var(--neon-red);
        text-shadow: 0 0 10px var(--neon-red);
        padding-left: 8px;
    }

    /* Social Icons Box Style */
    .f-socials {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }

    .f-icon-btn {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-decoration: none;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .f-icon-btn:hover {
        border-color: var(--neon-red);
        color: var(--neon-red);
        background: rgba(255, 0, 0, 0.1);
        box-shadow: 0 0 20px var(--neon-red);
        transform: translateY(-5px);
    }

    /* Newsletter Section */
    .newsletter-input {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        padding: 12px 15px;
        width: 100%;
        border-radius: 8px;
        outline: none;
        margin-bottom: 15px;
        font-family: 'Rajdhani', sans-serif;
    }

    .newsletter-input:focus {
        border-color: var(--neon-red);
        box-shadow: 0 0 10px rgba(255, 0, 0, 0.2);
    }

    .f-btn {
        background: var(--neon-red);
        color: #fff;
        border: none;
        padding: 12px;
        width: 100%;
        font-family: 'Orbitron', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer;
        border-radius: 8px;
        transition: 0.4s;
        letter-spacing: 1px;
    }

    .f-btn:hover {
        box-shadow: 0 0 25px var(--neon-red);
        transform: scale(1.03);
        background: #ff1a1a;
    }

    /* Bottom Copyright Bar */
    .footer-bottom {
        margin-top: 60px;
        padding-top: 25px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: rgba(255, 255, 255, 0.4);
        font-size: 0.85rem;
        letter-spacing: 1px;
    }

    /* Responsive for Mobile */
    @media (max-width: 992px) {
        .footer-wrapper {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 600px) {
        .footer-wrapper {
            grid-template-columns: 1fr;
        }
        .footer-bottom {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }
</style>

<footer>
    <div class="footer-wrapper">
        <div class="f-logo">
            <a href="#" class="logo-text">RED<span>CORE</span></a>
            <p>Forging high-performance hardware for elite gamers. Our mission is to provide the ultimate power to your rig.</p>
            <div class="f-socials">
                <a href="#" class="f-icon-btn"><i class="fab fa-discord"></i></a>
                <a href="#" class="f-icon-btn"><i class="fab fa-instagram"></i></a>
                <a href="#" class="f-icon-btn"><i class="fab fa-twitch"></i></a>
                <a href="#" class="f-icon-btn"><i class="fab fa-steam"></i></a>
            </div>
        </div>

        <div class="f-box">
            <h3>Inventory</h3>
            <ul class="f-links">
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> Processors</a></li>
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> Graphic Cards</a></li>
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> Motherboards</a></li>
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> Cooling Kits</a></li>
            </ul>
        </div>

        <div class="f-box">
            <h3>Resources</h3>
            <ul class="f-links">
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> PC Builder</a></li>
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> Driver Updates</a></li>
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> Warranty Hub</a></li>
                <li><a href="#"><i class="fas fa-chevron-right" style="font-size: 0.7rem; margin-right: 8px;"></i> Community</a></li>
            </ul>
        </div>

        <div class="f-box">
            <h3>Direct Link</h3>
            <p style="margin-bottom: 15px; font-size: 0.9rem;">Join the elite list for exclusive hardware drops.</p>
            <input type="email" class="newsletter-input" placeholder="USER_ID@EMAIL.COM">
            <button class="f-btn">Sync Now</button>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 REDCORE SYSTEMS // DESIGNED FOR PERFORMANCE</p>
        <div class="payment-methods">
            <i class="fab fa-cc-visa" style="margin-right: 15px; font-size: 1.5rem; color: rgba(255,255,255,0.6);"></i>
            <i class="fab fa-cc-mastercard" style="font-size: 1.5rem; color: rgba(255,255,255,0.6);"></i>
        </div>
    </div>
</footer>