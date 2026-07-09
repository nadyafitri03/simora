<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - SIMORA</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff;
        }
        .header {
            background-color: #00d6e3;
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
        }
        .header p {
            margin: 0;
            font-size: 14px;
        }

        .form-container {
            padding: 30px 20px;
            max-width: 400px;
            margin: -30px auto 0 auto;
            background: white;
            border-radius: 8px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 10px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 10px;
            border: 2px solid #00d6e3;
            border-radius: 10px;
            background-color: #ddd;
            margin-top: 5px;
        }

        button {
            margin-top: 20px;
            padding: 12px;
            background-color: #00d6e3;
            color: white;
            border: 1px solid #00d6e3;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-link {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }

        .login-link a {
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        .error {
            color: red;
            font-size: 13px;
        }

    </style>
</head>
<body>
    <div class="header">
        <h1>SIMORA</h1>
        <p>Sistem Absensi Organisasi Mahasiswa</p>
    </div>

    <div class="form-container">
        <p style="text-align: center;">Silahkan daftar menggunakan email.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label for="nim">NIM</label>
            <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Masukan NIM" required>
            @error('nim') <div class="error">{{ $message }}</div> @enderror

            <label for="email">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukan email atau nomor hp" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="password">Password</label>
            <input type="password" name="password" placeholder="Masukan password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <label for="password_confirmation">Konfirmasi password</label>
            <input type="password" name="password_confirmation" placeholder="Masukan password kembali" required>

            <button type="submit">Daftar</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</body>
</html>
