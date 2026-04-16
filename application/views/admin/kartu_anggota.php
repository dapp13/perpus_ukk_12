<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kartu Anggota</title>

<style>
body{
    font-family: Georgia, serif;
    background:#f4f1ea;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.kartu{
    width:380px;
    background:white;
    border:3px solid #5d4037;
    border-radius:12px;
    padding:25px;
    box-shadow:0 8px 18px rgba(0,0,0,0.2);
    text-align:center;
    position:relative;
}

.kartu h2{
    margin:0;
    color:#5d4037;
    font-size:22px;
    letter-spacing:1px;
}

.nama{
    font-size:22px;
    font-weight:bold;
    margin-top:15px;
    color:#2c3e50;
}

.info{
    font-size:14px;
    margin-top:15px;
    color:#444;
    line-height:1.6;
}

.label{
    font-weight:bold;
    color:#5d4037;
}

.btn-print{
    margin-top:18px;
    padding:8px 14px;
    background:#2c3e50;
    color:white;
    border:none;
    cursor:pointer;
    border-radius:6px;
    font-weight:bold;
}

.btn-print:hover{
    background:#34495e;
}

@media print{
    .btn-print{ display:none; }
}
</style>
</head>

<body>

<div class="kartu">

    <h2>📚 KARTU ANGGOTA</h2>

    <div class="nama"><?= $anggota->nama_anggota ?></div>

    <div class="info">
        <div><span class="label">Kelas:</span> <?= $anggota->kelas ?></div>
        <div><span class="label">Jurusan:</span> <?= $anggota->jurusan ?></div>
        <div><span class="label">Alamat:</span> <?= $anggota->alamat ?></div>
        <div><span class="label">No HP:</span> <?= $anggota->telp ?></div>
    </div>

    <button class="btn-print" onclick="window.print()">🖨 Cetak Kartu</button>

</div>

</body>
</html>