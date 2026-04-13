<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Transaksi | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan jurnal administrasi klasik */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 40px 20px;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
        }

        .wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }

        h2 {
            color: #5d4037;
            text-align: center;
            font-size: 2rem;
            border-bottom: 3px double #d7ccc8;
            padding-bottom: 15px;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 4px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 10px solid #8d6e63; /* Aksen punggung buku */
        }

        /* 🔘 Tombol Navigasi */
        .action-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 2px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: 0.3s;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
        }

        .btn-secondary {
            background: transparent;
            color: #8d6e63;
            border: 1px solid #8d6e63;
        }

        .btn-secondary:hover {
            background: #8d6e63;
            color: white;
        }

        .btn-primary {
            background: #2c3e50; /* Biru tinta tua */
            color: #f4f1ea;
            box-shadow: 3px 3px 0px #1a252f;
        }

        .btn-primary:hover {
            background: #34495e;
            transform: translate(-1px, -1px);
        }

        /* 📊 Tabel Transaksi */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: white;
        }

        th {
            background-color: #efede7;
            color: #5d4037;
            text-transform: uppercase;
            font-size: 12px;
            padding: 15px;
            border-top: 2px solid #5d4037;
            border-bottom: 2px solid #5d4037;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ede7f6;
            font-size: 13px;
            color: #4e342e;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #faf9f6;
        }

        tr:hover {
            background-color: #fff9c4; /* Efek stabilo */
        }

        /* Status Badges */
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-dipinjam { background: #fff3e0; color: #e65100; border: 1px solid #ffcc80; }
        .status-kembali { background: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }

        /* Aksi Link */
        .aksi a {
            text-decoration: none;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            margin: 0 3px;
        }

        .detail { color: #2c3e50; }
        .kembali { color: #2e7d32; }
        .hapus { color: #c62828; }

        .detail:hover, .kembali:hover, .hapus:hover {
            text-decoration: underline;
        }

        /* Typography */
        .id-text { font-family: 'Courier New', monospace; font-weight: bold; color: #8d6e63; }
        .denda-text { color: #c62828; font-weight: bold; }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📊 Jurnal Sirkulasi Pustaka</h2>

    <div class="container">

        <div class="action-bar">
            <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn btn-secondary">« Kembali ke Dashboard</a>
            <a href="<?= base_url('index.php/admin/transaksi/tambah') ?>" class="btn btn-primary">+ Catat Transaksi Baru</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No. Ref</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda (Rp)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($transaksi as $t): 
                    $denda = 0;
                    if($t->status == 'dikembalikan' && $t->tanggal_kembali){
                        $tgl_pinjam = strtotime($t->tanggal_pinjam);
                        $tgl_kembali = strtotime($t->tanggal_kembali);
                        $selisih_hari = ceil(($tgl_kembali - $tgl_pinjam) / (60*60*24)) - 7;
                        if($selisih_hari > 0){
                            $denda = $selisih_hari * 1000;
                        }
                    }
                ?>
                <tr>
                    <td><span class="id-text"><?= $t->id_transaksi ?></span></td>
                    <td style="text-align: left; font-weight: bold;"><?= $t->nama_anggota ?></td>
                    <td style="text-align: left; font-style: italic;"><?= $t->nama_buku ?></td>
                    <td><?= date('d/m/Y', strtotime($t->tanggal_pinjam)) ?></td>
                    <td><?= $t->tanggal_kembali ? date('d/m/Y', strtotime($t->tanggal_kembali)) : '<span style="color:#aaa">—</span>' ?></td>
                    <td>
                        <span class="badge <?= $t->status == 'dipinjam' ? 'status-dipinjam' : 'status-kembali' ?>">
                            <?= $t->status ?>
                        </span>
                    </td>
                    <td><span class="denda-text"><?= number_format($denda, 0, ',', '.') ?></span></td>
                    <td class="aksi">
                        <a href="<?= base_url('index.php/admin/transaksi/detail/'.$t->id_transaksi) ?>" class="detail">Detail</a>
                        
                        <?php if($t->status == 'dipinjam'): ?>
                            | <a href="<?= base_url('index.php/admin/transaksi/kembali/'.$t->id_transaksi) ?>" class="kembali">Kembalikan</a>
                        <?php endif; ?>
                        
                        | <a href="<?= base_url('index.php/admin/transaksi/hapus/'.$t->id_transaksi) ?>"
                           onclick="return confirm('Hapus catatan transaksi ini?')" class="hapus">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>