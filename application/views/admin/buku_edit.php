<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Buku | SIPERPUS</title>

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

/* INPUT */
input {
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
</style>
</head>

<body>

<div class="wrapper">

<h2>✏️ Edit Buku</h2>

<div class="card">

<form method="post" enctype="multipart/form-data" action="<?= base_url('index.php/admin/buku/update/'.$buku->id_buku) ?>">
<input type="hidden" name="id_buku" value="<?= $buku->id_buku ?>">

<table>

<tr>
    <td>Judul Buku</td>
    <td><input type="text" name="nama_buku" value="<?= $buku->nama_buku ?>" required></td>
</tr>

<tr>
    <td>Tahun Terbit</td>
    <td><input type="number" name="tahun_terbit" value="<?= $buku->tahun_terbit ?>" min="1900" max="<?= date('Y') ?>" required></td>
</tr>

<tr>
    <td>Penerbit</td>
    <td><input type="text" name="penerbit" value="<?= $buku->penerbit ?>" required></td>
</tr>

<tr>
    <td>Cover Buku</td>
    <td>
        <input type="file" name="cover" accept="image/*">
        <br><br>

        <?php if($buku->cover): ?>
            <small>Cover saat ini:</small><br>
            <img src="<?= base_url('uploads/cover/'.$buku->cover) ?>" 
                 style="width:120px;border-radius:6px;margin-top:5px;">
        <?php else: ?>
            <small>Tidak ada cover</small>
        <?php endif; ?>
    </td>
</tr>

<tr>
    <td>Stok</td>
    <td><input type="number" name="stok" value="<?= $buku->stok ?>" min="0" required></td>
</tr>

</table>

<button type="submit" class="btn-submit">Simpan Perubahan</button>

</form>

<a href="<?= base_url('index.php/admin/buku') ?>" class="btn-back">⬅ Kembali</a>

</div>

</div>

</body>
</html>