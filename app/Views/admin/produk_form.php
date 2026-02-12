<?= $this->extend('layout_admin') ?>
<?= $this->section('content') ?>

<?php
$isEdit = isset($produk);
$action = $isEdit ? site_url('/produk/update/' . $produk['id']) : site_url('/produk/simpan');
?>

<h1><?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?></h1>

<form action="<?= $action ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Thumbnail</label>
        <input type="file" name="gambar" class="form-control" <?= $isEdit ? '' : 'required' ?> accept="image/*">
        <?php if ($isEdit && !empty($produk['thumbnail'])): ?>
            <?php $preview = preg_match('/^https?:\/\//i', $produk['thumbnail']) ? $produk['thumbnail'] : base_url($produk['thumbnail']); ?>
            <div class="mt-2">
                <img src="<?= esc($preview) ?>" alt="Thumbnail" style="height: 60px;">
            </div>
            <input type="hidden" name="link_gambar_lama" value="<?= esc($produk['thumbnail']) ?>">
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control"
               value="<?= $isEdit ? esc($produk['nama_produk']) : '' ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control"
               value="<?= $isEdit ? esc($produk['kategori']) : '' ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control"
               value="<?= $isEdit ? esc($produk['harga']) : '' ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= site_url('/produk') ?>" class="btn btn-secondary">Kembali</a>
</form>

<?= $this->endSection() ?>