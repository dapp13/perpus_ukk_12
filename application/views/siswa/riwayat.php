<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Peminjaman | SIPERPUS</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 30px;
    background: #f4f6f9;
}

.wrapper {
    max-width: 1000px;
    margin: auto;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* ALERT */
.alert {
    background: #d4edda;
    padding: 10px;
    border-left: 5px solid #28a745;
    margin-bottom: 15px;
    font-weight: bold;
}

/* SEARCH */
form {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 15px;
    gap: 10px;
}

form input {
    padding: 10px;
    width: 250px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

form button {
    padding: 10px 15px;
    border: none;
    background: #2d6cdf;
    color: white;
    border-radius: 5px;
    cursor: pointer;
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

/* STATUS */
.badge {
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 12px;
    color: white;
}

.menunggu { background: orange; }
.dipinjam { background: #ffc107; color: black; }
.dikembalikan { background: green; }
.ditolak { background: red; }

/* BACK */
.back {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 15px;
    border: 1px solid #ccc;
    text-decoration: none;
    color: #333;
    border-radius: 5px;
}
</style>
</head>

<body>

<div class="wrapper">

<h2>📚 Riwayat Peminjaman</h2>

<!-- ALERT -->
<?php if($this->session->flashdata('pesan')): ?>
<div class="alert">
    <?= $this->session->flashdata('pesan') ?>
</div>
<?php endif; ?>

<!-- SEARCH -->
<form method="get">
    <input type="text" name="cari" placeholder="Cari buku..." value="<?= $this->input->get('cari') ?>">
    <button type="submit">Cari</button>
</form>

<!-- TABLE -->
<table>
<thead>
<tr>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

<?php if(!empty($riwayat)): ?>
<?php foreach($riwayat as $r): ?>
<tr>
    <td><b><?= $r->nama_buku ?></b></td>
    <td><?= date('d/m/Y', strtotime($r->tanggal_pinjam)) ?></td>
    <td>
        <?= $r->tanggal_kembali ? date('d/m/Y', strtotime($r->tanggal_kembali)) : '-' ?>
    </td>

    <td>
        <span class="badge <?= $r->status ?>">
            <?= ucfirst($r->status) ?>
        </span>
    </td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="4">Belum ada data</td>
</tr>
<?php endif; ?>

</tbody>
</table>

<a href="<?= site_url('siswa') ?>" class="back">⬅ Kembali</a>

</div>

</body>
</html>