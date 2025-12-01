<?= $this->extend('layout_public') ?>
<?= $this->section('content') ?>

<h3>Sertifikat</h3>

<?php if ($file): ?>
    <div class="text-center">
        <iframe src="/uploads/sertifikat/<?= $file ?>" width="100%" height="600"></iframe>
    </div>
<?php else: ?>
    <p>Tidak ada sertifikat.</p>
<?php endif ?>

<?= $this->endSection() ?>