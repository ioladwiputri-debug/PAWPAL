<?php
$title = 'Permohonan - Shelter PAWPAL';
ob_start();
?>
    <a href="<?= e(route('shelter.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('shelter.pets.index')) ?>">Hewan saya</a>
    <a class="on" href="<?= e(route('shelter.requests.index')) ?>">Permohonan</a>
    <a href="<?= e(route('shelter.health.index')) ?>">Kesehatan</a>
    <a href="<?= e(route('shelter.schedule.index')) ?>">Jadwal</a>
    <a href="<?= e(route('shelter.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Permohonan Adopsi</h3>
    </div>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemohon</th>
                    <th>Hewan</th>
                    <th>Status</th>
                    <th>Jadwal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($requests as $r): $__empty = false; ?>
                    <tr>
                        <td><b>#<?= e($r->code) ?></b></td>
                        <td><?= e($r->applicant_name) ?></td>
                        <td><?= e($r->pet->name ?? '-') ?></td>
                        <td><span class="tag role"><?= e(str_replace('_', ' ', $r->status)) ?></span></td>
                        <td><?= e($r->scheduled_at?->format('d/m/Y H:i') ?? '-') ?></td>
                        <td>
                            <div class="actions">
                                <?php if (in_array($r->status, ['diajukan', 'diverifikasi'])): ?>
                                    <form method="POST" action="<?= e(route('shelter.approve', $r)) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn sm" type="submit">Setujui</button>
                                    </form>
                                    <form method="POST" action="<?= e(route('shelter.reject', $r)) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn sm o" type="submit">Tolak</button>
                                    </form>
                                <?php elseif ($r->status === 'disetujui'): ?>
                                    <form method="POST" action="<?= e(route('shelter.meet', $r)) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn sm" type="submit">Meet &amp; Greet</button>
                                    </form>
                                    <a class="btn sm o" href="<?= e(route('shelter.schedule.index')) ?>">Atur jadwal</a>
                                <?php elseif ($r->status === 'meet_greet'): ?>
                                    <form method="POST" action="<?= e(route('shelter.complete', $r)) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn sm" type="submit">Selesai</button>
                                    </form>
                                <?php endif; ?>
                                <a class="btn sm o" href="<?= e(route('adoptions.show', $r->code)) ?>">Lihat</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="6" class="n">Belum ada permohonan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
