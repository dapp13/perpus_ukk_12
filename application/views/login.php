<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan literatur klasik */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 380px;
            padding: 40px;
            border-radius: 4px; /* Border radius kecil untuk kesan kaku/formal */
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 10px solid #8d6e63; /* Aksen jilidan buku cokelat kayu */
            position: relative;
        }

        /* Dekorasi sudut (opsional untuk kesan dokumen tua) */
        .login-card::after {
            content: "";
            position: absolute;
            top: 10px; right: 10px;
            width: 20px; height: 20px;
            border-top: 2px solid #d7ccc8;
            border-right: 2px solid #d7ccc8;
        }

        .brand-icon {
            font-size: 50px;
            display: block;
            margin-bottom: 10px;
            text-align: center;
        }

        .login-card h3 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #5d4037; /* Cokelat tua */
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .login-card p {
            text-align: center;
            color: #8d6e63;
            font-size: 14px;
            font-style: italic;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 2px;
            border: 1px solid #d7ccc8;
            background-color: #fafafa;
            box-sizing: border-box;
            font-family: 'Georgia', serif;
            font-size: 14px;
            transition: all 0.3s;
            outline: none;
        }

        .form-group input:focus {
            border-color: #8d6e63;
            background-color: #ffffff;
            box-shadow: 0 0 5px rgba(141, 110, 99, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #2c3e50; /* Biru tinta tua */
            border: none;
            border-radius: 2px;
            color: #f4f1ea;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 3px 3px 0px #1a252f; /* Hard shadow modern */
            transition: 0.2s;
            margin-top: 10px;
        }

        button:hover {
            background-color: #34495e;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0px #1a252f;
        }

        button:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0px #1a252f;
        }

        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #d7ccc8, transparent);
            margin: 25px 0;
        }

        .footer-link {
            text-align: center;
            font-size: 13px;
            color: #5d4037;
        }

        .footer-link a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: bold;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="login-card">
    <span class="brand-icon">📜</span>
    <h3>SIPERPUS</h3>
    <p>Silahkan verifikasi identitas untuk masuk</p>

    <form method="post" action="<?= base_url('index.php/auth/proses_login') ?>">
        <div class="form-group">
            <input type="text" name="username" placeholder="Nama Pengguna" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Kata Sandi" required>
        </div>
        <button type="submit">Buka Akses Sistem</button>
    </form>

    <div class="divider"></div>

    <div class="footer-link">
        Belum terdaftar sebagai anggota? <br>
        <a href="<?= base_url('index.php/register') ?>">Daftar Keanggotaan</a>
    </div>
</div>

<script>
<?php if ($this->session->flashdata('login_success')) : ?>
Swal.fire({
    icon: 'success',
    title: 'Login Berhasil!',
    text: 'Selamat datang 👋',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true
});
<?php endif; ?>

<?php if ($this->session->flashdata('login_error')) : ?>
Swal.fire({
    icon: 'error',
    title: 'Login Gagal!',
    text: 'Username atau password salah',
    confirmButtonColor: '#d33'
});
<?php endif; ?>
</script>

</body>
</html>