<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $siteName }} - Belajar Online</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4faf5;
            color: #263b2d;
        }

        .container {
            width: 92%;
            max-width: 1250px;
            margin: auto;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #14532d, #15803d);
            padding: 12px 0;
            box-shadow: 0 3px 12px rgba(0,0,0,.10);
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-size: 22px;
            font-weight: bold;
        }

        .logo {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            background: white;
        }

        .navbar nav {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .navbar nav a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .navbar nav a:hover {
            color: #bbf7d0;
        }

        .nav-login {
            background: white;
            color: #166534 !important;
            padding: 9px 16px;
            border-radius: 7px;
        }

        /* TOMBOL ENROLLMENT */
        .nav-enrollment {
            background: #bbf7d0;
            color: #14532d !important;
            padding: 9px 14px;
            border-radius: 7px;
        }

        .nav-enrollment:hover {
            background: white;
            color: #14532d !important;
        }

        /* HERO */
        .hero {
            margin-top: 25px;
            padding: 35px 40px;
            min-height: 250px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            border-radius: 18px;
            background: linear-gradient(120deg, #dcfce7, #bbf7d0);
            overflow: hidden;
        }

        .hero-content {
            flex: 1;
        }

        .hero-label {
            color: #15803d;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin: 0 0 12px;
        }

        .hero h1 {
            color: #14532d;
            font-size: 34px;
            line-height: 1.2;
            margin: 0 0 13px;
            max-width: 650px;
        }

        .hero-description {
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
            max-width: 620px;
            margin-bottom: 17px;
        }

        .hero-image {
            width: 220px;
            height: 190px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-image img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 22px;
            background: white;
            box-shadow: 0 8px 20px rgba(20,83,45,.15);
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 10px 16px;
            margin: 4px 5px 0 0;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-green {
            background: #15803d;
            color: white;
        }

        .btn-green:hover {
            background: #14532d;
        }

        .btn-white {
            background: white;
            color: #166534;
            border: 1px solid #15803d;
        }

        .btn-white:hover {
            background: #dcfce7;
        }

        /* INFO */
        .welcome-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .info-card {
            background: white;
            padding: 15px 18px;
            border: 1px solid #dcfce7;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(22,101,52,.04);
        }

        .info-card strong {
            display: block;
            color: #166534;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .info-card span {
            color: #64748b;
            font-size: 12px;
        }

        /* KATALOG */
        #katalog {
            padding: 32px 0 40px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 18px;
            gap: 10px;
        }

        .section-heading h2 {
            margin: 0 0 6px;
            color: #14532d;
            font-size: 25px;
        }

        .section-heading p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        /* COURSE CARD */
        .course-card {
            background: white;
            border: 1px solid #dcfce7;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 4px 13px rgba(22,101,52,.06);
            transition: .2s;
        }

        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(22,101,52,.12);
        }

        .course-image {
            width: 100%;
            height: 155px;
            object-fit: cover;
            display: block;
            background: #dcfce7;
        }

        .course-placeholder {
            width: 100%;
            height: 155px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            background: linear-gradient(135deg, #dcfce7, #86efac);
        }

        .course-content {
            padding: 16px;
        }

        .course-code {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .course-content h3 {
            color: #14532d;
            font-size: 17px;
            margin: 12px 0 7px;
        }

        .course-content p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
            min-height: 38px;
            margin: 0 0 12px;
        }

        .course-availability {
            padding: 9px 10px;
            border-radius: 7px;
            background: #f0fdf4;
            color: #475569;
            font-size: 12px;
        }

        .availability-count {
            color: #15803d;
        }

        .course-action {
            margin-top: 12px;
        }

        .course-action .btn {
            margin: 0;
        }

        .empty-course {
            grid-column: 1 / -1;
            padding: 30px;
            text-align: center;
            background: white;
            border: 1px dashed #86efac;
            border-radius: 12px;
            color: #64748b;
        }

        /* FOOTER */
        .footer {
            background: #14532d;
            color: white;
            text-align: center;
            padding: 17px;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .course-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero h1 {
                font-size: 28px;
            }
        }

        @media (max-width: 600px) {
            .navbar-content {
                flex-direction: column;
            }

            .navbar nav {
                justify-content: center;
                gap: 12px;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                padding: 25px 18px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .hero-image {
                width: 100%;
            }

            .welcome-info {
                grid-template-columns: 1fr;
            }

            .course-grid {
                grid-template-columns: 1fr;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar-content">

            <a href="{{ route('home') }}" class="brand">
                <img
                    src="{{ asset('img/logo.jpg') }}"
                    alt="Logo KursusKu"
                    class="logo"
                >
                <span>{{ $siteName }}</span>
            </a>

            <nav>
                <a href="{{ route('home') }}">Beranda</a>

                <a href="#katalog">Katalog</a>

                <a href="{{ route('daftar') }}">Daftar Kursus</a>

                @auth
                    <a href="{{ route('enrollments.index') }}"
                       class="nav-enrollment">
                        Enrollment
                    </a>

                    <a href="{{ route('courses.index') }}">
                        Kelola Kursus
                    </a>
                @endauth

                <a href="{{ route('login') }}" class="nav-login">
                    Login
                </a>
            </nav>

        </div>
    </header>

    <main class="container">

        <!-- HERO -->
        <section class="hero">

            <div class="hero-content">

                <p class="hero-label">
                    PLATFORM PEMBELAJARAN ONLINE
                </p>

                <h1>
                    Selamat Datang di KursusKu!
                </h1>

                <p class="hero-description">
                    Tingkatkan kemampuan teknologi dan pemrograman
                    melalui pembelajaran yang terarah. Mulai perjalanan
                    belajar web dari dasar hingga mahir bersama KursusKu.
                </p>

                <a href="{{ route('daftar') }}" class="btn btn-green">
                    Mulai Belajar
                </a>

                <a href="#katalog" class="btn btn-white">
                    Lihat Katalog
                </a>

            </div>

            <div class="hero-image">
                <img
                    src="{{ asset('img/logo.jpg') }}"
                    alt="Logo KursusKu"
                >
            </div>

        </section>

        <!-- INFORMASI -->
        <section class="welcome-info">

            <div class="info-card">
                <strong>Belajar Online</strong>
                <span>Akses materi pembelajaran dengan mudah.</span>
            </div>

            <div class="info-card">
                <strong>Kursus Terarah</strong>
                <span>Pilih kursus sesuai kebutuhan belajar.</span>
            </div>

            <div class="info-card">
                <strong>Pengembangan Skill</strong>
                <span>Tingkatkan keterampilan pemrograman.</span>
            </div>

        </section>

        <!-- KATALOG KURSUS -->
        <section id="katalog">

            <div class="section-heading">
                <div>
                    <h2>Kursus Pilihan</h2>
                    <p>
                        Temukan kursus yang tersedia dan mulai belajar.
                    </p>
                </div>
            </div>

            <div class="course-grid">

                @forelse ($featured as $course)

                    @php
                        $jumlahPeserta = $course->enrollments_count
                            ?? $course->enrollments()->count();

                        $kuota = (int) ($course->quota ?? 0);

                        $sisaKursi = max($kuota - $jumlahPeserta, 0);
                    @endphp

                    <article class="course-card">

                        <!-- FOTO KURSUS -->
                        @if ($course->cover_image)
                            <img
                                src="{{ asset('storage/' . $course->cover_image) }}"
                                alt="{{ $course->name }}"
                                class="course-image"
                            >
                        @else
                            <div class="course-placeholder">
                                📚
                            </div>
                        @endif

                        <div class="course-content">

                            <span class="course-code">
                                {{ $course->code }}
                            </span>

                            <h3>
                                {{ $course->name }}
                            </h3>

                            <p>
                                {{ $course->description ?: 'Belum ada deskripsi kursus.' }}
                            </p>

                            <div class="course-availability">
                                Kursi tersedia:
                                <strong class="availability-count">
                                    {{ $sisaKursi }} kursi
                                </strong>
                            </div>

                            <div class="course-action">
                                @if ($sisaKursi > 0)
                                    <a
                                        href="{{ route('daftar') }}"
                                        class="btn btn-green"
                                    >
                                        Daftar Sekarang
                                    </a>
                                @else
                                    <span class="course-code">
                                        Kuota Penuh
                                    </span>
                                @endif
                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty-course">
                        <h3>Belum Ada Kursus</h3>
                        <p>
                            Kursus yang tersedia akan ditampilkan di sini.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ $siteName }}.
        Semua hak dilindungi.
    </footer>

</body>
</html>