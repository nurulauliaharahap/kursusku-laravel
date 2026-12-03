<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Enrollment - KursusKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f0f7f2;
            color: #17312b;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #0f5132, #198754);
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            border-bottom: 4px solid #7ed957;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #7ed957;
        }

        .navbar p {
            font-size: 13px;
            margin-top: 5px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 750px;
            margin: 45px auto;
            padding: 20px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(15,81,50,.12);
            border-top: 6px solid #198754;
        }

        h1 {
            color: #0f5132;
            margin-bottom: 12px;
        }

        .description {
            color: #64756b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .section-title {
            color: #14532d;
            font-size: 17px;
            font-weight: bold;
            margin: 25px 0 16px;
        }

        .mode-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 22px;
        }

        .mode-option {
            border: 1px solid #c9dfd0;
            border-radius: 10px;
            padding: 16px;
            cursor: pointer;
            background: #f8fcf9;
        }

        .mode-option:has(input:checked) {
            border: 2px solid #198754;
            background: #eaf7ef;
        }

        .mode-option input {
            width: auto;
            margin-right: 7px;
        }

        .mode-option strong {
            color: #14532d;
        }

        .mode-option p {
            font-size: 12px;
            color: #718078;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            color: #174d32;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #b9d9c5;
            border-radius: 9px;
            background: #f9fcfa;
            color: #17312b;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25,135,84,.12);
        }

        .photo-container {
            text-align: center;
            background: #f8fcf9;
            border: 1px dashed #a9cbb5;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .photo-preview {
            width: 125px;
            height: 125px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #198754;
            margin-bottom: 15px;
            background: white;
        }

        .photo-container p {
            color: #718078;
            font-size: 12px;
            margin-top: 9px;
        }

        .info {
            background: #e9f7ee;
            border-left: 4px solid #198754;
            color: #176b48;
            padding: 13px 16px;
            border-radius: 7px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .error-box {
            background: #fff1f1;
            border-left: 5px solid #dc3545;
            color: #b42318;
            padding: 17px;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .success-box {
            background: #e9f7ee;
            border-left: 5px solid #198754;
            color: #176b48;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 22px;
        }

        .hidden {
            display: none;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 14px 22px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            border: none;
        }

        .btn-submit {
            background: #198754;
            color: white;
            flex: 1;
        }

        .btn-submit:hover {
            background: #0f5132;
        }

        .btn-home {
            background: #e5f3e9;
            color: #0f5132;
            border: 1px solid #198754;
        }

        .footer {
            background: #103d32;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 40px;
        }

        .footer p {
            color: #c4d4cd;
            font-size: 13px;
            margin-top: 9px;
        }

        @media(max-width:600px) {
            .mode-group {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }

            .form-card {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div>
        <div class="logo">KursusKu<span>.</span></div>
        <p>Platform Belajar Online</p>
    </div>

    <a href="{{ route('enrollments.index') }}">
        ← Laporan Enrollment
    </a>
</nav>

<div class="container">

    <div class="form-card">

        <h1>Form Enrollment</h1>

        <p class="description">
            Silakan pilih peserta lama atau tambahkan peserta baru,
            kemudian tentukan kursus yang ingin diikuti.
        </p>

        @if ($errors->any())
            <div class="error-box">
                <strong>⚠ Pendaftaran Tidak Berhasil</strong>

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="success-box">
                ✓ {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('enrollments.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="enrollmentForm">

            @csrf

            <div class="section-title">
                1. Pilih Jenis Pendaftaran
            </div>

            <div class="mode-group">

                <label class="mode-option">
                    <input type="radio"
                           name="participant_mode"
                           value="existing"
                           id="modeExisting"
                           {{ old('participant_mode', 'existing') == 'existing' ? 'checked' : '' }}>

                    <strong>Peserta Lama</strong>

                    <p>Pilih peserta yang sudah terdaftar.</p>
                </label>

                <label class="mode-option">
                    <input type="radio"
                           name="participant_mode"
                           value="new"
                           id="modeNew"
                           {{ old('participant_mode') == 'new' ? 'checked' : '' }}>

                    <strong>Peserta Baru</strong>

                    <p>Tambahkan data peserta baru.</p>
                </label>

            </div>

            <!-- PESERTA LAMA -->

            <div id="existingSection">

                <div class="form-group">

                    <label for="participant_id">
                        Pilih Nama Peserta
                    </label>

                    <select name="participant_id"
                            id="participant_id">

                        <option value="">
                            -- Pilih Peserta --
                        </option>

                        @foreach ($participants as $participant)

                            <option
                                value="{{ $participant->id }}"
                                data-photo="{{ $participant->photo_url }}"
                                {{ old('participant_id') == $participant->id ? 'selected' : '' }}>

                                {{ $participant->name }}
                                ({{ $participant->email }})

                            </option>

                        @endforeach

                    </select>

                </div>

                @if ($participants->isEmpty())
                    <div class="info">
                        Belum ada peserta lama.
                        Silakan pilih Peserta Baru.
                    </div>
                @endif

            </div>

            <!-- PESERTA BARU -->

            <div id="newSection" class="hidden">

                <div class="info">
                    Silakan isi identitas peserta baru.
                </div>

                <div class="form-group">

                    <label for="participant_name">
                        Nama Lengkap Peserta
                    </label>

                    <input type="text"
                           name="participant_name"
                           id="participant_name"
                           value="{{ old('participant_name') }}"
                           placeholder="Contoh: Nurul Aulia"
                           maxlength="255">

                </div>

                <div class="form-group">

                    <label for="participant_email">
                        Email Peserta
                    </label>

                    <input type="email"
                           name="participant_email"
                           id="participant_email"
                           value="{{ old('participant_email') }}"
                           placeholder="Contoh: nurul@gmail.com">

                </div>

                <div class="form-group">

                    <label for="participant_phone">
                        Nomor HP
                    </label>

                    <input type="text"
                           name="participant_phone"
                           id="participant_phone"
                           value="{{ old('participant_phone') }}"
                           placeholder="Contoh: 081234567890">

                </div>

            </div>

            <!-- FOTO PESERTA -->

            <div class="section-title">
                2. Foto Profil Peserta
            </div>

            <div class="photo-container">

                <img src="{{ asset('img/default-avatar.png') }}"
                     id="photoPreview"
                     class="photo-preview"
                     alt="Foto Peserta">

                <div class="form-group">

                    <label for="photo">
                        Upload Foto Peserta
                    </label>

                    <input type="file"
                           name="photo"
                           id="photo"
                           accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                    <p>
                        Format JPG, JPEG, atau PNG.
                        Maksimal 2 MB.
                        Jika tidak mengunggah foto,
                        avatar default akan digunakan.
                    </p>

                </div>

            </div>

            <!-- PILIH KURSUS -->

            <div class="section-title">
                3. Pilih Kursus
            </div>

            <div class="form-group">

                <label for="course_id">
                    Kursus yang Ingin Diikuti
                </label>

                <select name="course_id" id="course_id" required>

                    <option value="">
                        -- Pilih Kursus --
                    </option>

                    @foreach ($courses as $course)

                        <option value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}>

                            {{ $course->name }}
                            ({{ $course->code }})

                        </option>

                    @endforeach

                </select>

            </div>

            @if ($courses->isEmpty())
                <div class="error-box">
                    Belum ada kursus dengan status open.
                    Silakan tambahkan kursus terlebih dahulu.
                </div>
            @endif

            <div class="button-group">

                <a href="{{ route('enrollments.index') }}"
                   class="btn btn-home">
                    ← Kembali
                </a>

                <button type="submit"
                        class="btn btn-submit"
                        {{ $courses->isEmpty() ? 'disabled' : '' }}>
                    Daftarkan Peserta
                </button>

            </div>

        </form>

    </div>

</div>

<footer class="footer">

    <div class="logo">KursusKu<span>.</span></div>

    <p>
        © 2026 KursusKu - Belajar, Berkembang, dan Berhasil.
    </p>

</footer>

<script>

    const modeExisting = document.getElementById('modeExisting');
    const modeNew = document.getElementById('modeNew');

    const existingSection = document.getElementById('existingSection');
    const newSection = document.getElementById('newSection');

    const participantId = document.getElementById('participant_id');

    const participantName = document.getElementById('participant_name');
    const participantEmail = document.getElementById('participant_email');
    const participantPhone = document.getElementById('participant_phone');

    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');

    const defaultAvatar = "{{ asset('img/default-avatar.png') }}";

    // Mengatur jenis peserta

    function changeParticipantMode() {

        if (modeExisting.checked) {

            existingSection.classList.remove('hidden');
            newSection.classList.add('hidden');

            participantId.disabled = false;
            participantId.required = true;

            participantName.disabled = true;
            participantEmail.disabled = true;
            participantPhone.disabled = true;

            participantName.required = false;
            participantEmail.required = false;

            updateExistingPhoto();

        } else {

            existingSection.classList.add('hidden');
            newSection.classList.remove('hidden');

            participantId.disabled = true;
            participantId.required = false;

            participantName.disabled = false;
            participantEmail.disabled = false;
            participantPhone.disabled = false;

            participantName.required = true;
            participantEmail.required = true;

            if (!photoInput.files.length) {
                photoPreview.src = defaultAvatar;
            }

        }
    }

    // Foto peserta lama

    function updateExistingPhoto() {

        const selectedOption =
            participantId.options[participantId.selectedIndex];

        if (selectedOption && selectedOption.dataset.photo) {

            photoPreview.src = selectedOption.dataset.photo;

        } else {

            photoPreview.src = defaultAvatar;

        }
    }

    // Preview foto baru

    photoInput.addEventListener('change', function() {

        const file = this.files[0];

        if (!file) {
            updateExistingPhoto();
            return;
        }

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            alert('Gunakan foto JPG, JPEG, atau PNG.');
            this.value = '';
            updateExistingPhoto();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            updateExistingPhoto();
            return;
        }

        const reader = new FileReader();

        reader.onload = function(event) {
            photoPreview.src = event.target.result;
        };

        reader.readAsDataURL(file);

    });

    // Ketika peserta lama dipilih

    participantId.addEventListener('change', function() {

        photoInput.value = '';
        updateExistingPhoto();

    });

    // Perubahan jenis pendaftaran

    modeExisting.addEventListener('change', changeParticipantMode);
    modeNew.addEventListener('change', changeParticipantMode);

    // Pengaturan awal

    changeParticipantMode();

</script>

</body>
</html>