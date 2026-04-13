<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog Buku | SIPERPUS</title>

<style>

    
body {
    margin: 0;
    font-family: 'Georgia', serif;
    background-color: #f4f1ea;
    background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
    color: #3e2723;
}

.header {
    background: #2c3e50;
    padding: 40px 20px;
    text-align: center;
    color: #f4f1ea;
    border-bottom: 6px solid #8d6e63;
}

.search-container {
    max-width: 500px;
    margin: -25px auto 30px;
}

.search-container form {
    display: flex;
    border-radius: 50px;
    overflow: hidden;
}

.search-container input {
    flex: 1;
    padding: 12px;
    border: none;
}

.search-container button {
    background: #8d6e63;
    color: white;
    border: none;
    padding: 0 20px;
}

.container {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 18px;
    border-left: 6px solid #2c3e50;
    border-radius: 6px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.judul {
    font-weight: bold;
    margin-bottom: 10px;
}

.info {
    font-size: 14px;
}

.stok-box {
    margin: 10px 0;
}

.btn-pinjam {
    background: #2c3e50;
    color: white;
    padding: 10px;
    border: none;
    width: 100%;
    cursor: pointer;
    border-radius: 4px;
}

.btn-habis {
    background: #ccc;
    width: 100%;
    padding: 10px;
    border: none;
}

.btn-back {
    display: block;
    margin: 40px auto;
    text-align: center;
    border: 2px solid #8d6e63;
    padding: 10px;
    color: #8d6e63;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="header">
    <h1>📜 Katalog Pustaka</h1>
</div>

<div class="search-container">
    <form method="get">
        <input type="text" name="cari" placeholder="Cari buku...">
        <button type="submit">Cari</button>
    </form>
</div>

<div class="container">
<div class="grid">

<?php foreach ($buku as $b): ?>
<div class="card">

    <div class="judul">📖 <?= $b->nama_buku ?></div>
    <div class="info">🏢 <?= $b->penerbit ?></div>
    <div class="info">📅 <?= $b->tahun_terbit ?></div>

    <div class="stok-box">
        <?php if ($b->stok > 0): ?>
            <span style="color:green;">Stok: <?= $b->stok ?></span>
        <?php else: ?>
            <span style="color:red;">Habis</span>
        <?php endif; ?>
    </div>

    <form action="<?= site_url('siswa/proses_pinjam') ?>" method="post" class="form-pinjam">
        <input type="hidden" name="id_buku" value="<?= $b->id_buku ?>">
        <input type="hidden" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>">

        <?php if ($b->stok > 0): ?>
            <button type="submit" class="btn-pinjam">📚 Pinjam</button>
        <?php else: ?>
            <button type="button" class="btn-habis" disabled>❌ Habis</button>
        <?php endif; ?>
    </form>

</div>
<?php endforeach; ?>

</div>

<a href="<?= site_url('siswa') ?>" class="btn-back">« Kembali</a>
</div>

<!-- 🔥 SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.form-pinjam').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();

        Swal.fire({
            title: 'Pinjam buku?',
            text: "Yakin mau pinjam buku ini?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Pinjam!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {

                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Buku berhasil dipinjam 📚',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500
                });

                setTimeout(() => {
                    form.submit();
                }, 1500);
            }
        });

    });
});
</script>

<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("darkMode", "on");
    } else {
        localStorage.setItem("darkMode", "off");
    }
}

window.onload = function(){
    if(localStorage.getItem("darkMode") === "on"){
        document.body.classList.add("dark-mode");
    }
}
</script>

</body>
</html>