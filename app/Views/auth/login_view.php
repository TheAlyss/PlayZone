<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="pz-form mx-auto">
    <h1>Log In</h1>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
    <?php endif ?>

    <form method="post" action="<?= base_url('login') ?>" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input class="form-control<?= invalid_class('username') ?>" type="text" id="username" name="username"
                value="<?= set_value('username', $remembered) ?>" autocomplete="username">
            <?= field_error('username') ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input class="form-control<?= invalid_class('password') ?>" type="password" id="password" name="password"
                autocomplete="current-password">
            <?= field_error('password') ?>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" <?= $remembered !== '' ? 'checked' : '' ?>>
            <label class="form-check-label" for="remember">Remember my username</label>
        </div>

        <button class="btn btn-primary w-100" type="submit">Log In</button>
    </form>

    <p class="mt-3 mb-0">New to PlayZone? <a href="<?= base_url('register') ?>">Register</a></p>
</div>
<?= $this->endSection() ?>
