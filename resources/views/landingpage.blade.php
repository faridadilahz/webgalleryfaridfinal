<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Web Gallery Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        html {
            scroll-padding-top: 64px;
            scroll-behavior: smooth;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background:
                radial-gradient(circle at 20% 30%, rgba(9, 63, 180, 0.18) 0%, transparent 55%),
                radial-gradient(circle at 100% 50%, rgba(9, 63, 180, 0.15) 0%, transparent 60%),
                radial-gradient(circle at 60% 20%, rgba(9, 63, 180, 0.12) 0%, transparent 50%),
                #fafafa;
            background-attachment: fixed;
        }



        /* HERO */
        .hero {
            height: 90vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
            background:
                linear-gradient(rgba(0, 0, 0, 0.64), rgba(0, 0, 0, 0.64)),
                url('/img/gerbangsmkn4bogor.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            animation: fadeUp 1s ease;
        }

        .hero p {
            animation: fadeUp 1.3s ease;
            font-size: 21px;
            color: #eee;
        }

        .hero a {
            animation: fadeUp 1.3s ease;
            font-size: 24px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            font-size: 48px;
        }

        h5 {
            font-size: 24px;
        }

        .jurusan p {
            font-size: 24px;
        }

        .card {
            transition: all .3s ease;
            height: 248px;
            border-radius: 12px;
            background-color: #fafafa;
            color: black;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.24);

        }

        .major-icon {
            font-size: 45px;
        }

        .btn-primary {
            background-color: #093FB4 !important;
            border-color: #093FB4 !important;
        }

        .btn-primary:hover {
            background-color: #072f87 !important;
            border-color: #072f87 !important;
        }

        .footer-graphy {
            background-color: #093FB4;
            color: white;
            padding: 48px 0 8px;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .footer-text {
            font-size: 0.95rem;
            line-height: 1.6;
            opacity: 0.9;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.6rem;
        }

        .footer-links a {
            color: #ffffffcc;
            text-decoration: none;
            transition: .2s;
        }

        .footer-links a:hover {
            color: #fff;
        }

        .footer-copy {
            opacity: 0.8;
            margin-top: 30px;
            font-size: 0.9rem;
        }


        .text-lg-end {
            margin-left: 164px;
            text-align: left !important;
        }

        .navbar-custom a {
            font-size: 21px;
        }

        .navbar-custom {
            background-color: #093FB4 !important;
        }

        .navbar-custom .nav-link {
            color: #ffffffcc !important;
            font-weight: 500;
        }

        .navbar-custom .nav-link:hover {
            color: #fff !important;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 700;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">SMK Negeri 4 Bogor</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item"><a href="#tentang" class="nav-link">Tentang</a></li>
                    <li class="nav-item"><a href="#jurusan" class="nav-link">Jurusan</a></li>
                    <li class="nav-item"><a href="/galeri" class="nav-link">Galeri</a></li>
                    <li class="nav-item"><a href="/login" class="btn btn-light ms-3 px-auto">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="container text-center">
            <h1>Selamat Datang di Situs Galeri SMK Negeri 4 Bogor</h1>
            <p class="mt-2">Dokumentasi tentang kegiatan, prestasi, dan momen-momen terbaik sekolah kami.</p>
            <a href="/galeri" class="btn btn-light btn-lg mt-2 px-4">Lihat Galeri</a>
        </div>
    </section>

    <!-- TENTANG SEKOLAH -->
    <section id="tentang" class="container py-5">
        <div class="text-center mb-3">
            <h2 style="margin-top: 24px;" class="fw-bold">Tentang Sekolah Kami</h2>
            <p style="font-size: 24px; margin-top: 16px; color: #555">Visi sekolah kami adalah terwujudnya sekolah yang tangguh dalam imtaq, terampil, mandiri, berbasis teknologi informasi dan Komunikasi, dan berwawasan lingkungan”
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <p style="font-size: 32px; color: #093FB4;" class="text-center">
                    Sekolah ini menyediakan berbagai fasilitas modern, tenaga pendidik profesional,
                    serta lingkungan belajar yang nyaman sehingga siswa dapat mengembangkan potensi terbaiknya.
                </p>
            </div>
        </div>
    </section>

    <!-- JURUSAN -->
    <section id="jurusan" class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Jurusan di SMK Negeri 4 Bogor</h2>
            <p style="font-size: 24px;" class="text-muted">Berikut ini adalah 4 jurusan unggulan kami.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="p-4 card text-center">
                    <div class="major-icon mb-3">💻</div>
                    <h5 class="fw-bold">PPLG</h5>
                    <p style="font-size: 19px;">Pengembangan Perangkat Lunak & Gim.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 card text-center">
                    <div class="major-icon mb-3">🌐</div>
                    <h5 class="fw-bold">TKJ</h5>
                    <p style="font-size: 19px;">Teknik Komputer dan Jaringan.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 card text-center">
                    <div class="major-icon mb-3">🔧</div>
                    <h5 class="fw-bold">TO</h5>
                    <p style="font-size: 19px;">Teknik Otomotif.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 card text-center">
                    <div class="major-icon mb-3">🛠️💥</div>
                    <h5 class="fw-bold">TPFL</h5>
                    <p style="font-size: 19px;">Teknik Pengelasan dan Fabrikasi Logam.</p>
                </div>
            </div>


        </div>
    </section>

    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Fasilitas di Sekolah kami</h2>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card p-3">
                        <h1>💻</h1>
                        <p style="font-size: 24px;" class="fw-bold mt-2">Lab Komputer</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h1>🔧</h1>
                        <p style="font-size: 24px;" class="fw-bold mt-2">Bengkel Otomotif</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h1>🛠️</h1>
                        <p style="font-size: 24px;" class="fw-bold mt-2">Bengkel Las</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h1>🕌</h1>
                        <p style="font-size: 24px;" class="fw-bold mt-2">Masjid</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Informasi Kami</h2>
            <div class="row g-4">
                <div class="col-md-3">
                <div class="card p-3">
                    <h2 class="fw-bold text-primary">1200+</h2>
                    <p class="text-muted">Siswa Aktif</p>
                </div>
                </div>
                <div class="col-md-3">
                <div class="card p-3">
                    <h2 class="fw-bold text-primary">4</h2>
                    <p class="text-muted">Jurusan Unggulan</p>
                </div>
                </div>
                <div class="col-md-3">
                <div class="card p-3">
                    <h2 class="fw-bold text-primary">70+</h2>
                    <p class="text-muted">Guru Profesional</p>
                </div>
                </div>
                <div class="col-md-3">
                <div class="card p-3">
                    <h2 class="fw-bold text-primary">50+</h2>
                    <p class="text-muted">Prestasi</p>
                </div>
                </div>
            </div>
        </div>
    </section>

    <div class="text-center py-5">
        <h2 class="fw-bold">Galeri Sekolah</h2>
        <p style="font-size: 24px;" class="text-muted">Ingin lihat galeri SMK Negeri 4 Bogor?</p>
        <a href="/galeri" style="font-size: 24px; margin-top: 16px; margin-bottom: 48px;"
            class="btn btn-primary btn-lg px-4">Lihat Galeri
            Sekarang</a>
    </div>

    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Lokasi SMK Negeri 4 Bogor</h2>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.049882521683!2d106.82211897362423!3d-6.6407280649147875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1763884068673!5m2!1sid!2sid"
                width="100%" height="400" style="border:0; border-radius: 12px; margin-bottom:24px;" allowfullscreen=""
                loading="lazy"></iframe>
        </div>
    </section>

    <footer class="footer-graphy">
        <div class="container">
            <div class="row align-items-start">

                <!-- Tentang Kami (kiri besar) -->
                <div class="col-lg-5 mb-4">
                    <h5 class="footer-title">SMK Negeri 4 Bogor</h5>
                    <p class="footer-text">
                        SMK Negeri 4 Bogor – Sekolah vokasi unggulan dengan fasilitas modern dan tenaga pendidik
                        profesional.
                    </p>
                </div>

                <!-- Kolom kanan (Halaman, Kontak, Sosial Media) -->
                <div class="col-lg-7">
                    <div class="row text-lg-end">

                        <div class="col-4 mb-4">
                            <h5 class="footer-title">Halaman</h5>
                            <ul class="footer-links">
                                <li><a href="/beranda">Beranda</a></li>
                                <li><a href="/galeri">Galeri</a></li>
                                <li><a href="/login">Login</a></li>
                                <li><a href="#jurusan">Jurusan</a></li>
                            </ul>
                        </div>

                        <div class="col-4 mb-4">
                            <h5 class="footer-title">Kontak</h5>
                            <ul class="footer-links">
                                <li><a href="mailto:smkn4@smkn4bogor.sch.id">Email</a></li>
                                <li><a href="tel:+62 857-4621-4441">WhatsApp</a></li>
                                <li><a href="https://maps.app.goo.gl/tYDG2JgAsHcCdpgF7">Lokasi</a></li>
                            </ul>
                        </div>

                        <div class="col-4 mb-4">
                            <h5 class="footer-title">Sosial Media</h5>
                            <ul class="footer-links">
                                <li><a
                                        href="https://www.instagram.com/smkn4kotabogor?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">Instagram</a>
                                </li>
                                <li><a href="https://youtube.com/@smknegeri4bogor905?si=cNDisDjQRuR8BtCh">YouTube</a>
                                </li>
                                <li><a href="https://web.facebook.com/p/SMK-NEGERI-4-KOTA-BOGOR-100054636630766/?locale=id_ID&_rdc=1&_rdr#">Facebook</a></li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>

            <div class="footer-graphy__bottom">
                <p style="text-align: center;" class="footer-copy">&copy; {{ date('Y') }} SMK Negeri 4 Bogor.
                    Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
