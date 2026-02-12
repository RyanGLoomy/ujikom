<?= $this->extend('layout_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 mb-1">Data Produk</h1>
        <div class="text-muted">Kelola daftar produk toko</div>
    </div>
    <a href="<?= site_url('/produk/tambah') ?>" class="btn btn-soft">Tambah Produk</a>
</div>

<div class="table-wrapper">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th style="width: 60px;">#</th>
                <th>Thumbnail</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>

                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($produk as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <?php if (!empty($row['thumbnail'])): ?>
                            <?php $thumb = preg_match('/^https?:\/\//i', $row['thumbnail']) ? $row['thumbnail'] : base_url($row['thumbnail']); ?>
                            <img src="<?= esc($thumb) ?>" alt="Thumbnail" style="height: 48px;">
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($row['nama_produk']) ?></td>
                    <td><?= esc($row['kategori']) ?></td>
                    <td>Rp. <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td>
                        <div class="d-flex gap-2 justify-content-start">
                            <a href="<?= site_url('/produk/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="<?= site_url('/produk/hapus/' . $row['id']) ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
