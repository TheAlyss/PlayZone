<?php /** @var \CodeIgniter\Pager\PagerRenderer $pager */ ?>
<?php $pager->setSurroundCount(2); ?>
<?php if ($pager->getPageCount() > 1): ?>
    <nav aria-label="Pages">
        <ul class="pagination">
            <?php if ($pager->hasPreviousPage()): ?>
                <li class="page-item"><a class="page-link" href="<?= $pager->getPreviousPage() ?>">Previous</a></li>
            <?php endif ?>
            <?php foreach ($pager->links() as $link): ?>
                <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $link['uri'] ?>"><?= $link['title'] ?></a>
                </li>
            <?php endforeach ?>
            <?php if ($pager->hasNextPage()): ?>
                <li class="page-item"><a class="page-link" href="<?= $pager->getNextPage() ?>">Next</a></li>
            <?php endif ?>
        </ul>
    </nav>
<?php endif ?>
