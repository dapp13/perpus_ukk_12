<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | SIPERPUS</title>

    <style>
        * {
            transition: 0.3s ease;
        }

        body {
            margin: 0;
            font-family: 'Georgia', serif;
            display: flex;
            background-color: #f4f1ea;
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background-color: #2c3e50;
            padding: 30px 20px;
            color: #f4f1ea;
            display: flex;
            flex-direction: column;
            border-right: 5px solid #8d6e63;
        }

        .profile {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px double rgba(244, 241, 234, 0.3);
        }

        .profile h3 {
            margin: 10px 0 5px;
        }

        .status-badge {
            display: inline-block;
            margin-top: 8px;
            font-size: 10px;
            background: #8d6e63;
            color: white;
            padding: 3px 10px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin: 5px 0;
            color: #f4f1ea;
            text-decoration: none;
        }

        .sidebar a.active {
            background: #8d6e63;
        }

        .logout {
            margin-top: auto;
            background: #c62828;
            text-align: center;
        }

        .main {
            flex: 1;
            padding: 40px;
        }

        .card {
            background: #ffffff;
            padding: 40px;
            border-left: 10px solid #8d6e63;
            position: relative;
        }

        .card h2 {
            margin-top: 0;
        }

        .quote-box {
            font-style: italic;
            border-left: 3px solid #d7ccc8;
            padding-left: 20px;
            margin-top: 30px;
        }

        /* 🌙 DARK MODE */
        body.dark {
            background: #121212;
            color: #e0e0e0;
        }

        body.dark .sidebar {
            background: #1e1e1e;
            border-right: 5px solid #444;
        }

        body.dark .sidebar a {
            color: #ccc;
        }

        body.dark .sidebar a.active {
            background: #444;
        }

        body.dark .card {
            background: #1e1e1e;
            color: #fff;
            border-left: 10px solid #555;
        }

        body.dark .quote-box {
            border-left: 3px solid #555;
            color: #ccc;
        }

        /* tombol dark */
        .dark-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: #2c3e50;
            color: white;
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="profile">
        <div style="font-size: 40px;">📖</div>
        <h3><?= $this->session->userdata('username'); ?></h3>
        <p>Anggota Perpustakaan</p>
        <span class="status-badge">Aktif</span>
    </div>

    <nav>
        <a href="<?= base_url('index.php/siswa') ?>" class="active">🏠 Dashboard</a>
        <a href="<?= base_url('index.php/siswa/daftar_buku') ?>">📚 Katalog Buku</a>
        <a href="<?= base_url('index.php/siswa/riwayat') ?>">🕓 Riwayat</a>
    </nav>

    <a href="<?= base_url('index.php/logout') ?>" class="logout">🚪 Keluar</a>

</div>

<div class="main">
    <div class="card">

        <!-- 🌙 tombol -->
        <button onclick="toggleDarkMode()" id="btnDark" class="dark-btn">🌙</button>

        <h2>📊 Beranda Pustaka</h2>
        <p>Selamat datang, <strong><?= $this->session->userdata('username'); ?></strong> 👋</p>

        <hr>

        <div class="quote-box">
            "Kamu bisa tersesat di perpustakaan mana pun, berapa pun ukurannya.
            Tetapi, makin kamu tersesat, makin banyak hal yang akan kamu temukan."
            - Dhava Nuryansyah
        </div>

    </div>
</div>

<script>
function toggleDarkMode() {
    document.body.classList.toggle('dark');

    let btn = document.getElementById('btnDark');

    if (document.body.classList.contains('dark')) {
        localStorage.setItem('darkMode', 'on');
        btn.innerHTML = '☀️';
    } else {
        localStorage.setItem('darkMode', 'off');
        btn.innerHTML = '🌙';
    }
}

// auto load
if (localStorage.getItem('darkMode') === 'on') {
    document.body.classList.add('dark');
    document.getElementById('btnDark').innerHTML = '☀️';
}
</script>

</body>
</html>