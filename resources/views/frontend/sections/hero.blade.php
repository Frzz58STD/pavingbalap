<section id="home" class="pb-hero">
    <div class="pb-hero-glow-1"></div>
    <div class="pb-hero-glow-2"></div>

    <div class="container position-relative z-2">
        <div class="pb-hero-inner">

            {{-- LABEL BADGE --}}
            <div class="pb-label">
                <span class="pb-pulse-dot"></span>
                <span class="pb-label-text">PAVING BLOCK BERKUALITAS</span>
            </div>

            {{-- TITLE --}}
            <h1>
                Bangun Lebih Kuat.
                <strong class="pb-gradient-text">Mulai dari Paving.</strong>
            </h1>

            {{-- DESCRIPTION --}}
            <p class="pb-description">
                Paving block berkualitas tinggi untuk halaman rumah, jalan, area usaha, dan berbagai kebutuhan proyek Anda. Solusi presisi, kokoh, dan tahan lama.
            </p>

            {{-- BUTTONS --}}
            <div class="pb-buttons">
                <a href="#produk" class="pb-btn pb-btn-main">
                    <span>Lihat Produk</span>
                    <svg class="pb-arrow-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>

                <a href="#contact" class="pb-btn pb-btn-outline">
                    Hubungi Kami
                </a>
            </div>

            {{-- STATS CARDS --}}
            <div class="pb-stats-wrapper">
                <div class="pb-stat-card">
                    <strong>40+</strong>
                    <span>m² / Hari</span>
                </div>

                <div class="pb-stat-card">
                    <strong>3+</strong>
                    <span>Jenis Paving</span>
                </div>

                <div class="pb-stat-card">
                    <strong>100%</strong>
                    <span>Produksi Sendiri</span>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Reset gap spesifik untuk Hero dan About */
#home.pb-hero {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

#about {
    margin-top: 0 !important;
    padding-top: 60px !important;
}

#about > *:first-child {
    margin-top: 0 !important;
}

/* =========================================================
   HERO SECTION BASE
========================================================= */
.pb-hero {
    position: relative;
    min-height: 100vh;
    min-height: 100svh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background-color: #030712 !important;
    color: #f8fafc !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

/* Glowing Background Lights */
.pb-hero-glow-1 {
    position: absolute;
    top: 20%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 650px;
    height: 650px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, rgba(0,0,0,0) 70%);
    filter: blur(100px);
    pointer-events: none;
}

.pb-hero-glow-2 {
    position: absolute;
    bottom: -100px;
    right: 10%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.12) 0%, rgba(0,0,0,0) 70%);
    filter: blur(90px);
    pointer-events: none;
}

/* Inner Layout */
.pb-hero-inner {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 950px;
    margin: 0 auto;
    padding: 130px 20px 80px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

/* =========================================================
   LABEL BADGE
========================================================= */
.pb-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 6px 16px;
    border-radius: 99px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.3);
    backdrop-filter: blur(8px);
    margin-bottom: 28px;
}

.pb-label-text {
    color: #38bdf8;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.8px;
}

.pb-pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #38bdf8;
    box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.7);
    animation: pb-pulse 2s infinite;
}

@keyframes pb-pulse {
    0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.7);
    }
    70% {
        transform: scale(1);
        box-shadow: 0 0 0 8px rgba(56, 189, 248, 0);
    }
    100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(56, 189, 248, 0);
    }
}

/* =========================================================
   TYPOGRAPHY (DIREVISI AGAR LEBIH BESAR & JELAS TERBACA)
========================================================= */
.pb-hero h1 {
    margin: 0;
    max-width: 920px;
    color: #ffffff !important;
    font-size: clamp(38px, 7vw, 78px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -1.5px;
}

.pb-gradient-text {
    display: block;
    margin-top: 8px;
    font-size: clamp(42px, 8vw, 84px); /* Ukuran dibuat lebih menonjol dibanding baris atas */
    background: linear-gradient(135deg, #7dd3fc 0%, #38bdf8 50%, #0284c7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 900;
    filter: drop-shadow(0 0 25px rgba(56, 189, 248, 0.35)); /* Efek glow menyala */
    letter-spacing: -1px;
}

.pb-description {
    max-width: 620px;
    margin: 28px auto 38px;
    color: #94a3b8 !important;
    font-size: 16px;
    line-height: 1.7;
}

/* =========================================================
   BUTTONS
========================================================= */
.pb-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    margin-bottom: 56px;
}

.pb-btn {
    min-width: 160px;
    height: 52px;
    padding: 0 26px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.pb-btn-main {
    background: #38bdf8;
    color: #030712 !important;
    box-shadow: 0 10px 25px -5px rgba(56, 189, 248, 0.4);
}

.pb-btn-main:hover {
    background: #7dd3fc;
    transform: translateY(-3px);
    box-shadow: 0 15px 30px -5px rgba(56, 189, 248, 0.5);
}

.pb-arrow-icon {
    transition: transform 0.3s ease;
}

.pb-btn-main:hover .pb-arrow-icon {
    transform: translateX(4px);
}

.pb-btn-outline {
    border: 1px solid rgba(255, 255, 255, 0.15);
    background: rgba(15, 23, 42, 0.6) !important;
    color: #f8fafc !important;
    backdrop-filter: blur(8px);
}

.pb-btn-outline:hover {
    border-color: rgba(56, 189, 248, 0.5);
    background: rgba(56, 189, 248, 0.1) !important;
    color: #38bdf8 !important;
    transform: translateY(-3px);
}

/* =========================================================
   STATS CARDS
========================================================= */
.pb-stats-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    width: 100%;
    max-width: 700px;
}

.pb-stat-card {
    flex: 1;
    padding: 20px 16px;
    border-radius: 12px;
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(8px);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: all 0.3s ease;
}

.pb-stat-card:hover {
    border-color: rgba(56, 189, 248, 0.3);
    background: rgba(15, 23, 42, 0.9) !important;
    transform: translateY(-4px);
}

.pb-stat-card strong {
    color: #38bdf8 !important;
    font-size: 26px;
    font-weight: 800;
    line-height: 1;
}

.pb-stat-card span {
    margin-top: 8px;
    color: #64748b !important;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* =========================================================
   RESPONSIVE DESIGN
========================================================= */
@media (max-width: 768px) {
    .pb-stats-wrapper {
        gap: 10px;
    }
    
    .pb-stat-card {
        padding: 16px 10px;
    }
    
    .pb-stat-card strong {
        font-size: 20px;
    }
    
    .pb-stat-card span {
        font-size: 8px;
    }
}

@media (max-width: 576px) {
    .pb-hero-inner {
        padding: 110px 16px 60px;
    }

    .pb-hero h1 {
        font-size: 32px;
        line-height: 1.2;
    }

    .pb-gradient-text {
        font-size: 40px;
        margin-top: 6px;
    }

    .pb-description {
        font-size: 14px;
        margin: 20px auto 30px;
    }

    .pb-buttons {
        width: 100%;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 40px;
    }

    .pb-btn {
        width: 100%;
    }

    .pb-stats-wrapper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.pb-btn').forEach(function (button) {
        button.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (!href || href === '#') return;

            const target = document.querySelector(href);
            if (!target) return;

            e.preventDefault();

            const header = document.getElementById('paving-header');
            const offset = header ? header.offsetHeight : 0;

            const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;

            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        });
    });
});
</script>