<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota | SIPERPUS</title>

    <style>
        :root {
            --primary: #1f3c88;
            --accent: #2d6cdf;
            --bg: #f4f6f9;
            --card: #ffffff;
            --text: #2c2c2c;
            --border: #e6e6e6;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        .wrapper {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }

        /* HEADER */
        .header {
            background: var(--card);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 15px 0;
            font-size: 22px;
            color: var(--primary);
            text-align: center;
        }

        /* ACTION BAR */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* BUTTONS */
        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-back {
            background: #fff;
            border: 1px solid var(--border);
            color: #555;
        }

        .btn-add {
            background: var(--accent);
            color: white;
        }

        .btn-add:hover {
            background: #1f5ed6;
            box-shadow: 0 4px 12px rgba(45, 108, 223, 0.3);
        }

        /* SEARCH */
        .search {
            flex: 1;
            min-width: 250px;
        }

        .search input {
            width: 100%;
            padding: 11px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            box-sizing: border-box;
            transition: .2s;
        }

        .search input:focus {
            border-color: var(--accent);
        }

        /* TABLE CARD */
        .table-card {
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--primary);
            color: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f9fbff;
        }

        /* BADGE */
        .badge {
            padding: 4px 10px;
            font-size: 11px;
            border-radius: 20px;
            background: #eef2ff;
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
        }

        /* ACTIONS */
        .aksi {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .aksi a {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .edit { color: #f39c12; border-color: #f39c12 !important; }
        .hapus { color: #e74c3c; border-color: #e74c3c !important; }
        .cetak { color: #27ae60; border-color: #27ae60 !important; }

        .edit:hover { background: #f39c12; color: #fff; }
        .hapus:hover { background: #e74c3c; color: #fff; }
        .cetak:hover { background: #27ae60; color: #fff; }

        /* --- RESPONSIVE STRATEGY --- */
        @media (max-width: 768px) {
            .header h2 { font-size: 18px; }
            
            .action-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .search { order: 3; }
            .btn-back { order: 1; }
            .btn-add { order: 2; }

            /* Sembunyikan Header Tabel */
            thead {
                display: none;
            }

            /* Ubah Baris Tabel jadi Card */
            table, tbody, tr, td {
                display: block;
                width: 100%;
                box-sizing: border-box;
            }

            tr {
                margin-bottom: 20px;
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 10px;
                background: #fff;
            }

            td {
                text-align: right;
                padding: 10px 15px;
                border-bottom: 1px solid #f1f1f1;
                position: relative;
            }

            td:last-child {
                border-bottom: none;
                text-align: center;
                padding-top: 15px;
            }

            /* Tambahkan Label di sisi kiri */
            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                text-align: left;
                font-weight: 700;
                color: var(--primary);
                font-size: 12px;
                text-transform: uppercase;
            }

            /* Reset style khusus untuk kolom Aksi di mobile */
            td.aksi::before {
                display: none;
            }

            .aksi {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <div class="header">
        <h2>📚 Data Anggota Perpustakaan</h2>

        <div class="action-bar">
            <a href="<?= base_url('index.php/admin/dashboard') ?>" class="btn btn-back">
                ⬅ Kembali
            </a>

            <div class="search">
                <input type="text" id="searchNama" placeholder="Cari nama anggota...">
            </div>

            <a href="<?= base_url('index.php/admin/anggota/tambah') ?>" class="btn btn-add">
                + Tambah Anggota
            </a>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; foreach($anggota as $a): ?>
                <tr>
                    <td data-label="No"><?= $no++ ?></td>
                    <td data-label="Nama"><b><?= $a->nama_anggota ?></b></td>
                    <td data-label="Kelas"><span class="badge"><?= $a->kelas ?></span></td>
                    <td data-label="Jurusan"><?= $a->jurusan ?></td>
                    <td data-label="No HP"><?= $a->telp ?></td>
                    <td data-label="Alamat"><?= $a->alamat ?></td>
                    <td class="aksi">
                        <a href="<?= site_url('admin/anggota/cetak_kartu/'.$a->id_anggota) ?>" class="cetak">Cetak</a>
                        <a href="<?= base_url('index.php/admin/anggota/edit/'.$a->id_anggota) ?>" class="edit">Edit</a>
                        <a href="<?= base_url('index.php/admin/anggota/hapus/'.$a->id_anggota) ?>" class="hapus" onclick="return confirm('Hapus data?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
    const search = document.getElementById("searchNama");
    // Seleksi baris secara dinamis agar tidak error jika data kosong
    search.addEventListener("keyup", function() {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll("tbody tr");

        rows.forEach(row => {
            // Kita asumsikan nama ada di kolom ke-2 (index 1)
            // Di mode mobile, struktur children tetap sama
            const nama = row.querySelector('td[data-label="Nama"]').innerText.toLowerCase();
            row.style.display = nama.includes(keyword) ? "" : "none";
        });
    });
</script>

</body>
</html>