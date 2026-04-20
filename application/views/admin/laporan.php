<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Sirkulasi | SIPERPUS</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 30px;
    background: #f4f6f9;
}

.wrapper {
    max-width: 1200px;
    margin: auto;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* FILTER */
.filter-section {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

.filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

select, input {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

/* BUTTON */
.btn {
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    color: white;
}

.btn-blue {
    background: #2d6cdf;
}

.btn-green {
    background: #27ae60;
}

/* TABLE MODERN */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-radius: 8px;
    overflow: hidden;
}

thead {
    background: #2d6cdf;
    color: white;
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f1f5ff;
}

/* STATUS */
.belum {
    color: red;
    font-style: italic;
}

/* BACK */
.back {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    text-decoration: none;
    border: 1px solid #ccc;
    border-radius: 5px;
    color: #333;
    background: white;
}

@media print {

    /* sembunyikan semua filter */
    .filter-section {
        display: none !important;
    }

    /* sembunyikan tombol kembali */
    .back {
        display: none !important;
    }

    /* hilangkan background biar bersih */
    body {
        background: white;
    }

    table {
        box-shadow: none;
    }
}

</style>
</head>

<body>

<div class="wrapper">

<h2>📜 Laporan Sirkulasi</h2>

<!-- FILTER -->
<div class="filter-section">

<form method="get">

<div class="filter-group">

<select name="jenis" id="jenis" onchange="aturFilter()">
    <option value="">Jenis Laporan</option>
    <option value="harian" <?= $this->input->get('jenis')=='harian'?'selected':'' ?>>Harian</option>
    <option value="bulanan" <?= $this->input->get('jenis')=='bulanan'?'selected':'' ?>>Bulanan</option>
    <option value="tahunan" <?= $this->input->get('jenis')=='tahunan'?'selected':'' ?>>Tahunan</option>
</select>

<div id="form_harian" style="display:none;">
    <input type="date" name="tgl_awal">
</div>

<div id="form_bulanan" style="display:none;">
    <input type="number" name="bulan" placeholder="Bulan">
    <input type="number" name="tahun_bulanan" placeholder="Tahun">
</div>

<div id="form_tahunan" style="display:none;">
    <input type="number" name="tahun_tahunan" placeholder="Tahun">
</div>

<input type="text" name="nama" placeholder="Cari nama...">

<button type="submit" class="btn btn-blue">Filter</button>
<button type="button" class="btn btn-green" onclick="window.print()">Cetak</button>

</div>

</form>

</div>

<!-- TOTAL -->
<p><b>📊 Total Data:</b> <?= $total_buku ?></p>

<!-- TABLE -->
<table>
<thead>
<tr>
    <th>Nama Anggota</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
</tr>
</thead>

<tbody>
<?php if(!empty($laporan)): ?>
<?php foreach($laporan as $l): ?>
<tr>
    <td><b><?= $l->nama_anggota ?></b></td>
    <td><?= $l->nama_buku ?></td>
    <td><?= date('d/m/Y', strtotime($l->tanggal_pinjam)) ?></td>
    <td>
        <?php if($l->tanggal_kembali): ?>
            <?= date('d/m/Y', strtotime($l->tanggal_kembali)) ?>
        <?php else: ?>
            <span class="belum">Belum Kembali</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="4">Tidak ada data</td>
</tr>
<?php endif; ?>
</tbody>

</table>

<a href="<?= site_url('admin') ?>" class="back">⬅ Kembali</a>

</div>

<script>
function aturFilter(){
    let j = document.getElementById('jenis').value;

    document.getElementById('form_harian').style.display = 'none';
    document.getElementById('form_bulanan').style.display = 'none';
    document.getElementById('form_tahunan').style.display = 'none';

    if(j === 'harian') document.getElementById('form_harian').style.display = 'inline-block';
    if(j === 'bulanan') document.getElementById('form_bulanan').style.display = 'inline-block';
    if(j === 'tahunan') document.getElementById('form_tahunan').style.display = 'inline-block';
}

window.onload = aturFilter;
</script>

</body>
</html>