<?php
$title = 'Laporan - Shelter PAWPAL';
ob_start();
?>
    <a href="<?= e(route('shelter.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('shelter.pets.index')) ?>">Hewan saya</a>
    <a href="<?= e(route('shelter.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('shelter.health.index')) ?>">Kesehatan</a>
    <a href="<?= e(route('shelter.schedule.index')) ?>">Jadwal</a>
    <a class="on" href="<?= e(route('shelter.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <h3>Laporan Shelter</h3>

    <div class="kpi">
        <div><b><?= e($byStatus->sum()) ?></b>Total hewan</div>
        <div><b><?= e($byStatus['tersedia'] ?? 0) ?></b>Tersedia</div>
        <div><b><?= e($byStatus['diproses'] ?? 0) ?></b>Diproses</div>
        <div><b><?= e($byStatus['teradopsi'] ?? 0) ?></b>Teradopsi</div>
    </div>

    <div class="wide" style="margin-top:16px">
        <table>
            <thead>
                <tr><th>Bulan</th><th>Adopsi selesai</th></tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($monthly as $bulan => $total): $__empty = false; ?>
                    <tr>
                        <td>Bulan ke-<?= e($bulan) ?></td>
                        <td><?= e($total) ?></td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="2" class="n">Belum ada adopsi tahun ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:14px"><b>Adopsi bulan ini:</b> <?= e($adoptionsThisMonth) ?></p>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
