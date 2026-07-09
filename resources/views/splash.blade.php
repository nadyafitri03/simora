<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Splash Screen</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #00cfe8;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }

        .logo-container {
            position: relative;
            width: 200px;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeInScale 1.5s ease-out forwards;
        }

        .logo {
            font-family: 'Libre Baskerville', serif;
            font-size: 40px;
            font-weight: bold;
            color: white;
            text-shadow: 0 0 10px #fff, 0 0 20px #00e5ff;
            z-index: 2;
        }

        .circle {
            position: absolute;
            width: 180px;
            height: 180px;
            border: 3px solid white;
            border-radius: 50%;
            animation: rotate 4s linear infinite;
            box-shadow: 0 0 8px white;
        }

        .tagline {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: black;
            opacity: 0;
            animation: fadeInUp 2s ease-out 1s forwards;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const params = new URLSearchParams(window.location.search);
            const role = params.get('role');

            setTimeout(function () {
                if (role === 'admin') {
                    window.location.href = "{{ route('login.admin') }}";
                } else if (role === 'anggota') {
                    window.location.href = "{{ route('login.anggota') }}";
                } else {
                    window.location.href = "{{ route('welcome') }}";
                }
            }, 2500);
        });
    </script>
</head>
<body>
    <div class="logo-container">
        <div class="circle"></div>
        <div class="logo">SIMORA</div>
    </div>
    <div class="tagline">Sistem Absensi Organisasi Mahasiswa</div>
</body>
</html>
