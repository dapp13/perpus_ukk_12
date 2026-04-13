<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan literatur/akademis */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0; /* Memberi ruang agar box tidak mepet saat layar kecil */
        }

        .box {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 10px solid #8d6e63; /* Aksen jilidan buku cokelat */
            position: relative;
        }

        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            color: #5d4037;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1.5rem;
            border-bottom: 2px double #d7ccc8;
            padding-bottom: 10px;
        }

        label {
            font-size: 12px;
            font-weight: bold;
            color: #8d6e63;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
            padding-left: 2px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border-radius: 2px;
            border: 1px solid #d7ccc8;
            background-color: #fdfdfd;
            font-family: 'Georgia', serif;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #8d6e63;
            background-color: #ffffff;
            box-shadow: 0 0 5px rgba(141, 110, 99, 0.2);
        }

        /* 🔘 BUTTON (Biru Tinta) */
        .btn {
            width: 100%;
            padding: 14px;
            background-color: #2c3e50; /* Biru tinta tua */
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

        .btn:hover {
            background-color: #34495e;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0px #1a252f;
        }

        .btn:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0px #1a252f;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px dashed #d7ccc8;
            font-size: 13px;
        }

        .login-link a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Styling Scrollbar untuk form panjang */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f4f1ea;
        }
        ::-webkit-scrollbar-thumb {
            background: #d7ccc8;
            border-radius: 4px;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>📝 Daftar Anggota</h2>

    <form method="post" action="<?= base_url('index.php/auth/proses_register') ?>">

        <label>Identitas Siswa</label>
        <input type="text" name="nis" placeholder="Nomor Induk Siswa (NIS)" required>

        <input type="text" name="nama" placeholder="Nama Lengkap" required>

        <div style="display: flex; gap: 10px;">
            <input type="text" name="kelas" placeholder="Kelas" required>
            <input type="text" name="jurusan" placeholder="Jurusan" required>
        </div>

        <label>Kontak & Alamat</label>
        <input type="text" name="alamat" placeholder="Alamat Domisili" required>

        <input type="text" name="no_telp" placeholder="Nomor Telepon/WA" required>

        <label>Kredensial Akun</label>
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" class="btn">Daftar Keanggotaan</button>
    </form>

    <div class="login-link">
        Sudah memiliki akun? <br>
        <a href="<?= base_url('index.php/login') ?>">← Kembali ke Halaman Login</a>
    </div>
</div>

</body>
</html>