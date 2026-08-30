<style>
#sidebar{position:fixed!important;top:70px!important;left:0!important;bottom:0!important;width:244px!important;height:calc(100vh - 70px)!important;padding:0!important;margin:0!important;background:#191c24!important;border-right:1px solid rgba(255,255,255,.06)!important;overflow-y:auto!important;overflow-x:hidden!important;z-index:1000!important;transition:.25s ease!important;display:flex!important;flex-direction:column!important;justify-content:space-between!important}
#sidebar .nav{display:block!important;width:100%!important;padding:15px 10px!important;margin:0!important}
#sidebar .nav-item{width:100%!important;margin:0 0 4px!important;padding:0!important}
#sidebar .nav-link{
    position:relative!important;
    display:flex!important;
    align-items:center!important;
    width:100%!important;
    height:45px!important;
    padding:0 15px!important;
    border-radius:8px!important;
    color:rgba(255,255,255,.65)!important;
    text-decoration:none!important;
    overflow:hidden!important;
    transition:.2s!important
}
#sidebar .nav-link:hover{background:rgba(255,255,255,.09)!important;color:#fff!important;transform:translateX(3px)!important}
#sidebar .nav-link.active{background:rgba(255,255,255,.12)!important;color:#fff!important;font-weight:500!important}
#sidebar .nav-link.active:before{content:""!important;position:absolute!important;left:0!important;top:8px!important;bottom:8px!important;width:3px!important;border-radius:0 4px 4px 0!important;background:#fff!important}
#sidebar .menu-icon,
#sidebar .nav-link i{
    width:22px!important;
    min-width:22px!important;
    margin:0 12px 0 0!important;
    padding:0!important;
    font-size:20px!important;
    text-align:center!important;
    color:#fff!important;
    flex-shrink:0!important
}
#sidebar .nav-link:hover .menu-icon{transform:scale(1.08)!important}
#sidebar .menu-title{margin:0!important;font-size:14px!important;line-height:1!important}
#sidebar .nav-category{margin:25px 0 8px!important;padding:0 15px!important;color:rgba(255,255,255,.35)!important;font-size:10px!important;font-weight:700!important;letter-spacing:1.2px!important}
#sidebar::-webkit-scrollbar{width:4px}
#sidebar::-webkit-scrollbar-thumb{background:rgba(255,255,255,.12);border-radius:10px}
#sidebar::-webkit-scrollbar-thumb:hover{background:rgba(255,255,255,.25)}
.sidebar-overlay{display:none;position:fixed;inset:70px 0 0;background:rgba(0,0,0,.5);z-index:999}

/* STYLING PROFILE SIDEBAR BOTTOM */
.sidebar-profile-footer {
    padding: 15px!important;
    margin-top: auto!important;
    background: rgba(0, 0, 0, 0.25)!important;
    border-top: 1px solid rgba(255, 255, 255, 0.08)!important;
}
.sidebar-profile-footer .user-name {
    color: #fff!important;
    font-size: 13px!important;
    font-weight: 600!important;
    white-space: nowrap!important;
    overflow: hidden!important;
    text-overflow: ellipsis!important;
}
.sidebar-profile-footer .user-email {
    color: rgba(255, 255, 255, 0.45)!important;
    font-size: 11px!important;
    white-space: nowrap!important;
    overflow: hidden!important;
    text-overflow: ellipsis!important;
}
.sidebar-profile-footer .action-btn {
    color: rgba(255, 255, 255, 0.65)!important;
    font-size: 18px!important;
    padding: 4px 8px!important;
    border-radius: 6px!important;
    transition: 0.2s!important;
    display: inline-flex!important;
    align-items: center!important;
    justify-content: center!important;
}
.sidebar-profile-footer .action-btn:hover {
    background: rgba(255, 255, 255, 0.12)!important;
    color: #fff!important;
}
.sidebar-profile-footer .action-btn.btn-logout:hover {
    background: rgba(239, 68, 68, 0.2)!important;
    color: #ef4444!important;
}

/* TOGGLER */
#sidebarToggle{
    width:42px!important;height:42px!important;
    display:flex!important;align-items:center!important;justify-content:center!important;
    margin-right:10px!important;padding:0!important;
    border:1px solid rgba(255,255,255,.15)!important;
    border-radius:10px!important;
    background:rgba(255,255,255,.08)!important;
    color:#fff!important;
    box-shadow:0 4px 12px rgba(0,0,0,.15)!important;
    transition:.2s ease!important;
}
#sidebarToggle i,#sidebarToggle .mdi,#sidebarToggle .icon-menu{
    color:#fff!important;font-size:22px!important;line-height:1!important;
}
#sidebarToggle:hover{
    background:rgba(255,255,255,.16)!important;
    border-color:rgba(255,255,255,.3)!important;
    transform:translateY(-1px)!important;
    box-shadow:0 6px 16px rgba(0,0,0,.25)!important;
}
#sidebarToggle:active{transform:scale(.94)!important}
body.sidebar-open #sidebarToggle{
    background:rgba(255,255,255,.18)!important;
    border-color:rgba(255,255,255,.35)!important;
}

@media(max-width:991px){
    #sidebar{transform:translateX(-100%)!important;box-shadow:none!important}
    body.sidebar-open #sidebar{transform:translateX(0)!important;box-shadow:8px 0 25px rgba(0,0,0,.25)!important}
    body.sidebar-open .sidebar-overlay{display:block}
    #sidebar .nav{padding:12px 9px!important}
    #sidebar .nav-link{height:46px!important;padding:0 14px!important}
    #sidebar .menu-title{font-size:13px!important}
    #sidebar .nav-category{margin-top:20px!important}
}
@media(max-width:575px){
    #sidebar{width:235px!important}
    #sidebar .nav-link{height:44px!important}
    #sidebar .menu-icon{font-size:19px!important;margin-right:11px!important}
    #sidebarToggle{width:40px!important;height:40px!important}
}
@media(hover:none){
    #sidebar .nav-link:active{background:rgba(255,255,255,.15)!important;transform:scale(.98)!important}
}
</style>

<div class="sidebar-overlay"></div>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        {{-- Dashboard --}}
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard')?'active':'' }}">
                <i class="mdi mdi-view-dashboard menu-icon"></i><span class="menu-title">Dashboard</span>
            </a>
        </li>

        {{-- Section Input Data --}}
        @canany(['view-produk', 'view-pelanggan', 'view-pesanan', 'view-bahan-baku', 'view-artikel'])
            <li class="nav-item nav-category">ADMIN INPUT DATA</li>
        @endcanany

        @can('view-produk')
            <li class="nav-item">
                <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.*')?'active':'' }}">
                    <i class="mdi mdi-package-variant menu-icon"></i><span class="menu-title">Produk</span>
                </a>
            </li>
        @endcan

        @can('view-pelanggan')
            <li class="nav-item">
                <a href="{{ route('admin.pelanggan.index') }}" class="nav-link {{ request()->routeIs('admin.pelanggan.*')?'active':'' }}">
                    <i class="mdi mdi-account-group menu-icon"></i><span class="menu-title">Pelanggan</span>
                </a>
            </li>
        @endcan

        @can('view-pesanan')
            <li class="nav-item">
                <a href="{{ route('admin.pesanan.index') }}" class="nav-link {{ request()->routeIs('admin.pesanan.*')?'active':'' }}">
                    <i class="mdi mdi-cart-outline menu-icon"></i><span class="menu-title">Pesanan</span>
                </a>
            </li>
        @endcan

        @can('view-bahan-baku')
            <li class="nav-item">
                <a href="{{ route('admin.bahan_baku.index') }}" class="nav-link {{ request()->routeIs('admin.bahan_baku.*')?'active':'' }}">
                    <i class="mdi mdi-cube-outline menu-icon"></i><span class="menu-title">Bahan Baku</span>
                </a>
            </li>
        @endcan
        
        @can('view-artikel')
            <li class="nav-item">
                <a href="{{ route('admin.articles.index') }}" class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                    <i class="mdi mdi-newspaper menu-icon"></i><span class="menu-title">Artikel</span>
                </a>
            </li>
        @endcan

        {{-- Section Pengaturan Hak Akses --}}
        @can('manage-roles')
            <li class="nav-item nav-category">PENGATURAN HAK AKSES</li>
            <li class="nav-item">
                <a href="{{ route('admin.admins.index') }}" class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                    <i class="mdi mdi-shield-account menu-icon"></i><span class="menu-title">Kelola Role & Akses</span>
                </a>
            </li>
        @endcan

        {{-- Section Laporan --}}
        @can('view-rekap')
            <li class="nav-item nav-category">LAPORAN</li>
            <li class="nav-item">
                <a href="{{ route('admin.rekap.index') }}" class="nav-link {{ request()->routeIs('admin.rekap.*')?'active':'' }}">
                    <i class="mdi mdi-chart-bar menu-icon"></i><span class="menu-title">Rekap Bulanan</span>
                </a>
            </li>
        @endcan
    </ul>

    {{-- SECTION PROFIL USER (PALING BAWAH SIDEBAR) --}}
    <div class="sidebar-profile-footer">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center style-overflow" style="max-width: 140px;">
                <i class="mdi mdi-account-circle text-primary me-2" style="font-size: 26px;"></i>
                <div style="overflow: hidden;">
                    <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div class="user-email">{{ Auth::user()->email ?? '' }}</div>
                </div>
            </div>
            
            <div class="d-flex align-items-center gap-1">
                {{-- Tombol Edit Profile --}}
                @if (Route::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}" class="action-btn" title="Edit Profile">
                        <i class="mdi mdi-cog-outline"></i>
                    </a>
                @endif

                {{-- Form & Tombol Log Out --}}
                <form method="POST" action="{{ route('logout') }}" id="logout-form-sidebar" class="d-none">
                    @csrf
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();" class="action-btn btn-logout" title="Log Out">
                    <i class="mdi mdi-power"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded',()=>{
    const toggle=document.getElementById('sidebarToggle'),overlay=document.querySelector('.sidebar-overlay');
    toggle?.addEventListener('click',()=>document.body.classList.toggle('sidebar-open'));
    overlay?.addEventListener('click',()=>document.body.classList.remove('sidebar-open'));
    document.querySelectorAll('#sidebar .nav-link').forEach(link=>{
        link.addEventListener('click',()=>{
            if(innerWidth<=991)document.body.classList.remove('sidebar-open');
        });
    });
});
</script>