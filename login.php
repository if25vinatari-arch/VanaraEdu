<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VanaraEdu</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="../assets/js/script.js"></script>
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-info">
            <h1>VanaraEdu<span>.</span></h1>
            <h2>Selamat Datang Kembali!</h2>
            <p>
                Silakan masuk ke akun VanaraEdu untuk
                mengakses berbagai informasi dan layanan kursus.
            </p>
        </div>

        <div class="login-form">
            <h2>Login Akun</h2>
            <p>Masukkan username dan password Anda.</p>

            <form action="#" method="POST">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>

                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" placeholder="Masukkan password" required>

                        <button type="button" id="toggle-password">
                            Tampilkan
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Masuk
                </button>

            </form>

            <a href="guest.php" class="back-home">
                Kembali ke Beranda
            </a>
        </div>

    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>