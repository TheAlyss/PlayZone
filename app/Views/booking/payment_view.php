<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="pz-form mx-auto">
    <h1>Payment</h1>

    <div class="bg-light border rounded p-3 mb-4">
    <dl class="row mb-2">
        <dt class="col-4">Package</dt>
        <dd class="col-8"><?= esc($booking['package_name']) ?></dd>
        <dt class="col-4">Date</dt>
        <dd class="col-8"><?= date('l, j M Y', strtotime($booking['booking_date'])) ?></dd>
        <dt class="col-4">Time</dt>
        <dd class="col-8"><?= slot_label($booking['start_time']) ?></dd>
    </dl>
    <p class="pz-price border-top pt-2 mb-0">RM<?= number_format($booking['amount'], 2) ?></p>
    </div>

    <form method="post" action="<?= base_url('payment/' . $booking['booking_id']) ?>" novalidate>
        <?= csrf_field() ?>
        <h2 class="h4">FPX Online Banking</h2>

        <div class="mb-3">
            <label class="form-label" for="bank_name">Bank</label>
            <select class="form-select<?= invalid_class('bank_name') ?>" id="bank_name" name="bank_name">
                <option value="">Choose your bank</option>
                <?php foreach ($banks as $bank): ?>
                    <option value="<?= esc($bank, 'attr') ?>" <?= set_value('bank_name') === $bank ? 'selected' : '' ?>><?= esc($bank) ?></option>
                <?php endforeach ?>
            </select>
            <?= field_error('bank_name') ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="account_holder">Account Holder Name</label>
            <input class="form-control<?= invalid_class('account_holder') ?>" type="text" id="account_holder" name="account_holder"
                value="<?= set_value('account_holder') ?>">
            <?= field_error('account_holder') ?>
        </div>

        <p class="form-text">This is a mock payment for a student project. No real money is charged.</p>

        <button class="btn btn-primary me-2" type="submit">Pay RM<?= number_format($booking['amount'], 2) ?></button>
        <a class="btn btn-outline-dark" href="<?= base_url('profile') ?>">Pay later</a>
    </form>
</div>
<?= $this->endSection() ?>
