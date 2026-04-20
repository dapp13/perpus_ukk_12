<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Siswa | SIPERPUS</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f1ea;
}

/* ================= CONTAINER ================= */
.container {
    display: flex;
    min-height: 100vh;
}

/* ================= LEFT PANEL ================= */
.left {
    width: 35%;
    background: #2c3e50;
    color: white;
    padding: 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: white;
    color: #2c3e50;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 50px;
    margin-bottom: 20px;
}

.left h2 {
    margin: 0;
}

.left p {
    font-size: 14px;
    opacity: 0.8;
}

/* ================= RIGHT PANEL ================= */
.right {
    flex: 1;
    padding: 50px;
    background: white;
}

h3 {
    margin-bottom: 20px;
}

/* ================= FORM STYLE ================= */
.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

/* ================= BUTTON ================= */
.btn {
    padding: 10px 15px;
    background: #2c3e50;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 10px;
}

.btn:hover {
    background: #1a252f;
}

/* ================= BACK BUTTON ================= */
.back {
    display: inline-block;
    margin-bottom: 20px;
    text-decoration: none;
    color: #2c3e50;
    font-weight: bold;
}

</style>
</head>

<body>

<div class="container">

    <!-- ================= LEFT ================= -->
    <div class="left">

        <div class="avatar">👤</div>

        <h2><?= $anggota->nama_anggota ?></h2>
        <p>NIS: <?= $anggota->nis ?></p>
        <p>Kelas: <?= $anggota->kelas ?></p>
        <p>Jurusan: <?= $anggota->jurusan ?></p>

        <br>

        <a href="<?= site_url('siswa/cetak_kartu') ?>" target="_blank" class="btn">
            🖨 Cetak Kartu
        </a>

    </div>

    <!-- ================= RIGHT ================= -->
    <div class="right">

        <a href="<?= site_url('siswa') ?>" class="back">⬅ Kembali ke Dashboard</a>

        <h3>✏️ Edit / Detail Profil</h3>

        <form method="post" action="<?= site_url('siswa/update_profil') ?>">

    <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_anggota" value="<?= $anggota->nama_anggota ?>">
    </div>

    <div class="form-group">
    <label>Username</label>
    <input type="text" name="username" value="<?= $anggota->username ?>">
</div>


<div class="form-group">
    <label>Password Baru (kosongkan jika tidak diganti)</label>
    <input type="password" name="password" placeholder="Masukkan password baru">
</div>


    <div class="form-group">
        <label>NIS</label>
        <input type="text" name="nis" value="<?= $anggota->nis ?>" readonly>
    </div>

    <div class="form-group">
        <label>Kelas</label>
        <input type="text" name="kelas" value="<?= $anggota->kelas ?>">
    </div>

    <div class="form-group">
        <label>Jurusan</label>
        <input type="text" name="jurusan" value="<?= $anggota->jurusan ?>">
    </div>

    <button class="btn" type="submit">
        💾 Simpan
    </button>

</form>

    </div>

</div>

</body>
</html>