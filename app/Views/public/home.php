<?= $this->extend('layout_public') ?>
<?= $this->section('content') ?>

<!-- SLIDER -->
<div id="sliderHome" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">

        <?php $idx = 0; foreach ($latest as $p): ?>
        <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
            <img src="/img/banner<?= ($idx % 2) + 1 ?>.jpg" class="d-block w-100 hero-slide">
            <div class="carousel-caption d-none d-md-block">
                <h3><?= $p['nama_lomba'] ?></h3>
                <p><?= substr($p['deskripsi'], 0, 60) ?>...</p>
            </div>
        </div>
        <?php $idx++; endforeach ?>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#sliderHome" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#sliderHome" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<h3 class="mb-3">Prestasi Terbaru</h3>
<div class="row">

<?php foreach ($latest as $p): ?>
    <div class="col-md-4 mb-4">
        <div class="prestasi-card card p-3">
            <h5><?= $p['nama_lomba'] ?></h5>
            <small><?= $p['tanggal_perolehan'] ?></small>
            <a href="/prestasi/<?= $p['id_prestasi'] ?>" class="btn btn-primary mt-3">Detail</a>
        </div>
    </div>
<?php endforeach ?>

</div>

<a href="/prestasi" class="btn btn-outline-primary mt-3">Read More</a>

<?= $this->endSection() ?>