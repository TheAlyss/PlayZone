<?= $this->extend('layouts/main') ?>

<?= $this->section('hero') ?>
<section class="pz-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1>Book your PS5 session at PlayZone</h1>
                <p class="lead">Pick a package, choose a 2-hour slot and pay online. Your station will be ready when you arrive.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary btn-lg" href="#packages">See packages</a>
                    <a class="btn btn-outline-light btn-lg" href="<?= base_url('directory') ?>">Games &amp; Facilities</a>
                </div>
            </div>
            <?php // Hidden on phones, so the packages stay close to the top. ?>
            <div class="col-lg-6 d-none d-lg-block">
                <div id="heroSlides" class="carousel slide carousel-fade pz-hero-slides" data-bs-ride="carousel" data-bs-interval="4000">
                    <div class="carousel-indicators">
                        <?php foreach ($slides as $i => $slide): ?>
                            <button type="button" data-bs-target="#heroSlides" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Show <?= esc($slide['name'], 'attr') ?>"></button>
                        <?php endforeach ?>
                    </div>
                    <div class="carousel-inner">
                        <?php foreach ($slides as $i => $slide): ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <img src="<?= base_url('images/' . $slide['image']) ?>" alt="<?= esc($slide['name'], 'attr') ?>">
                                <p class="pz-slide-name"><?= esc($slide['name']) ?></p>
                            </div>
                        <?php endforeach ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlides" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous photo</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroSlides" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next photo</span>
                    </button>
                </div>
            </div>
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
