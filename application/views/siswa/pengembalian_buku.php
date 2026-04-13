<h2>Pengembalian Buku</h2>

<table border="1" cellpadding="6">
    <tr>
        <th>Nama Siswa</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($peminjaman as $p): ?>
    <tr>
        <td><?= $p->nama_siswa ?></td>
        <td><?= $p->id_buku ?></td>
        <td><?= $p->tanggal_pinjam ?></td>
        <td>
            <a href="<?= site_url('siswa/proses_pengembalian/'.$p->id) ?>">
                Kembalikan
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="<?= site_url('siswa') ?>">Kembali</a>