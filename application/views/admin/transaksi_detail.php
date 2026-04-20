<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Transaksi | SIPERPUS</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 30px;
    background: #f4f6f9;
}

.wrapper {
    max-width: 900px;
    margin: auto;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* CARD */
.card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-top: 5px solid #2d6cdf;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

td:first-child {
    width: 40%;
    font-weight: bold;
    color: #333;
}

/* STATUS */
.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    color: white;
}

.menunggu { background: orange; }
.dipinjam { background: green; }
.dikembalikan { background: gray; }
.ditolak { background: red; }

/* ACTION */
.action-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    color: white;
}

.btn-edit { background: #2d6cdf; }
.btn-return { background: #27ae60; }
.btn-delete { background: #e74c3c; }

.btn:hover {
    opacity: 0.9;
}

/* BACK */
.btn-back {
    display: inline-block;
    margin-bottom: 15px;
    text-decoration: none;
    color: #333;
}
</style>
</head>

<body>

<div class="wrapper">

<h2>📄 Detail Transaksi</h2>

<a href="<?= base_url('index.php/admin/transaksi') ?>" class="btn-back">⬅ Kembali</a>

<div class="card">

<!-- INFO PEMINJAM -->
<table>
<tr><td>NIS</td><td><?= $transaksi->nis ?></td></tr>
<tr><td>Nama Anggota</td><td><?= $transaksi->nama_anggota ?></td></tr>
<tr><td>Kelas</td><td><?= $transaksi->kelas ?></td></tr>
<tr><td>Jurusan</td><td><?= $transaksi->jurusan ?></td></tr>
</table>

<!-- INFO BUKU -->
<table>
<tr><td>Kode Buku</td><td><?= $transaksi->kode_buku ?></td></tr>
<tr><td>Judul Buku</td><td><?= $transaksi->judul_buku ?></td></tr>
<tr><td>Penerbit</td><td><?= $transaksi->penerbit ?></td></tr>
</table>

<!-- INFO SIRKULASI -->
<?php 
$tgl_pinjam = strtotime($transaksi->tanggal_pinjam);
$tgl_kembali_seharusnya = date('d-m-Y', strtotime('+7 days', $tgl_pinjam));

$denda = 0;
if($transaksi->status == 'dikembalikan' && $transaksi->tanggal_kembali){
    $selisih = ceil((strtotime($transaksi->tanggal_kembali) - $tgl_pinjam)/86400) - 7;
    if($selisih > 0){
        $denda = $selisih * 1000;
    }
}
?>

<table>
<tr><td>Tanggal Pinjam</td><td><?= date('d-m-Y', $tgl_pinjam) ?></td></tr>
<tr><td>Deadline</td><td><?= $tgl_kembali_seharusnya ?></td></tr>
<tr><td>Tanggal Kembali</td><td>
    <?= $transaksi->tanggal_kembali ? date('d-m-Y', strtotime($transaksi->tanggal_kembali)) : '-' ?>
</td></tr>

<tr><td>Status</td><td>
    <span class="badge <?= $transaksi->status ?>">
        <?= ucfirst($transaksi->status) ?>
    </span>
</td></tr>

<tr><td>Denda</td><td>Rp <?= number_format($denda,0,',','.') ?></td></tr>
</table>

<!-- ACTION -->
<div class="action-group">

    <a href="<?= base_url('index.php/admin/transaksi/edit/'.$transaksi->id_transaksi) ?>" class="btn btn-edit">Edit</a>

    <?php if($transaksi->status == 'dipinjam'): ?>
        <a href="<?= base_url('index.php/admin/transaksi/kembali/'.$transaksi->id_transaksi) ?>" class="btn btn-return">Kembalikan</a>
    <?php endif; ?>

    <a href="<?= base_url('index.php/admin/transaksi/hapus/'.$transaksi->id_transaksi) ?>" class="btn btn-delete"
       onclick="return confirm('Hapus data?')">Hapus</a>

</div>

</div>

</div>

</body>
</html>