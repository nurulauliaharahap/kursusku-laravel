<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Berhasil - KursusKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f0fdf4;
            font-family: Arial, sans-serif;
            color: #1f2937;
        }

        .card {
            width: 100%;
            max-width: 520px;
            padding: 36px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dcfce7;
            color: #15803d;
            font-size: 38px;
            font-weight: bold;
        }

        h1 {
            margin: 0 0 12px;
            color: #166534;
            font-size: 28px;
        }

        .description {
            margin-bottom: 28px;
            color: #4b5563;
            line-height: 1.6;
        }

        .details {
            margin-bottom: 28px;
            padding: 20px;
            border-radius: 10px;
            background: #f9fafb;
            text-align: left;
        }

        .detail {
            margin: 0 0 14px;
        }

        .detail:last-child {
            margin-bottom: 0;
        }

        .label {
            display: block;
            margin-bottom: 5px;
            color: #6b7280;
            font-size: 14px;
        }

        .value {
            color: #111827;
            font-weight: bold;
        }

        .button {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            background: #16a34a;
            color: #ffffff;
            font-weight: bold;
            text-decoration: none;
        }

        .button:hover {
            background: #15803d;
        }

        @media (max-width: 480px) {
            .card {
                padding: 26px 20px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <main class="card">
        <div class="icon">✓</div>

        <h1>Pendaftaran Berhasil!</h1>

        <p class="description">
            Terima kasih telah mendaftar di KursusKu.
            Data pendaftaran Anda berhasil dikirim.
        </p>

        <section class="details">
            <p class="detail">
                <span class="label">Nama Peserta</span>
                <span class="value">
                    {{ $pendaftaran['nama'] }}
                </span>
            </p>

            <p class="detail">
                <span class="label">Kursus yang Dipilih</span>
                <span class="value">
                    {{ $pendaftaran['kursus'] }}
                </span>
            </p>
        </section>

        <a href="{{ route('home') }}" class="button">
            Kembali ke Beranda
        </a>
    </main>
</body>
</html>