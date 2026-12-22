<?= $this->extend('layouts/main') ?>

<?php use App\Models\BookingModel; ?>

<?= $this->section('content') ?>
<h1 class="mb-4">Book Now</h1>

<form method="post" action="<?= base_url('booking') ?>" novalidate>
    <?= csrf_field() ?>

    <fieldset class="mb-4">
        <legend class="h4">1. Choose a package</legend>
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3<?= invalid_class('package_id') ?>">
            <?php foreach ($packages as $package): ?>
                <div class="col">
                    <?= $this->setData(['package' => $package])->include('partials/package_card') ?>
                </div>
            <?php endforeach ?>
        </div>
        <?= field_error('package_id') ?>
    </fieldset>

    <fieldset class="mb-4">
        <legend class="h4">2. Choose a date and time</legend>
        <div class="row g-3 pz-card p-3 pt-0 mx-0">
            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="booking_date">Date</label>
                <input class="form-control<?= invalid_class('booking_date') ?>" type="date" id="booking_date" name="booking_date"
                    value="<?= set_value('booking_date') ?>" min="<?= date('Y-m-d') ?>" max="<?= $lastDate ?>">
                <?= field_error('booking_date') ?>
            </div>
            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="start_time">Time Slot</label>
                <select class="form-select<?= invalid_class('start_time') ?>" id="start_time" name="start_time">
                    <option value="">Choose a slot</option>
                    <?php foreach (BookingModel::SLOTS as $slot): ?>
                        <option value="<?= $slot ?>" <?= set_value('start_time') === $slot ? 'selected' : '' ?>><?= slot_label($slot) ?></option>
                    <?php endforeach ?>
                </select>
                <?= field_error('start_time') ?>
            </div>
        </div>
    </fieldset>

    <button class="btn btn-primary btn-lg" type="submit">Continue to Payment</button>
</form>
<?= $this->endSection() ?>
