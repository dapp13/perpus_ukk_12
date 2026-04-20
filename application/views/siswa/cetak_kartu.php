<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Anggota | SIPERPUS</title>
    <style>
        /* Gaya dasar untuk printer */
        @media print {
            body { background: none !important; }
            .btn-cetak { display: none; }
        }

        body {
            font-family: 'Georgia', serif;
            background-color: #f4f1ea;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* 📔 DESAIN KARTU */
        .kartu {
            width: 400px;
            background: white;
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            border-left: 12px solid #2c3e50; /* Aksen Biru Tinta */
            border-right: 2px solid #d7ccc8;
            border-top: 2px solid #d7ccc8;
            border-bottom: 5px solid #8d6e63; /* Aksen Kayu */
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
            color: #3e2723;
        }

        /* 🏛️ HEADER KARTU */
        .header-kartu {
            text-align: center;
            border-bottom: 2px double #8d6e63;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header-kartu h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #2c3e50;
        }

        .header-kartu p {
            margin: 5px 0 0;
            font-size: 11px;
            font-style: italic;
            color: #8d6e63;
        }

        /* 📸 FOTO & DATA */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        .foto-container {
            width: 90px;
            vertical-align: top;
        }

        .foto {
            width: 85px;
            height: 110px;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            border-radius: 4px;
            background: #eee;
        }

        .label {
            font-size: 12px;
            color: #8d6e63;
            font-weight: bold;
            padding-left: 15px;
            width: 60px;
            vertical-align: top;
        }

        .isi {
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
            vertical-align: top;
            padding-bottom: 8px;
        }

        /* 🏷️ FOOTER KARTU */
        .footer-kartu {
            margin-top: 15px;
            text-align: right;
            font-size: 10px;
            color: #9e9e9e;
            border-top: 1px dashed #d7ccc8;
            padding-top: 10px;
        }

        .watermark {
            position: absolute;
            bottom: 10px;
            left: 20px;
            font-size: 24px;
            opacity: 0.05;
            transform: rotate(-15deg);
            pointer-events: none;
        }

      .btn-kembali {
    position: fixed;   /* penting */
    top: 20px;
    left: 20px;
    z-index: 9999;     /* biar di atas kartu */
    background-color: #2c3e50;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
}

.btn-kembali:hover {
    background-color: #1a252f;
}
@media print {
    body { background: none !important; }
    .btn-cetak, .btn-kembali { display: none; }
}
    </style>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>

<body onload="window.print()">

<button class="btn-kembali"
onclick="window.location.href='<?= base_url('index.php/siswa') ?>'">
    ⬅ Kembali
</button>

<div class="kartu">
    <div class="watermark">SIPERPUS</div>
    
    <div class="header-kartu">
        <h2>Kartu Anggota Perpustakaan</h2>
        <p>Literasi adalah jendela dunia</p>
    </div>

    <table style="width:100%;">
<tr>
    <!-- KOLOM KIRI: DATA -->
    <td style="vertical-align:top; width:65%;">
        
       <table style="width:100%;">
<tr>
    <!-- KOLOM KIRI: DATA -->
    <td style="vertical-align:top; width:65%;">
        
        <table>
            <tr>
                <td class="label">Nama</td>
                <td class="isi">: <?= $anggota->nama_anggota ?></td>
            </tr>
            <tr>
                <td class="label">NIS</td>
                <td class="isi">: <?= $anggota->nis ?></td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td class="isi">: <?= $anggota->kelas ?></td>
            </tr>
            <tr>
                <td class="label">Jurusan</td>
                <td class="isi">: <?= $anggota->jurusan ?></td>
            </tr>
        </table>

    </td>

    <!-- KOLOM KANAN: BARCODE -->
    <td style="vertical-align:top; width:35%; text-align:center;">
        <svg id="barcode"></svg>
    </td>
</tr>
</table>

    <div class="footer-kartu">
        Berlaku selama menjadi siswa aktif sekolah.
    </div>
</div>

<script>
    JsBarcode("#barcode", "<?= $anggota->id_anggota ?>", {
        format: "CODE128",
        width: 2,
        height: 50,
        displayValue: true
    });
</script>


</body>
</html>