<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="pz-form mx-auto">
    <h1>Edit Customer</h1>

    <form method="post" action="<?= base_url('admin/customers/edit/' . $user['user_id']) ?>" novalidate>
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

        <button class="btn btn-primary me-2" type="submit">Save Changes</button>
        <a class="btn btn-outline-dark" href="<?= base_url('admin/customers') ?>">Back</a>
    </form>
</div>
<?= $this->endSection() ?>
