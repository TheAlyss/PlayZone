<?= $this->extend('layouts/main') ?>

<?php $type = set_value('customer_type') === 'Corporate' ? 'Corporate' : 'Personal'; ?>

<?= $this->section('content') ?>
<div class="pz-form mx-auto">
    <h1>Register</h1>

    <form method="post" action="<?= base_url('register') ?>" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label" for="customer_type">Customer Type</label>
            <select class="form-select<?= invalid_class('customer_type') ?>" id="customer_type" name="customer_type">
                <option value="Personal" <?= $type === 'Personal' ? 'selected' : '' ?>>Personal</option>
                <option value="Corporate" <?= $type === 'Corporate' ? 'selected' : '' ?>>Corporate</option>
            </select>
            <?= field_error('customer_type') ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="full_name">Full Name</label>
            <input class="form-control<?= invalid_class('full_name') ?>" type="text" id="full_name" name="full_name"
                value="<?= set_value('full_name') ?>" autocomplete="name">
            <?= field_error('full_name') ?>
        </div>

        <?php // Only one of the next two fields shows, depending on the customer type. ?>
        <div class="mb-3" data-type="Personal" <?= $type === 'Personal' ? '' : 'hidden' ?>>
            <label class="form-label" for="date_of_birth">Date of Birth</label>
            <input class="form-control<?= invalid_class('date_of_birth') ?>" type="date" id="date_of_birth" name="date_of_birth"
                value="<?= set_value('date_of_birth') ?>" max="<?= date('Y-m-d', strtotime('-13 years')) ?>">
            <?= field_error('date_of_birth') ?>
        </div>
        <div class="mb-3" data-type="Corporate" <?= $type === 'Corporate' ? '' : 'hidden' ?>>
            <label class="form-label" for="company_name">Company Name</label>
            <input class="form-control<?= invalid_class('company_name') ?>" type="text" id="company_name" name="company_name"
                value="<?= set_value('company_name') ?>" autocomplete="organization">
            <?= field_error('company_name') ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control<?= invalid_class('email') ?>" type="email" id="email" name="email"
                value="<?= set_value('email') ?>" autocomplete="email">
            <?= field_error('email') ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="phone">Phone</label>
            <input class="form-control<?= invalid_class('phone') ?>" type="tel" id="phone" name="phone"
                value="<?= set_value('phone') ?>" placeholder="0123456789" autocomplete="tel-national">
            <?= field_error('phone') ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input class="form-control<?= invalid_class('username') ?>" type="text" id="username" name="username"
                value="<?= set_value('username') ?>" autocomplete="username">
            <?= field_error('username') ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input class="form-control<?= invalid_class('password') ?>" type="password" id="password" name="password"
                autocomplete="new-password">
            <?= field_error('password') ?: '<div class="form-text">At least 8 characters.</div>' ?>
        </div>

        <div class="mb-4">
            <label class="form-label" for="confirm_password">Confirm Password</label>
            <input class="form-control<?= invalid_class('confirm_password') ?>" type="password" id="confirm_password" name="confirm_password"
                autocomplete="new-password">
            <?= field_error('confirm_password') ?>
        </div>

        <button class="btn btn-primary w-100" type="submit">Register</button>
    </form>

    <p class="mt-3 mb-0">Already have an account? <a href="<?= base_url('login') ?>">Log In</a></p>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Show the field that belongs to the chosen customer type.
    const typeSelect = document.getElementById('customer_type');

    function showTypeField() {
        document.querySelectorAll('[data-type]').forEach(function (block) {
            block.hidden = block.dataset.type !== typeSelect.value;
        });
    }

    typeSelect.addEventListener('change', showTypeField);
    showTypeField();
</script>
<?= $this->endSection() ?>
