<?= $this->extend('layouts/main') ?>

<?php
$details = [
    'Full Name'     => $user['full_name'],
    'Username'      => $user['username'],
    'Customer Type' => $user['customer_type'],
];
if ($user['customer_type'] === 'Corporate') {
    $details['Company Name'] = $user['company_name'];
} else {
    $details['Date of Birth'] = date('j M Y', strtotime($user['date_of_birth']));
}
$details += ['Email' => $user['email'], 'Phone' => $user['phone']];
?>

<?= $this->section('content') ?>
<h1 class="mb-4">My Profile</h1>

<section class="card pz-card mb-5">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 border-bottom pb-3 mb-3">
            <i class="bi bi-person-circle fs-1"></i>
            <div>
                <h2 class="h4 mb-0"><?= esc($user['full_name']) ?></h2>
                <span class="badge text-bg-dark"><?= esc($user['customer_type']) ?></span>
            </div>
        </div>
        <dl class="row mb-3">
            <?php foreach ($details as $label => $value): ?>
                <dt class="col-sm-3"><?= $label ?></dt>
                <dd class="col-sm-9"><?= esc($value) ?></dd>
            <?php endforeach ?>
        </dl>
        <a class="btn btn-outline-dark" href="<?= base_url('profile/edit') ?>">Edit Profile</a>
    </div>
</section>

<section>
    <h2 class="mb-3">My Bookings</h2>

    <?php if ($bookings === []): ?>
        <div class="pz-card text-center p-5">
            <i class="bi bi-calendar-x fs-1"></i>
            <p>You have no bookings yet.</p>
            <a class="btn btn-primary" href="<?= base_url('booking') ?>">Book Now</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover pz-table align-middle">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th class="text-end">Amount</th>
                        <th>Booking</th>
                        <th>Payment</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= esc($booking['package_name']) ?></td>
                            <td class="text-nowrap"><?= date('j M Y', strtotime($booking['booking_date'])) ?></td>
                            <td class="text-nowrap"><?= slot_label($booking['start_time']) ?></td>
                            <td class="text-end">RM<?= number_format($booking['amount'], 2) ?></td>
                            <td><?= status_badge($booking['booking_status']) ?></td>
                            <td><?= status_badge($booking['payment_status']) ?></td>
                            <td class="text-end">
                                <?php if (\App\Models\BookingModel::canPay($booking)): ?>
                                    <a class="btn btn-primary btn-sm text-nowrap" href="<?= base_url('payment/' . $booking['booking_id']) ?>">Pay Now</a>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
