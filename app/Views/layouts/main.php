<?php
// The menu depends on who is using the site: guest, customer or admin.
$role = session('role');

if ($role === 'admin') {
    $menu = ['admin/bookings' => 'Bookings', 'admin/customers' => 'Customers', 'admin/revenue' => 'Revenue'];
} else {
    $menu = ['/' => 'Home', 'about' => 'About', 'directory' => 'Games & Facilities'];

    if ($role === 'customer') {
        $menu += ['booking' => 'Book Now', 'profile' => 'My Profile'];
    }
}

$currentPath = trim(uri_string(), '/');
$isActive    = static fn (string $path): bool => trim($path, '/') === ''
    ? $currentPath === ''
    : $currentPath === $path || str_starts_with($currentPath, $path . '/');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Home') ?> | PlayZone</title>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark pz-navbar">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>"><img src="<?= base_url('images/logo.png') ?>" alt="" width="240" height="148">PlayZone</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <?php foreach ($menu as $path => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $isActive($path) ? 'active' : '' ?>" href="<?= base_url($path) ?>"><?= esc($label) ?></a>
                        </li>
                    <?php endforeach ?>

                    <?php if ($role): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('logout') ?>">Log Out</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $isActive('login') ? 'active' : '' ?>" href="<?= base_url('login') ?>">Log In</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-primary" href="<?= base_url('register') ?>">Register</a>
                        </li>
                    <?php endif ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <?= $this->renderSection('hero') ?>

        <div class="container py-4 py-lg-5">
            <?php if ($currentPath !== ''): ?>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                        <?php foreach ($breadcrumbs ?? [] as $label => $path): ?>
                            <li class="breadcrumb-item"><a href="<?= base_url($path) ?>"><?= esc($label) ?></a></li>
                        <?php endforeach ?>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($title) ?></li>
                    </ol>
                </nav>
            <?php endif ?>

            <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $style): ?>
                <?php if (session()->getFlashdata($key)): ?>
                    <div class="alert alert-<?= $style ?>" role="alert"><?= esc(session()->getFlashdata($key)) ?></div>
                <?php endif ?>
            <?php endforeach ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="pz-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> PlayZone</span>
            <span>Arau, Perlis. Open daily, 10:00 AM to 10:00 PM</span>
            <a href="<?= base_url('policy') ?>">Website Policy</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
