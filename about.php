<?php 
session_start();
// Header include kar rahe hain taake navigation bar har jagah ek jaisa rahe
include('includes/header.php'); 
?>


<style>
    /* Specific styles for About Page to make it look "Heavy" */
    :root { --neon-red: #ff0000; }
    
    .about-hero { 
        height: 75vh; 
        display: flex; 
        flex-direction: column; 
        align-items: center; 
        justify-content: center; 
        text-align: center; 
        background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=2070'); 
        background-size: cover; 
        background-attachment: fixed; /* Parallax effect */
        border-bottom: 2px solid var(--neon-red); 
    }

    .about-hero h1 { 
        font-family: 'Orbitron'; 
        font-size: clamp(2.5rem, 8vw, 6rem); 
        letter-spacing: 15px; 
        text-shadow: 0 0 30px var(--neon-red);
        margin-bottom: 15px;
    }

    .container { padding: 100px 10%; background: #050505; }
    
    .grid-2 { 
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 80px; 
        align-items: center; 
        margin-bottom: 120px; 
    }

    .content-box h2 { 
        font-family: 'Orbitron'; 
        font-size: 2.8rem; 
        margin-bottom: 30px; 
        color: #fff;
        text-transform: uppercase;
    }

    .content-box p { 
        font-size: 1.15rem; 
        color: rgba(255,255,255,0.7); 
        margin-bottom: 25px; 
        line-height: 1.8;
    }

    .image-frame { 
        border: 1px solid rgba(255,0,0,0.3); 
        padding: 20px; 
        position: relative;
        background: rgba(255,0,0,0.02);
    }

    .image-frame img { 
        width: 100%; 
        filter: grayscale(100%); 
        transition: 0.6s cubic-bezier(0.4, 0, 0.2, 1); 
    }

    .image-frame:hover img { filter: grayscale(0%) brightness(1.1); transform: scale(1.02); }

    .image-frame::after {
        content: '';
        position: absolute;
        top: -15px;
        left: -15px;
        width: 40px;
        height: 40px;
        border-top: 3px solid var(--neon-red);
        border-left: 3px solid var(--neon-red);
    }

    /* Core Capabilities Cards */
    .features-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
        gap: 40px; 
        margin-top: 60px;
    }

    .feature-card { 
        background: #0a0a0a; 
        padding: 50px 30px; 
        border: 1px solid rgba(255,255,255,0.05); 
        text-align: center;
        transition: 0.4s;
    }

    .feature-card:hover { 
        border-color: var(--neon-red); 
        background: rgba(255,0,0,0.05);
        transform: translateY(-10px);
    }

    .feature-card i { font-size: 3rem; color: var(--neon-red); margin-bottom: 25px; }
    .feature-card h3 { font-family: 'Orbitron'; font-size: 1.2rem; margin-bottom: 15px; letter-spacing: 2px; }

    @media (max-width: 992px) { .grid-2 { grid-template-columns: 1fr; gap: 40px; } }
</style>

<section class="about-hero">
    <h1 class="orbitron">WHO_WE_ARE</h1>
    <p class="orbitron neon-text">Redefining Computational Power Since 2026</p>
</section>

<div class="container">
    <div class="grid-2">
        <div class="content-box">
            <h2 class="orbitron">FOUNDER'S_VISION</h2>
            <p>REDCORE was established to bridge the gap between raw silicon and elite performance. In an era where 120 FPS is no longer a luxury but a requirement for survival, we provide the hardware that ensures you stay ahead of the curve.</p>
            <p>Our foundation is built on <strong>Data Science</strong> and <strong>Network Engineering</strong>. We don't just assemble parts; we architect systems optimized for XGBoost algorithms, MediaPipe vision tasks, and zero-latency gaming.</p>
        </div>
        <div class="image-frame">
            <img src="https://images.unsplash.com/photo-1591405351990-4726e331f141?q=80&w=1000" alt="Founder Vision">
        </div>
    </div>

    <div class="grid-2" style="direction: rtl;">
        <div class="content-box" style="direction: ltr;">
            <h2 class="orbitron">TECH_EXCELLENCE</h2>
            <p>Every component in our vault undergoes rigorous stress testing. From complex Python data visualizations to heavy PUBG Mobile emulation, we ensure your hardware never flinches under load.</p>
            <p>With deep expertise in Cisco networking and PDU configurations, we guarantee that your system's data flow is as efficient as its processing power.</p>
        </div>
        <div class="image-frame">
            <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1000" alt="Tech Excellence">
        </div>
    </div>

    <h2 class="orbitron" style="text-align: center; margin-bottom: 20px; font-size: 3rem;">CORE_CAPABILITIES</h2>
    <p style="text-align: center; color: #555; margin-bottom: 50px;" class="orbitron">SYSTEM_SPECS: OPTIMIZED</p>
    
    <div class="features-grid">
        <div class="feature-card">
            <i class="fas fa-microchip"></i>
            <h3>PRECISION_BUILDS</h3>
            <p>Custom-tuned hardware profiles for maximum thermal efficiency.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-network-wired"></i>
            <h3>NETWORK_READY</h3>
            <p>Cisco-grade optimization for low-ping gaming environments.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-brain"></i>
            <h3>AI_OPTIMIZED</h3>
            <p>Built for Data Scientists using XGBoost, NumPy, and Pandas.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-user-shield"></i>
            <h3>ELITE_SUPPORT</h3>
            <p>24/7 direct comm-link for hardware and software calibration.</p>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>