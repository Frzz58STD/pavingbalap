<section id="contact" class="contact-section">

    {{-- Ambient Background Elements --}}
    <div class="contact-glow glow-1"></div>
    <div class="contact-glow glow-2"></div>
    <div class="contact-grid-pattern"></div>

    <div class="container position-relative z-2">

        {{-- SECTION HEADER --}}
        <div class="contact-header text-center">
            <div class="contact-badge">
                <span class="badge-dot"></span>
                <span class="badge-text">HUBUNGI KAMI</span>
            </div>

            <h2>
                Mulai Proyek Anda Bersama
                <span class="text-gradient">Karyo Joyo Paving</span>
            </h2>

            <p class="contact-lead">
                Konsultasikan kebutuhan paving block, penawaran harga,
                atau jadwal survei lokasi secara gratis dengan tim kami.
            </p>
        </div>

        {{-- SINGLE CARD --}}
        <div class="contact-card-row">
            <div class="contact-card-column">

                <div class="contact-single-card">

                    {{-- CARD HEADER --}}
                    <div class="card-head text-center">
                        <h3>Informasi Kontak</h3>
                        <p>
                            Silakan hubungi kami langsung via WhatsApp
                            atau saluran komunikasi resmi berikut.
                        </p>
                    </div>

                    {{-- CONTACT ITEMS --}}
                    <div class="contact-items-grid">

                        {{-- Alamat --}}
                        <div class="contact-item">
                            <div class="icon-wrapper">
                                <svg width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>

                            <div class="item-content">
                                <span class="item-label">LOKASI UTAMA</span>
                                <h4>Yogyakarta, Indonesia</h4>
                                <p>Area DIY & Jawa Tengah</p>
                            </div>
                        </div>

                        {{-- WhatsApp --}}
                        <div class="contact-item">
                            <div class="icon-wrapper">
                                <svg width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                                    19.79 19.79 0 0 1-8.63-3.07
                                    19.5 19.5 0 0 1-6-6
                                    19.79 19.79 0 0 1-3.07-8.67
                                    A2 2 0 0 1 4.11 2h3
                                    a2 2 0 0 1 2 1.72
                                    12.84 12.84 0 0 0 .7 2.81
                                    2 2 0 0 1-.45 2.11L8.09 9.91
                                    a16 16 0 0 0 6 6l1.27-1.27
                                    a2 2 0 0 1 2.11-.45
                                    12.84 12.84 0 0 0 2.81.7
                                    A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>

                            <div class="item-content">
                                <span class="item-label">WHATSAPP</span>
                                <h4>083147712313</h4>
                                <p>Respon cepat jam kerja</p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="contact-item">
                            <div class="icon-wrapper">
                                <svg width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12
                                    c0 1.1-.9 2-2 2H4
                                    c-1.1 0-2-.9-2-2V6
                                    c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>

                            <div class="item-content">
                                <span class="item-label">Email</span>
                                <h4>karyojoyopaving@gmail.com</h4>
                                <p>Kerja sama & tender resmi</p>
                            </div>
                        </div>

                    </div>

                    {{-- CTA --}}
                    <div class="card-action-wrapper">

                        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20PavingBalap,%20saya%20ingin%20berkonsultasi%20mengenai%20proyek%20paving"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-submit-glow">

                            <span>Chat Langsung via WhatsApp</span>

                            <svg width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>

                        </a>

                        <div class="contact-status-bar">
                            <span class="status-dot"></span>
                            <span>Layanan Konsultasi Online Aktif</span>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</section>


<style>

/* =========================================
   CONTACT SECTION BASE
========================================= */

.contact-section {
    position: relative;
    padding: 120px 0;
    background-color: #030712 !important;
    color: #f8fafc !important;
    overflow: hidden;
    z-index: 1;
}


/* =========================================
   AMBIENT BACKGROUND
========================================= */

.contact-glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(140px);
    pointer-events: none;
    z-index: 1;
}

.contact-glow.glow-1 {
    top: 10%;
    left: -5%;
    width: 600px;
    height: 600px;
    background: radial-gradient(
        circle,
        rgba(56, 189, 248, 0.12) 0%,
        rgba(0, 0, 0, 0) 70%
    );
}

.contact-glow.glow-2 {
    bottom: -5%;
    right: -5%;
    width: 600px;
    height: 600px;
    background: radial-gradient(
        circle,
        rgba(6, 182, 212, 0.08) 0%,
        rgba(0, 0, 0, 0) 70%
    );
}

.contact-grid-pattern {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(
        rgba(255, 255, 255, 0.07) 1px,
        transparent 1px
    );
    background-size: 32px 32px;
    opacity: 0.4;
    pointer-events: none;
    z-index: 1;
}


/* =========================================
   HEADER
========================================= */

.contact-header {
    width: 100%;
    max-width: 680px;
    margin: 0 auto 50px;
    text-align: center;
}

.contact-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    border-radius: 99px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.25);
    margin-bottom: 20px;
}

.contact-badge .badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #38bdf8;
    box-shadow: 0 0 10px #38bdf8;
}

.contact-badge .badge-text {
    color: #38bdf8;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.8px;
}

.contact-header h2 {
    font-size: clamp(30px, 4vw, 44px);
    font-weight: 800;
    line-height: 1.2;
    color: #ffffff !important;
    margin-bottom: 16px;
    letter-spacing: -1px;
}

.contact-header .text-gradient {
    background: linear-gradient(90deg, #38bdf8, #06b6d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.contact-lead {
    color: #94a3b8 !important;
    font-size: 16px;
    line-height: 1.65;
}


/* =========================================
   CARD CENTER
========================================= */

.contact-card-row {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.contact-card-column {
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
}


/* =========================================
   SINGLE CARD
========================================= */

.contact-single-card {
    position: relative;
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
    padding: 48px 40px;
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    backdrop-filter: blur(16px);
    display: flex;
    text-align: center;
    align-items: center;
    flex-direction: column;
    gap: 36px;
    box-sizing: border-box;
}


/* =========================================
   CARD HEADER
========================================= */

.card-head {
    width: 100%;
    text-align: center;
}

.card-head h3 {
    font-size: 26px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 8px;
}

.card-head p {
    color: #94a3b8;
    font-size: 14px;
    margin: 0;
}


/* =========================================
   CONTACT ITEMS
========================================= */

.contact-items-grid {
    width: 100%;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.contact-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 12px;
    padding: 20px 16px;
    border-radius: 16px;
    background: rgba(30, 41, 59, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.contact-item .icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.2);
    color: #38bdf8;
    display: flex;
    align-items: center;
    justify-content: center;
}

.contact-item .item-content {
    width: 100%;
}

.contact-item .item-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
    color: #38bdf8;
    display: block;
    margin-bottom: 5px;
}

.contact-item h4 {
    font-size: 15px;
    font-weight: 600;
    color: #ffffff;
    margin: 0;
    word-break: break-word;
}

.contact-item p {
    font-size: 12px;
    color: #64748b;
    margin: 5px 0 0;
}


/* =========================================
   ACTION
========================================= */

.card-action-wrapper {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}

.btn-submit-glow {
    width: 100%;
    max-width: 420px;
    padding: 16px 28px;
    border-radius: 12px;
    background: linear-gradient(90deg, #38bdf8, #06b6d4);
    color: #030712;
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-decoration: none;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 0 20px rgba(56, 189, 248, 0.3);
}

.btn-submit-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(56, 189, 248, 0.5);
    color: #030712;
    background: linear-gradient(90deg, #7dd3fc, #22d3ee);
}


/* =========================================
   STATUS
========================================= */

.contact-status-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 13px;
    color: #38bdf8;
    font-weight: 500;
}

.contact-status-bar .status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 10px #10b981;
}


/* =========================================
   TABLET
========================================= */

@media (max-width: 991px) {

    .contact-section {
        padding: 90px 0;
    }

    .contact-items-grid {
        gap: 16px;
    }

}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 768px) {

    .contact-section {
        padding: 70px 0;
    }

    .contact-header {
        padding: 0 15px;
        margin-bottom: 40px;
    }

    .contact-card-row {
        padding: 0 15px;
        box-sizing: border-box;
    }

    .contact-card-column {
        width: 100%;
        max-width: 800px;
    }

    .contact-single-card {
        width: 100%;
        padding: 32px 20px;
        border-radius: 20px;
        gap: 28px;
    }

    .contact-items-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .contact-item {
        padding: 18px 14px;
    }

    .card-head h3 {
        font-size: 23px;
    }

    .card-head p {
        font-size: 13px;
        line-height: 1.6;
    }

    .btn-submit-glow {
        max-width: 100%;
        font-size: 14px;
        padding: 15px 20px;
    }

}


/* =========================================
   SMALL MOBILE
========================================= */

@media (max-width: 380px) {

    .contact-single-card {
        padding: 28px 16px;
    }

    .contact-item h4 {
        font-size: 14px;
    }

    .btn-submit-glow {
        font-size: 13px;
    }

}

</style>