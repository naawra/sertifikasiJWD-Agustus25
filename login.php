<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AnitaNaura MUA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa; /* Warna latar belakang ringan */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-radius: 15px; /* Sudut membulat */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        .login-card .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-card .logo h2 {
            font-weight: 700;
            color: #343a40; /* Warna teks gelap */
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="logo">
            <img src="img/logo anita naura.png" alt="" width="250" height="150">
            <h2>AnitaNaura MUA</h2>
            <p class="text-muted">Login ke Dashboard</p>
        </div>

        <form action="php/cek_login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Nama Pengguna</label>
                <input type="text" class="form-control rounded-pill" id="username" name="username" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control rounded-pill" id="password" name="password" required>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark rounded-pill">Login</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <a href="#" class="text-decoration-none text-muted">Lupa Password? klik di sini</a> <br>
            <a href="register.html" class="text-decoration-none text-muted">Registrasi di sini</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <script>
        // Cek parameter 'pesan' di URL
        const urlParams = new URLSearchParams(window.location.search);
        const pesan = urlParams.get('pesan');
        if (pesan === 'registrasi_sukses') {
            alert('Registrasi berhasil! Silakan login.');
        }
    </script>
</body>

</html>
