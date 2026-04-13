<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Koleksi Buku | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan katalog klasik */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 40px 20px;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
        }

        .wrapper {
            max-width: 1000px;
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

        /* 📊 Tabel Katalog Buku */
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
            font-size: 13px;
            padding: 15px;
            border-top: 2px solid #5d4037;
            border-bottom: 2px solid #5d4037;
            text-align: center;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ede7f6;
            font-size: 14px;
            color: #4e342e;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #faf9f6;
        }

        tr:hover {
            background-color: #fff9c4; /* Efek stabilo */
        }

        /* Badge untuk ID dan Stok */
        .id-label {
            font-family: 'Courier New', Courier, monospace;
            background: #e0e0e0;
            padding: 2px 6px;
            font-weight: bold;
        }

        .stok-label {
            font-weight: bold;
            color: #2c3e50;
        }

        /* Aksi */
        .aksi {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .btn-edit {
            color: #1976d2;
            border: 1px solid #1976d2;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: bold;
            text-decoration: none;
            text-transform: uppercase;
            border-radius: 3px;
        }

        .btn-edit:hover {
            background: #1976d2;
            color: white;
        }

        .btn-hapus {
            color: #d32f2f;
            border: 1px solid #d32f2f;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: bold;
            text-decoration: none;
            text-transform: uppercase;
            border-radius: 3px;
        }

        .btn-hapus:hover {
            background: #d32f2f;
            color: white;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📚 Katalog Koleksi Buku</h2>

    <div class="container">

        <div class="action-bar">
            <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn btn-secondary">« Kembali </a>
            <a href="<?= base_url('index.php/admin/buku/tambah') ?>" class="btn btn-primary">+ Tambah Buku</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($buku as $b): ?>
                <tr>
                    <td><span class="id-label"><?= $b->id_buku ?></span></td>
                    <td style="font-weight: bold; text-align: left;"><?= $b->nama_buku ?></td>
                    <td><?= $b->penerbit ?></td>
                    <td><?= $b->tahun_terbit ?></td>
                    <td><span class="stok-label"><?= $b->stok ?> </span></td>
                    <td>
                        <div class="aksi">
                            <a href="<?= base_url('index.php/admin/buku/edit/'.$b->id_buku) ?>" class="btn-edit"> Edit </a>
                            <a href="<?= base_url('index.php/admin/buku/hapus/'.$b->id_buku) ?>" 
                               class="btn-hapus"
                               onclick="return confirm('Hapus buku ini dari katalog?')">
                               Hapus
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>