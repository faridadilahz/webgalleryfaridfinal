<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Web Gallery Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fafafa;
        }

        /* HERO */
        .hero {
            height: 90vh;
            display: flex;
            align-items: center;
            padding: 40px 0;

            background: 
                linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
                url('/img/smkn4bogor.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            animation: fadeUp 1s ease;
        }

        .hero p {
            animation: fadeUp 1.3s ease;
        }

        .hero a {
            animation: fadeUp 1.3s ease;
        }

        @keyframes fadeUp {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* JURUSAN CARD */
        .major-card {
            transition: all .3s ease;
            height: 218px;
            border-radius: 12px;
            background-color: #fafafa;
            color: black;
        }
        .major-card:hover {
            transform: translateY(-8px);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.25);
        }

        .major-icon {
            font-size: 45px;
        }

        /* NEW PRIMARY COLOR FOR BUTTONS */
        .btn-primary {
            background-color: #093FB4 !important;
            border-color: #093FB4 !important;
        }
        .btn-primary:hover {
            background-color: #072f87 !important;
            border-color: #072f87 !important;
        }

        /* FOOTER */
        footer {
            background: #093FB4;
            color: white;
            padding: 15px;
        }

        /* NAVBAR */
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
<nav class="navbar navbar-expand-lg navbar-custom shadow-sm py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">SMK Negeri 4 Bogor</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="#tentang" class="nav-link">Tentang</a></li>
                <li class="nav-item"><a href="#jurusan" class="nav-link">Jurusan</a></li>
                <li class="nav-item"><a href="/galeri" class="nav-link">Galeri</a></li>
                <li class="nav-item"><a href="/login" class="btn btn-light ms-3 px-3">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container text-center">
        <h1>Selamat Datang di Website Gallery SMK Negeri 4 Bogor</h1>
        <p class="mt-3">Dokumentasi tentang kegiatan, prestasi, dan moment terbaik sekolah kami.</p>
        <a href="/galeri" class="btn btn-light btn-lg mt-4 px-4">Lihat Galeri</a>
    </div>
</section>

<!-- TENTANG SEKOLAH -->
<section id="tentang" class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Tentang Sekolah</h2>
        <p class="text-muted">Sekolah kami memiliki visi untuk mencetak generasi unggul, kreatif, dan berprestasi.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <p class="text-center">
                Sekolah ini menyediakan berbagai fasilitas modern, tenaga pendidik profesional, 
                serta lingkungan belajar yang nyaman sehingga siswa dapat mengembangkan potensi terbaiknya.
            </p>
        </div>
    </div>
</section>

<!-- JURUSAN -->
<section id="jurusan" class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Jurusan di Sekolah Kami</h2>
        <p class="text-muted">Terdiri dari 4 jurusan unggulan.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="p-4 major-card shadow-sm text-center">
                <div class="major-icon mb-3">💻</div>
                <h5 class="fw-bold">PPLG</h5>
                <p>Pengembangan Perangkat Lunak & Gim.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 major-card shadow-sm text-center">
                <div class="major-icon mb-3">🛠️💥</div>
                <h5 class="fw-bold">TP</h5>
                <p>Teknik Pengelasan.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 major-card shadow-sm text-center">
                <div class="major-icon mb-3">🔧</div>
                <h5 class="fw-bold">TO</h5>
                <p>Teknik Otomotif.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 major-card shadow-sm text-center">
                <div class="major-icon mb-3">🌐</div>
                <h5 class="fw-bold">TKJ</h5>
                <p>Teknik Komputer & Jaringan.</p>
            </div>
        </div>
    </div>
</section>

<!-- BUTTON GALERI -->
<div class="text-center py-5">
    <h2 class="fw-bold">Galeri Sekolah</h2>
    <a href="/galeri" class="btn btn-primary btn-lg px-5">Lihat Galeri</a>
</div>

<!-- FOOTER -->
<footer class="text-center">
    <p class="mb-0">© {{ date('Y') }} Web Gallery Sekolah. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
