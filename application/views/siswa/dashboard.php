<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | SIPERPUS</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --bg-body: #f8fafc;
            --sidebar-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --border: #e2e8f0;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
        }

        * {
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            padding: 40px 24px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border);
            position: fixed;
            height: 100vh;
        }

        .brand-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 40px;
            padding-left: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-section {
            text-align: center;
            padding: 20px;
            background: var(--primary-light);
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .profile-icon {
            font-size: 40px;
            background: var(--white);
            width: 70px;
            height: 70px;
            line-height: 70px;
            border-radius: 50%;
            margin: 0 auto 15px;
            box-shadow: var(--shadow);
        }

        .profile-section h3 {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .profile-section small {
            color: var(--text-muted);
            font-weight: 500;
        }

        .status-badge {
            margin-top: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            border-radius: 12px;
            font-size: 0.95rem;
        }

        .sidebar a:hover {
            background: var(--primary-light);
            color: var(--primary);
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 8px 16px -4px rgba(37, 99, 235, 0.3);
        }

        .logout {
            margin-top: auto;
            color: #ef4444 !important;
        }

        .logout:hover {
            background: #fef2f2 !important;
        }

        /* ================= MAIN CONTENT ================= */
        .main {
            flex: 1;
            margin-left: 280px;
            padding: 60px;
        }

        .welcome-card {
            background: var(--white);
            padding: 45px;
            border-radius: 28px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: "";
            position: absolute;
            top: 0; right: 0;
            width: 150px; height: 150px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, transparent 100%);
            border-radius: 0 0 0 100%;
        }

        .welcome-card h2 {
            font-size: 2rem;
            font-weight: 800;
            margin: 0 0 10px 0;
            letter-spacing: -0.025em;
        }

        .welcome-card p {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 30px 0;
        }

        .quote-box {
            font-size: 1.1rem;
            line-height: 1.6;
            color: var(--text-main);
            padding: 25px;
            background: var(--bg-body);
            border-radius: 18px;
            border-left: 6px solid var(--primary);
            font-style: italic;
        }

        .quote-author {
            display: block;
            margin-top: 10px;
            font-style: normal;
            font-weight: 700;
            color: var(--primary);
            font-size: 0.9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar { width: 80px; padding: 30px 10px; }
            .sidebar span, .profile-section, .brand-logo span:last-child { display: none; }
            .main { margin-left: 80px; padding: 30px; }
            .brand-logo { padding-left: 15px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand-logo">
        <span>📖</span> <span>SIPERPUS</span>
    </div>

    <div class="profile-section">
        <div class="profile-icon">👨‍🎓</div>
        <h3><?= isset($anggota) ? $anggota->nama_anggota : 'Nama Siswa' ?></h3>
        <small>@<?= $this->session->userdata('username'); ?></small>
        <br>
        <div class="status-badge">
            <span style="width:8px; height:8px; background:#22c55e; border-radius:50%"></span>
            Online
        </div>
    </div>

    <nav>
        <a href="<?= site_url('siswa') ?>" class="active">🏠 <span>Dashboard</span></a>
        <a href="<?= site_url('siswa/daftar_buku') ?>">📚 <span>Katalog Buku</span></a>
        <a href="<?= site_url('siswa/riwayat') ?>">🕓 <span>Riwayat</span></a>
        <a href="<?= site_url('siswa/profil') ?>">👤 <span>Profil Saya</span></a>
        
        <a href="<?= site_url('logout') ?>" class="logout">🚪 <span>Keluar</span></a>
    </nav>
</aside>

<main class="main">

    <div class="welcome-card">
        <h2>Dashboard Siswa</h2>
        <p>Halo, <strong><?= $this->session->userdata('username'); ?></strong>. Senang melihatmu kembali hari ini! ✨</p>

        <div class="divider"></div>

        <div class="quote-box">
            "Kamu bisa tersesat di perpustakaan mana pun, berapa pun ukurannya. 
            Tetapi, makin kamu tersesat, makin banyak hal yang akan kamu temukan."
            <span class="quote-author">— Dhava Nuryansyah</span>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="<?= site_url('siswa/daftar_buku') ?>" 
               style="background: var(--primary); color: white; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 700; display: inline-block;">
               Mulai Eksplorasi Buku
            </a>
        </div>
    </div>

</main>

</body>
</html>