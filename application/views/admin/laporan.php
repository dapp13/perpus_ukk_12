<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sirkulasi | SIPERPUS</title>

    <style>
        /* Menggunakan font serif untuk kesan laporan resmi */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 40px 20px;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
        }

        .wrapper {
            max-width: 950px;
            margin: 0 auto;
        }

        h2 {
            color: #5d4037;
            text-align: center;
            font-size: 2rem;
            border-bottom: 3px double #d7ccc8;
            padding-bottom: 15px;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .container {
            background: #ffffff;
            padding: 35px;
            border-radius: 4px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 10px solid #8d6e63; /* Aksen punggung buku */
        }

        /* 🔍 FORM FILTER */
        form {
            background: #fbfaf8;
            padding: 20px;
            border: 1px solid #d7ccc8;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
            margin-bottom: 25px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-size: 12px;
            font-weight: bold;
            color: #5d4037;
            text-transform: uppercase;
        }

        input {
            padding: 10px;
            border: 1px solid #d7ccc8;
            border-radius: 2px;
            font-family: 'Georgia', serif;
            outline: none;
        }

        /* 🔘 BUTTONS */
        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 2px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.2s;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .btn-filter {
            background: #2c3e50; /* Biru tinta tua */
            color: #f4f1ea;
            box-shadow: 3px 3px 0px #1a252f;
        }

        .btn-print {
            background: #5d4037; /* Cokelat tua */
            color: white;
            box-shadow: 3px 3px 0px #3e2723;
        }

        .btn:hover {
            transform: translate(-1px, -1px);
            opacity: 0.9;
        }

        /* 📊 TOTAL & TABLE */
        .stats-box {
            background: #efede7;
            padding: 15px;
            border-radius: 2px;
            margin-bottom: 20px;
            border-right: 5px solid #2c3e50;
        }

        .stats-box h3 {
            margin: 0;
            font-size: 1.1rem;
            color: #2c3e50;
        }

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
            padding: 12px 15px;
            border-bottom: 1px solid #ede7f6;
            font-size: 14px;
        }

        tr:nth-child(even) { background-color: #faf9f6; }

        tr:hover { background-color: #fff9c4; } /* Efek stabilo */

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            color: #8d6e63;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* 🔥 MODE CETAK */
        @media print {
            body { 
                background: white; 
                padding: 0;
            }
            form, .btn-back { 
                display: none !important; 
            }
            .container { 
                box-shadow: none; 
                border: none; 
                padding: 0;
            }
            h2 {
                font-size: 1.5rem;
                border-bottom: 2px solid #000;
            }
            th {
                border-bottom: 1px solid #000;
                background: #f0f0f0 !important;
                -webkit-print-color-adjust: exact;
            }
        }

        input, select {
    padding: 10px;
    border: 1px solid #d7ccc8;
    border-radius: 2px;
    font-family: 'Georgia', serif;
    outline: none;
    width: 150px; /* samain ukuran */
}
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📊 Laporan Sirkulasi Pustaka</h2>

    <div class="container" id="laporanPDF">

        <form method="get">

    <div class="filter-group">
        <label>Jenis Laporan</label>
        <select name="jenis" id="jenis" onchange="aturFilter()">
            <option value="">-- Pilih --</option>
            <option value="harian">Harian</option>
            <option value="bulanan">Bulanan</option>
            <option value="tahunan">Tahunan</option>
        </select>
    </div>

    <!-- 🔥 HARIAN -->
    <div class="filter-group" id="form_harian" style="display:none;">
        <label>Tanggal</label>
        <input type="date" name="tgl_awal">
    </div>

    <!-- 🔥 BULANAN -->
    <div class="filter-group" id="form_bulanan" style="display:none;">
        <label>Bulan</label>
        <input type="number" name="bulan" placeholder="1-12">
    </div>

    <div class="filter-group" id="form_bulanan2" style="display:none;">
        <label>Tahun</label>
        <input type="number" name="tahun" placeholder="2025">
    </div>

    <!-- 🔥 TAHUNAN -->
    <div class="filter-group" id="form_tahunan" style="display:none;">
        <label>Tahun</label>
        <input type="number" name="tahun" placeholder="2025">
    </div>

    <!-- 🔥 RANGE (opsional) -->
    <div class="filter-group">
        <label>Tanggal Awal</label>
        <input type="date" name="tgl_awal_range">
    </div>

    <div class="filter-group">
        <label>Tanggal Akhir</label>
        <input type="date" name="tgl_akhir">
    </div>

    <!-- 🔍 NAMA -->
    <div class="filter-group">
        <label>Cari Nama</label>
        <input type="text" name="nama" placeholder="Ketik nama...">
    </div>

    <button type="submit" class="btn btn-filter">Filter</button>

    <button type="button" onclick="window.print()" class="btn btn-print">
    🖨️ Cetak
</button>

<button type="button" onclick="downloadPDF()" class="btn btn-filter">
    📥 Download PDF
</button>

</form>

        <div class="stats-box">
            <h3>Total Koleksi Keluar: <?= $total_buku ?> Buku</h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($laporan as $l): ?>
                <tr>
                    <td style="font-weight: bold;"><?= $l->nama_anggota ?></td>
                    <td style="font-style: italic;"><?= $l->nama_buku ?></td>
                    <td><?= date('d/m/Y', strtotime($l->tanggal_pinjam)) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <br>
        <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn-back">« Kembali ke Dashboard</a>

    </div>
</div>

<script>
function aturFilter(){
    let jenis = document.getElementById('jenis').value;

    document.getElementById('form_harian').style.display = 'none';
    document.getElementById('form_bulanan').style.display = 'none';
    document.getElementById('form_bulanan2').style.display = 'none';
    document.getElementById('form_tahunan').style.display = 'none';

    if(jenis === 'harian'){
        document.getElementById('form_harian').style.display = 'block';
    }
    else if(jenis === 'bulanan'){
        document.getElementById('form_bulanan').style.display = 'block';
        document.getElementById('form_bulanan2').style.display = 'block';
    }
    else if(jenis === 'tahunan'){
        document.getElementById('form_tahunan').style.display = 'block';
    }
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF(){
    const element = document.getElementById('laporanPDF');

    const opt = {
        margin: 0.5,
        filename: 'laporan-sirkulasi-siperpus.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save();
}
</script>


</body>
</html>