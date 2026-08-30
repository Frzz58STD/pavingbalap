<section id="produk" class="pb-katalog-section">

    <div class="pb-katalog-glow"></div>

    <div class="pb-katalog-container">

        {{-- HEADER --}}
        <div class="pb-katalog-header">
            <span class="pb-katalog-tag">
                <span class="pb-tag-dot"></span>
                PRODUK UNGGULAN
            </span>

            <h2>Katalog Paving Block</h2>

            <p>
                Pilihan paving block presisi dan tahan beban berat
                untuk halaman hingga jalan komersial.
            </p>
        </div>

        {{-- CAROUSEL --}}
        <div class="paving-carousel" id="pavingCarousel">

            <div class="paving-track" id="pavingTrack">

                @forelse ($produk as $item)

                    <div class="paving-slide">

                        <div class="paving-card">

                            {{-- IMAGE --}}
                            <div class="paving-image">

                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="{{ $item->nama }}"
                                    loading="lazy"
                                    draggable="false"
                                >

                                <div class="paving-badge">
                                    PREMIUM
                                </div>

                            </div>

                            {{-- CONTENT --}}
                            <div class="paving-content">

                                <h3>{{ $item->nama }}</h3>

                                <div class="paving-spec">
                                    Ukuran:
                                    <strong>{{ $item->ukuran }}</strong>
                                </div>

                                <div class="paving-footer">

                                    <div class="paving-price">
                                        <small>Harga</small>

                                        <div class="paving-amount">
                                            <strong>
                                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                                            </strong>
                                            <span>/m²</span>
                                        </div>
                                    </div>

                                    <a
                                        href="https://wa.me/6283147712313?text={{ urlencode('Halo, saya mau pesan produk ' . $item->nama . ' ukuran ' . $item->ukuran) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="paving-cta-btn"
                                    >
                                        Pesan WA
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="paving-empty">
                        Belum ada produk yang tersedia saat ini.
                    </div>

                @endforelse

            </div>

        </div>

        {{-- DOT --}}
        <div id="pavingDots" class="paving-dots-container"></div>

    </div>
</section>


<style>
.pb-katalog-section{
    padding:60px 0;
    background:#030712;
    color:#f8fafc;
    position:relative;
    overflow:hidden;
}

.pb-katalog-glow{
    position:absolute;
    top:20%;
    left:50%;
    transform:translate(-50%,-50%);
    width:500px;
    height:300px;
    background:radial-gradient(circle,rgba(56,189,248,.08),transparent 70%);
    pointer-events:none;
}

.pb-katalog-container{
    width:90%;
    max-width:1100px;
    margin:auto;
    position:relative;
    z-index:2;
}

.pb-katalog-header{
    text-align:center;
    margin-bottom:35px;
}

.pb-katalog-tag{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:4px 12px;
    border-radius:99px;
    background:rgba(56,189,248,.08);
    border:1px solid rgba(56,189,248,.2);
    color:#38bdf8;
    font-size:11px;
    font-weight:700;
    letter-spacing:1px;
    margin-bottom:12px;
}

.pb-tag-dot{
    width:6px;
    height:6px;
    border-radius:50%;
    background:#38bdf8;
}

.pb-katalog-header h2{
    margin:0 0 8px;
    color:#fff;
    font-size:clamp(24px,3vw,32px);
    font-weight:800;
}

.pb-katalog-header p{
    max-width:500px;
    margin:auto;
    color:#94a3b8;
    font-size:14px;
    line-height:1.5;
}


/* CAROUSEL */

.paving-carousel{
    width:100%;
    overflow:hidden;
    padding:10px 0 20px;
    cursor:grab;
    user-select:none;
}

.paving-carousel:active{
    cursor:grabbing;
}

.paving-track{
    display:flex;
    transition:transform .35s ease;
}

.paving-track.dragging{
    transition:none;
}

.paving-slide{
    flex:0 0 33.333%;
    padding:0 10px;
    box-sizing:border-box;
}

.paving-card{
    height:100%;
    display:flex;
    flex-direction:column;
    background:rgba(15,23,42,.6);
    border:1px solid rgba(255,255,255,.08);
    border-radius:16px;
    overflow:hidden;
    backdrop-filter:blur(10px);
    transition:.2s ease;
}

.paving-card:hover{
    transform:translateY(-4px);
    border-color:rgba(56,189,248,.3);
}


/* IMAGE */

.paving-image{
    height:180px;
    position:relative;
    overflow:hidden;
    background:#0f172a;
}

.paving-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    pointer-events:none;
}

.paving-badge{
    position:absolute;
    top:10px;
    left:10px;
    padding:4px 8px;
    border-radius:20px;
    background:rgba(3,7,18,.75);
    border:1px solid rgba(255,255,255,.1);
    color:#38bdf8;
    font-size:9px;
    font-weight:700;
}


/* CONTENT */

.paving-content{
    padding:18px;
    display:flex;
    flex-direction:column;
    flex:1;
}

.paving-content h3{
    margin:0 0 8px;
    color:#fff;
    font-size:17px;
    font-weight:700;
}

.paving-spec{
    margin-bottom:14px;
    color:#94a3b8;
    font-size:12px;
}

.paving-spec strong{
    color:#e2e8f0;
}

.paving-footer{
    margin-top:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
}

.paving-price small{
    display:block;
    color:#64748b;
    font-size:9px;
    text-transform:uppercase;
}

.paving-amount strong{
    color:#38bdf8;
    font-size:18px;
    font-weight:800;
}

.paving-amount span{
    color:#64748b;
    font-size:11px;
}

.paving-cta-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:8px 14px;
    border-radius:8px;
    background:#38bdf8;
    color:#fff!important;
    font-size:12px;
    font-weight:700;
    text-decoration:none!important;
    transition:.2s;
}

.paving-cta-btn:hover{
    background:#1eb856;
}


/* DOT */

.paving-dots-container{
    display:flex;
    justify-content:center;
    gap:6px;
    margin-top:16px;
}

.paving-dot{
    width:8px;
    height:8px;
    padding:0;
    border:0;
    border-radius:50%;
    background:rgba(255,255,255,.2);
    cursor:pointer;
    transition:.2s;
}

.paving-dot.active{
    width:20px;
    border-radius:10px;
    background:#38bdf8;
}

.paving-empty{
    width:100%;
    text-align:center;
    padding:20px;
    color:#94a3b8;
}


/* RESPONSIVE */

@media(max-width:991px){
    .paving-slide{
        flex:0 0 50%;
    }
}

@media(max-width:640px){
    .paving-slide{
        flex:0 0 100%;
        padding:0 4px;
    }

    .pb-katalog-section{
        padding:50px 0;
    }
}
</style>


<script>
document.addEventListener('DOMContentLoaded', () => {

    const carousel = document.getElementById('pavingCarousel');
    const track = document.getElementById('pavingTrack');
    const dots = document.getElementById('pavingDots');
    const slides = [...document.querySelectorAll('.paving-slide')];

    if (!track || !slides.length) return;

    let index = 0;
    let startX = 0;
    let dragging = false;

    const visible = () =>
        innerWidth <= 640 ? 1 :
        innerWidth <= 991 ? 2 : 3;

    const maxIndex = () =>
        Math.max(0, slides.length - visible());

    function move() {
        index = Math.max(0, Math.min(index, maxIndex()));

        track.style.transform =
            `translateX(-${index * (100 / visible())}%)`;

        updateDots();
    }

    function createDots() {

        dots.innerHTML = '';

        if (maxIndex() < 1) return;

        for (let i = 0; i <= maxIndex(); i++) {

            const dot = document.createElement('button');

            dot.className = 'paving-dot';
            dot.setAttribute('aria-label', `Slide ${i + 1}`);

            dot.onclick = () => {
                index = i;
                move();
            };

            dots.appendChild(dot);
        }

        updateDots();
    }

    function updateDots() {

        [...dots.children].forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
    }

    /* SWIPE */

    carousel.addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
        dragging = true;
    });

    carousel.addEventListener('touchend', e => {

        if (!dragging) return;

        const distance =
            e.changedTouches[0].clientX - startX;

        if (distance < -40 && index < maxIndex()) index++;
        if (distance > 40 && index > 0) index--;

        move();
        dragging = false;
    });


    /* AUTO SLIDE */

    let auto = setInterval(() => {

        index = index >= maxIndex() ? 0 : index + 1;

        move();

    }, 5000);

    carousel.addEventListener('mouseenter', () => {
        clearInterval(auto);
    });

    carousel.addEventListener('mouseleave', () => {

        auto = setInterval(() => {

            index = index >= maxIndex() ? 0 : index + 1;

            move();

        }, 5000);

    });


    window.addEventListener('resize', () => {
        createDots();
        move();
    });

    createDots();
    move();

});
</script>