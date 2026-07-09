<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMORA</title>
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #00e5ff;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            color: white;
        }

        .header p {
            margin: 0;
            color: black;
            font-weight: bold;
        }

        .container {
            max-width: 400px;
            margin: 40px auto;
            padding: 20px;
            text-align: left;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .login-btn {
            background-color: #2196F3;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }

        .login-btn:hover {
            background-color: #1976D2;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
        }

        .footer-text a {
            text-decoration: none;
            color: #2196F3;
        }

        .forgot-link {
            text-align: right;
            margin-top: -15px;
            margin-bottom: 20px;
        }

        .forgot-link a {
            font-size: 14px;
            color: #2196F3;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>SIMORA</h1>
        <p>Sistem Absensi Organisasi Mahasiswa</p>
    </div>

    <div class="container">
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Email/Username</label>
            <input type="text" id="email" name="email" placeholder="Masukkan Email/Username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan Password" required>
            </div>

            <button type="submit" class="login-btn">Login</button>

            <div class="footer-text">
                Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
            </div>
        </form>
    </div>

</body>
</html>
