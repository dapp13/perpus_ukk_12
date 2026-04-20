<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Transaksi | SIPERPUS</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 30px;
    background: #f4f6f9;
}

.wrapper {
    max-width: 700px;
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

/* TABLE FORM */
table {
    width: 100%;
    border-collapse: collapse;
}

td {
    padding: 10px;
    vertical-align: top;
}

td:first-child {
    width: 35%;
    font-weight: bold;
    color: #333;
}

/* INPUT & SELECT */
input, select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-sizing: border-box;
}

/* BUTTON */
.btn-submit {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 5px;
    background: #2d6cdf;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.btn-submit:hover {
    background: #1f5ed6;
}

/* BACK */
.btn-back {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #333;
    border: 1px solid #ccc;
    padding: 10px;
    border-radius: 5px;
    background: white;
}

/* NOTE */
.note {
    font-size: 12px;
    color: #777;
    margin-top: 5px;
}
</style>
</head>

<body>

<div class="wrapper">

<h2>✏️ Edit Transaksi</h2>

<div class="card">

<form method="post" action="<?= base_url('index.php/admin/transaksi/update/'.$transaksi->id_transaksi) ?>">

<table>

<tr>
    <td>Nama Peminjam</td>
    <td>
        <select name="id_anggota">
            <?php foreach($anggota as $a): ?>
            <option value="<?= $a->id_anggota ?>" <?= $a->id_anggota == $transaksi->id_anggota ? 'selected' : '' ?>>
                <?= $a->nama_anggota ?>
            </option>
            <?php endforeach; ?>
        </select>
    </td>
</tr>

<tr>
    <td>Judul Buku</td>
    <td>
        <select name="id_buku">
            <?php foreach($buku as $b): ?>
            <option value="<?= $b->id_buku ?>" <?= $b->id_buku == $transaksi->id_buku ? 'selected' : '' ?>>
                <?= $b->nama_buku ?>
            </option>
            <?php endforeach; ?>
        </select>
    </td>
</tr>

<tr>
    <td>Tanggal Pinjam</td>
    <td><input type="date" name="tanggal_pinjam" value="<?= $transaksi->tanggal_pinjam ?>"></td>
</tr>

<tr>
    <td>Tanggal Kembali</td>
    <td>
        <input type="date" name="tanggal_kembali" value="<?= $transaksi->tanggal_kembali ?>">
        <div class="note">Kosongkan jika belum dikembalikan</div>
    </td>
</tr>

</table>

<button type="submit" class="btn-submit">Simpan Perubahan</button>

</form>

<a href="<?= base_url('index.php/admin/transaksi') ?>" class="btn-back">⬅ Kembali</a>

</div>

</div>

</body>
</html>