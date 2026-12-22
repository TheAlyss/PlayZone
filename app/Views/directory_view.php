<?= $this->extend('layouts/main') ?>

<?php
$facilityIcons = [
    'Standard Station' => 'bi-controller',
    'VIP Room'         => 'bi-door-closed',
    'Family Zone'      => 'bi-people',
    'Tournament Arena' => 'bi-trophy',
    'Racing Sim'       => 'bi-speedometer2',
];
$genreIcons = [
    'Sports'   => 'bi-trophy-fill',
    'Racing'   => 'bi-car-front-fill',
    'Fighting' => 'bi-lightning-charge-fill',
    'Co-op'    => 'bi-people-fill',
    'Action'   => 'bi-joystick',
];
?>

<?= $this->section('content') ?>
<h1 class="mb-4">Games &amp; Facilities</h1>

<section class="mb-5">
    <h2 class="mb-3">Facilities</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($facilities as $facility): ?>
            <div class="col">
                <div class="card pz-card h-100">
                    <?php // Put the photo in public/images with the file name saved in the database. ?>
                    <?php if ($facility['image'] && is_file(FCPATH . 'images/' . $facility['image'])): ?>
                        <img class="pz-photo" src="<?= base_url('images/' . $facility['image']) ?>" alt="<?= esc($facility['name'], 'attr') ?>">
                    <?php else: ?>
                        <div class="pz-photo"><i class="bi <?= $facilityIcons[$facility['name']] ?? 'bi-controller' ?>"></i></div>
                    <?php endif ?>
                    <div class="card-body">
                        <h3 class="h5 mb-1"><?= esc($facility['name']) ?></h3>
                        <p class="mb-2"><span class="badge text-bg-warning"><?= $facility['units'] ?> available per slot</span></p>
                        <p class="mb-0"><?= esc($facility['description']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section>
    <h2 class="mb-3">Games</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        <?php foreach ($games as $game): ?>
            <div class="col">
                <div class="card pz-card h-100">
                    <div class="card-body">
                        <i class="bi <?= $genreIcons[$game['genre']] ?? 'bi-controller' ?> pz-genre"></i>
                        <h3 class="h5 mb-1"><?= esc($game['name']) ?></h3>
                        <p class="text-secondary mb-0">
                            <?= esc($game['genre']) ?>, <?= esc($game['players']) ?>
                            <?php if ($game['adult']): ?><span class="badge text-bg-dark">18+</span><?php endif ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
