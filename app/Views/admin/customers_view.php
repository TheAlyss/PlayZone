<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1 class="mb-4">Customers</h1>

<?= $this->setData(['filterUrl' => 'admin/customers'])->include('partials/filter_bar') ?>

<?php if ($customers === []): ?>
    <p>No customers match. Try a different name, package or payment status.</p>
<?php else: ?>
    <p class="text-secondary"><?= $pager->getTotal() ?> customer<?= $pager->getTotal() === 1 ? '' : 's' ?></p>
    <div class="table-responsive">
        <table class="table pz-table align-middle">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Type</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th class="text-end">Bookings</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td>
                            <?= esc($customer['full_name']) ?>
                            <?php if ($customer['company_name']): ?><div class="small text-secondary"><?= esc($customer['company_name']) ?></div><?php endif ?>
                        </td>
                        <td><?= esc($customer['username']) ?></td>
                        <td><?= esc($customer['customer_type']) ?></td>
                        <td><?= esc($customer['email']) ?></td>
                        <td><?= esc($customer['phone']) ?></td>
                        <td class="text-end"><?= $customer['total_bookings'] ?></td>
                        <td class="text-end">
                            <a class="btn btn-outline-dark btn-sm" href="<?= base_url('admin/customers/edit/' . $customer['user_id']) ?>">Edit</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links('default', 'bootstrap') ?>
<?php endif ?>
<?= $this->endSection() ?>
