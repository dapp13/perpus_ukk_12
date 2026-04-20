<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERPUS - Jelajahi Dunia Melalui Jendela Ilmu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #7c3aed;
            --accent: #f59e0b;
            --bg: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            scroll-behavior: smooth;
        }

        /* NAVBAR */
        .header {
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-btn {
            padding: 10px 24px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        /* HERO SECTION */
        .hero {
            padding: 100px 5% 140px;
            text-align: center;
            background: radial-gradient(circle at top right, #eef2ff, #ffffff);
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto 40px;
            line-height: 1.8;
        }

        /* SEARCH BOX */
        .search-wrapper {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .search-wrapper input {
            width: 100%;
            padding: 20px 30px;
            border-radius: 100px;
            border: 2px solid #e2e8f0;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .search-wrapper input:focus {
            border-color: var(--primary);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.1);
        }

        /* MOTIVATION QUOTE */
        .quote-section {
            text-align: center;
            padding: 40px 20px;
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }

        .quote-card {
            background: var(--text-main);
            color: white;
            padding: 40px;
            border-radius: 24px;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .quote-card i {
            font-style: italic;
            font-size: 1.4rem;
            display: block;
            margin-bottom: 15px;
        }

        .quote-author {
            color: var(--accent);
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* MAIN CONTENT */
        .container {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 40px;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-filter {
            padding: 8px 20px;
            border-radius: 100px;
            border: 1px solid #e2e8f0;
            background: white;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            color: var(--text-muted);
        }

        .btn-filter.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* GRID & CARDS */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 30px;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 30px rgba(0,0,0,0.08);
        }

        .cover-wrapper {
            position: relative;
            height: 320px;
            overflow: hidden;
        }

        .cover {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .card:hover .cover {
            transform: scale(1.1);
        }

        .card-body {
            padding: 20px;
        }

        .genre-tag {
            font-size: 10px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
            display: block;
        }

        .judul {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-main);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 2.8rem;
        }

        .meta {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 15px;
        }

        .badge-stock {
            padding: 6px 12px;
            background: #ecfdf5;
            color: #059669;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        /* FOOTER */
        footer {
            background: #fff;
            padding: 60px 5%;
            text-align: center;
            border-top: 1px solid #eee;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.2rem; }
            .section-header { flex-direction: column; align-items: flex-start; gap: 20px; }
        }
    </style>
</head>

<body>

    <nav class="header">
        <a href="#" class="logo"><span>📚</span> SIPERPUS</a>
        <a href="<?= base_url('index.php/auth'); ?>" class="login-btn">Mulai Membaca</a>
    </nav>

    <header class="hero">
        <h1>Buka Buku, <br>Buka Jendela Dunia.</h1>
        <p>Akses ribuan koleksi literatur terbaik langsung dari genggamanmu. Karena setiap halaman adalah petualangan baru yang menanti untuk dijelajahi.</p>
        
        <div class="search-wrapper">
            <input type="text" id="search" placeholder="Cari judul buku, penulis, atau genre...">
        </div>
    </header>

    <section class="quote-section">
        <div class="quote-card">
            <i>"Membaca adalah alat paling dasar untuk meraih kehidupan yang baik. Buku adalah pesawat, kereta api, dan jalan. Mereka adalah tujuan, sekaligus perjalanan."</i>
            <div class="quote-author">— SIPERPUS INSPIRATION</div>
        </div>
    </section>

    <main class="container">
        <div class="section-header">
            <div>
                <h2 style="margin:0; font-size: 1.8rem;">Koleksi Terpopuler</h2>
                <p style="color:var(--text-muted); margin:5px 0 0;">Pilihan kurasi buku terbaik untuk minggu ini</p>
            </div>
            
    
        </div>

        <div class="grid" id="gridBuku">
            <?php foreach($buku as $b): ?>
            <div class="card" data-genre="<?= $b->genre ?>">
                <div class="cover-wrapper">
                    <?php if($b->cover): ?>
                        <img src="<?= base_url('uploads/cover/'.$b->cover) ?>" class="cover">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1543005157-8656c7022ed7?auto=format&fit=crop&q=80&w=400" class="cover">
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <span class="genre-tag"><?= $b->genre ?></span>
                    <div class="judul"><?= $b->nama_buku ?></div>
                    <div class="meta"><?= $b->penerbit ?> • <?= $b->tahun_terbit ?></div>

                    <div class="badge-stock">
                        <span>●</span> <?= $b->stok ?> Buku Tersedia
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>
        <p style="font-weight: 700; color: var(--primary);">SIPERPUS Digital Library</p>
        <p style="color: var(--text-muted); font-size: 0.9rem;">© 2026 SIPERPUS - Dikelola dengan cinta untuk literasi Indonesia.</p>
    </footer>

    <script>
        // Fitur Search Modern
        document.getElementById('search').addEventListener('input', function(){
            let val = this.value.toLowerCase();
            let hasResults = false;

            document.querySelectorAll('.card').forEach(card => {
                let text = card.innerText.toLowerCase();
                if(text.includes(val)) {
                    card.style.display = 'block';
                    hasResults = true;
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Filter Genre Modern
        document.querySelectorAll('.btn-filter').forEach(btn => {
            btn.onclick = function() {
                document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                let genre = this.dataset.genre;

                document.querySelectorAll('.card').forEach(card => {
                    let g = card.dataset.genre;
                    if(!genre || g === genre) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
        });
    </script>

</body>
</html>