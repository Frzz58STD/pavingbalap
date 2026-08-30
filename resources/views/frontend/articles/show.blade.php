@extends('frontend.layouts.master')

@section('content')
<div class="article-detail-section">
    {{-- Ambient Light & Grid Background --}}
    <div class="article-bg-glow glow-1"></div>
    <div class="article-bg-glow glow-2"></div>
    <div class="article-grid-pattern"></div>

    <div class="container position-relative z-2">

        <div class="row justify-content-center">
            <div class="col-lg-9">

                {{-- HEADER ARTIKEL --}}
                <div class="article-header mb-4">
                    <div class="article-badge mb-3">
                        <span class="badge-dot"></span>
                        <span class="badge-text">ARTIKEL & INFORMASI</span>
                    </div>

                    <h1 class="article-title">{{ $article->title }}</h1>
                    
                    <div class="article-meta">
                        <div class="meta-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <span>{{ $article->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="meta-divider"></div>
                        <div class="meta-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            <span>{{ ceil(str_word_count(strip_tags($article->content)) / 200) }} min baca</span>
                        </div>
                    </div>
                </div>

                {{-- GAMBAR UTAMA (THUMBNAIL) --}}
                @if($article->thumbnail)
                    <div class="article-image-frame mb-4">
                        <div class="article-image">
                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" loading="lazy">
                            <div class="article-image-overlay"></div>
                        </div>
                    </div>
                @endif

                {{-- KONTEN CARD UTAMA --}}
                <div class="article-card-wrapper mb-5">
                    
                    {{-- EXCERPT / RINGKASAN --}}
                    @if($article->excerpt)
                        <div class="article-excerpt">
                            <div class="excerpt-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 2.5-1 4.5-3 5.5z"></path><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 2.5-1 4.5-3 5.5z"></path></svg>
                            </div>
                            <p>{{ $article->excerpt }}</p>
                        </div>
                    @endif

                    {{-- ISI KONTEN ARTIKEL --}}
                    <div class="article-body">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    {{-- BOTTOM ACTIONS --}}
                    <div class="article-footer-action">
                        <a href="{{ route('frontend.articles.index') }}" class="btn-back-article">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                            <span>Kembali ke Daftar Artikel</span>
                        </a>

                        <div class="article-share">
                            <span class="share-label">Bagikan:</span>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . url()->current()) }}" target="_blank" class="share-btn whatsapp" title="Bagikan ke WhatsApp">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* =========================================
   ARTICLE DETAIL DARK SECTION
========================================= */
.article-detail-section {
    position: relative;
    padding: 100px 0 120px;
    background-color: #030712 !important; 
    color: #f8fafc !important;
    overflow: hidden;
    z-index: 1;
}

.article-detail-section .container {
    background: transparent !important;
}

/* =========================================
   AMBIENT GLOWS & GRID
========================================= */
.article-bg-glow {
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

.article-grid-pattern {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 28px 28px;
    opacity: 0.6;
    pointer-events: none;
    z-index: 1;
}

/* =========================================
   BREADCRUMB STYLING
========================================= */
.article-breadcrumb {
    background: rgba(15, 23, 42, 0.7) !important;
    border: 1px solid rgba(255, 255, 255, 0.08);
    padding: 8px 16px;
    border-radius: 20px;
    display: inline-flex;
    margin-bottom: 0;
}

.article-breadcrumb .breadcrumb-item a {
    color: #94a3b8;
    text-decoration: none;
    font-size: 13px;
    transition: color 0.3s ease;
}

.article-breadcrumb .breadcrumb-item a:hover {
    color: #38bdf8;
}

.article-breadcrumb .breadcrumb-item.active {
    color: #38bdf8;
    font-size: 13px;
    font-weight: 600;
}

.article-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    color: #64748b;
}

/* =========================================
   HEADER & METADATA
========================================= */
.article-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 20px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.25);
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

.article-title {
    font-size: clamp(26px, 3.5vw, 40px);
    font-weight: 800;
    line-height: 1.3;
    color: #ffffff !important;
    margin-bottom: 16px;
}

.article-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #94a3b8;
    font-size: 13px;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.meta-item svg {
    color: #38bdf8;
}

.meta-divider {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #64748b;
}

/* =========================================
   IMAGE & FRAME
========================================= */
.article-image-frame {
    position: relative;
    padding: 8px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(56, 189, 248, 0.3), rgba(255, 255, 255, 0.02));
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.article-image {
    position: relative;
    max-height: 440px;
    border-radius: 14px;
    overflow: hidden;
    background: #0f172a;
}

.article-image img {
    width: 100%;
    height: 100%;
    max-height: 440px;
    object-fit: cover;
    filter: brightness(0.9) contrast(1.02);
}

.article-image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 60%, rgba(3, 7, 18, 0.6) 100%);
    pointer-events: none;
}

/* =========================================
   CARD WRAPPER & BODY CONTENT
========================================= */
.article-card-wrapper {
    background: rgba(15, 23, 42, 0.7) !important;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 32px;
    backdrop-filter: blur(12px);
}

.article-excerpt {
    display: flex;
    gap: 16px;
    padding: 18px 20px;
    background: rgba(56, 189, 248, 0.06);
    border-left: 3px solid #38bdf8;
    border-radius: 0 12px 12px 0;
    margin-bottom: 28px;
}

.excerpt-icon {
    color: #38bdf8;
    flex-shrink: 0;
}

.article-excerpt p {
    margin: 0;
    color: #cbd5e1;
    font-size: 15px;
    line-height: 1.6;
    font-weight: 500;
}

.article-body {
    color: #94a3b8 !important;
    font-size: 15px;
    line-height: 1.8;
}

/* =========================================
   FOOTER ACTIONS
========================================= */
.article-footer-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 24px;
    margin-top: 36px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    flex-wrap: wrap;
    gap: 16px;
}

.btn-back-article {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 10px;
    background: rgba(56, 189, 248, 0.1);
    border: 1px solid rgba(56, 189, 248, 0.3);
    color: #38bdf8;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-back-article:hover {
    background: #38bdf8;
    color: #030712;
    box-shadow: 0 0 15px rgba(56, 189, 248, 0.4);
}

.article-share {
    display: flex;
    align-items: center;
    gap: 10px;
}

.share-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
}

.share-btn {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #f8fafc;
    transition: all 0.3s ease;
}

.share-btn.whatsapp:hover {
    background: #25D366;
    color: #fff;
    border-color: #25D366;
    box-shadow: 0 0 12px rgba(37, 211, 102, 0.4);
}

@media (max-width: 576px) {
    .article-card-wrapper {
        padding: 20px;
    }
}
</style>
@endsection