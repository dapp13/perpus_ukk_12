<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pinjam Buku | SIPERPUS</title>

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
            max-width: 400px;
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
            border-left: 10px solid #8d6e63; /* Aksen jilidan buku */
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

        input:focus, select:focus {
            border-color: #8d6e63;
            box-shadow: 0 0 5px rgba(141, 110, 99, 0.2);
        }

        /* 🔘 Tombol Pinjam (Biru Tinta) */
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
            margin-bottom: 15px;
            display: block;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📖 Permohonan Pinjam</h2>

    <div class="container">

        <form action="<?= base_url('index.php/siswa/proses_pinjam') ?>" method="post">

            <label>Pilih Judul Pustaka:</label>
            <select name="id_buku" required>
                <option value="">-- Cari Judul Buku --</option>
                <?php foreach ($buku as $b): ?>
                    <?php if ($b->stok > 0): ?>
                        <option value="<?= $b->id_buku ?>">
                            <?= $b->nama_buku ?> (Stok: <?= $b->stok ?>)
                        </option>
                    <?php else: ?>
                        <option disabled>
                            <?= $b->nama_buku ?> (Koleksi Kosong)
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>

            <label>Tanggal Peminjaman:</label>
            <input type="date" name="tanggal_pinjam" id="tgl_pinjam"
                   value="<?= date('Y-m-d') ?>" readonly>

            <label>Batas Pengembalian:</label>
            <input type="date" id="tgl_kembali" readonly>
            <span class="helper-text">*Durasi peminjaman standar adalah 7 hari.</span>

            <button type="submit" class="btn">Konfirmasi Pinjam</button>

        </form>

        <a href="<?= site_url('siswa') ?>" class="btn-back">« Batal & Kembali</a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// AUTO HITUNG +7 HARI
const tglPinjam = document.getElementById('tgl_pinjam');
const tglKembali = document.getElementById('tgl_kembali');

let pinjam = new Date(tglPinjam.value);
pinjam.setDate(pinjam.getDate() + 7);

let yyyy = pinjam.getFullYear();
let mm = String(pinjam.getMonth() + 1).padStart(2, '0');
let dd = String(pinjam.getDate()).padStart(2, '0');

tglKembali.value = `${yyyy}-${mm}-${dd}`;

// ALERT BERHASIL (Gaya yang lebih bersih untuk tema klasik)
if (localStorage.getItem('successPinjam')) {
    Swal.fire({
        icon: 'success',
        title: 'Arsip Diperbarui',
        text: 'Buku berhasil tercatat dalam peminjaman Anda.',
        confirmButtonColor: '#2c3e50',
        timer: 2500
    });
    localStorage.removeItem('successPinjam');
}
</script>

</body>
</html>