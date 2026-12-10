
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Terbatas | KEP PNJ</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #f5f8fa;
            color: #263746;
        }

        .container {
            max-width: 480px;
            text-align: center;
        }

        .illustration {
            width: 220px;
            max-width: 80%;
            margin-bottom: 28px;
        }

        .code {
            color: #278c67;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        h1 {
            font-size: 28px;
            margin: 12px 0;
        }

        p {
            color: #64748b;
            line-height: 1.7;
            font-size: 15px;
        }

        .notice {
            background: #e8f5ef;
            color: #267653;
            border-radius: 12px;
            padding: 15px;
            margin-top: 24px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <main class="container">

        <!-- Ganti dengan ilustrasi milik KEP PNJ -->
        <img
            src="{{ asset('images/mascotbingungs.png') }}"
            alt="Akses terbatas"
            class="illustration"
        >

        <div class="code">ERROR 404</div>

        <h1>Maaf, akses dibatasi!</h1>

        <p>
            Halaman administrasi KEP PNJ hanya dapat
            diakses melalui jaringan WiFi internal
            Politeknik Negeri Jakarta.
        </p>

        <div class="notice">
            Silakan hubungkan perangkat Anda ke
            jaringan WiFi kampus PNJ untuk melanjutkan.
        </div>

    </main>
</body>
</html>
