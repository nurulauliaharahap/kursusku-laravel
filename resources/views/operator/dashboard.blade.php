
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator - KursusKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f7f5;
            color: #263b32;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #145c38, #0d4028);
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 18px;
            color: white;
        }

        .brand {
            font-size: 27px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 45px;
            letter-spacing: 1px;
        }

        .menu-title {
            font-size: 11px;
            color: #b8d6c5;
            margin: 25px 12px 12px;
            letter-spacing: 1.5px;
        }

        .menu a {
            display: block;
            color: #e5f2eb;
            text-decoration: none;
            padding: 14px 16px;
            margin-bottom: 9px;
            border-radius: 10px;
            transition: .3s;
        }

        .menu a:hover,
        .menu a.active {
            background: #218b5b;
            color: white;
        }

        .logout {
            position: absolute;
            bottom: 30px;
            left: 18px;
            right: 18px;
        }

        .logout button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: #e04450;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .logout button:hover {
            background: #c52f3c;
        }

        .main {
            margin-left: 260px;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #174e34;
        }

        .topbar p {
            color: #718078;
            margin-top: 5px;
        }

        .profile {
            background: white;
            padding: 11px 17px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #163c2510;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #d9f2e2;
            color: #17613d;
            display: grid;
            place-items: center;
            font-weight: bold;
            font-size: 18px;
        }

        .profile small {
            color: #78857e;
        }

        .welcome {
            background: linear-gradient(110deg, #17613d, #279b65);
            color: white;
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 27px;
            box-shadow: 0 8px 22px #17613d25;
        }

        .welcome h2 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #e3f5e9;
            line-height: 1.7;
        }

        .welcome a {
            display: inline-block;
            margin-top: 20px;
            background: white;
            color: #17613d;
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
        }

        .section-title {
            font-size: 20px;
            margin-bottom: 17px;
            color: #174e34;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            box-shadow: 0 4px 16px #173d2610;
            border: 1px solid #edf2ee;
        }

        .card-icon {
            width: 45px;
            height: 45px;
            background: #e4f5ea;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .card h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .card p {
            color: #78857e;
            font-size: 13px;
            line-height: 1.6;
        }

        .access {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 16px #173d2610;
        }

        .access ul {
            padding-left: 22px;
            color: #52645a;
            line-height: 2;
        }

        .footer {
            text-align: center;
            color: #89968f;
            font-size: 13px;
            margin-top: 35px;
            padding-bottom: 15px;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 25px 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 20px;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
    $name = $user->name ?? 'Operator';
    $initial = strtoupper(substr($name, 0, 1));
@endphp

<aside class="sidebar">
    <div class="brand">KursusKu</div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('operator.dashboard') }}" class="active">
            🏠 &nbsp; Dashboard
        </a>

        <a href="{{ route('courses.index') }}">
            📚 &nbsp; Data Courses
        </a>
    </nav>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">↪ Logout</button>
        </form>
    </div>
</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Dashboard Operator</h1>
            <p>Selamat datang di sistem informasi KursusKu.</p>
        </div>

        <div class="profile">
            <div class="avatar">{{ $initial }}</div>
            <div>
                <strong>{{ $name }}</strong><br>
                <small>Operator</small>
            </div>
        </div>
    </header>

    <section class="welcome">
        <h2>Selamat Datang, {{ $name }}! 👋</h2>
        <p>
            Selamat datang di halaman Dashboard Operator KursusKu.
            Kelola dan perbarui informasi kursus dengan mudah
            melalui menu yang tersedia.
        </p>

        <a href="{{ route('courses.index') }}">
            Lihat Data Courses →
        </a>
    </section>

    <h2 class="section-title">Menu Pengelolaan</h2>

    <section class="cards">
        <div class="card">
            <div class="card-icon">📚</div>
            <h3>Data Courses</h3>
            <p>Melihat daftar seluruh kursus yang tersedia di sistem KursusKu.</p>
        </div>

        <div class="card">
            <div class="card-icon">🔍</div>
            <h3>Detail Kursus</h3>
            <p>Melihat informasi lengkap dari setiap kursus yang tersedia.</p>
        </div>

        <div class="card">
            <div class="card-icon">✏️</div>
            <h3>Edit Kursus</h3>
            <p>Memperbarui informasi kursus sesuai dengan kebutuhan.</p>
        </div>
    </section>

    <section class="access">
        <h2 class="section-title">Hak Akses Operator</h2>
        <ul>
            <li>Melihat data kursus.</li>
            <li>Melihat detail informasi kursus.</li>
            <li>Mengedit informasi kursus.</li>
        </ul>
    </section>

    <footer class="footer">
        © {{ date('Y') }} KursusKu. Sistem Informasi Pengelolaan Kursus.
    </footer>

</main>

</body>
</html>