<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunting Koleksi Buku | SIPERPUS</title>

    <style>
        /* Menggunakan font serif agar selaras dengan tema perpustakaan */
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
            max-width: 400px;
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

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 4px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-left: 8px solid #8d6e63; /* Aksen punggung buku */
            text-align: left;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
            color: #5d4037;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 6px 0 18px;
            border-radius: 2px;
            border: 1px solid #d7ccc8;
            background-color: #fafafa;
            outline: none;
            box-sizing: border-box;
            font-family: 'Georgia', serif;
            transition: 0.3s;
        }

        input:focus {
            border-color: #8d6e63;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(141, 110, 99, 0.2);
        }

        /* 🔵 Tombol Update (Biru Tinta) */
        .btn {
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
        }

        .btn:hover {
            background: #34495e;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0px #1a252f;
        }

        .btn:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0px #1a252f;
        }

        /* 🔴 Tombol Kembali (Minimalis Cokelat) */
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
    </style>
</head>

<body>

<div class="wrapper">
    <h2>✏️ Perbarui Buku</h2>

    <div class="card">

        <form method="post" action="<?= base_url('index.php/admin/buku/update/'.$buku->id_buku) ?>">

            <input type="hidden" name="id_buku" value="<?= $buku->id_buku ?>">

            <label>Judul Buku</label>
            <input type="text" name="nama_buku" value="<?= $buku->nama_buku ?>" required>

            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="<?= $buku->tahun_terbit ?>" min="1900" max="<?= date('Y') ?>" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit" value="<?= $buku->penerbit ?>" required>

            <label>Stok Tersedia</label>
            <input type="number" name="stok" value="<?= $buku->stok ?>" min="0" required>

            <button type="submit" class="btn">Simpan Perubahan</button>

        </form>

        <a href="<?= base_url('index.php/admin/buku') ?>" class="btn-back">« Batal & Kembali</a>

    </div>
</div>

</body>
</html>