
<div class="petugas-sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🌿</div>
        <div>
            <h2>Bansos Desa</h2>
            <span>Panel Petugas</span>
        </div>
    </div>

    <div class="sidebar-menu">

        <p class="menu-heading">MENU UTAMA</p>

        <a href="{{ url('/petugas/dashboard') }}"
           class="sidebar-link {{ request()->is('petugas/dashboard') ? 'active' : '' }}">
            🏠 <span>Dashboard</span>
        </a>

        <p class="menu-heading">DATA BANTUAN</p>

        <a href="{{ url('/petugas/penerima-bantuan') }}"
           class="sidebar-link {{ request()->is('petugas/penerima-bantuan*') ? 'active' : '' }}">
            👥 <span>Penerima Bantuan</span>
        </a>

        <a href="{{ url('/petugas/pengajuan') }}"
           class="sidebar-link {{ request()->is('petugas/pengajuan*') ? 'active' : '' }}">
            📝 <span>Pengajuan Bantuan</span>
        </a>

        <a href="{{ url('/petugas/verifikasi-kriteria') }}"
           class="sidebar-link {{ request()->is('petugas/verifikasi-kriteria*') ? 'active' : '' }}">
            ☑️ <span>Verifikasi Kriteria</span>
        </a>

        <p class="menu-heading">LAPORAN</p>

        <a href="{{ url('/petugas/laporan') }}"
           class="sidebar-link {{ request()->is('petugas/laporan*') ? 'active' : '' }}">
            📊 <span>Laporan</span>
        </a>

        <p class="menu-heading">AKUN</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link logout-link">
                🚪 <span>Keluar</span>
            </button>
        </form>

    </div>
</div>

<style>
.petugas-sidebar {
    width: 335px;
    min-width: 335px;
    min-height: 100vh;
    background: linear-gradient(180deg, #006b57, #004b3e);
    color: white;
    padding: 30px 15px;
    box-sizing: border-box;
}

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 0 12px 35px;
    border-bottom: 1px solid rgba(255,255,255,.15);
    margin-bottom: 30px;
}

.brand-icon {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: rgba(255,255,255,.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.sidebar-brand h2 {
    color: white;
    font-size: 23px;
    margin: 0 0 4px;
    font-weight: 700;
}

.sidebar-brand span {
    color: #c9e8df;
    font-size: 14px;
}

.menu-heading {
    color: #a9d4c9;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1px;
    margin: 28px 12px 12px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 13px;
    width: 100%;
    padding: 16px 20px;
    margin-bottom: 7px;
    border: none;
    border-radius: 12px;
    background: transparent;
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    text-align: left;
    box-sizing: border-box;
    transition: .2s;
}

.sidebar-link:hover,
.sidebar-link.active {
    background: rgba(255,255,255,.17);
    color: white;
}

.logout-link {
    font-family: inherit;
}

.sidebar-menu form {
    margin: 0;
}

@media(max-width: 768px) {
    .petugas-sidebar {
        width: 260px;
        min-width: 260px;
    }
}
</style>
