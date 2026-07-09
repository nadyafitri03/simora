<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIMORA - Sistem Absensi</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #00cfe8;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            color: #000;
        }

        h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 16px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .logo {
            font-size: 60px;
            font-weight: 800;
            color: white;
            margin: 20px 0;
            position: relative;
            font-family: 'Libre Baskerville', serif;
        }

        .logo::after {
            content: "";
            position: absolute;
            width: 120%;
            height: 10px;
            bottom: -15px;
            left: -10%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="10"><path d="M0 5 Q 50 0, 100 5 T 200 5 T 300 5 T 400 5" fill="transparent" stroke="white" stroke-width="3"/></svg>') repeat-x;
            background-size: 800px auto;
            animation: wave 3s linear infinite;
        }

        @keyframes wave {
            0% { background-position-x: 0; }
            100% { background-position-x: 800px; }
        }

        .btn {
            display: block;
            width: 200px;
            margin: 10px auto;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 25px;
            background-color: #d9d9d9;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn:hover {
            background-color: #bcbcbc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat datang di<br>sistem absensi online</h1>
        <div class="subtitle">Login sebagai</div>
        <div class="logo">SIMORA</div>

        <a href="{{ route('splash') }}?role=admin"><button class="btn">Admin</button></a>
        <a href="{{ route('splash') }}?role=anggota"><button class="btn">Anggota</button></a>
        <a href="{{ route('about') }}"><button class="btn">Tentang SIMORA</button></a>
    </div>
</body>
</html>
