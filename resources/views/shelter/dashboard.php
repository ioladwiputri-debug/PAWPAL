<?php
$title = 'Dashboard Shelter - PAWPAL';
ob_start();
?>
    <a class="on" href="<?= e(route('shelter.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('shelter.pets.index')) ?>">Hewan saya</a>
    <a href="<?= e(route('shelter.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('shelter.health.index')) ?>">Kesehatan</a>
    <a href="<?= e(route('shelter.schedule.index')) ?>">Jadwal</a>
    <a href="<?= e(route('shelter.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <h3>Halo, <?= e($shelter->name ?? 'Shelter Paw') ?>!</h3>

    <div class="kpi">
        <div><b><?= e($total) ?></b>Total hewan</div>
        <div><b><?= e($available) ?></b>Tersedia</div>
        <div><b><?= e($pending) ?></b>Permohonan</div>
        <div><b><?= e($adoptedThisMonth) ?></b>Adopsi bulan ini</div>
    </div>

    <b>Permohonan masuk</b>

    <?php $__empty = true; foreach ($requests as $r): $__empty = false; ?>
        <div class="row">
            <span><?= e($r->applicant_name) ?>, untuk <?= e($r->pet->name) ?></span>
            <span class="actions">
                <form method="POST" action="<?= e(route('shelter.approve', $r)) ?>">
                    <?= csrf_field() ?>
                    <button class="btn" type="submit">Setujui</button>
                </form>
                <form method="POST" action="<?= e(route('shelter.reject', $r)) ?>">
                    <?= csrf_field() ?>
                    <button class="btn o" type="submit">Tolak</button>
                </form>
            </span>
        </div>
    <?php endforeach; if ($__empty): ?>
        <p class="n">Belum ada permohonan masuk.</p>
    <?php endif; ?>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
