<?php 
// Database connection path as per your roadmap
include('admin/connect.php'); 
include('includes/header.php'); 
?>

<style>
    /* Hero Section - High Intensity */
    .hero-banner {
        height: 85vh;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                    url('https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=2070&auto=format&fit=crop'); /* Replace with your GPU/Rig image */
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    /* Red Glow Behind Text */
    .hero-banner::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: var(--neon-red);
        filter: blur(150px);
        opacity: 0.2;
        z-index: 1;
    }

    .hero-text {
        position: relative;
        z-index: 5;
    }

    .hero-text h1 {
        font-family: 'Orbitron', sans-serif;
        font-size: 5rem;
        font-weight: 900;
        letter-spacing: -2px;
        line-height: 1.1;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .hero-text h1 span {
        color: var(--neon-red);
        text-shadow: 0 0 30px var(--neon-red);
    }

    .hero-text p {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.7);
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 40px;
    }

    /* Primary Action Button */
    .btn-action {
        display: inline-block;
        padding: 18px 45px;
        background: var(--neon-red);
        color: #fff;
        text-decoration: none;
        font-family: 'Orbitron', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        border-radius: 5px;
        transition: 0.4s;
        box-shadow: 0 0 20px rgba(255, 0, 0, 0.4);
    }

    .btn-action:hover {
        background: #fff;
        color: #000;
        box-shadow: 0 0 40px #fff;
        transform: translateY(-5px);
    }

    /* Section Title Style */
    .section-head {
        padding: 80px 5% 40px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .section-head h2 {
        font-family: 'Orbitron', sans-serif;
        font-size: 2rem;
        letter-spacing: 2px;
    }

    .section-head h2 span { color: var(--neon-red); }

    /* Component Grid */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        padding: 0 5% 100px;
    }

    /* Product Card - Sexy Glass Style */
    .p-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 20px;
        border-radius: 15px;
        transition: 0.4s;
        position: relative;
        overflow: hidden;
    }

    .p-card:hover {
        background: rgba(255, 0, 0, 0.05);
        border-color: rgba(255, 0, 0, 0.3);
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .p-img-box {
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .p-img-box img {
        max-width: 90%;
        max-height: 100%;
        transition: 0.5s;
    }

    .p-card:hover .p-img-box img { transform: scale(1.1) rotate(-5deg); }

    .p-card h3 {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.1rem;
        margin-bottom: 10px;
        color: #fff;
    }

    .price-tag {
        color: var(--neon-red);
        font-size: 1.3rem;
        font-weight: 700;
        font-family: 'Rajdhani', sans-serif;
    }

    /* Animation for Entrance */
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .hero-text { animation: slideIn 1s ease-out; }
</style>

<section class="hero-banner">
    <div class="hero-text">
        <p>System Optimized // Hardware Redefined</p>
        <h1>UNLEASH THE <br><span>POWER</span></h1>
        <a href="shop.php" class="btn-action">Upgrade Your Rig</a>
    </div>
</section>

<div class="section-head">
    <h2>TOP <span>COMPONENTS</span></h2>
    <a href="shop.php" style="color: var(--neon-red); text-decoration: none; font-weight: 700;">VIEW_ALL_ARCHIVE</a>
</div>

<div class="product-grid">
    <div class="p-card">
        <div class="p-img-box">
            <img src="https://overclocking.com/wp-content/medias/2023/09/asus-rtx-4090-evangelion-actualite-actu-hardware-overclocking-599x400.jpg" alt="GPU">
        </div>
        <h3>RTX 4090 FOUNDERS</h3>
        <div class="price-tag">RS. 450,000</div>
        <p style="color: #666; font-size: 0.8rem; margin-top: 5px;">STOCK_STATUS: LOW</p>
    </div>

    <div class="p-card">
        <div class="p-img-box">
            <img src="https://img.evetech.co.za/repository/ProductImages/amd-ryzen-9-pcs-deals-banner-560px-v02.webp" alt="CPU">
        </div>
        <h3>Ryzen 9 98003d</h3>
        <div class="price-tag">RS. 185,000</div>
        <p style="color: #666; font-size: 0.8rem; margin-top: 5px;">STOCK_STATUS: ONLINE</p>
    </div>

    <div class="p-card">
        <div class="p-img-box">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTO62rpN6OYdvo3v75XmbikpJZw66NlUNl_BA&s" alt="RAM">
        </div>
        <h3>64GB DDR5 DOMINATOR</h3>
        <div class="price-tag">RS. 65,000</div>
        <p style="color: #666; font-size: 0.8rem; margin-top: 5px;">STOCK_STATUS: ONLINE</p>
    </div>

    <div class="p-card">
        <div class="p-img-box">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJQPIUfiia6Yex0Jtt8VDeGpn19Ai6-c4Zyw&s" alt="Case">
        </div>
        <h3>LIAN LI O11 DYNAMIC</h3>
        <div class="price-tag">RS. 45,000</div>
        <p style="color: #666; font-size: 0.8rem; margin-top: 5px;">STOCK_STATUS: ONLINE</p>
    </div>
</div>

<?php include('includes/footer.php'); ?>