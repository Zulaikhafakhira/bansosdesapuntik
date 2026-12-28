
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bansos Desa Puntik | Sistem Informasi Bantuan Sosial</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

html {
    scroll-behavior: smooth;
}

body {
    background: #fff;
    color: #294c3b;
}

/* NAVBAR */

.navbar {
    width: 100%;
    min-height: 85px;
    padding: 15px 5%;
    background: linear-gradient(100deg, #fff, #d9f0e2, #087f5b);
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 15px #0002;
    position: sticky;
    top: 0;
    z-index: 100;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-icon {
    font-size: 40px;
    color: #087f5b;
}

.brand h2 {
    font-size: 21px;
    font-weight: 800;
    color: #087f5b;
}

.brand p {
    font-size: 10px;
    color: #476e59;
    font-weight: 600;
    letter-spacing: 1px;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 23px;
}

.nav-menu a {
    color: #087f5b;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .3s;
}

.nav-menu a:hover {
    color: #034d37;
}

.nav-menu .login {
    background: #087f5b;
    color: white;
    padding: 11px 22px;
    border-radius: 7px;
}

.nav-menu .login:hover {
    background: #056b4d;
}

/* HERO */

.hero {
    min-height: 680px;
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: center;
    text-align: center;

    background:
    linear-gradient(
        to bottom,
        rgba(255,255,255,.92),
        rgba(220,243,229,.78),
        rgba(64,156,105,.25)
    ),
    url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1800')
    center/cover;
}

.hero-content {
    position: relative;
    z-index: 5;
    padding: 125px 20px 230px;
    width: 100%;
}

.tag {
    display: inline-block;
    background: #e1f5e9;
    color: #087f5b;
    padding: 10px 22px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 25px;
}

.hero h1 {
    font-size: clamp(40px, 6vw, 76px);
    color: #087f5b;
    font-weight: 800;
    line-height: 1.2;
    text-shadow: 2px 3px 3px #fff9;
}

.hero h3 {
    font-size: 21px;
    color: #087f5b;
    margin-top: 22px;
}

.hero p {
    font-size: 14px;
    color: #315b43;
    margin-top: 14px;
    line-height: 1.9;
}

.hero-button {
    display: inline-block;
    margin-top: 32px;
    padding: 14px 30px;
    background: #087f5b;
    color: white;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 5px 15px #0002;
    transition: .3s;
}

.hero-button:hover {
    background: #056b4d;
    transform: translateY(-3px);
}

/* ILUSTRASI DESA */

.village {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 210px;
    z-index: 2;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    overflow: hidden;
}

.ground {
    position: absolute;
    bottom: 0;
    width: 120%;
    height: 145px;
    background: linear-gradient(#80bb65, #3b8746);
    border-radius: 50% 50% 0 0;
}

.tree {
    position: relative;
    z-index: 2;
    width: 18px;
    height: 90px;
    background: #805637;
    margin: 0 25px;
}

.tree:before {
    content: "";
    position: absolute;
    width: 75px;
    height: 85px;
    background: #348344;
    border-radius: 50%;
    top: -65px;
    left: -29px;
    box-shadow: 20px -15px #559d49,
                -18px -10px #75ae52;
}

.house {
    position: relative;
    z-index: 3;
    width: 105px;
    height: 105px;
    background: #f4e4c5;
    border: 4px solid #b77a4b;
    margin: 0 12px;
}

.house:before {
    content: "";
    position: absolute;
    top: -37px;
    left: -13px;
    width: 124px;
    height: 43px;
    background: #bb6245;
    clip-path: polygon(50% 0,100% 100%,0 100%);
}

.house:after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 39px;
    width: 25px;
    height: 55px;
    background: #98613e;
}

.house .window {
    position: absolute;
    top: 20px;
    left: 10px;
    width: 20px;
    height: 25px;
    background: #76c6df;
    border: 2px solid white;
}

/* SUNGAI */

.river {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 105px;
    background: linear-gradient(#70c1df, #3296c4);
    z-index: 4;
    clip-path: polygon(0 20%, 30% 0, 65% 25%, 100% 5%, 100% 100%, 0 100%);
}

.wave {
    position: absolute;
    width: 120%;
    height: 40px;
    border-top: 8px solid #ffffff55;
    border-radius: 50%;
    top: 35px;
}

/* LAYANAN */

.services {
    padding: 80px 6%;
    text-align: center;
    background: #fff;
}

.section-heading {
    color: #087f5b;
    font-size: 30px;
    font-weight: 800;
}

.section-description {
    font-size: 14px;
    color: #819187;
    margin-top: 10px;
    margin-bottom: 40px;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.service-card {
    display: block;
    padding: 38px 25px;
    background: white;
    border: 1px solid #e2eee6;
    border-radius: 17px;
    box-shadow: 0 5px 20px #0000000b;
    transition: .3s;
    text-decoration: none;
    color: inherit;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 28px #087f5b20;
    border-color: #a8d9ba;
}

.service-card > i {
    font-size: 40px;
    color: #087f5b;
    margin-bottom: 23px;
}

.service-card h3 {
    font-size: 18px;
    color: #087f5b;
    margin-bottom: 13px;
}

.service-card p {
    font-size: 13px;
    color: #75877c;
    line-height: 1.9;
}

.service-link {
    display: inline-block;
    color: #087f5b;
    font-size: 12px;
    font-weight: 700;
    margin-top: 20px;
}

/* INFORMASI */

.information {
    background: #f0f8f3;
    padding: 75px 8%;
    text-align: center;
}

.information h2 {
    color: #087f5b;
    font-size: 28px;
    margin-bottom: 18px;
}

.information p {
    font-size: 14px;
    line-height: 2;
    color: #61776a;
    max-width: 850px;
    margin: auto;
}

/* KONTAK */

.contact {
    padding: 65px 20px;
    text-align: center;
    background: white;
}

.contact h2 {
    color: #087f5b;
    font-size: 27px;
    margin-bottom: 15px;
}

.contact p {
    font-size: 14px;
    color: #75877c;
    line-height: 2;
}

/* FOOTER */

footer {
    background: #087f5b;
    padding: 35px 20px;
    text-align: center;
    color: white;
}

footer h3 {
    font-size: 20px;
    margin-bottom: 8px;
}

footer p {
    font-size: 12px;
    line-height: 1.9;
    color: #e0f5e8;
}

/* RESPONSIVE */

@media(max-width: 900px) {
    .navbar {
        flex-wrap: wrap;
        gap: 15px;
    }

    .nav-menu {
        flex-wrap: wrap;
        gap: 15px;
    }

    .service-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 550px) {
    .navbar {
        justify-content: center;
    }

    .brand h2 {
        font-size: 17px;
    }

    .nav-menu {
        justify-content: center;
    }

    .nav-menu a {
        font-size: 10px;
    }

    .hero {
        min-height: 620px;
    }

    .hero-content {
        padding-top: 100px;
    }

    .hero h1 {
        font-size: 38px;
    }

    .hero h3 {
        font-size: 16px;
    }

    .hero p {
        font-size: 12px;
    }

    .tree {
        margin: 0 10px;
    }

    .house {
        transform: scale(.7);
        margin: 0 -8px;
    }

    .section-heading {
        font-size: 24px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="brand">
        <i class="fas fa-hand-holding-heart brand-icon"></i>

        <div>
            <h2>BANSOS DESA PUNTIK</h2>
            <p>SISTEM INFORMASI BANTUAN SOSIAL</p>
        </div>
    </div>

    <nav class="nav-menu">
        <a href="#beranda">BERANDA</a>
        <a href="#layanan">LAYANAN</a>
        <a href="#informasi">INFORMASI</a>
        <a href="{{ route('publik.cek-bansos') }}">CEK BANSOS</a>
        <a href="#kontak">KONTAK KAMI</a>

        <a href="{{ route('login') }}" class="login">
            <i class="fas fa-user"></i> LOGIN
        </a>
    </nav>

</header>


<!-- BERANDA -->

<section class="hero" id="beranda">

    <div class="hero-content">

        <span class="tag">
            <i class="fas fa-heart"></i>
            PELAYANAN MASYARAKAT DESA PUNTIK
        </span>

        <h1>BANSOS DESA PUNTIK</h1>

        <h3>
            Sistem Informasi Bantuan Sosial Desa Puntik
        </h3>

        <p>
            Mewujudkan pelayanan bantuan sosial yang transparan,
            tepat sasaran, dan mudah diakses oleh masyarakat.
        </p>

        <a href="#layanan" class="hero-button">
            Layanan Bantuan Sosial
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>

    <!-- ILUSTRASI DESA -->

    <div class="village">

        <div class="ground"></div>

        <div class="tree"></div>

        <div class="house">
            <div class="window"></div>
        </div>

        <div class="house">
            <div class="window"></div>
        </div>

        <div class="house">
            <div class="window"></div>
        </div>

        <div class="tree"></div>
        <div class="tree"></div>

    </div>

    <div class="river">
        <div class="wave"></div>
    </div>

</section>


<!-- LAYANAN -->

<section class="services" id="layanan">

    <h2 class="section-heading">
        Layanan Bantuan Sosial
    </h2>

    <p class="section-description">
        Akses informasi dan pelayanan bantuan sosial Desa Puntik.
    </p>

    <div class="service-grid">

        <!-- DATA MASYARAKAT -->

        <a href="{{ route('publik.data-masyarakat') }}"
           class="service-card">

            <i class="fas fa-users"></i>

            <h3>Data Masyarakat</h3>

            <p>
                Periksa apakah data masyarakat sudah
                terdaftar di database Desa Puntik.
            </p>

            <span class="service-link">
                Periksa Data
                <i class="fas fa-arrow-right"></i>
            </span>

        </a>


        <!-- INFORMASI BANTUAN -->

        <a href="{{ route('publik.informasi-bantuan') }}"
           class="service-card">

            <i class="fas fa-hand-holding-heart"></i>

            <h3>Informasi Bantuan</h3>

            <p>
                Lihat informasi jenis bantuan sosial,
                keterangan, dan persyaratan penerima bantuan.
            </p>

            <span class="service-link">
                Lihat Informasi
                <i class="fas fa-arrow-right"></i>
            </span>

        </a>


        <!-- CEK BANSOS -->

        <a href="{{ route('publik.cek-bansos') }}"
           class="service-card">

            <i class="fas fa-file-circle-check"></i>

            <h3>Cek Bansos</h3>

            <p>
                Periksa status penerimaan bantuan sosial
                menggunakan Nomor Induk Kependudukan.
            </p>

            <span class="service-link">
                Cek Sekarang
                <i class="fas fa-arrow-right"></i>
            </span>

        </a>

    </div>

</section>


<!-- INFORMASI -->

<section class="information" id="informasi">

    <h2>Informasi Bansos Desa Puntik</h2>

    <p>
        Sistem Informasi Bansos Desa Puntik merupakan
        layanan informasi untuk mendukung pengelolaan
        data masyarakat, pengajuan bantuan, dan
        verifikasi penerima bantuan sosial secara
        lebih tertata, transparan, dan mudah diakses.
    </p>

</section>


<!-- KONTAK -->

<section class="contact" id="kontak">

    <h2>Kontak Kami</h2>

    <p>
        Pemerintah Desa Puntik
    </p>

    <p>
        Untuk informasi lebih lanjut mengenai bantuan sosial,
        silakan menghubungi petugas desa.
    </p>

</section>


<!-- FOOTER -->

<footer>

    <h3>BANSOS DESA PUNTIK</h3>

    <p>
        Sistem Informasi Bantuan Sosial Desa Puntik
    </p>

    <p>
        &copy; {{ date('Y') }} Bansos Desa Puntik.
        Semua Hak Dilindungi.
    </p>

</footer>

</body>
</html>
