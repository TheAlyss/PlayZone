<?= $this->extend('layouts/main') ?>

<?= $this->section('hero') ?>
<section class="pz-hero">
    <div class="container">
        <h1>Book your PS5 session at PlayZone</h1>
        <p class="lead">Pick a package, choose a 2-hour slot and pay online. Your station will be ready when you arrive.</p>
        <a class="btn btn-primary btn-lg" href="#packages">See packages</a>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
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
