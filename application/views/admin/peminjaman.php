<h2>Data Peminjaman</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Buku</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php foreach ($peminjaman as $p): ?>
<tr>
    <td><?= $p->nama_anggota ?></td>
    <td><?= $p->nama_buku ?></td>
    <td><?= $p->status ?></td>
    <td>
        <?php if ($p->status == 'menunggu'): ?>
            <a href="<?= base_url('admin/setujui/'.$p->id_transaksi) ?>">✅ Setujui</a>
            <a href="<?= base_url('admin/tolak/'.$p->id_transaksi) ?>">❌ Tolak</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>