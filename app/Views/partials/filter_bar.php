<?php
/**
 * Search bar for the admin lists: name, booked package and payment status.
 * Needs: $filters, $packages, $filterUrl
 */
?>
<form class="row g-2 align-items-end mb-4" method="get" action="<?= base_url($filterUrl) ?>">
    <div class="col-sm-6 col-lg-4">
        <label class="form-label" for="name">Customer or company name</label>
        <input class="form-control" type="search" id="name" name="name" value="<?= esc($filters['name'], 'attr') ?>">
    </div>
    <div class="col-sm-6 col-lg-3">
        <label class="form-label" for="package">Package</label>
        <select class="form-select" id="package" name="package">
            <option value="">All packages</option>
            <?php foreach ($packages as $package): ?>
                <option value="<?= $package['package_id'] ?>" <?= $filters['package'] === (string) $package['package_id'] ? 'selected' : '' ?>><?= esc($package['name']) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-sm-6 col-lg-2">
        <label class="form-label" for="payment">Payment</label>
        <select class="form-select" id="payment" name="payment">
            <option value="">All payments</option>
            <?php foreach (['Paid', 'Unpaid'] as $payment): ?>
                <option value="<?= $payment ?>" <?= $filters['payment'] === $payment ? 'selected' : '' ?>><?= $payment ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-sm-6 col-lg-3">
        <button class="btn btn-primary me-2" type="submit">Filter</button>
        <a class="btn btn-outline-dark" href="<?= base_url($filterUrl) ?>">Clear</a>
    </div>
</form>
