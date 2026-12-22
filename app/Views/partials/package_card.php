<?php
/**
 * One package card. Used on Home, and on Book Now where it is a choice in the form.
 * Needs: $package (one row from PackageModel::getWithFacility)
 *        $selectedId (Book Now only: the package that is already chosen)
 */
$isLocked = $package['corporate_only'] && session('customer_type') === 'Personal';
?>
<div class="card pz-card h-100">
    <div class="card-body d-flex flex-column">
        <h3 class="h4 mb-1"><?= esc($package['name']) ?></h3>
        <p class="text-secondary mb-3"><?= esc($package['facility_name']) ?></p>

        <p class="pz-price mb-3">RM<?= number_format($package['price'], 2) ?> <small>/ 2 hours</small></p>

        <ul class="list-unstyled border-top pt-3 flex-grow-1">
            <?php foreach (explode("\n", $package['privileges']) as $privilege): ?>
                <li class="d-flex gap-2 mb-1"><i class="bi bi-check-lg"></i><span><?= esc(trim($privilege)) ?></span></li>
            <?php endforeach ?>
        </ul>

        <?php if ($package['corporate_only']): ?>
            <p class="small fw-semibold mb-2"><i class="bi bi-building"></i> Corporate accounts only</p>
        <?php endif ?>

        <?php if (isset($selectedId)): ?>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="package_id" id="package_<?= $package['package_id'] ?>"
                    value="<?= $package['package_id'] ?>"
                    <?= (string) $selectedId === (string) $package['package_id'] ? 'checked' : '' ?>
                    <?= $isLocked ? 'disabled' : '' ?>>
                <label class="form-check-label fw-semibold<?= $isLocked ? '' : ' stretched-link' ?>" for="package_<?= $package['package_id'] ?>">Choose this package</label>
            </div>
        <?php elseif (session('role') !== 'admin'): ?>
            <?php if ($isLocked): ?>
                <button class="btn btn-secondary w-100" type="button" disabled>Book Now</button>
            <?php else: ?>
                <a class="btn btn-primary w-100" href="<?= base_url('booking?package=' . $package['package_id']) ?>">Book Now</a>
            <?php endif ?>
        <?php endif ?>
    </div>
</div>
