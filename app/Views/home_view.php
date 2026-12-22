<?= $this->extend('layouts/main') ?>

<?= $this->section('hero') ?>
<section class="pz-hero">
    <div class="container">
        <h1>Book your PS5 session at PlayZone</h1>
        <p class="lead">Pick a package, choose a 2-hour slot and pay online. Your station will be ready when you arrive.</p>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary btn-lg" href="#packages">See packages</a>
            <a class="btn btn-outline-light btn-lg" href="<?= base_url('directory') ?>">Games &amp; Facilities</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="row row-cols-1 row-cols-md-3 g-3 mb-5">
    <?php foreach ([
        ['bi-box-seam', 'Pick a package', 'Choose the room that fits your group.'],
        ['bi-calendar-check', 'Choose a slot', 'Book 2 hours, up to 30 days ahead.'],
        ['bi-credit-card', 'Pay online', 'Pay with FPX to confirm your booking.'],
    ] as [$icon, $heading, $text]): ?>
        <div class="col">
            <div class="pz-card h-100 p-3 d-flex gap-3">
                <i class="bi <?= $icon ?> fs-2"></i>
                <div>
                    <h2 class="h5 mb-1"><?= $heading ?></h2>
                    <p class="mb-0 text-secondary"><?= $text ?></p>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</section>

<section id="packages">
    <h2 class="mb-4">Packages</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">
        <?php foreach ($packages as $package): ?>
            <div class="col">
                <?= $this->setData(['package' => $package])->include('partials/package_card') ?>
            </div>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
