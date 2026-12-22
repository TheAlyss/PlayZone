<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="pz-form mx-auto">
    <h1>Edit Booking #<?= $booking['booking_id'] ?></h1>

    <dl class="row mb-3">
        <dt class="col-4">Customer</dt>
        <dd class="col-8"><?= esc($booking['full_name']) ?>, <?= esc($booking['phone']) ?></dd>
        <dt class="col-4">Package</dt>
        <dd class="col-8"><?= esc($booking['package_name']) ?></dd>
        <dt class="col-4">Session</dt>
        <dd class="col-8"><?= date('j M Y', strtotime($booking['booking_date'])) ?>, <?= slot_label($booking['start_time']) ?></dd>
        <dt class="col-4">Amount</dt>
        <dd class="col-8">RM<?= number_format($booking['amount'], 2) ?></dd>
        <dt class="col-4">Payment</dt>
        <dd class="col-8"><?= status_badge($booking['payment_status']) ?></dd>
    </dl>

    <form method="post" action="<?= base_url('admin/bookings/edit/' . $booking['booking_id']) ?>" novalidate>
        <?= csrf_field() ?>

        <div class="mb-4">
            <label class="form-label" for="booking_status">Booking Status</label>
            <select class="form-select<?= invalid_class('booking_status') ?>" id="booking_status" name="booking_status">
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= $status ?>" <?= $booking['booking_status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                <?php endforeach ?>
            </select>
            <?= field_error('booking_status') ?>
            <?php if ($booking['booking_status'] === 'Pending'): ?>
                <div class="form-text">A cancelled booking cannot be reopened.</div>
            <?php endif ?>
        </div>

        <button class="btn btn-primary me-2" type="submit">Save Changes</button>
        <a class="btn btn-outline-dark" href="<?= base_url('admin/bookings') ?>">Back</a>
    </form>
</div>
<?= $this->endSection() ?>
