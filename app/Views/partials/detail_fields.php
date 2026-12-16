<?php
/**
 * Editable customer details. Used by Edit Profile and by the admin's Edit Customer.
 * Needs: $user (one row from UserModel)
 */
?>
<div class="mb-3">
    <label class="form-label" for="full_name">Full Name</label>
    <input class="form-control<?= invalid_class('full_name') ?>" type="text" id="full_name" name="full_name"
        value="<?= set_value('full_name', $user['full_name']) ?>">
    <?= field_error('full_name') ?>
</div>

<?php if ($user['customer_type'] === 'Corporate'): ?>
    <div class="mb-3">
        <label class="form-label" for="company_name">Company Name</label>
        <input class="form-control<?= invalid_class('company_name') ?>" type="text" id="company_name" name="company_name"
            value="<?= set_value('company_name', $user['company_name']) ?>">
        <?= field_error('company_name') ?>
    </div>
<?php else: ?>
    <div class="mb-3">
        <label class="form-label" for="date_of_birth">Date of Birth</label>
        <input class="form-control<?= invalid_class('date_of_birth') ?>" type="date" id="date_of_birth" name="date_of_birth"
            value="<?= set_value('date_of_birth', $user['date_of_birth']) ?>" max="<?= date('Y-m-d', strtotime('-13 years')) ?>">
        <?= field_error('date_of_birth') ?>
    </div>
<?php endif ?>

<div class="mb-3">
    <label class="form-label" for="email">Email</label>
    <input class="form-control<?= invalid_class('email') ?>" type="email" id="email" name="email"
        value="<?= set_value('email', $user['email']) ?>">
    <?= field_error('email') ?>
</div>

<div class="mb-3">
    <label class="form-label" for="phone">Phone</label>
    <input class="form-control<?= invalid_class('phone') ?>" type="tel" id="phone" name="phone"
        value="<?= set_value('phone', $user['phone']) ?>">
    <?= field_error('phone') ?>
</div>
