<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="pz-form mx-auto">
    <h1>Edit Profile</h1>

    <form method="post" action="<?= base_url('profile/edit') ?>" novalidate>
        <?= csrf_field() ?>

        <div class="row">
            <div class="col-sm-6 mb-3">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" type="text" id="username" value="<?= esc($user['username'], 'attr') ?>" disabled>
            </div>
            <div class="col-sm-6 mb-3">
                <label class="form-label" for="customer_type">Customer Type</label>
                <input class="form-control" type="text" id="customer_type" value="<?= esc($user['customer_type'], 'attr') ?>" disabled>
            </div>
        </div>

        <?= $this->include('partials/detail_fields') ?>

        <fieldset class="border-top pt-3 mt-4 mb-4">
            <legend class="h5">Change Password</legend>
            <p class="form-text mt-0">Leave these empty to keep your current password.</p>

            <div class="mb-3">
                <label class="form-label" for="current_password">Current Password</label>
                <input class="form-control<?= invalid_class('current_password') ?>" type="password" id="current_password" name="current_password" autocomplete="current-password">
                <?= field_error('current_password') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="new_password">New Password</label>
                <input class="form-control<?= invalid_class('new_password') ?>" type="password" id="new_password" name="new_password" autocomplete="new-password">
                <?= field_error('new_password') ?>
            </div>
            <div>
                <label class="form-label" for="confirm_password">Confirm New Password</label>
                <input class="form-control<?= invalid_class('confirm_password') ?>" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password">
                <?= field_error('confirm_password') ?>
            </div>
        </fieldset>

        <button class="btn btn-primary me-2" type="submit">Save Changes</button>
        <a class="btn btn-outline-dark" href="<?= base_url('profile') ?>">Back</a>
    </form>
</div>
<?= $this->endSection() ?>
