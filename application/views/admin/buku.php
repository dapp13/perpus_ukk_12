<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog Buku | SIPERPUS</title>

<style>
:root {
    --primary: #2d6cdf;
    --dark: #1e3a8a;
    --bg: #f8fafc;
    --card: #ffffff;
    --text: #334155;
    --border: #e2e8f0;
}

body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    background: var(--bg);
    color: var(--text);
}

.wrapper {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
}

h2 {
    color: var(--dark);
    margin-bottom: 20px;
}

/* BUTTON */
.btn {
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.btn-back {
    background: white;
    border: 1px solid #ddd;
    color: #555;
}

.btn-add {
    background: var(--primary);
    color: white;
}

/* SEARCH */
.search-box input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
    margin-top: 10px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
}

thead th {
    font-size: 12px;
    color: #888;
    text-align: left;
    padding: 10px;
}

tbody tr {
    background: white;
    border-radius: 10px;
    transition: 0.2s;
}

tbody tr:hover {
    transform: scale(1.01);
}

td {
    padding: 15px;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

td:first-child {
    border-left: 1px solid #eee;
    border-radius: 10px 0 0 10px;
}

td:last-child {
    border-right: 1px solid #eee;
    border-radius: 0 10px 10px 0;
}

/* COVER */
.cover-img {
    width: 50px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
}

/* AKSI */
.aksi a {
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
    text-decoration: none;
}

.edit {
    background: #fff7ed;
    color: #c2410c;
}

.hapus {
    background: #fef2f2;
    color: #b91c1c;
}

.stok {
    background: #e0f2fe;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
}

/* HEADER TOOLS */
.header-tools {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

</style>
</head>

<body>

<div class="wrapper">

<h2>📚 Katalog Buku</h2>

<div class="header-tools">
    <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn btn-back">⬅ Kembali</a>
    <a href="<?= base_url('index.php/admin/buku/tambah') ?>" class="btn btn-add">+ Tambah Buku</a>
</div>

<div class="search-box">
    <input type="text" id="cariBuku" placeholder="Cari buku...">
</div>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Cover</th> <!-- 🔥 TAMBAHAN -->
    <th>Judul</th>
    <th>Penerbit</th>
    <th>Tahun</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody id="daftarBuku">
<?php $no=1; foreach($buku as $b): ?>
<tr>
    <td><?= $no++; ?></td>

    <!-- 🔥 COVER -->
    <td>
        <?php if($b->cover): ?>
            <img src="<?= base_url('uploads/cover/'.$b->cover) ?>" class="cover-img" alt="Cover">
        <?php else: ?>
            <span style="font-size:12px;color:#999;">No Image</span>
        <?php endif; ?>
    </td>

    <td><?= $b->nama_buku ?></td>
    <td><?= $b->penerbit ?></td>
    <td><?= $b->tahun_terbit ?></td>

    <td><span class="stok"><?= $b->stok ?></span></td>

    <td class="aksi">
        <a href="<?= base_url('index.php/admin/buku/edit/'.$b->id_buku) ?>" class="edit">Edit</a>
        <a href="<?= base_url('index.php/admin/buku/hapus/'.$b->id_buku) ?>" class="hapus"
           onclick="return confirm('Hapus buku ini?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>

<script>
document.getElementById('cariBuku').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    let rows = document.querySelectorAll('#daftarBuku tr');

    rows.forEach(r => {
        r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});
</script>

</body>
</html>