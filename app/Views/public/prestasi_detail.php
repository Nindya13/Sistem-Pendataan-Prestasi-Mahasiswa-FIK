<?= $this->extend('layout_public') ?>
<?= $this->section('content') ?>

<h3><?= $prestasi['nama_lomba'] ?></h3>

<p><b>Penyelenggara:</b> <?= $prestasi['penyelenggara'] ?></p>
<p><b>Tanggal Perolehan:</b> <?= $prestasi['tanggal_perolehan'] ?></p>
<p><b>Deskripsi:</b></p>
<p><?= $prestasi['deskripsi'] ?></p>

<?php if (!empty($prestasi['id_dokumen'])): ?>
    <a href="/prestasi/download/<?= $prestasi['id_prestasi'] ?>" class="btn btn-success">
        Download Sertifikat
    </a>
<?php endif ?>

<?= $this->endSection() ?>