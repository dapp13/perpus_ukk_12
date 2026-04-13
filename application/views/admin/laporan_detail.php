<h2>📖 Detail Peminjaman Siswa</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
</tr>

<?php foreach($detail as $d): ?>
<tr>
    <td><?= $d->nama_buku ?></td>
    <td><?= $d->tanggal_pinjam ?></td>
    <td><?= $d->status ?></td>
</tr>
<?php endforeach; ?>

</table>

<a href="<?= base_url('index.php/admin/laporan') ?>">← Kembali</a>