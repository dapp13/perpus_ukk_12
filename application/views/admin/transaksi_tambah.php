<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi | SIPERPUS</title>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        /* Menggunakan font serif untuk kesan formulir administrasi klasik */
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

        .wrapper {
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        h2 {
            color: #5d4037;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 25px;
            border-bottom: 2px double #d7ccc8;
            padding-bottom: 10px;
        }

        .container {
            background: #ffffff;
            padding: 35px;
            border-radius: 4px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-left: 10px solid #8d6e63; /* Aksen jilidan buku cokelat kayu */
            text-align: left;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            color: #5d4037;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 2px;
            border: 1px solid #d7ccc8;
            background-color: #fdfdfd;
            font-family: 'Georgia', serif;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input[readonly] {
            background-color: #f9f9f9;
            color: #888;
            cursor: not-allowed;
        }

        /* Styling khusus agar Select2 selaras dengan tema */
        .select2-container--default .select2-selection--single {
            border-radius: 2px;
            height: 45px;
            border: 1px solid #d7ccc8;
            background-color: #fdfdfd;
            padding-top: 8px;
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            font-family: 'Georgia', serif;
            color: #3e2723;
        }

        /* 🔘 Tombol Simpan (Biru Tinta) */
        .btn {
            width: 100%;
            padding: 14px;
            background: #2c3e50; /* Biru tinta */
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
            margin-top: 5px;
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

        /* 🔴 Tombol Kembali */
        .btn-back {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #8d6e63;
            font-size: 12px;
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
            font-style: italic;
            margin-top: -15px;
            margin-bottom: 20px;
            display: block;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📊 Registrasi Sirkulasi</h2>

    <div class="container">

        <form action="<?= base_url('index.php/admin/transaksi/simpan') ?>" method="post">

            <label>Identitas Anggota</label>
            <select name="id_anggota" class="select2" required>
                <option value="">-- Pilih / Ketik Nama Anggota --</option>
                <?php foreach($anggota as $a): ?>
                    <option value="<?= $a->id_anggota ?>"><?= $a->nama_anggota ?></option>
                <?php endforeach; ?>
            </select>
            <div style="margin-bottom: 20px;"></div>

            <label>Koleksi Pustaka</label>
            <select name="id_buku" class="select2" required>
                <option value="">-- Pilih / Ketik Judul Buku --</option>
                <?php foreach($buku as $b): ?>
                    <option value="<?= $b->id_buku ?>"><?= $b->nama_buku ?></option>
                <?php endforeach; ?>
            </select>
            <div style="margin-bottom: 20px;"></div>

            <label>Tanggal Peminjaman</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>

            <label>Batas Pengembalian</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" readonly>
            <span class="helper-text">*Durasi pinjam standar otomatis 7 hari.</span>

            <button type="submit" class="btn">Simpan Transaksi</button>

        </form>

        <a href="<?= base_url('index.php/admin/transaksi') ?>" class="btn-back">« Batal & Kembali</a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // 🔥 AKTIFKAN SELECT2 DENGAN TEMA KLASIK
    $('.select2').select2({
        placeholder: "Cari data...",
        allowClear: true,
        tags: true 
    });
});

// 🔥 AUTO TANGGAL KEMBALI +7 HARI
const tanggalPinjam = document.getElementById('tanggal_pinjam');
const tanggalKembali = document.getElementById('tanggal_kembali');

function updateTanggalKembali() {
    const pinjam = new Date(tanggalPinjam.value);
    if (isNaN(pinjam)) return;

    pinjam.setDate(pinjam.getDate() + 7);

    const yyyy = pinjam.getFullYear();
    const mm = String(pinjam.getMonth() + 1).padStart(2, '0');
    const dd = String(pinjam.getDate()).padStart(2, '0');

    tanggalKembali.value = `${yyyy}-${mm}-${dd}`;
}

updateTanggalKembali();
tanggalPinjam.addEventListener('change', updateTanggalKembali);
</script>

</body>
</html>