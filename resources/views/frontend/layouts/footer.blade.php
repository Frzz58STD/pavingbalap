<footer class="footer-section">
    {{-- Ambient Light agar warnanya menyatu dengan section atas --}}
    <div class="footer-glow"></div>
    <div class="footer-grid-pattern"></div>

    <div class="container position-relative z-2">
        <div class="row g-4 justify-content-between">
            
            {{-- BRAND / ABOUT --}}
            <div class="col-lg-5 col-md-6">
                <div class="footer-brand">
                    <h5 class="brand-title">Paving<span class="text-gradient">Balap</span></h5>
                    <p class="brand-desc">
                        Solusi paving block berkualitas tinggi dan presisi untuk kebutuhan pembangunan jalan, garasi, dan area komersial Anda.
                    </p>
                    <div class="footer-status-tag">
                        <span class="status-dot"></span>
                        <span>Siap Melayani Area DIY & Jateng</span>
                    </div>
                </div>
            </div>

            {{-- MENU NAVIGASI --}}
            <div class="col-lg-3 col-md-3 col-6">
                <div class="footer-links-group">
                    <h6>Navigasi</h6>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#produk">Katalog Produk</a></li>
                        <li><a href="#contact">Hubungi Kami</a></li>
                    </ul>
                </div>
            </div>

            {{-- KONTAK RINGKAS --}}
            <div class="col-lg-3 col-md-3 col-6">
                <div class="footer-contact-group">
                    <h6>Kontak</h6>
                    <ul class="footer-contact-info">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Yogyakarta, Indonesia</span>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <span>0812-3456-7890</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        {{-- SEPARATOR & COPYRIGHT --}}
        <div class="footer-bottom">
            <p>© {{ date('Y') }} <span class="text-white fw-bold">PavingBalap</span>. All Rights Reserved.</p>
        </div>
    </div>
</footer>
<style>
    /* =========================================
   FOOTER - SEAMLESS DARK STYLING
========================================= */
.footer-section {
    position: relative;
    padding: 80px 0 30px;
    /* Menyamakan warna background persis dengan section atas */
    background-color: #030712 !important; 
    color: #f8fafc;
    overflow: hidden;
    border-top: 1px solid rgba(255, 255, 255, 0.08); /* Garis batas halus */
}

/* Background Ambient Glow */
.footer-glow {
    position: absolute;
    bottom: -20%;
    left: 50%;
    transform: translateX(-50%);
    width: 800px;
    height: 300px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, rgba(0,0,0,0) 70%);
    pointer-events: none;
    z-index: 1;
}

.footer-grid-pattern {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px);
    background-size: 32px 32px;
    opacity: 0.3;
    pointer-events: none;
    z-index: 1;
}

/* Brand Section */
.footer-brand .brand-title {
    font-size: 26px;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}

.footer-brand .text-gradient {
    background: linear-gradient(90deg, #38bdf8, #06b6d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.footer-brand .brand-desc {
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
    max-width: 380px;
}

.footer-status-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 99px;
    background: rgba(56, 189, 248, 0.06);
    border: 1px solid rgba(56, 189, 248, 0.18);
    font-size: 12px;
    color: #38bdf8;
}

.footer-status-tag .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 8px #10b981;
}

/* Headers */
.footer-links-group h6,
.footer-contact-group h6 {
    color: #ffffff;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 20px;
    letter-spacing: 0.5px;
}

/* Menu Links */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-links a {
    color: #94a3b8;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.25s ease;
    display: inline-block;
}

.footer-links a:hover {
    color: #38bdf8;
    transform: translateX(4px);
}

/* Contact Info */
.footer-contact-info {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.footer-contact-info li {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #94a3b8;
    font-size: 14px;
}

.footer-contact-info svg {
    color: #38bdf8;
    flex-shrink: 0;
}

/* Bottom / Copyright */
.footer-bottom {
    margin-top: 60px;
    padding-top: 24px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    text-align: center;
}

.footer-bottom p {
    color: #64748b;
    font-size: 13px;
    margin: 0;
}
</style>