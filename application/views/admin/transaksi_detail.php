<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Arsip Sirkulasi | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan dokumen resmi klasik */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 40px 20px;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
        }

        .wrapper {
            max-width: 700px;
            margin: 0 auto;
        }

        h2 {
            color: #5d4037;
            text-align: center;
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 2px double #d7ccc8;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-left: 10px solid #8d6e63; /* Aksen punggung buku */
            position: relative;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #8d6e63;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: #3e2723;
            text-decoration: underline;
        }

        h3 {
            font-size: 1.1rem;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin-top: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table td {
            padding: 10px 5px;
            font-size: 14px;
            border-bottom: 1px dashed #f0f0f0;
        }

        table td:first-child {
            width: 220px;
            font-weight: bold;
            color: #5d4037;
        }

        /* 🔘 CRUD Buttons */
        .action-group {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #f4f1ea;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 2px;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
            transition: 0.2s;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #2c3e50; /* Biru tinta */
            color: #f4f1ea;
            box-shadow: 3px 3px 0px #1a252f;
        }

        .btn-return {
            background: #2e7d32; /* Hijau tua */
            color: white;
            box-shadow: 3px 3px 0px #1b5e20;
        }

        .btn-delete {
            background: #c62828; /* Merah tua */
            color: white;
            box-shadow: 3px 3px 0px #8e0000;
        }

        .btn:hover {
            transform: translate(-1px, -1px);
            opacity: 0.9;
        }

        /* Badge Status */
        .status-text {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            text-transform: uppercase;
            padding: 2px 8px;
            background: #eee;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📄 Lembar Detail Transaksi</h2>

    <a href="<?= base_url('index.php/admin/transaksi') ?>" class="btn-back">« Kembali ke Daftar</a>

    <div class="container">
        
        <h3>👤 Informasi Peminjam</h3>
        <table>
            <tr><td>Nomor Induk (NIS)</td><td>: <?= $transaksi->nis ?></td></tr>
            <tr><td>Nama Anggota</td><td>: <?= $transaksi->nama_anggota ?></td></tr>
            <tr><td>Kelas</td><td>: <?= $transaksi->kelas ?></td></tr>
            <tr><td>Program Keahlian</td><td>: <?= $transaksi->jurusan ?></td></tr>
        </table>

        <h3>📚 Informasi Koleksi</h3>
        <table>
            <tr><td>Kode Inventaris</td><td>: <?= $transaksi->kode_buku ?></td></tr>
            <tr><td>Judul Pustaka</td><td>: <span style="font-style: italic;"><?= $transaksi->judul_buku ?></span></td></tr>
            <tr><td>Penerbit</td><td>: <?= $transaksi->penerbit ?></td></tr>
        </table>

        <h3>📑 Detail Sirkulasi</h3>
        <table>
            <?php 
                $tgl_pinjam = strtotime($transaksi->tanggal_pinjam);
                $tgl_kembali_seharusnya = date('d-m-Y', strtotime('+7 days', $tgl_pinjam));

                $denda = 0;
                if($transaksi->status == 'dikembalikan' && $transaksi->tanggal_kembali){
                    $tgl_kembali_aktual = strtotime($transaksi->tanggal_kembali);
                    $selisih_hari = ceil(($tgl_kembali_aktual - $tgl_pinjam)/(60*60*24)) - 7;
                    if($selisih_hari > 0){
                        $denda = $selisih_hari * 1000;
                    }
                }
            ?>
            <tr><td>Tanggal Pinjam</td><td>: <?= date('d-m-Y', $tgl_pinjam) ?></td></tr>
            <tr><td>Batas Waktu Pengembalian</td><td>: <?= $tgl_kembali_seharusnya ?></td></tr>
            <tr><td>Tanggal Realisasi Kembali</td><td>: <?= $transaksi->tanggal_kembali ? date('d-m-Y', strtotime($transaksi->tanggal_kembali)) : '<span style="color:#aaa">Belum dikembalikan</span>' ?></td></tr>
            <tr><td>Status Saat Ini</td><td>: <span class="status-text"><?= $transaksi->status ?></span></td></tr>
            <tr><td>Tanggungan Denda</td><td>: <span style="color: #c62828; font-weight: bold;">Rp <?= number_format($denda,0,',','.') ?></span></td></tr>
        </table>

        <div class="action-group">
            <a href="<?= base_url('index.php/admin/transaksi/edit/'.$transaksi->id_transaksi) ?>" class="btn btn-edit">✏️ Edit</a>
            
            <?php if($transaksi->status == 'dipinjam'): ?>
                <a href="<?= base_url('index.php/admin/transaksi/kembali/'.$transaksi->id_transaksi) ?>" 
                   class="btn btn-return"
                   onclick="return confirm('Konfirmasi proses pengembalian buku ini?')">📦 Kembalikan</a>
            <?php endif; ?>

            <a href="<?= base_url('index.php/admin/transaksi/hapus/'.$transaksi->id_transaksi) ?>" 
               class="btn btn-delete"
               onclick="return confirm('Yakin ingin menghapus catatan transaksi ini dari arsip?')">🗑️ Hapus</a>
        </div>

    </div>
</div>

</body>
</html>