{{-- Swiper CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section id="artikel" class="pb-artikel-section">
    {{-- Ambient Light Background Effect --}}
    <div class="pb-artikel-glow"></div>

    <div class="pb-artikel-container">

        {{-- HEADER SECTION --}}
        <div class="pb-artikel-header">
            <span class="pb-artikel-tag">
                <span class="pb-tag-dot"></span>
                INFORMASI & TIPS
            </span>
            <h2>Artikel & Edukasi Terbaru</h2>
            <p>Temukan panduan, tips perawatan paving block, dan inspirasi penataan halaman rumah Anda.</p>
        </div>

        {{-- CAROUSEL CONTAINER --}}
        <div class="pb-artikel-slider-wrapper">
            @if(count($articles) > 0)
                <div class="swiper pb-artikel-swiper">
                    <div class="swiper-wrapper">
                        @foreach ($articles as $item)
                            <div class="swiper-slide">
                                {{-- Card Clickable Direct to Article --}}
                                <a href="{{ route('frontend.articles.show', $item->slug) }}" class="pb-artikel-card">
                                    {{-- THUMBNAIL --}}
                                    <div class="pb-card-image">
                                        @if ($item->thumbnail)
                                            <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" loading="lazy">
                                        @else
                                            <div class="pb-no-image">
                                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                            </div>
                                        @endif
                                        <span class="pb-card-date">{{ $item->created_at->format('d M Y') }}</span>
                                    </div>

                                    {{-- KONTEN --}}
                                    <div class="pb-card-content">
                                        <h3>{{ $item->title }}</h3>
                                        <p>{{ Str::limit($item->excerpt, 90) }}</p>
                                        
                                        <div class="pb-card-link">
                                            <span>Baca Artikel</span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
               
                    {{-- Navigasi Controls --}}
                    <div class="pb-swiper-controls">
                        <div class="swiper-button-prev pb-swiper-nav"></div>
                        <div class="swiper-pagination pb-swiper-dots"></div>
                        <div class="swiper-button-next pb-swiper-nav"></div>
                    </div>
                </div>
            @else
                <div class="pb-artikel-empty">
                    <p>Belum ada artikel yang dipublikasikan.</p>
                </div>
            @endif
        </div>
     <div class="pb-artikel-action">
                    <a href="{{ route('frontend.articles.index') }}" class="btn-all-articles">
                        <span>Lihat Semua Artikel</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
    </div>
</section>

{{-- Swiper JS --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.pb-artikel-swiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            grabCursor: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: '.pb-swiper-dots',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                }
            }
        });
    });
</script>

<style>/* =========================================
   ARTIKEL SECTION (CAROUSEL UI)
========================================= */


/* =========================================
   BUTTON LIHAT SEMUA ARTIKEL
========================================= */
.pb-artikel-action {
    text-align: center;
    margin-top: 40px;
}

.btn-all-articles {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 28px;
    border-radius: 99px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.3);
    color: #38bdf8;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    backdrop-filter: blur(8px);
}

.btn-all-articles svg {
    transition: transform 0.3s ease;
}

.btn-all-articles:hover {
    background: #38bdf8;
    color: #030712;
    border-color: #38bdf8;
    box-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
    transform: translateY(-2px);
}

.btn-all-articles:hover svg {
    transform: translateX(4px);
}
.pb-artikel-section {
    padding: 80px 0 100px;
    background-color: #030712;
    color: #f8fafc;
    position: relative;
    overflow: hidden;
}

.pb-artikel-glow {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.07) 0%, rgba(0,0,0,0) 70%);
    pointer-events: none;
}

.pb-artikel-container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

/* Header */
.pb-artikel-header {
    text-align: center;
    margin-bottom: 45px;
}

.pb-artikel-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    border-radius: 99px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.2);
    color: #38bdf8;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    margin-bottom: 14px;
}

.pb-tag-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #38bdf8;
    box-shadow: 0 0 8px #38bdf8;
}

.pb-artikel-header h2 {
    margin: 0 0 10px;
    color: #ffffff;
    font-size: clamp(26px, 3.5vw, 36px);
    font-weight: 800;
}

.pb-artikel-header p {
    max-width: 520px;
    margin: 0 auto;
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.6;
}

/* Slider Wrapper */
.pb-artikel-slider-wrapper {
    position: relative;
    padding-bottom: 60px;
}

.pb-artikel-swiper {
    padding: 10px 5px 25px 5px !important;
}

/* Card Style */
.pb-artikel-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    background: rgba(15, 23, 42, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    overflow: hidden;
    text-decoration: none !important;
    backdrop-filter: blur(12px);
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

.pb-artikel-card:hover {
    transform: translateY(-8px);
    border-color: rgba(56, 189, 248, 0.4);
    box-shadow: 0 20px 40px -15px rgba(56, 189, 248, 0.2);
}

/* Image */
.pb-card-image {
    position: relative;
    width: 100%;
    height: 200px;
    background: #0f172a;
    overflow: hidden;
}

.pb-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.pb-artikel-card:hover .pb-card-image img {
    transform: scale(1.08);
}

.pb-no-image {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #475569;
}

.pb-card-date {
    position: absolute;
    bottom: 12px;
    left: 12px;
    padding: 5px 12px;
    border-radius: 20px;
    background: rgba(3, 7, 18, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #94a3b8;
    font-size: 11px;
    font-weight: 600;
}

/* Card Body */
.pb-card-content {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.pb-card-content h3 {
    margin: 0 0 10px;
    color: #f8fafc;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.4;
    transition: color 0.25s ease;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.pb-artikel-card:hover .pb-card-content h3 {
    color: #38bdf8;
}

.pb-card-content p {
    margin: 0 0 20px;
    color: #94a3b8;
    font-size: 13px;
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.pb-card-link {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #38bdf8;
    font-size: 13px;
    font-weight: 700;
}

.pb-card-link svg {
    transition: transform 0.25s ease;
}

.pb-artikel-card:hover .pb-card-link svg {
    transform: translateX(6px);
}

/* Swiper Controls Customization */
.pb-swiper-controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    margin-top: 35px;
}

.pb-swiper-nav {
    position: static !important;
    width: 44px !important;
    height: 44px !important;
    margin: 0 !important;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.8);
    border: 1px solid rgba(56, 189, 248, 0.25);
    color: #38bdf8 !important;
    transition: all 0.25s ease;
}

.pb-swiper-nav::after {
    font-size: 16px !important;
    font-weight: bold;
}

.pb-swiper-nav:hover {
    background: #38bdf8;
    color: #030712 !important;
    box-shadow: 0 0 15px rgba(56, 189, 248, 0.4);
}

.pb-swiper-dots {
    position: static !important;
    width: auto !important;
}

.pb-swiper-dots .swiper-pagination-bullet {
    background: #475569;
    opacity: 0.5;
    width: 8px;
    height: 8px;
    transition: all 0.3s ease;
}

.pb-swiper-dots .swiper-pagination-bullet-active {
    background: #38bdf8;
    opacity: 1;
    width: 24px;
    border-radius: 4px;
    box-shadow: 0 0 10px rgba(56, 189, 248, 0.5);
}

.pb-artikel-empty {
    text-align: center;
    padding: 40px;
    color: #64748b;
}</style>