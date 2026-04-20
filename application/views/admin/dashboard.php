<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SIPERPUS</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #2563eb;      /* Blue Bolt */
            --primary-light: #eff6ff; /* Soft Blue */
            --secondary: #6366f1;    /* Indigo */
            --accent: #f59e0b;       /* Amber */
            --bg-body: #f8fafc;      /* Sky White */
            --sidebar-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 10px 15px -3px rgba(0,0,0,0.04);
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            padding: 40px 24px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar .brand {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 48px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 12px;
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
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .sidebar a:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .sidebar a.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 8px 16px -4px rgba(37, 99, 235, 0.4);
        }

        .logout {
            margin-top: auto;
            color: #ef4444 !important;
        }

        .logout:hover {
            background: #fef2f2 !important;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            margin-left: 280px;
            padding: 48px 60px;
        }

        .header-welcome {
            margin-bottom: 40px;
        }

        .header-welcome h2 {
            font-size: 2rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.025em;
        }

        .header-welcome p {
            color: var(--text-muted);
            margin: 8px 0 0;
            font-size: 1.05rem;
        }

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 48px;
        }

        .stat-card {
            background: var(--white);
            padding: 28px;
            border-radius: 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary);
        }

        .stat-card .label {
            margin: 0;
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-card h3 {
            margin: 12px 0 0;
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--text-main);
        }

        /* CHARTS SECTION */
        .charts-container {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 32px;
        }

        .chart-card {
            background: var(--white);
            padding: 32px;
            border-radius: 28px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
        }

        .chart-card h4 {
            margin: 0 0 24px 0;
            font-size: 1.15rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-wrapper {
            position: relative;
            height: 320px;
            width: 100%;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .charts-container { grid-template-columns: 1fr; }
            .main { padding: 40px; }
        }

        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 30px 10px; }
            .sidebar h2 span, .sidebar a span { display: none; }
            .main { margin-left: 80px; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <span>📚</span> <span>SIPERPUS</span>
    </div>

    <nav>
        <a href="#" class="active">🏠 <span>Dashboard</span></a>
        <a href="<?= base_url('index.php/admin/anggota') ?>">👤 <span>Anggota</span></a>
        <a href="<?= base_url('index.php/admin/buku') ?>">📚 <span>Buku</span></a>
        <a href="<?= base_url('index.php/admin/transaksi') ?>">🔄 <span>Transaksi</span></a>
        <a href="<?= base_url('index.php/admin/laporan') ?>">📊 <span>Laporan</span></a>
        <a href="<?= base_url('index.php/admin/anggota') ?>">🖨️ <span>Cetak Kartu</span></a>
        
        <a href="<?= base_url('index.php/logout') ?>" class="logout">🚪 <span>Keluar</span></a>
    </nav>
</aside>

<main class="main">

    <header class="header-welcome">
        <h2>Dashboard</h2>
        <p>Halo Admin, selamat datang di panel kendali SIPERPUS.</p>
    </header>

    <section class="stats-grid">
        <div class="stat-card">
            <p class="label">Total Anggota</p>
            <h3><?= $total_anggota ?? 0 ?></h3>
        </div>
        <div class="stat-card">
            <p class="label">Petugas Aktif</p>
            <h3><?= $total_petugas ?? 1 ?></h3>
        </div>
        <div class="stat-card">
            <p class="label">Koleksi Buku</p>
            <h3><?= $total_buku ?? 0 ?></h3>
        </div>
        <div class="stat-card">
            <p class="label">Total Transaksi</p>
            <h3><?= $total_transaksi ?? 0 ?></h3>
        </div>
    </section>

    <section class="charts-container">
       

        <div class="chart-card">
            <h4>📊 Distribusi Data</h4>
            <div class="chart-wrapper">
                <canvas id="chartStatistik"></canvas>
            </div>
        </div>
    </section>
</main>

<script>
    // Konfigurasi Warna
    const themeBlue = '#2563eb';
    const themeIndigo = '#6366f1';
    const themeAmber = '#f59e0b';

    // 1. Chart Statistik (Doughnut)
    new Chart(document.getElementById('chartStatistik'), {
        type: 'doughnut',
        data: {
            labels: ['Anggota', 'Buku', 'Transaksi'],
            datasets: [{
                data: [
                    <?= $total_anggota ?? 0 ?>,
                    <?= $total_buku ?? 0 ?>,
                    <?= $total_transaksi ?? 0 ?>
                ],
                backgroundColor: [themeBlue, themeIndigo, themeAmber],
                borderWidth: 8,
                borderColor: '#ffffff',
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 25,
                        font: { family: 'Plus Jakarta Sans', weight: '600' }
                    }
                }
            }
        }
    });

    // 2. Chart Peminjaman (Line with Gradient)
    const ctx = document.getElementById('chartBulan').getContext('2d');
    const chartGradient = ctx.createLinearGradient(0, 0, 0, 300);
    chartGradient.addColorStop(0, 'rgba(37, 99, 235, 0.2)');
    chartGradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                <?php if(!empty($peminjaman_bulan)) {
                    foreach($peminjaman_bulan as $p) echo '"'.$p->bulan.'",';
                } else {
                    echo '"Jan", "Feb", "Mar", "Apr", "Mei", "Jun"';
                } ?>
            ],
            datasets: [{
                label: 'Peminjaman',
                data: [
                    <?php if(!empty($peminjaman_bulan)) {
                        foreach($peminjaman_bulan as $p) echo $p->jumlah.',';
                    } else {
                        echo '30, 45, 35, 55, 40, 60';
                    } ?>
                ],
                borderColor: themeBlue,
                backgroundColor: chartGradient,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: themeBlue,
                pointBorderWidth: 3,
                borderWidth: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: { font: { family: 'Plus Jakarta Sans' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Plus Jakarta Sans' } }
                }
            }
        }
    });
</script>

</body>
</html>