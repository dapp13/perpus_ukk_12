<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Anggota Perpustakaan</title>

<style>
body {
    font-family: 'Georgia', serif;
    margin: 0;
    padding: 40px 20px;
    background-color: #f4f1ea;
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
    padding: 30px;
    border-radius: 4px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-left: 10px solid #8d6e63;
}

/* BUTTON */
.action-bar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 25px;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    text-decoration: none;
    font-weight: bold;
    font-size: 13px;
    border-radius: 2px;
    text-transform: uppercase;
}

.btn-back {
    background: transparent;
    color: #8d6e63;
    border: 1px solid #8d6e63;
}

.btn-back:hover {
    background: #8d6e63;
    color: white;
}

.btn-add {
    background: #2c3e50;
    color: #f4f1ea;
    box-shadow: 3px 3px 0px #1a252f;
}

.btn-add:hover {
    background: #34495e;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th {
    background: #efede7;
    color: #5d4037;
    padding: 15px;
    text-transform: uppercase;
    font-size: 14px;
    border-top: 2px solid #5d4037;
    border-bottom: 2px solid #5d4037;
    text-align: left;
}

td {
    padding: 15px;
    border-bottom: 1px solid #ede7f6;
    font-size: 15px;
    color: #4e342e;
}

tr:nth-child(even) {
    background: #faf9f6;
}

tr:hover {
    background: #fff9c4;
}

/* NO */
.id-label {
    font-family: monospace;
    background: #e0e0e0;
    padding: 3px 8px;
    font-weight: bold;
}

/* ACTION BUTTONS */
.aksi {
    text-align: center;
    white-space: nowrap;
}

.aksi a {
    display: inline-block;
    margin: 2px;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: bold;
    border-radius: 4px;
    text-decoration: none;
    transition: 0.2s;
}

/* CETAK */
.cetak {
    color: #2c3e50;
    border: 1px solid #2c3e50;
}

.cetak:hover {
    background: #2c3e50;
    color: white;
}

/* EDIT */
.edit {
    color: #1976d2;
    border: 1px solid #1976d2;
}

.edit:hover {
    background: #1976d2;
    color: white;
}

/* HAPUS */
.hapus {
    color: #d32f2f;
    border: 1px solid #d32f2f;
}

.hapus:hover {
    background: #d32f2f;
    color: white;
}
</style>
</head>

<body>

<div class="wrapper">
<h2>📖 Anggota Perpustakaan</h2>

<div class="container">

<div class="action-bar">
    <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn btn-back">« Kembali</a>
    <a href="<?= base_url('index.php/admin/anggota/tambah') ?>" class="btn btn-add">+ Anggota Baru</a>
</div>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama Anggota</th>
    <th>Kelas</th>
    <th>Jurusan</th>
    <th>No. Telepon</th>
    <th>Alamat</th>
    <th style="text-align:center;">Aksi</th>
</tr>
</thead>

<tbody>
<?php $no = 1; ?>
<?php foreach($anggota as $a): ?>
<tr>
    <td><span class="id-label"><?= $no++; ?></span></td>

    <td style="font-weight:bold;"><?= $a->nama_anggota ?></td>
    <td><?= $a->kelas ?></td>
    <td><?= $a->jurusan ?></td>
    <td><?= $a->telp ?></td>
    <td><?= $a->alamat ?></td>

    <td class="aksi">
        <a href="<?= site_url('admin/anggota/cetak_kartu/'.$a->id_anggota) ?>" class="cetak" target="_blank">
            Cetak
        </a>

        <a href="<?= base_url('index.php/admin/anggota/edit/'.$a->id_anggota) ?>" class="edit">
            Edit
        </a>

        <a href="<?= base_url('index.php/admin/anggota/hapus/'.$a->id_anggota) ?>"
           onclick="return confirm('Hapus data anggota?')" class="hapus">
            Hapus
        </a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>

</body>
</html>