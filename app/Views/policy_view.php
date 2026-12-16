<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="pz-text">
    <h1>Website Policy</h1>

    <h2 class="h4 mt-4">Accounts</h2>
    <ul>
        <li>You must be at least 13 years old to register a Personal account. Younger players are welcome with a parent through the Family Bundle.</li>
        <li>Keep your password private. You are responsible for bookings made with your account.</li>
    </ul>

    <h2 class="h4 mt-4">Bookings and payment</h2>
    <ul>
        <li>Each booking is for one 2-hour slot, up to 30 days ahead.</li>
        <li>A booking is confirmed only after full payment.</li>
        <li>Unpaid bookings may be cancelled by our staff to free the slot.</li>
        <li>Paid bookings cannot be cancelled on the website.</li>
        <li>The Corporate Tournament package is for Corporate accounts only.</li>
    </ul>

    <h2 class="h4 mt-4">Privacy</h2>
    <ul>
        <li>We collect only the details needed to manage your account and bookings.</li>
        <li>Only you and our administrator can see your details.</li>
        <li>Passwords are hashed before they are saved, so nobody can read them, including our staff.</li>
    </ul>

    <h2 class="h4 mt-4">Cookies</h2>
    <ul>
        <li>A session cookie keeps you logged in while you use the website.</li>
        <li>If you tick "Remember my username", a cookie keeps your username for 30 days. Your password is never saved in a cookie.</li>
    </ul>
</div>
<?= $this->endSection() ?>
