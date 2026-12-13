<?php
$title = 'Laporan - Admin PAWPAL';
ob_start();
?>
    <a href="<?= e(route('admin.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('admin.accounts.index')) ?>">Daftar Akun</a>
    <a href="<?= e(route('admin.categories.index')) ?>">Kategori</a>
    <a href="<?= e(route('admin.requests.index')) ?>">Permohonan</a>
    <a class="on" href="<?= e(route('admin.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <h3>Laporan Admin</h3>

    <div class="kpi">
        <div><b><?= e($byStatus->sum()) ?></b>Total hewan</div>
        <div><b><?= e($byStatus['tersedia'] ?? 0) ?></b>Tersedia</div>
        <div><b><?= e($byStatus['diproses'] ?? 0) ?></b>Diproses</div>
        <div><b><?= e($byStatus['teradopsi'] ?? 0) ?></b>Teradopsi</div>
    </div>

    <div class="wide" style="margin-top:16px">
        <p style="padding:8px 10px"><b>Adopsi bulan ini:</b> <?= e($adoptionsThisMonth) ?></p>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
