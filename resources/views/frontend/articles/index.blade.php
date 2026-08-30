@extends('frontend.layouts.master') {{-- Sesuaikan dengan nama layout utama frontend kamu --}}

@section('content')
<section class="pb-articles-page">
    <div class="pb-articles-glow"></div>

    <div class="pb-articles-container">
        {{-- Header Halaman --}}
        <div class="pb-articles-header">
            <span class="pb-articles-tag">
                <span class="pb-tag-dot"></span>
                BLOG & INFORMASI
            </span>
            <h1>Semua Artikel & Tips Paving</h1>
            <p>Kumpulan panduan teknis, tips perawatan, dan inspirasi penataan kawasan menggunakan paving block.</p>
        </div>

        {{-- Grid Daftar Artikel --}}
        <div class="pb-articles-grid">
            @forelse ($articles as $item)
                <a href="{{ route('frontend.articles.show', $item->slug) }}" class="pb-article-card">
                    <div class="pb-card-image">
                        @if ($item->thumbnail)
                            <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" loading="lazy">
                        @else
                            <div class="pb-no-image">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </div>
                        @endif
                        <span class="pb-card-date">{{ $item->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="pb-card-body">
                        <h2>{{ $item->title }}</h2>
                        <p>{{ Str::limit($item->excerpt, 120) }}</p>

                        <div class="pb-card-footer">
                            <span>Baca Selengkapnya</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
            @empty
                <div class="pb-articles-empty">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <p>Belum ada artikel yang dipublikasikan saat ini.</p>
                </div>
            @endforelse
        </div>

        {{-- Tombol Kembali Ke Frontend / Beranda Utama --}}
        <div class="pb-back-wrapper">
            <a href="/" class="btn-back-home">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                <span>Kembali ke Beranda Utama</span>
            </a>
        </div>

        {{-- Links Pagination --}}
        <div class="pb-pagination-wrapper">
            {{ $articles->links() }}
        </div>
    </div>
</section>

<style>
.pb-articles-page {
    padding: 100px 0 80px;
    background-color: #030712;
    color: #f8fafc;
    position: relative;
    min-height: 80vh;
    overflow: hidden;
}

.pb-articles-glow {
    position: absolute;
    top: 15%;
    left: 50%;
    transform: translateX(-50%);
    width: 600px;
    height: 400px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.06) 0%, rgba(0,0,0,0) 70%);
    pointer-events: none;
}

.pb-articles-container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.pb-articles-header {
    text-align: center;
    margin-bottom: 50px;
}

.pb-articles-tag {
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
    margin-bottom: 16px;
}

.pb-tag-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #38bdf8;
    box-shadow: 0 0 8px #38bdf8;
}

.pb-articles-header h1 {
    margin: 0 0 12px;
    color: #ffffff;
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
}

.pb-articles-header p {
    max-width: 550px;
    margin: 0 auto;
    color: #94a3b8;
    font-size: 15px;
    line-height: 1.6;
}

.pb-articles-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.pb-article-card {
    display: flex;
    flex-direction: column;
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    overflow: hidden;
    text-decoration: none !important;
    backdrop-filter: blur(10px);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.pb-article-card:hover {
    transform: translateY(-6px);
    border-color: rgba(56, 189, 248, 0.35);
    box-shadow: 0 15px 35px -10px rgba(56, 189, 248, 0.15);
}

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
    transition: transform 0.4s ease;
}

.pb-article-card:hover .pb-card-image img {
    transform: scale(1.06);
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
    padding: 4px 10px;
    border-radius: 20px;
    background: rgba(3, 7, 18, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #94a3b8;
    font-size: 11px;
    font-weight: 600;
}

.pb-card-body {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.pb-card-body h2 {
    margin: 0 0 10px;
    color: #f8fafc;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.4;
    transition: color 0.2s ease;
}

.pb-article-card:hover .pb-card-body h2 {
    color: #38bdf8;
}

.pb-card-body p {
    margin: 0 0 18px;
    color: #94a3b8;
    font-size: 13px;
    line-height: 1.6;
}

.pb-card-footer {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #38bdf8;
    font-size: 12px;
    font-weight: 700;
}

.pb-card-footer svg {
    transition: transform 0.2s ease;
}

.pb-article-card:hover .pb-card-footer svg {
    transform: translateX(4px);
}

.pb-articles-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #64748b;
}

.pb-articles-empty p {
    margin-top: 12px;
    font-size: 15px;
}

/* Back Button Styling */
.pb-back-wrapper {
    margin-top: 40px;
    display: flex;
    justify-content: center;
}

.btn-back-home {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 12px;
    background: rgba(56, 189, 248, 0.1);
    border: 1px solid rgba(56, 189, 248, 0.3);
    color: #38bdf8;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.3s ease;
}

.btn-back-home:hover {
    background: #38bdf8;
    color: #030712;
    box-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
    transform: translateY(-2px);
}

.pb-pagination-wrapper {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

@media (max-width: 991px) {
    .pb-articles-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 640px) {
    .pb-articles-grid { grid-template-columns: 1fr; }
}
</style>
@endsection