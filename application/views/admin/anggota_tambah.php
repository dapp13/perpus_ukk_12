<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota | SIPERPUS</title>

    <style>
        /* Menggunakan font serif agar selaras dengan tema perpustakaan */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
            background-color: #f4f1ea; /* Krem kertas */
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            color: #3e2723;
            
            /* Posisi tengah */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wrapper {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        h2 {
            color: #5d4037;
            text-align: center;
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            border-bottom: 2px double #d7ccc8;
            padding-bottom: 10px;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 4px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-left: 8px solid #8d6e63; /* Aksen punggung buku */
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
            color: #5d4037;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 2px;
            border: 1px solid #d7ccc8;
            background-color: #fafafa;
            outline: none;
            box-sizing: border-box;
            font-family: 'Georgia', serif;
            transition: 0.3s;
        }

        input:focus {
            border-color: #8d6e63;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(141, 110, 99, 0.2);
        }

        /* 🔵 Tombol Simpan (Biru Tinta) */
        .btn-submit {
            display: block;
            width: 100%;
            padding: 14px;
            background: #2c3e50; /* Biru tinta tua */
            color: #f4f1ea;
            border: none;
            border-radius: 2px;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 3px 3px 0px #1a252f;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #34495e;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0px #1a252f;
        }

        .btn-submit:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0px #1a252f;
        }

        /* 🔴 Tombol Kembali (Gaya Minimalis) */
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #8d6e63;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: #3e2723;
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>📖 Pendaftaran</h2>

    <div class="container">
        <form id="formAnggota">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_anggota" placeholder="Contoh: Ahmad Subardjo" required>

            <label>Alamat Domisili</label>
            <input type="text" name="alamat" placeholder="Nama Jalan, Kota" required>

            <label>No. Telepon Aktif</label>
            <input type="text" name="telp" placeholder="0812xxxx" required>

            <button type="submit" class="btn-submit">Simpan </button>
        </form>

        <a href="<?= base_url('index.php/admin/anggota') ?>" class="btn-back">« Kembali </a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#formAnggota").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "<?= base_url('index.php/admin/anggota/simpan') ?>",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function(res){
            alert("Data Anggota Berhasil Diarsipkan!");
            $("#formAnggota")[0].reset();
            // Optional: Redirect kembali ke daftar anggota
            // window.location.href = "<?= base_url('index.php/admin/anggota') ?>";
        },
        error: function(){
            alert("Gagal menyimpan data. Silakan periksa koneksi atau inputan.");
        }
    });
});
</script>

</body>
</html>