<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Buku</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f5f5f5;
}

/* Container */
.detail-container {
    max-width: 1000px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    display: flex;
    gap: 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Cover */
.cover {
    width: 300px;
}

.cover img {
    width: 100%;
    border-radius: 8px;
}

/* Info */
.info {
    flex: 1;
}

.judul {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 10px;
}

.meta {
    color: #777;
    margin-bottom: 15px;
}

/* Badge */
.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 13px;
    margin-bottom: 15px;
}

.tersedia {
    background: #e8f5e9;
    color: #2e7d32;
}

.habis {
    background: #ffebee;
    color: #c62828;
}

/* Button */
.btn-pinjam {
    display: inline-block;
    padding: 12px 20px;
    background: #2c3e50;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    margin-top: 20px;
    transition: 0.3s;
}

.btn-pinjam:hover {
    background: #1a252f;
}

/* Back */
.back {
    display: inline-block;
    margin: 20px;
    text-decoration: none;
    color: #555;
}
</style>

</head>
<body>

<a href="<?= site_url('siswa') ?>" class="back">← Kembali</a>

<div class="detail-container">

    <!-- COVER -->
    <div class="cover">
        <img src="<?= $buku->cover ? $buku->cover : base_url('assets/no-image.png') ?>">
    </div>

    <!-- INFO -->
    <div class="info">
        <div class="judul"><?= $buku->nama_buku ?></div>

        <div class="meta">🏢 <?= $buku->penerbit ?></div>
        <div class="meta">📅 Tahun <?= $buku->tahun_terbit ?></div>

        <?php if($buku->stok > 0): ?>
            <div class="badge tersedia">Stok tersedia (<?= $buku->stok ?>)</div>
        <?php else: ?>
            <div class="badge habis">Sedang dipinjam</div>
        <?php endif; ?>

        <p style="margin-top:20px; line-height:1.6;">
            Buku ini tersedia di perpustakaan digital. Silakan lakukan peminjaman melalui sistem jika stok tersedia.
        </p>

        <a href="#" class="btn-pinjam">📚 Pinjam Buku</a>
    </div>

</div>

</body>
</html>