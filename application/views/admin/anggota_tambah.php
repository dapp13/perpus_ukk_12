<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota | SIPERPUS</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-body: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 40px 20px;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .wrapper {
            width: 100%;
            max-width: 600px;
        }

        /* HEADER */
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin: 0;
            color: var(--text-main);
            letter-spacing: -0.025em;
        }

        .form-header p {
            color: var(--text-muted);
            margin: 8px 0 0;
            font-size: 0.95rem;
        }

        /* CARD */
        .card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        /* FORM ELEMENTS */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--text-main);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            font-family: inherit;
            font-size: 1rem;
            color: var(--text-main);
            background-color: #fcfcfc;
            border: 2px solid var(--border);
            border-radius: 12px;
            transition: all 0.3s ease;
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

        /* BUTTONS */
        .btn-submit {
            margin-top: 10px;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .btn-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: var(--primary);
        }

        /* GRID FOR COMPACT INPUTS */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 480px) {
            .form-row { grid-template-columns: 1fr; }
            .card { padding: 25px; }
        }
    </style>
</head>

<body>

<div class="wrapper">
    <div class="form-header">
        <h2>Pendaftaran Anggota</h2>
        <p>Lengkapi formulir di bawah untuk menambahkan anggota baru.</p>
    </div>

    <div class="card">
        <form id="formAnggota">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_anggota" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" placeholder="Contoh: XII" required>
                </div>
                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan" placeholder="Contoh: RPL" required>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Rumah</label>
                <input type="text" name="alamat" placeholder="Jl. Merdeka No. 123..." required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="tel" name="telp" placeholder="0812xxxx" required>
            </div>

            <button type="submit" class="btn-submit">Simpan Data Anggota</button>
        </form>

        <a href="<?= base_url('index.php/admin/anggota') ?>" class="btn-back">
            <span>←</span> Kembali ke Daftar Anggota
        </a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$("#formAnggota").submit(function(e){
    e.preventDefault();

    // Menampilkan loading sederhana
    const btn = $(".btn-submit");
    btn.html("Menyimpan...").prop("disabled", true);

    $.ajax({
        url: "<?= base_url('index.php/admin/anggota/simpan') ?>",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function(response){
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data anggota telah ditambahkan ke sistem.',
                confirmButtonColor: '#2563eb'
            });
            $("#formAnggota")[0].reset();
            btn.html("Simpan Data Anggota").prop("disabled", false);
        },
        error: function(){
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat menyimpan data.',
                confirmButtonColor: '#ef4444'
            });
            btn.html("Simpan Data Anggota").prop("disabled", false);
        }
    });
});
</script>

</body>
</html>