<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman | SIPERPUS</title>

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

        .container {
            max-width: 950px;
            margin: auto;
        }

        h2 {
            color: #5d4037;
            text-align: center;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 3px double #d7ccc8;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .card {
            background: #ffffff;
            padding: 35px;
            border-radius: 4px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-left: 10px solid #8d6e63; /* Aksen jilidan buku */
        }

        /* 🔍 FORM CARI */
        form {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            justify-content: flex-end;
        }

        form input {
            padding: 10px 15px;
            border: 1px solid #d7ccc8;
            border-radius: 2px;
            font-family: 'Georgia', serif;
            width: 250px;
            outline: none;
        }

        form button {
            background: #2c3e50; /* Biru tinta */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 2px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            box-shadow: 3px 3px 0px #1a252f;
            transition: 0.2s;
        }

        form button:hover {
            background: #34495e;
            transform: translate(-1px, -1px);
        }

        /* 📊 TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #efede7;
            color: #5d4037;
            text-transform: uppercase;
            font-size: 12px;
            padding: 15px;
            border-top: 2px solid #5d4037;
            border-bottom: 2px solid #5d4037;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ede7f6;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #faf9f6;
        }

        tr:hover {
            background-color: #fff9c4; /* Efek stabilo */
        }

        /* 🔥 STATUS STYLE */
        .status-badge {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 2px;
        }

        .status-dipinjam {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .status-kembali {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* 🔙 TOMBOL KEMBALI */
        .btn-back {
            display: inline-block;
            margin-top: 30px;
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

<div class="container">
    <div class="card">

        <h2>📚 Arsip Riwayat Peminjaman</h2>

        <form method="get">
            <input type="text" name="cari" placeholder="Cari judul pustaka..." value="<?= $this->input->get('cari') ?>">
            <button type="submit">Cari Data</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status Sirkulasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($riwayat)): ?>
                    <?php foreach ($riwayat as $r): ?>
                    <tr>
                        <td style="font-weight: bold; font-style: italic;">
                            📖 <?= $r->nama_buku ?>
                        </td>

                        <td><?= date('d/m/Y', strtotime($r->tanggal_pinjam)) ?></td>

                        <td>
                            <?= $r->tanggal_kembali ? date('d/m/Y', strtotime($r->tanggal_kembali)) : '<span style="color:#aaa">—</span>' ?>
                        </td>

                        <td>
                            <?php if($r->status == 'dipinjam'): ?>
                                <span class="status-badge status-dipinjam">Sedang Dipinjam</span>
                            <?php else: ?>
                                <span class="status-badge status-kembali">Telah Kembali</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding: 30px; color: #8d6e63;">
                            <i>Belum ada catatan riwayat peminjaman yang ditemukan.</i>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="<?= site_url('siswa/index') ?>" class="btn-back">« Kembali ke Dashboard</a>

    </div>
</div>

<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("darkMode", "on");
    } else {
        localStorage.setItem("darkMode", "off");
    }
}

window.onload = function(){
    if(localStorage.getItem("darkMode") === "on"){
        document.body.classList.add("dark-mode");
    }
}
</script>

</body>
</html>