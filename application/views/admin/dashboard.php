<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan literatur klasik */
        body {
            margin: 0;
            font-family: 'Georgia', serif;
            display: flex;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
            min-height: 100vh;
        }

        /* 🔹 SIDEBAR (Gaya Punggung Buku) */
        .sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 8px solid #8d6e63; /* Seperti tebal buku */
            padding: 30px 20px;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            color: #5d4037;
            font-size: 1.5rem;
            text-align: center;
            border-bottom: 2px double #d7ccc8;
            padding-bottom: 15px;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }

        .sidebar small {
            color: #8d6e63;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
            margin-left: 10px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin: 8px 0;
            color: #4e342e;
            text-decoration: none;
            border-radius: 4px;
            transition: 0.3s;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar a:hover {
            background: #fdfaf0;
            color: #8d6e63;
            padding-left: 20px; /* Efek geser sedikit */
        }

        .logout {
            margin-top: auto !important;
            background: #efede7;
            border: 1px solid #d7ccc8;
            text-align: center;
            color: #d32f2f !important;
        }

        .logout:hover {
            background: #d32f2f !important;
            color: white !important;
        }

        /* 🔹 MAIN */
        .main {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        /* 🔹 HEADER (Gaya Sampul Buku) */
        .header {
            background: #2c3e50; /* Biru tinta tua */
            padding: 35px;
            border-radius: 4px;
            color: #f4f1ea;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .header h2 {
            margin: 0;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        .header p {
            margin: 5px 0 0;
            opacity: 0.8;
            font-style: italic;
        }

        /* 🔹 CARD STATS */
        .stats {
            display: flex;
            gap: 20px;
            margin-top: 25px;
        }

        .stat-box {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 2px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border-bottom: 4px solid #8d6e63; /* Aksen kayu */
            transition: transform 0.3s;
        }

        .stat-box:hover {
            transform: translateY(-5px);
        }

        .stat-box h3 {
            margin: 0;
            font-size: 28px;
            color: #2c3e50;
            font-family: 'Courier New', Courier, monospace; /* Angka seperti mesin tik */
        }

        .stat-box p {
            margin: 5px 0 0;
            color: #8d6e63;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: bold;
        }

        /* 🔹 CONTENT */
        .content {
            margin-top: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 4px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border: 1px solid #e0e0e0;
        }

        .card h4 {
            margin-top: 0;
            color: #5d4037;
            border-left: 4px solid #2c3e50;
            padding-left: 10px;
        }

        /* Chart Canvas */
        canvas {
            max-height: 300px;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>📖 SIPERPUS</h2>

    <small>Arsip Data</small>
    <a href="<?= base_url('index.php/admin/dashboard') ?>">🏠 Dashboard Utama</a>
    <a href="<?= base_url('index.php/admin/anggota') ?>">👤 Kelola Anggota</a>
    <a href="<?= base_url('index.php/admin/buku') ?>">📚 Kelola Buku</a>
    <a href="<?= base_url('index.php/admin/transaksi') ?>">🔄 Kelola Transaksi</a>
    <a href="<?= base_url('index.php/admin/laporan') ?>">📊 Laporan </a>

    <a href="<?= base_url('index.php/logout') ?>" class="logout">🚪 Keluar</a>
</div>

<div class="main">

    <div class="header">
        
        <h2>📊 Ringkasan Pustaka</h2>
        <p>Salam Literasi, Admin 👋</p>
        
        <div class="stats">
            <div class="stat-box">
                <h3><?= $total_anggota ?? 0 ?></h3>
                <p>Anggota</p>
            </div>

            <div class="stat-box">
                <h3><?= $total_petugas ?? 1 ?></h3>
                <p>Petugas</p>
            </div>

            <div class="stat-box">
                <h3><?= $total_buku ?? 0 ?></h3>
                <p>Koleksi Buku</p>
            </div>

            <div class="stat-box">
                <h3><?= $total_transaksi ?? 0 ?></h3>
                <p>Peminjaman</p>
            </div>
        </div>
    </div>



</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartBuku');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($label_buku ?? ['Buku A', 'Buku B', 'Buku C']) ?>,
        datasets: [{
            label: 'Jumlah Dipinjam',
            data: <?= json_encode($jumlah_pinjam ?? [12, 19, 3]) ?>,
            backgroundColor: '#8d6e63', // Warna cokelat kayu
            borderColor: '#5d4037',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                labels: {
                    font: {
                        family: 'Georgia'
                    }
                }
            }
        }
    }
});



</script>

</body>
</html>