<?php
$title = 'Hewan yang mencari rumah - PAWPAL';
ob_start();
?>
<main class="page">
    <div class="top">
        <span class="title">Hewan yang mencari rumah</span>
        <span class="top-links">
            <?php if (auth()->check()): ?>
                <a class="btn o" href="<?= e(route(auth()->user()->dashboardRoute())) ?>">&larr; Kembali ke Dashboard</a>
            <?php else: ?>
                <a class="btn" href="<?= e(route('login')) ?>">Masuk</a>
            <?php endif; ?>
        </span>
    </div>

    <form class="search" method="GET" action="<?= e(route('pets.index')) ?>">
        <input name="q" placeholder="Cari nama hewan" value="<?= e($q) ?>">
    </form>

    <div class="chips">
        <?php foreach (['Semua', 'Anjing', 'Kucing', 'Kelinci'] as $c): ?>
            <a class="<?= $cat === $c ? 'on' : '' ?>"
               href="<?= e(route('pets.index', array_filter(['q' => $q, 'kategori' => $c]))) ?>"><?= e($c) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="pets">
        <?php $__empty = true; foreach ($pets as $pet): $__empty = false; ?>
            <a class="pet" href="<?= e(route('pets.show', $pet)) ?>">
                <div class="em"><?= e($pet->emoji) ?></div>
                <b><?= e($pet->name) ?> <?= e($pet->gender_symbol) ?></b>
                <small><?= e($pet->age_label) ?> · <?= e($pet->category->name) ?></small>
            </a>
        <?php endforeach; if ($__empty): ?>
            <p class="n">Belum ada hewan yang cocok. Coba kata kunci atau kategori lain.</p>
        <?php endif; ?>
    </div>
</main>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
