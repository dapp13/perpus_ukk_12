<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin | SIPERPUS</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin: 0;
    font-family: 'Georgia', serif;
    display: flex;
    background-color: #f4f1ea;
    background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
    color: #3e2723;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    background: #ffffff;
    border-right: 8px solid #8d6e63;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
}

.sidebar h2 {
    text-align: center;
    border-bottom: 2px double #d7ccc8;
    padding-bottom: 15px;
}

.sidebar a {
    display: block;
    padding: 12px;
    margin: 5px 0;
    text-decoration: none;
    color: #4e342e;
}

.logout {
    margin-top: auto;
    color: red;
}

/* MAIN */
.main {
    flex: 1;
    padding: 30px;
}

.header {
    background: #2c3e50;
    padding: 30px;
    color: white;
    border-radius: 8px;
}

/* STAT BOX */
.stats {
    display: flex;
    gap: 20px;
    margin-top: 25px;
}

.stat-box {
    flex: 1;
    background: white;
    padding: 25px;
    text-align: center;
    color: #0f2841;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.stat-box h3 {
    font-size: 38px;
    margin: 0;
}

.stat-box p {
    font-size: 13px;
    color: #a12f05;
    text-transform: uppercase;
}

/* GRID CHART */
.content {
    margin-top: 30px;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

/* CARD */
.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);

    /* 🔥 bikin chart stabil */
    height: 320px;
    display: flex;
    flex-direction: column;
}

.card h4 {
    margin: 0 0 10px 0;
}

/* CHART FIX LANDSCAPE */
canvas {
    width: 100% !important;
    height: 240px !important;
}

/* 🔥 ANIMASI GLOBAL */
.stat-box,
.card {
    transition: all 0.25s ease-in-out;
}

/* ✨ HOVER EFFECT STAT BOX */
.stat-box:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    cursor: pointer;
}

/* ✨ HOVER EFFECT CARD (CHART) */
.card:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 0 12px 25px rgba(0,0,0,0.18);
    cursor: pointer;
}

/* ✨ SIDEBAR MENU ANIMATION */
.sidebar a {
    transition: all 0.2s ease-in-out;
    border-radius: 6px;
}

.sidebar a:hover {
    background: #f1f1f1;
    padding-left: 18px;
}

/* ✨ HEADER ANIMATION */
.header {
    transition: all 0.3s ease-in-out;
}

.header:hover {
    transform: scale(1.01);
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>📖 SIPERPUS</h2>

    <a href="<?= base_url('index.php/admin/anggota') ?>">👤 Anggota</a>
    <a href="<?= base_url('index.php/admin/buku') ?>">📚 Buku</a>
    <a href="<?= base_url('index.php/admin/transaksi') ?>">🔄 Transaksi</a>
    <a href="<?= base_url('index.php/admin/laporan') ?>">📊 Laporan</a>
    <a href="<?= base_url('index.php/admin/anggota') ?>">🖨️ Cetak Kartu</a>
    <a href="<?= base_url('index.php/logout') ?>" class="logout">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- HEADER -->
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
            <p>Buku</p>
        </div>

        <div class="stat-box">
            <h3><?= $total_transaksi ?? 0 ?></h3>
            <p>Transaksi</p>
        </div>
    </div>
</div>

<!-- CHART GRID -->
<div class="content">

    <div class="card">
        <h4>📊 Statistik Sistem</h4>
        <canvas id="chartStatistik"></canvas>
    </div>

    <div class="card">
        <h4>📚 Buku per Judul</h4>
        <canvas id="chartJudul"></canvas>
    </div>

    <div class="card">
        <h4>📈 Buku Terpopuler</h4>
        <canvas id="chartRanking"></canvas>
    </div>

    <div class="card">
        <h4>📚 Status Buku</h4>
        <canvas id="chartStatus"></canvas>
    </div>

    <div class="card">
        <h4>🔄 Peminjaman per Bulan</h4>
        <canvas id="chartBulan"></canvas>
    </div>

    <div class="card">
        <h4>📊 Kategori Buku</h4>
        <canvas id="chartKategori"></canvas>
    </div>



</div>
</div>

<script>

// 📊 Statistik Sistem
new Chart(document.getElementById('chartStatistik'), {
    type: 'bar',
    data: {
        labels: ['Anggota', 'Buku', 'Transaksi'],
        datasets: [{
            label: 'Jumlah Data',
            data: [
                <?= $total_anggota ?? 0 ?>,
                <?= $total_buku ?? 0 ?>,
                <?= $total_transaksi ?? 0 ?>
            ],
            backgroundColor: ['#ff6384', '#36a2eb', '#ffce56']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    }
});


// 📚 Buku per Judul
new Chart(document.getElementById('chartJudul'), {
    type: 'bar',
    data: {
        labels: [
            <?php if(!empty($buku_per_judul)) foreach($buku_per_judul as $b){ ?>
                "<?= $b->nama_buku ?>",
            <?php } ?>
        ],
        datasets: [{
            label: 'Jumlah Buku',
            data: [
                <?php if(!empty($buku_per_judul)) foreach($buku_per_judul as $b){ ?>
                    <?= $b->stok ?>,
                <?php } ?>
            ],
            backgroundColor: '#15ff00'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    }
});


// 📈 Ranking
new Chart(document.getElementById('chartRanking'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($label_buku ?? []) ?>,
        datasets: [{
            label: 'Dipinjam',
            data: <?= json_encode($jumlah_pinjam ?? []) ?>,
            backgroundColor: '#ff00ff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    }
});


// 📚 Status
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Dipinjam', 'Tersedia'],
        datasets: [{
            data: [<?= $buku_dipinjam ?? 0 ?>, <?= $buku_tersedia ?? 0 ?>]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});


// 🔄 Bulan
new Chart(document.getElementById('chartBulan'), {
    type: 'bar',
    data: {
        labels: [
            <?php if(!empty($peminjaman_bulan)) foreach($peminjaman_bulan as $p){ ?>
                "<?= $p->bulan ?>",
            <?php } ?>
        ],
        datasets: [{
            label: 'Peminjaman',
            data: [
                <?php if(!empty($peminjaman_bulan)) foreach($peminjaman_bulan as $p){ ?>
                    <?= $p->jumlah ?>,
                <?php } ?>
            ],
            backgroundColor: '#36a2eb'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    }
});


// 📊 Kategori
new Chart(document.getElementById('chartKategori'), {
    type: 'pie',
    data: {
        labels: [
            <?php if(!empty($kategori_buku)) foreach($kategori_buku as $k){ ?>
                "<?= $k->kategori ?>",
            <?php } ?>
        ],
        datasets: [{
            data: [
                <?php if(!empty($kategori_buku)) foreach($kategori_buku as $k){ ?>
                    <?= $k->jumlah ?>,
                <?php } ?>
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});


</script>

</body>
</html>