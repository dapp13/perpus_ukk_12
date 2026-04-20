<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIPERPUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --white: #ffffff;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            background-image: radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                              radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                              radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            /* Efek gradient background halus agar senada dengan hero landing page */
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-main);
        }

        .login-card {
            background: var(--white);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            text-align: center;
        }

        .brand-logo {
            font-size: 40px;
            margin-bottom: 15px;
            display: inline-block;
        }

        .login-card h3 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -1px;
        }

        .login-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-top: 8px;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background-color: #fcfcfc;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--primary);
            background-color: var(--white);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        button.btn-login {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        button.btn-login:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.35);
        }

        .btn-back {
            display: inline-block;
            margin-top: 25px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-back:hover {
            color: var(--primary);
        }

        .divider {
            height: 1px;
            background: #e2e8f0;
            margin: 30px 0;
        }

        .footer-link {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .footer-link a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 700;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="login-card">
    <div class="brand-logo">📚</div>
    <h3>SIPERPUS</h3>
    <p>Masuk untuk mengelola literasi Anda</p>

    <form method="post" action="<?= base_url('index.php/auth/proses_login') ?>">
        <div class="form-group">
            <label>Nama Pengguna</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="form-group">
            <label>Kata Sandi</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-login">Buka Akses Sistem</button>
    </form>

    <a href="<?= base_url(); ?>" class="btn-back">
        ← Kembali ke Beranda
    </a>

    <div class="divider"></div>

    <div class="footer-link">
        Belum punya akun? 
        <a href="<?= base_url('index.php/register') ?>">Daftar Sekarang</a>
    </div>
</div>

<script>
    <?php if ($this->session->flashdata('login_success')) : ?>
    Swal.fire({
        icon: 'success',
        title: 'Selamat Datang!',
        text: 'Berhasil masuk ke sistem.',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        padding: '2rem',
        customClass: {
            popup: 'border-radius-20'
        }
    });
    <?php endif; ?>

    <?php if ($this->session->flashdata('login_error')) : ?>
    Swal.fire({
        icon: 'error',
        title: 'Akses Ditolak',
        text: 'Username atau password tidak sesuai.',
        confirmButtonColor: '#4f46e5',
        padding: '2rem'
    });
    <?php endif; ?>
</script>

</body>
</html>