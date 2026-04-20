<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog Buku | SIPERPUS</title>

<style>
:root {
    --primary:#2d6cdf;
    --bg:#f4f6f9;
}

body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:var(--bg);
}

.wrapper{
    max-width:1200px;
    margin:auto;
    padding:20px;
}

/* SEARCH */
.search input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(220px,1fr));
    gap:20px;
    margin-top:20px;
}

/* CARD */
.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    transition:0.25s;
}
.card:hover{
    transform:translateY(-6px);
}

/* COVER */
.cover{
    width:100%;
    height:260px;
    object-fit:cover;
}

/* CONTENT */
.content{padding:12px;}

.judul{
    font-size:14px;
    font-weight:bold;
    height:38px;
    overflow:hidden;
}

.badge{
    margin-top:8px;
    padding:4px 8px;
    border-radius:6px;
    font-size:12px;
}

.stok-ada{background:#e0f2fe;color:#0369a1;}
.stok-habis{background:#fee2e2;color:#b91c1c;}

/* BUTTON */
.btn-pinjam{
    margin-top:10px;
    display:block;
    width:100%;
    text-align:center;
    padding:10px;
    border-radius:8px;
    font-size:13px;
    font-weight:bold;
    border:none;
    cursor:pointer;
    transition:0.2s;
}

.pinjam{background:var(--primary);color:white;}
.pinjam:hover{background:#1f5ed6;}

.disabled{background:#ccc;color:#666;cursor:not-allowed;}

/* MODAL */
.modal{
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}

.modal-box{
    background:white;
    padding:25px;
    border-radius:12px;
    text-align:center;
    width:300px;
    animation:scaleUp 0.3s ease;
}

.modal-box button{
    margin:5px;
    padding:8px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

@keyframes scaleUp{
    from{transform:scale(0.7);opacity:0;}
    to{transform:scale(1);opacity:1;}
}
</style>
</head>

<body>
    


<div class="wrapper">

<a href="<?= base_url('index.php/siswa') ?>" class="btn-back">
    ← Kembali ke Dashboard
</a>

<h2>📚 Katalog Buku</h2>

<div class="search">
    <input type="text" id="search" placeholder="Cari buku...">
</div>

<div class="grid">

<?php foreach($buku as $b): ?>
<div class="card">

    <!-- COVER -->
    <?php if($b->cover): ?>
        <img src="<?= base_url('uploads/cover/'.$b->cover) ?>" class="cover">
    <?php else: ?>
        <img src="https://via.placeholder.com/200x260?text=No+Image" class="cover">
    <?php endif; ?>

    <div class="content">
        <div class="judul"><?= $b->nama_buku ?></div>
        <div><?= $b->penerbit ?> (<?= $b->tahun_terbit ?>)</div>

        <?php if($b->stok > 0): ?>
            <div class="badge stok-ada">Stok: <?= $b->stok ?></div>

            <button class="btn-pinjam pinjam btnPinjam" data-id="<?= $b->id_buku ?>">
                Pinjam
            </button>
        <?php else: ?>
            <div class="badge stok-habis">Stok Habis</div>
            <div class="btn-pinjam disabled">Tidak tersedia</div>
        <?php endif; ?>

    </div>

</div>
<?php endforeach; ?>

</div>
</div>

<!-- MODAL KONFIRMASI -->
<div id="modalPinjam" class="modal">
    <div class="modal-box">
        <h3>Konfirmasi</h3>
        <p>Yakin mau pinjam buku ini?</p>

        <button id="yaPinjam" style="background:#2d6cdf;color:white;">Ya</button>
        <button id="batalPinjam">Batal</button>
    </div>
</div>

<!-- MODAL SUKSES -->
<div id="modalSukses" class="modal">
    <div class="modal-box">
        <h3 style="color:green;">✅ Berhasil!</h3>
        <p>Pengajuan pinjam berhasil 🎉</p>
    </div>
</div>

<script>
let selectedId = null;

// klik tombol pinjam
document.querySelectorAll('.btnPinjam').forEach(btn => {
    btn.onclick = function(){
        selectedId = this.dataset.id;
        document.getElementById('modalPinjam').style.display='flex';
    }
});

// batal
document.getElementById('batalPinjam').onclick = function(){
    document.getElementById('modalPinjam').style.display='none';
};

// klik YA
document.getElementById('yaPinjam').onclick = function(){

    let btn = this;
    btn.innerText = "Memproses...";
    btn.disabled = true;

    fetch("<?= base_url('index.php/siswa/pinjam_ajax') ?>", {
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"id_buku="+selectedId
    })
    .then(res => res.text()) // 🔥 ambil text dulu
    .then(text => {
        console.log("Response:", text);

        let data;
        try {
            data = JSON.parse(text);
        } catch(e) {
            alert("❌ Response bukan JSON!\n" + text);
            return;
        }

        document.getElementById('modalPinjam').style.display='none';

        if(data.status === 'success'){
            document.getElementById('modalSukses').style.display='flex';

            setTimeout(()=>{
                window.location.href = "<?= base_url('index.php/siswa/riwayat') ?>";
            },1500);

        } else {
            alert("❌ " + data.msg);
        }
    })
    .catch(err=>{
        alert("❌ ERROR AJAX!");
        console.log(err);
    })
    .finally(()=>{
        btn.innerText="Ya";
        btn.disabled=false;
    });
};

// search
document.getElementById('search').addEventListener('keyup', function(){
    let val=this.value.toLowerCase();
    document.querySelectorAll('.card').forEach(c=>{
        c.style.display = c.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});
</script>

</body>
</html>