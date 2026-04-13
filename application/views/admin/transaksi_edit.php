<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Sirkulasi | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan klasik */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
            
            /* Posisi tengah */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wrapper {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        h2 {
            color: #5d4037;
            text-align: center;
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            border-bottom: 2px double #d7ccc8;
            padding-bottom: 10px;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 4px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-left: 8px solid #8d6e63; /* Aksen punggung buku */
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
            color: #5d4037;
        }

        /* Styling untuk Input, Select, dan Date */
        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 2px;
            border: 1px solid #d7ccc8;
            background-color: #fafafa;
            outline: none;
            box-sizing: border-box;
            font-family: 'Georgia', serif;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #8d6e63;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(141, 110, 99, 0.2);
        }

        /* 🔵 Tombol Update (Biru Tinta) */
        .btn-update {
            display: block;
            width: 100%;
            padding: 14px;
            background: #2c3e50; /* Biru tinta tua */
            color: #f4f1ea;
            border: none;
            border-radius: 2px;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 3px 3px 0px #1a252f;
            transition: 0.2s;
            margin-top: 10px;
        }

        .btn-update:hover {
            background: #34495e;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0px #1a252f;
        }

        .btn-update:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0px #1a252f;
        }

        /* 🔴 Tombol Kembali */
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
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

        .helper-text {
            font-size: 11px;
            color: #8d6e63;
            margin-top: -15px;
            margin-bottom: 15px;
            font-style: italic;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>✏️ Koreksi Transaksi</h2>

    <div class="container">
        <form method="post" action="<?= base_url('index.php/admin/transaksi/update/'.$transaksi->id_transaksi) ?>">

            <label>Nama Peminjam</label>
            <select name="id_anggota">
                <?php foreach($anggota as $a): ?>
                <option value="<?= $a->id_anggota ?>" <?= $a->id_anggota == $transaksi->id_anggota ? 'selected' : '' ?>>
                    <?= $a->nama_anggota ?>
                </option>
                <?php endforeach; ?>
            </select>

            <label>Judul Buku</label>
            <select name="id_buku">
                <?php foreach($buku as $b): ?>
                <option value="<?= $b->id_buku ?>" <?= $b->id_buku == $transaksi->id_buku ? 'selected' : '' ?>>
                    <?= $b->nama_buku ?>
                </option>
                <?php endforeach; ?>
            </select>

            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="<?= $transaksi->tanggal_pinjam ?>">

            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="<?= $transaksi->tanggal_kembali ?>">
            <p class="helper-text">*Kosongkan jika buku belum dikembalikan</p>

            <button type="submit" class="btn-update">Perbarui Catatan</button>

        </form>

        <a href="<?= base_url('index.php/admin/transaksi') ?>" class="btn-back">« Batal & Kembali</a>
    </div>
</div>

</body>
</html>