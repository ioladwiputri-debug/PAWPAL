<?php
$title = 'Jadwal - Shelter PAWPAL';
ob_start();
?>
    <a href="<?= e(route('shelter.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('shelter.pets.index')) ?>">Hewan saya</a>
    <a href="<?= e(route('shelter.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('shelter.health.index')) ?>">Kesehatan</a>
    <a class="on" href="<?= e(route('shelter.schedule.index')) ?>">Jadwal</a>
    <a href="<?= e(route('shelter.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Jadwal Meet &amp; Greet</h3>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Hewan</th>
                    <th>Pemohon</th>
                    <th>Status</th>
                    <th>Jadwal</th>
                    <th>Atur</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($requests as $r): $__empty = false; ?>
                    <tr>
                        <td><b><?= e($r->pet->name ?? '-') ?></b></td>
                        <td><?= e($r->applicant_name) ?></td>
                        <td><span class="tag role"><?= e(str_replace('_', ' ', $r->status)) ?></span></td>
                        <td><?= e($r->scheduled_at?->format('d/m/Y H:i') ?? '-') ?></td>
                        <td>
                            <form method="POST" action="<?= e(route('shelter.schedule.store', $r)) ?>" class="actions">
                                <?= csrf_field() ?>
                                <input type="datetime-local" name="scheduled_at"
                                       value="<?= e($r->scheduled_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) ?>">
                                <button class="btn sm" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="5" class="n">Belum ada permohonan yang disetujui.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
