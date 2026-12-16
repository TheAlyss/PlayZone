<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Page Not Found</h1>
<p>The page you are looking for does not exist.</p>
<a class="btn btn-primary" href="<?= base_url('/') ?>">Back to Home</a>
<?= $this->endSection() ?>
