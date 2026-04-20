<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota | SIPERPUS</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-body: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        * {
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .box {
            background: var(--white);
            width: 100%;
            max-width: 450px;
            padding: 45px;
            border-radius: 24px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .header-regis {
            text-align: center;
            margin-bottom: 35px;
        }

        .header-regis h2 {
            font-size: 1.75rem;
            font-weight: 800;
            margin: 0;
            color: var(--text-main);
            letter-spacing: -0.025em;
        }

        .header-regis p {
            color: var(--text-muted);
            margin: 10px 0 0;
            font-size: 0.95rem;
        }

        label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: block;
            margin-bottom: 8px;
            margin-top: 20px;
        }

        .first-label {
            margin-top: 0;
        }

        input {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 12px;
            border-radius: 12px;
            border: 2px solid var(--border);
            background-color: #fcfcfc;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
        }

        input:focus {
            border-color: var(--primary);
            background-color: var(--white);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        input::placeholder {
            color: #cbd5e1;
        }

        .row {
            display: flex;
            gap: 12px;
        }

        /* 🔘 BUTTON MODERN */
        .btn {
            width: 100%;
            padding: 16px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 25px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .login-link a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 700;
        }

        .login-link a:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        /* Animasi masuk */
        .box {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="box">
    <div class="header-regis">
        <h2>Daftar Anggota</h2>
        <p>Bergabunglah dengan komunitas literasi kami</p>
    </div>

    <form method="post" action="<?= base_url('index.php/auth/proses_register') ?>">

        <label class="first-label">Identitas Siswa</label>
        <input type="text" name="nis" placeholder="NIS (Nomor Induk Siswa)" required>
        <input type="text" name="nama" placeholder="Nama Lengkap Anda" required>

        <div class="row">
            <input type="text" name="kelas" placeholder="Kelas" required>
            <input type="text" name="jurusan" placeholder="Jurusan" required>
        </div>

        <label>Kontak & Alamat</label>
        <input type="text" name="alamat" placeholder="Alamat Domisili Lengkap" required>
        <input type="text" name="no_telp" placeholder="Nomor WhatsApp (Aktif)" required>

        <label>Kredensial Akun</label>
        <input type="text" name="username" placeholder="Buat Username" required>
        <input type="password" name="password" placeholder="Buat Password" required>

        <button type="submit" class="btn">Daftar Sekarang</button>
    </form>

    <div class="login-link">
        Sudah memiliki akun? <br>
        <a href="<?= base_url('index.php/login') ?>">Kembali ke Halaman Login</a>
    </div>
</div>

</body>
</html>