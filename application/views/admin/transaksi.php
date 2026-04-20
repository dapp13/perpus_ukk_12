<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Arsip Transaksi | SIPERPUS</title>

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

/* BUTTON */
.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    gap: 10px;
}

.btn {
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    font-size: 13px;
    color: white;
}

.btn-back {
    background: #777;
}

.btn-add {
    background: #2d6cdf;
}

/* SEARCH */
#searchInput {
    padding: 10px;
    width: 260px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* TABLE */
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

/* STATUS BADGE */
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
.aksi a {
    margin: 0 3px;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
}

.aksi a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="wrapper">

<h2>📊 Jurnal Sirkulasi Pustaka</h2>

<div class="action-bar">

    <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn btn-back">⬅ Kembali</a>

    <!-- 🔥 SEARCH -->
    <input type="text" id="searchInput" placeholder="🔍 Cari nama / buku...">

    <a href="<?= base_url('index.php/admin/transaksi/tambah') ?>" class="btn btn-add">+ Tambah Transaksi</a>

</div>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama Anggota</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
    <th>Denda</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; if(!empty($transaksi)): ?>
<?php foreach($transaksi as $t): ?>

<?php
$denda = 0;
if($t->status == 'dikembalikan' && $t->tanggal_kembali){
    $selisih = (strtotime($t->tanggal_kembali) - strtotime($t->tanggal_pinjam)) / 86400 - 7;
    if($selisih > 0){
        $denda = $selisih * 1000;
    }
}
?>

<tr>
    <td><?= $no++ ?></td>
    <td class="nama"><?= $t->nama_anggota ?></td>
    <td class="buku"><?= $t->nama_buku ?></td>
    <td><?= date('d/m/Y', strtotime($t->tanggal_pinjam)) ?></td>
    <td><?= $t->tanggal_kembali ? date('d/m/Y', strtotime($t->tanggal_kembali)) : '-' ?></td>

    <td>
        <span class="badge <?= $t->status ?>">
            <?= ucfirst($t->status) ?>
        </span>
    </td>

    <td><?= number_format($denda) ?></td>

    <td class="aksi">
        <a href="<?= base_url('index.php/admin/transaksi/detail/'.$t->id_transaksi) ?>">Detail</a>

        <?php if($t->status == 'dipinjam'): ?>
            | <a href="<?= base_url('index.php/admin/transaksi/kembali/'.$t->id_transaksi) ?>">Kembali</a>
        <?php endif; ?>

        <?php if($t->status == 'menunggu'): ?>
            | <a href="<?= base_url('index.php/admin/transaksi/setujui/'.$t->id_transaksi) ?>">Setujui</a>
            | <a href="<?= base_url('index.php/admin/transaksi/tolak/'.$t->id_transaksi) ?>">Tolak</a>
        <?php endif; ?>

        | <a href="<?= base_url('index.php/admin/transaksi/hapus/'.$t->id_transaksi) ?>"
             onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>

<?php endforeach; else: ?>
<tr>
    <td colspan="8">Tidak ada data</td>
</tr>
<?php endif; ?>

</tbody>

</table>

</div>

<!-- 🔥 SCRIPT FILTER -->
<script>
const searchInput = document.getElementById('searchInput');
const rows = document.querySelectorAll("table tbody tr");

searchInput.addEventListener("keyup", function () {
    const keyword = this.value.toLowerCase();

    rows.forEach(row => {
        const nama = row.querySelector(".nama")?.innerText.toLowerCase() || "";
        const buku = row.querySelector(".buku")?.innerText.toLowerCase() || "";

        if (nama.includes(keyword) || buku.includes(keyword)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>