<?= $this->extend('layouts/main') ?>

<?php
$summary = [
    'Total Revenue'   => ['RM' . number_format($totalRevenue, 2), 'From paid bookings'],
    'Paid Bookings'   => [$totalPaid, 'Counted in revenue'],
    'Unpaid Bookings' => [$totalUnpaid, 'Cancelled bookings not included'],
];
?>

<?= $this->section('content') ?>
<h1 class="mb-4">Revenue</h1>

<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
    <?php foreach ($summary as $label => [$value, $note]): ?>
        <div class="col">
            <div class="card pz-card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-2"><?= $label ?></h2>
                    <p class="pz-price mb-1"><?= $value ?></p>
                    <p class="text-secondary small mb-0"><?= $note ?></p>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-4">
    <section class="col-lg-7">
        <h2 class="h4">Revenue by Package (RM)</h2>
        <div class="card pz-card">
            <div class="card-body" style="height: 320px">
                <canvas id="revenueChart" role="img" aria-label="Bar chart of revenue by package. The table has the same numbers."></canvas>
            </div>
        </div>
    </section>
    <section class="col-lg-5">
        <h2 class="h4">Summary</h2>
        <div class="table-responsive">
            <table class="table pz-table">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th class="text-end">Paid Bookings</th>
                        <th class="text-end">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($packages as $package): ?>
                        <tr>
                            <td><?= esc($package['name']) ?></td>
                            <td class="text-end"><?= $package['total_bookings'] ?></td>
                            <td class="text-end">RM<?= number_format($package['revenue'], 2) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr class="fw-semibold">
                        <td>Total</td>
                        <td class="text-end"><?= $totalPaid ?></td>
                        <td class="text-end">RM<?= number_format($totalRevenue, 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.js"></script>
<script>
    const colours = getComputedStyle(document.documentElement);

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($packages, 'name'), JSON_HEX_TAG | JSON_HEX_AMP) ?>,
            datasets: [{
                label: 'Revenue (RM)',
                data: <?= json_encode(array_map('floatval', array_column($packages, 'revenue'))) ?>,
                backgroundColor: colours.getPropertyValue('--pz-accent').trim(),
                maxBarThickness: 72
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true }
            }
        }
    });
</script>
<?= $this->endSection() ?>
