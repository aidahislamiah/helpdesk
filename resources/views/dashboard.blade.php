<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Helpdesk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #FAFAFA;
            color: #333;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #F0E0E8;
            padding: 16px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(232, 152, 187, 0.08);
        }

        .navbar-brand {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, #E89AC5 0%, #F5B5D8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .navbar-menu a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .navbar-menu a:hover {
            color: #E89AC5;
        }

        .logout-btn {
            background: linear-gradient(135deg, #E89AC5 0%, #F5B5D8 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(232, 152, 187, 0.3);
        }

        .container {
            padding: 50px 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .greeting-card {
            background: linear-gradient(135deg, #FBE9F3 0%, #F5D7E8 100%);
            border-radius: 20px;
            padding: 60px 40px;
            margin-bottom: 40px;
            animation: fadeIn 0.8s ease-out;
            border: 1px solid rgba(232, 152, 187, 0.2);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .greeting-icon {
            font-size: 60px;
            margin-bottom: 20px;
            display: inline-block;
        }

        .greeting-card h1 {
            font-size: 36px;
            color: #333;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .greeting-card .user-name {
            color: #E89AC5;
            font-weight: 700;
        }

        .greeting-card p {
            color: #666;
            font-size: 16px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(232, 152, 187, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #F5E5F0;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(232, 152, 187, 0.15);
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 16px;
        }

        .stat-card h3 {
            color: #999;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 32px;
            color: #E89AC5;
            font-weight: 700;
        }

        .quick-actions {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(232, 152, 187, 0.08);
            border: 1px solid #F5E5F0;
        }

        .quick-actions h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }

        .action-btn {
            background: linear-gradient(135deg, #E89AC5 0%, #F5B5D8 100%);
            color: white;
            border: none;
            padding: 16px 24px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(232, 152, 187, 0.3);
        }

        .action-btn.secondary {
            background: #F5E5F0;
            color: #E89AC5;
        }

        .action-btn.secondary:hover {
            background: #EDD0E5;
        }

        @media (max-width: 768px) {
            .greeting-card {
                padding: 40px 24px;
            }

            .greeting-card h1 {
                font-size: 28px;
            }

            .navbar {
                flex-direction: column;
                gap: 16px;
            }

            .navbar-menu {
                width: 100%;
                justify-content: center;
            }

            .container {
                padding: 30px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">🎫 Helpdesk</div>
        <div class="navbar-menu">
            <a href="#pengaduan">Pengaduan Saya</a>
            <a href="#profil">Profil</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Keluar</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="greeting-card">
            <div class="greeting-icon"></div>
            <h1>Selamat datang, <span class="user-name">{{ Auth::user()->nama }}</span>!👋</h1>
            <p>Senang melihat Anda. Mari kita mulai mengelola pengaduan hari ini.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <h3>Total Pengaduan</h3>
                <div class="stat-number">0</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <h3>Sedang Diproses</h3>
                <div class="stat-number">0</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <h3>Selesai</h3>
                <div class="stat-number">0</div>
            </div>
        </div>

        <div class="quick-actions">
            <h2>Tindakan Cepat</h2>
            <div class="action-buttons">
                <a href="#buat-pengaduan" class="action-btn">+ Buat Pengaduan</a>
                <a href="#riwayat" class="action-btn secondary">Riwayat Pengaduan</a>
                <a href="#bantuan" class="action-btn secondary">Bantuan & Panduan</a>
            </div>
        </div>
    </div>
</body>
</html>
