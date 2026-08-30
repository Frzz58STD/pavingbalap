<header id="paving-header">
    <div class="paving-navbar-inner">

        <a href="{{ url('/') }}" class="paving-logo">
            Karyo Joyo<span>Paving</span>
        </a>

        <nav class="paving-navigation">
            <a href="{{ request()->is('/') ? '#home' : url('/#home') }}" class="paving-nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="{{ request()->is('/') ? '#about' : url('/#about') }}" class="paving-nav-link">Tentang</a>
            <a href="{{ request()->is('/') ? '#produk' : url('/#produk') }}" class="paving-nav-link">Produk</a>
            <a href="{{ request()->is('/') ? '#keunggulan' : url('/#keunggulan') }}" class="paving-nav-link">Keunggulan</a>
            <a href="{{ request()->is('/') ? '#artikel' : url('/#artikel') }}" class="paving-nav-link">Artikel</a>            
            <a href="{{ request()->is('/') ? '#contact' : url('/#contact') }}" class="paving-nav-link">Kontak</a>
            <a href="{{ request()->is('/') ? '#produk' : url('/#produk') }}" class="paving-button">Lihat Produk</a>
        </nav>

        <button type="button" class="paving-menu-button" id="pavingMenuButton" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div class="paving-mobile-menu" id="pavingMobileMenu">
        <a href="{{ request()->is('/') ? '#home' : url('/#home') }}">Home</a>
        <a href="{{ request()->is('/') ? '#about' : url('/#about') }}">Tentang</a>
        <a href="{{ request()->is('/') ? '#produk' : url('/#produk') }}">Produk</a>
        <a href="{{ request()->is('/') ? '#keunggulan' : url('/#keunggulan') }}">Keunggulan</a>
        <a href="{{ request()->is('/') ? '#artikel' : url('/#artikel') }}" class="paving-nav-link">Artikel</a>            
        <a href="{{ request()->is('/') ? '#contact' : url('/#contact') }}">Kontak</a>
        <a href="{{ request()->is('/') ? '#produk' : url('/#produk') }}" class="mobile-button">Lihat Produk</a>
    </div>
</header>

<style>
#paving-header {
    position:fixed; top:0; left:0; width:100%; height:82px;
    z-index:999999; background:transparent;
    transition:.35s ease;
}

#paving-header.scrolled {
    height:72px;
    background:rgba(8,18,28,.94);
    box-shadow:0 8px 30px rgba(0,0,0,.18);
    backdrop-filter:blur(12px);
    -webkit-backdrop-filter:blur(12px);
}

.paving-navbar-inner {
    width:100%; height:100%; padding:0 6%;
    display:flex; align-items:center;
    justify-content:space-between;
    box-sizing:border-box;
}

.paving-logo {
    color:#fff!important; font-size:25px; font-weight:800;
    letter-spacing:-1px; text-decoration:none!important;
    white-space:nowrap;
}

.paving-logo span { color:#38BDF8; }

.paving-navigation {
    display:flex; align-items:center; gap:28px;
}

.paving-nav-link {
    position:relative; padding:10px 0;
    color:#fff!important; font-size:13px; font-weight:600;
    text-decoration:none!important; transition:.25s;
}

.paving-nav-link::after {
    content:""; position:absolute; left:0; bottom:2px;
    width:0; height:2px; border-radius:5px;
    background:#38BDF8; transition:.25s;
}

.paving-nav-link:hover,
.paving-nav-link.active {
    color:#38BDF8!important;
}

.paving-nav-link:hover::after,
.paving-nav-link.active::after {
    width:100%;
}

.paving-button {
    display:inline-flex; align-items:center; justify-content:center;
    min-height:42px; padding:0 21px; border-radius:5px;
    background:#38BDF8; color:#fff!important;
    font-size:12px; font-weight:700; text-decoration:none!important;
    box-shadow:0 5px 18px rgba(56,189,248,.25);
    transition:.25s;
}

.paving-button:hover {
    background:#0EA5E9; transform:translateY(-2px);
}

.paving-menu-button {
    display:none; width:42px; height:42px; padding:8px;
    border:0; background:transparent; cursor:pointer;
}

.paving-menu-button span {
    display:block; width:24px; height:2px; margin:5px auto;
    background:#fff; border-radius:3px;
}

.paving-mobile-menu { display:none; }

@media(max-width:1050px) {
    .paving-navigation { gap:18px; }
    .paving-navbar-inner { padding:0 4%; }
}

@media(max-width:768px) {
    #paving-header,
    #paving-header.scrolled { height:70px; }

    .paving-navbar-inner { padding:0 22px; }
    .paving-logo { font-size:22px; }
    .paving-navigation { display:none; }
    .paving-menu-button { display:block; }

    .paving-mobile-menu {
        position:absolute; top:70px; left:0; width:100%;
        padding:12px 22px 22px; box-sizing:border-box;
        background:rgba(8,18,28,.97);
        box-shadow:0 15px 35px rgba(0,0,0,.2);
        backdrop-filter:blur(12px);
    }

    .paving-mobile-menu.show { display:block; }

    .paving-mobile-menu a {
        display:block; padding:15px 5px;
        border-bottom:1px solid rgba(255,255,255,.08);
        color:#fff!important; font-size:14px; font-weight:600;
        text-decoration:none!important;
    }

    .paving-mobile-menu a:hover { color:#38BDF8!important; }

    .paving-mobile-menu .mobile-button {
        margin-top:15px; padding:13px; border:0;
        border-radius:5px; background:#38BDF8;
        text-align:center;
    }

    .paving-mobile-menu .mobile-button:hover {
        background:#0EA5E9; color:#fff!important;
    }
}

@media(max-width:400px) {
    .paving-navbar-inner { padding:0 18px; }
    .paving-logo { font-size:20px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const header = document.getElementById('paving-header');
    const button = document.getElementById('pavingMenuButton');
    const menu = document.getElementById('pavingMobileMenu');

    function scrollNav(){
        header.classList.toggle('scrolled', window.scrollY > 40);
    }

    window.addEventListener('scroll', scrollNav);
    scrollNav();

    button?.addEventListener('click', function(){
        menu.classList.toggle('show');
    });

    menu?.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => menu.classList.remove('show'));
    });

    // Fitur auto active link scroll hanya berjalan jika berada di halaman beranda (/)
    const isHomePage = window.location.pathname === '/' || window.location.pathname === '';
    const sections = document.querySelectorAll('section[id]');
    const links = document.querySelectorAll('.paving-nav-link');

    if (isHomePage && sections.length > 0) {
        function activeNav(){
            let current = 'home';

            sections.forEach(section => {
                if(window.scrollY >= section.offsetTop - 180) {
                    current = section.id;
                }
            });

            links.forEach(link => {
                const href = link.getAttribute('href');
                if (href && href.startsWith('#')) {
                    link.classList.toggle('active', href === '#' + current);
                }
            });
        }

        window.addEventListener('scroll', activeNav);
        activeNav();
    }
});
</script>