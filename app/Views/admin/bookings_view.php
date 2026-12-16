<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1 class="mb-4">Bookings</h1>

<?= $this->setData(['filterUrl' => 'admin/bookings'])->include('partials/filter_bar') ?>

<?php if ($bookings === []): ?>
    <p>No bookings match. Try a different name, package or payment status.</p>
<?php else: ?>
    <p class="text-secondary"><?= $pager->getTotal() ?> booking<?= $pager->getTotal() === 1 ? '' : 's' ?></p>
    <div class="table-responsive">
        <table class="table pz-table align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Session</th>
                    <th class="text-end">Amount</th>
                    <th>Booking</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td>#<?= $booking['booking_id'] ?></td>
                        <td>
                            <?= esc($booking['full_name']) ?>
                            <?php if ($booking['company_name']): ?><div class="small text-secondary"><?= esc($booking['company_name']) ?></div><?php endif ?>
                        </td>
                        <td><?= esc($booking['package_name']) ?></td>
                        <td class="text-nowrap">
                            <?= date('j M Y', strtotime($booking['booking_date'])) ?>
                            <div class="small text-secondary"><?= slot_label($booking['start_time']) ?></div>
                        </td>
                        <td class="text-end">RM<?= number_format($booking['amount'], 2) ?></td>
                        <td><?= status_badge($booking['booking_status']) ?></td>
                        <td><?= status_badge($booking['payment_status']) ?></td>
                        <td class="text-end text-nowrap">
                            <?php if ($booking['booking_status'] === 'Cancelled'): ?>
                                <form method="post" action="<?= base_url('admin/bookings/delete/' . $booking['booking_id']) ?>"
                                    onsubmit="return confirm('Delete booking #<?= $booking['booking_id'] ?>? This cannot be undone.')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                            <?php else: ?>
                                <a class="btn btn-outline-dark btn-sm" href="<?= base_url('admin/bookings/edit/' . $booking['booking_id']) ?>">Edit</a>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links('default', 'bootstrap') ?>
<?php endif ?>
<?= $this->endSection() ?>
