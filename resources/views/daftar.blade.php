<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Kursus - KursusKu</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #0f5132, #198754);
            color: white;
            padding: 25px 40px;
        }

        header h1 { margin: 0 0 10px; }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 18px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover { text-decoration: underline; }

        main {
            max-width: 760px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000012;
        }

        .form-card h2 {
            margin-top: 0;
            color: #0f5132;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus, select:focus {
            outline: 2px solid #198754;
            border-color: #198754;
        }

        input[type="file"] { background: #f9fafb; }

        .note {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        .upload-box {
            padding: 20px;
            border: 1px dashed #198754;
            border-radius: 10px;
            text-align: center;
            background: #f7fcf9;
        }

        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #198754;
            margin-bottom: 12px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #146c43; }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #666;
        }

        @media (max-width: 600px) {
            header { padding: 25px 20px; }
            .form-card { padding: 20px; }
        }
    </style>
</head>

<body>
<header>
    <h1>KursusKu</h1>
    <p>Belajar, daftar, dan kelola kursus dalam satu tempat.</p>

    <nav>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('home') }}#katalog">Katalog</a>
        <a href="{{ route('daftar') }}">Daftar Kursus</a>
    </nav>
</header>

<main>
    <div class="form-card">
        <h2>Formulir Pendaftaran Kursus</h2>

        <p class="note">
            Silakan isi data dengan benar. Kolom bertanda * wajib diisi.
        </p>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data Anda:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('daftar.proses') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="form-group">
                <label for="nama">Nama Lengkap *</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    required
                >
                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    maxlength="255"
                    required
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Nomor HP *</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                    required
                >
                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="photo">Foto Peserta</label>

                <div class="upload-box">
                    <img
                        src="{{ asset('img/default-avatar.png') }}"
                        class="avatar"
                        alt="Pratinjau foto peserta"
                        id="previewFoto"
                    >

                    <p><strong>Upload Foto Peserta</strong></p>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <p class="note">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Foto boleh dikosongkan.
                    </p>

                    @error('photo')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="kursus">Pilih Kursus *</label>

                <select id="kursus" name="kursus" required>
                    <option value="">-- Pilih kursus --</option>

                    <option value="WEB-01" {{ old('kursus') == 'WEB-01' ? 'selected' : '' }}>
                        Web Dasar
                    </option>

                    <option value="PHP-01" {{ old('kursus') == 'PHP-01' ? 'selected' : '' }}>
                        PHP Dasar
                    </option>

                    <option value="LAR-01" {{ old('kursus') == 'LAR-01' ? 'selected' : '' }}>
                        Laravel Fundamental
                    </option>
                </select>

                @error('kursus')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Kirim Pendaftaran</button>
        </form>
    </div>
</main>

<footer>
    &copy; {{ date('Y') }} KursusKu. Semua hak dilindungi.
</footer>

<script>
    const inputFoto = document.getElementById('photo');
    const previewFoto = document.getElementById('previewFoto');
    let fotoSementara = null;

    inputFoto.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) return;

        const formatDiizinkan = ['image/jpeg', 'image/png', 'image/webp'];

        if (!formatDiizinkan.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            inputFoto.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            inputFoto.value = '';
            return;
        }

        if (fotoSementara) {
            URL.revokeObjectURL(fotoSementara);
        }

        fotoSementara = URL.createObjectURL(file);
        previewFoto.src = fotoSementara;
    });
</script>
</body>
</html>