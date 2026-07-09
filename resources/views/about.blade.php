<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang SIMORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #00cfe8;
            color: #000;
        }

        header {
            background: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-header {
            font-family: 'Libre Baskerville', serif;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #000;
            margin-right: 20px;
            font-weight: bold;
        }

        .nav-links .login-btn {
            background: #00cfe8;
            color: #000;
            padding: 8px 16px;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            border: none;
        }

        .hero {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            padding: 40px 20px;
            background-color: #00cfe8;
        }

        .hero-text {
            flex: 1 1 60%;
            padding-right: 20px;
            font-size: 18px;
        }

        .hero-logo {
            flex: 1 1 35%;
            text-align: center;
        }

        .hero-logo .big-logo {
            font-size: 48px;
            font-weight: 800;
            font-family: 'Libre Baskerville', serif;
            color: white;
            position: relative;
            margin-bottom: 10px;
        }

        .hero-logo .big-logo::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 5px;
            background: white;
            left: 0;
            bottom: -10px;
            border-radius: 10px;
        }

        .hero-logo .tagline {
            font-weight: bold;
        }

        .about-section {
            background-color: #dffbff;
            display: flex;
            flex-wrap: wrap;
            padding: 40px 20px;
        }

        .about-title {
            flex: 1 1 30%;
            font-size: 28px;
            font-weight: bold;
            color: #00cfe8;
        }

        .about-title span {
            font-size: 14px;
            font-weight: normal;
        }

        .about-content {
            flex: 1 1 65%;
            font-size: 16px;
            line-height: 1.5;
        }

        footer {
            background-color: #222;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header>
        <div class="logo-header">SIMORA</div>
        <div class="nav-links">
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('welcome') }}" class="login-btn">Login</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-text">
            <h2>Selamat datang di Sistem Absensi Organisasi Mahasiswa!</h2>
            <p>
                SIMORA hadir untuk meningkatkan produktivitas organisasi melalui sistem absensi yang praktis, 
                menciptakan lingkungan organisasi yang lebih profesional dan bertanggung jawab, serta menyediakan 
                data kehadiran yang valid guna mendukung evaluasi dan pengembangan anggota.
            </p>
        </div>
        <div class="hero-logo">
            <div class="big-logo">SIMORA</div>
            <div class="tagline">Sistem Absensi Organisasi Mahasiswa</div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="about-title">
            About Us<br>
            <span>Sistem Absensi Organisasi Mahasiswa</span>
        </div>
        <div class="about-content">
            SIMORA adalah platform digital yang dirancang khusus untuk membantu organisasi kemahasiswaan dalam 
            mengelola kehadiran anggotanya secara lebih efisien, transparan, dan modern. Berangkat dari kebutuhan 
            akan pencatatan kehadiran yang rapi dan akurat, sistem ini hadir untuk menggantikan metode manual 
            yang seringkali tidak efektif.
        </div>
    </section>

    <!-- Footer -->
    <footer>
        © 2025 SIMORA - Sistem Absensi Organisasi Mahasiswa
    </footer>

</body>
</html>
