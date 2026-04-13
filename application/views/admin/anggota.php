<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>

    <style>
        /* Menggunakan font serif untuk kesan buku/literatur klasik */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 40px 20px;
            background-color: #f4f1ea; /* Warna krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png'); /* Tekstur kertas halus */
            color: #3e2723;
        }

        .wrapper {
            max-width: 950px;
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
            border-left: 10px solid #8d6e63; /* Aksen seperti punggung buku */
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
        }

        .btn-back {
            background: transparent;
            color: #8d6e63;
            border: 1px solid #8d6e63;
        }

        .btn-back:hover {
            background: #8d6e63;
            color: white;
        }

        .btn-add {
            background: #2c3e50; /* Biru tinta tua */
            color: #f4f1ea;
            box-shadow: 3px 3px 0px #1a252f;
        }

        .btn-add:hover {
            background: #34495e;
            transform: translate(-1px, -1px);
        }

        /* 📊 Tabel Katalog */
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
            font-size: 14px;
            padding: 15px;
            border-top: 2px solid #5d4037;
            border-bottom: 2px solid #5d4037;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ede7f6;
            font-size: 15px;
            color: #4e342e;
        }

        tr:nth-child(even) {
            background-color: #faf9f6;
        }

        tr:hover {
            background-color: #fff9c4; /* Highlight kuning soft seperti stabilo */
        }

        /* Aksi */
        .aksi a {
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 3px;
        }

        .edit {
            color: #1976d2;
            border: 1px solid #1976d2;
        }

        .edit:hover {
            background: #1976d2;
            color: white;
        }

        .hapus {
            color: #d32f2f;
            border: 1px solid #d32f2f;
            margin-left: 5px;
        }

        .hapus:hover {
            background: #d32f2f;
            color: white;
        }

        /* Badge ID */
        .id-label {
            font-family: 'Courier New', Courier, monospace;
            background: #e0e0e0;
            padding: 2px 6px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📖 Anggota Perpustakaan</h2>

    <div class="container">

        <div class="action-bar">
            <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn btn-back">« Kembali</a>
            <a href="<?= base_url('index.php/admin/anggota/tambah') ?>" class="btn btn-add">+ Anggota Baru</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No. Induk</th>
                    <th>Nama Anggota</th>
                    <th>No. Telepon</th>
                    <th>Kontak</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($anggota as $a): ?>
                <tr>
                    <td><span class="id-label"><?= $a->id_anggota ?></span></td>
                    <td style="font-weight: bold;"><?= $a->nama_anggota ?></td>
                    <td><?= $a->alamat ?></td>
                    <td><?= $a->telp ?></td>
                    <td class="aksi" style="text-align: center;">
                        <a href="<?= base_url('index.php/admin/anggota/edit/'.$a->id_anggota) ?>" class="edit">Edit</a>
                        <a href="<?= base_url('index.php/admin/anggota/hapus/'.$a->id_anggota) ?>"
                           onclick="return confirm('Hapus data anggota dari arsip?')" class="hapus">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>