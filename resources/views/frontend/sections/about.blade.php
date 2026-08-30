<section id="about" class="about-section">
    {{-- Ambient Light & Grid Background --}}
    <div class="about-bg-glow glow-1"></div>
    <div class="about-bg-glow glow-2"></div>
    <div class="about-grid-pattern"></div>

    <div class="container">
        <div class="about-grid">

            {{-- VISUAL SIDE --}}
            <div class="about-image-wrapper">
                <div class="about-image-frame">
                    <div class="about-image">
                        <img src="{{ asset('frontend/assets/images/about.jpg') }}" 
                             alt="Tentang PavingBalap" 
                             loading="lazy">
                        <div class="about-image-overlay"></div>
                    </div>
                </div>

                {{-- FLOATING BADGE CARD --}}
                <div class="about-floating-card">
                    <div class="about-floating-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <div class="about-floating-text">
                        <strong>Kualitas Teruji</strong>
                        <small>Mutu K-250 s/d K-300</small>
                    </div>
                </div>
            </div>

            {{-- CONTENT SIDE --}}
            <div class="about-content">

                <div class="about-badge">
                    <span class="badge-dot"></span>
                    <span class="badge-text">TENTANG PAVINGBALAP</span>
                </div>

                <h2>
                    Solusi Paving Presisi 
                    <span class="text-gradient">Untuk Konstruksi Kokoh</span>
                </h2>

                <p class="about-lead">
                    PavingBalap adalah produsen utama paving block presisi tinggi yang siap mendukung berbagai skala kebutuhan pembangunan Anda.
                </p>

                <p class="about-desc">
                    Dengan formulasi material padat teruji dan sistem press hidrolik modern, kami menjamin setiap unit paving memiliki daya tahan beban maksimal serta presisi ukuran untuk kerapian pemasangan.
                </p>

                {{-- FEATURES GRID --}}
                <div class="about-features">
                    <div class="about-feature-card">
                        <div class="feature-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        </div>
                        <div class="feature-info">
                            <strong>Daya Tahan Ekstra</strong>
                            <span>Tahan cuaca ekstrem & lintasan beban berat.</span>
                        </div>
                    </div>

                    <div class="about-feature-card">
                        <div class="feature-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        </div>
                        <div class="feature-info">
                            <strong>Suplai Tepat Waktu</strong>
                            <span>Armada mandiri siap kirim langsung ke lokasi.</span>
                        </div>
                    </div>
                </div>

                {{-- STATS STRIP --}}
                <div class="about-stats-container">
                    <div class="about-stat-item">
                        <div class="stat-number">100<span class="stat-unit">%</span></div>
                        <div class="stat-label">PRESISI CETAK</div>
                    </div>

                    <div class="stat-divider"></div>

                    <div class="about-stat-item">
                        <div class="stat-number">50<span class="stat-unit">+</span></div>
                        <div class="stat-label">PROYEK TERLAYANI</div>
                    </div>

                    <div class="stat-divider"></div>

                    <div class="about-stat-item">
                        <div class="stat-number">K250-300</div>
                        <div class="stat-label">MUTU PAVING</div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<style>
/* =========================================
   FORCE DARK BACKGROUND & BASE STYLES
========================================= */
.about-section {
    position: relative;
    padding: 100px 0;
    background-color: #030712 !important; 
    color: #f8fafc !important;
    overflow: hidden;
    z-index: 1;
}

.about-section .container,
.about-section .about-grid,
.about-section .about-content {
    background: transparent !important;
}

/* =========================================
   AMBIENT GLOWS & GRID
========================================= */
.about-bg-glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(130px);
    pointer-events: none;
    z-index: 1;
}

.glow-1 {
    top: -80px;
    right: -80px;
    width: 420px;
    height: 420px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.18) 0%, rgba(0,0,0,0) 70%);
}

.glow-2 {
    bottom: -100px;
    left: -100px;
    width: 380px;
    height: 380px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.15) 0%, rgba(0,0,0,0) 70%);
}

.about-grid-pattern {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 28px 28px;
    opacity: 0.6;
    pointer-events: none;
    z-index: 1;
}

/* =========================================
   GRID & LAYOUT
========================================= */
.about-grid {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 60px;
    align-items: center;
}

/* =========================================
   IMAGE & FLOATING CARD
========================================= */
.about-image-wrapper {
    position: relative;
}

.about-image-frame {
    position: relative;
    padding: 10px;
    border-radius: 24px;
    background: linear-gradient(135deg, rgba(56, 189, 248, 0.3), rgba(255, 255, 255, 0.02));
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.about-image {
    position: relative;
    height: 460px;
    border-radius: 16px;
    overflow: hidden;
    background: #0f172a;
}

.about-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.88) contrast(1.05);
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.about-image-frame:hover img {
    transform: scale(1.05);
}

.about-image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 50%, rgba(3, 7, 18, 0.8) 100%);
    pointer-events: none;
}

.about-floating-card {
    position: absolute;
    z-index: 3;
    right: -15px;
    bottom: 30px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    background: rgba(15, 23, 42, 0.9) !important;
    border: 1px solid rgba(56, 189, 248, 0.3);
    border-radius: 14px;
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(12px);
}

.about-floating-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(56, 189, 248, 0.15);
    color: #38bdf8;
}

.about-floating-text strong {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #f8fafc;
}

.about-floating-text small {
    display: block;
    margin-top: 2px;
    color: #38bdf8;
    font-size: 11px;
    font-weight: 600;
}

/* =========================================
   TEXT & FEATURES
========================================= */
.about-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 20px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.25);
    margin-bottom: 20px;
}

.badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #38bdf8;
    box-shadow: 0 0 10px #38bdf8;
}

.badge-text {
    color: #38bdf8;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.about-content h2 {
    margin: 0 0 16px;
    font-size: clamp(28px, 3.5vw, 42px);
    line-height: 1.2;
    font-weight: 800;
    color: #ffffff !important;
}

.text-gradient {
    display: block;
    background: linear-gradient(90deg, #38bdf8, #06b6d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.about-lead {
    color: #94a3b8 !important;
    font-size: 15px;
    line-height: 1.6;
    margin-bottom: 10px;
}

.about-desc {
    color: #64748b !important;
    font-size: 14px;
    line-height: 1.65;
    margin-bottom: 28px;
}

.about-features {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 32px;
}

.about-feature-card {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    padding: 16px;
    background: rgba(15, 23, 42, 0.7) !important;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
}

.feature-icon {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: rgba(56, 189, 248, 0.12);
    color: #38bdf8;
}

.feature-info strong {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #f8fafc;
    margin-bottom: 3px;
}

.feature-info span {
    display: block;
    color: #64748b;
    font-size: 11px;
    line-height: 1.4;
}

/* =========================================
   STATS
========================================= */
.about-stats-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.about-stat-item {
    flex: 1;
    text-align: center;
}

.stat-number {
    font-size: 26px;
    font-weight: 800;
    line-height: 1;
    color: #38bdf8;
}

.stat-unit {
    font-size: 16px;
    margin-left: 2px;
}

.stat-label {
    margin-top: 6px;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.8px;
}

.stat-divider {
    width: 1px;
    height: 30px;
    background: rgba(255, 255, 255, 0.08);
    margin: 0 10px;
}

/* =========================================
   RESPONSIVE DESIGN (MEDIA QUERIES)
========================================= */

/* Tablet & Moderate Screens (Laptop kecil / iPad) */
@media (max-width: 991px) {
    .about-section {
        padding: 80px 0;
    }

    .about-grid {
        grid-template-columns: 1fr;
        gap: 48px;
    }

    .about-image {
        height: 380px;
    }

    .about-floating-card {
        right: 20px;
        bottom: 20px;
    }

    .about-content {
        text-align: center;
    }

    .about-badge {
        margin: 0 auto 18px;
    }

    .about-features {
        text-align: left;
    }
}

/* Mobile Screens (HP Smartphone) */
@media (max-width: 576px) {
    .about-section {
        padding: 60px 0;
    }

    .about-image {
        height: 280px;
    }

    .about-floating-card {
        position: relative;
        right: auto;
        bottom: auto;
        margin-top: -30px;
        margin-left: 15px;
        margin-right: 15px;
        justify-content: center;
        padding: 12px 16px;
    }

    .about-floating-icon {
        width: 32px;
        height: 32px;
    }

    .about-floating-icon svg {
        width: 18px;
        height: 18px;
    }

    .about-floating-text strong {
        font-size: 12px;
    }

    .about-floating-text small {
        font-size: 10px;
    }

    .about-features {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .about-stats-container {
        flex-direction: column;
        gap: 18px;
        padding-top: 24px;
    }

    .stat-divider {
        display: none;
    }

    .stat-number {
        font-size: 24px;
    }

    .stat-label {
        font-size: 11px;
    }
}
</style>