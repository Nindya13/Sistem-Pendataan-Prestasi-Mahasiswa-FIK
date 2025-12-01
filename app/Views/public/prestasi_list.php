<?= $this->extend('layout_public') ?>
<?= $this->section('content') ?>

<h3 class="mb-3">Semua Prestasi</h3>

<!-- FILTER & SEARCH -->
<form method="get" class="filter-box mb-4">
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control" placeholder="Cari nama lomba..." value="<?= $keyword ?? '' ?>">
        </div>

        <div class="col-md-3">
            <select name="kategori" class="form-control">
                <option value="">Filter Kategori</option>
                <option value="1" <?= ($kategori==1?'selected':'') ?>>Akademik</option>
                <option value="2" <?= ($kategori==2?'selected':'') ?>>Non-Akademik</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="tahun" class="form-control">
                <option value="">Filter Tahun</option>
                <?php foreach ($tahunList as $t): ?>
                    <option value="<?= $t ?>" <?= ($tahun==$t?'selected':'') ?>><?= $t ?></option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </div>
</form>

<!-- LIST PRESTASI -->
<div class="row">
<?php foreach ($prestasi as $p): ?>
    <div class="col-md-4 mb-4">
        <div class="prestasi-card card p-3">
            <h5><?= $p['nama_lomba'] ?></h5>
            <small><?= $p['tanggal_perolehan'] ?></small>
            <a href="/prestasi/<?= $p['id_prestasi'] ?>" class="btn btn-primary mt-3">Detail</a>
        </div>
    </div>
<?php endforeach ?>
</div>

<?= $this->endSection() ?>