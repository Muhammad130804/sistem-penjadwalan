<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Sistem Penjadwalan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated Background Circles */
        .bg-circles {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .circle:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .circle:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            left: 80%;
            animation-delay: 2s;
        }

        .circle:nth-child(3) {
            width: 100px;
            height: 100px;
            top: 40%;
            left: 20%;
            animation-delay: 4s;
        }

        .circle:nth-child(4) {
            width: 120px;
            height: 120px;
            top: 70%;
            left: 60%;
            animation-delay: 6s;
        }

        .circle:nth-child(5) {
            width: 90px;
            height: 90px;
            top: 20%;
            left: 70%;
            animation-delay: 8s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.5;
            }
            50% {
                transform: translateY(-100px) rotate(180deg);
                opacity: 0.8;
            }
        }

        /* Main Container */
        .welcome-container {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            padding: 60px 40px;
            max-width: 900px;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo Container */
        .logo-wrapper {
            margin-bottom: 40px;
            animation: scaleIn 0.8s ease;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .logo-container {
            width: 150px;
            height: 150px;
            margin: 0 auto;
            position: relative;
        }

        .logo-container img {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.3));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        /* Text Content */
        .welcome-title {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 15px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            letter-spacing: -1px;
        }

        .welcome-subtitle {
            font-size: 24px;
            font-weight: 400;
            margin-bottom: 10px;
            opacity: 0.95;
        }

        .welcome-description {
            font-size: 16px;
            margin-bottom: 50px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        /* Buttons */
        .button-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .btn {
            padding: 18px 40px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background-color: white;
            color: #667eea;
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
            background-color: #f8f9fa;
        }

        .btn-secondary {
            background-color: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.5);
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.25);
            border-color: white;
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.3);
        }

        /* Feature Cards */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 60px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 35px 25px;
            transition: all 0.4s ease;
            animation: fadeIn 1s ease backwards;
        }

        .feature-card:nth-child(1) { animation-delay: 0.2s; }
        .feature-card:nth-child(2) { animation-delay: 0.4s; }
        .feature-card:nth-child(3) { animation-delay: 0.6s; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .feature-card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .feature-icon {
            font-size: 60px;
            margin-bottom: 20px;
            display: block;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
        }

        .feature-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
            color: white;
        }

        .feature-description {
            font-size: 14px;
            opacity: 0.9;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.95);
        }

        /* Footer */
        .welcome-footer {
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 13px;
            opacity: 0.8;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .welcome-container {
                padding: 40px 20px;
            }

            .welcome-title {
                font-size: 36px;
            }

            .welcome-subtitle {
                font-size: 20px;
            }

            .logo-container {
                width: 120px;
                height: 120px;
            }

            .button-group {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-circles">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <!-- Main Content -->
    <div class="welcome-container">
        <!-- Logo -->
        <div class="logo-wrapper">
            <div class="logo-container">
                <img src="{{ asset('logo.svg') }}" alt="Logo SIAKAD">
            </div>
        </div>

        <!-- Welcome Text -->
        <h1 class="welcome-title">Selamat Datang</h1>
        <p class="welcome-subtitle">Silahkan Login terlebih dahulu</p>
        <p class="welcome-description">
            Fakultas Sistem Informasi<br>
            Kelola perkuliahan dengan mudah dan efisien
        </p>

        <!-- Action Buttons -->
        <div class="button-group">
            <a href="{{ route('login') }}" class="btn btn-primary">
                <span>🔐</span>
                <span>Login akun anda</span>
            </a>
            <a href="{{ route('register') }}" class="btn btn-secondary">
                <span>📝</span>
                <span>Daftar Akun Baru</span>
            </a>
        </div>

        <!-- Feature Cards -->
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">📅</span>
                <div class="feature-title">Jadwal Real-Time</div>
                <div class="feature-description">
                    Lihat jadwal kuliah secara real-time dengan tampilan yang mudah dipahami
                </div>
            </div>

            <div class="feature-card">
                <span class="feature-icon">👥</span>
                <div class="feature-title">Multi Role</div>
                <div class="feature-description">
                    Akses berbeda untuk Admin, Dosen, dan Mahasiswa sesuai kebutuhan
                </div>
            </div>

            <div class="feature-card">
                <span class="feature-icon">⚡</span>
                <div class="feature-title">Auto Deteksi</div>
                <div class="feature-description">
                    Sistem otomatis mendeteksi bentrok jadwal untuk menghindari konflik
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="welcome-footer">
            <p>&copy; {{ date('Y') }} Sistem Informasi Akademik. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
